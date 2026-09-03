<?php

/**
 * ============================================================================
 * MUCRM Ecosystem - Official Plugin
 * ============================================================================
 *
 * @package    App\market\item
 * @author     MUCRM Team
 * @copyright  Todos os direitos reservados.
 * @link       https://mucrm.com.br/docs
 *
 * ============================================================================
 */

namespace MUCRM\modules\market\handlers\item;

use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;
use MUCRM\modules\account\models\user;
use MUCRM\modules\market\models\market_item;
use MUCRM\shared\services\vault\{item_presenter, vault_service};
use MUCRM\shared\services\vault\tooltip\item_tooltip_html_renderer;

class web_handler extends handler
{
    protected string $layout = '_layouts.app';

    protected array $coin;

    public function __construct()
    {
        if (!config('app.plugins.market_items.active')) {
            res()->back('home');
        }

        $coins      = config('user.coins');
        $this->coin = $coins[config('app.plugins.market_items.coin')];
    }

    public function index(request $req, responder $res)
    {
        $search  = $req->input('search', null);
        $order   = $req->input('order', 'price_asc');
        $section = $req->input('section', null);

        $query = market_item::query()->with('proto');

        if ($search) {
            $query->where_has('proto', function ($query) use ($search) {
                $query->where('name', 'like', "%$search%");
            });
        }

        if ($section !== null && $section !== '') {
            $query->where_has('proto', function ($query) use ($section) {
                $query->where('section', (int) $section);
            });

        }

        if ($order == 'price_asc') {
            $query->order_by('price', 'asc');
        } elseif ($order == 'price_desc') {
            $query->order_by('price', 'desc');
        } else {
            $query->order_by('created_at', 'desc');
        }

        $items = $query->paginate(16);
        $coin  = $this->coin;

        item_presenter::hydrate($items);

        $categories = config('webshop.categories_items') ?? [];

        return $this->view('Market.item.index', compact('items', 'coin', 'categories'))
            ->title('Mercado de Itens');
    }

    /**
     * Carrega o tooltip sob demanda. Os arquivos TXT só são lidos no primeiro hover.
     *
     * @param request $req
     * @param responder $res
     */
    public function tooltip(request $req, responder $res): void
    {
        $ad = market_item::query()
            ->with('proto')
            ->where('id', $req->to('id'))
            ->first();

        if (!$ad || !$ad->proto) {
            $res->json(['html' => ''], 404);
        }

        $described = item_presenter::describe($ad->item_hex, $ad->proto, true);

        $res->json([
            'html' => item_tooltip_html_renderer::render(
                $described['tooltip'],
                (bool) ($described['details']['is_excellent'] ?? false)
            ),
        ]);
    }

    public function buy(request $req, responder $res)
    {
        $adId = $req->to('id');

        try {
            \DB::transaction(function () use ($adId) {
                $ad = market_item::query()->with('proto')->where('id', $adId)->lock_for_update()->first();

                if (!$ad) {
                    throw new \Exception('Este anúncio não foi encontrado ou já foi finalizado.');
                }

                $user = auth();

                if ($ad->username === $user->memb___id) {
                    throw new \Exception('Você não pode comprar um item que pertence a você mesmo!');
                }

                // Checagem 1: deslogado
                if ($user->account_is_connected()) {
                    throw new \Exception('Você precisa deslogar sua conta no jogo para continuar!');
                }

                $coin = $this->coin;

                if ($coin['table'] === 'CashShopData') {
                    $userCoin = $user->cash_shop_data()->lock_for_update()->first();
                } elseif ($coin['table'] === 'PcPointData') {
                    $userCoin = $user->pc_point_data()->lock_for_update()->first();
                } else {
                    $userCoin = get_class($user)::where('memb___id', $user->memb___id)->lock_for_update()->first();
                }

                if (!$userCoin || $userCoin->{$coin['column']} < $ad->price) {
                    throw new \Exception('Você não possui saldo suficiente para realizar esta compra.');
                }

                $seller = user::where('memb___id', $ad->username)->first();

                if (!$seller) {
                    throw new \Exception('Vendedor não encontrado.');
                }

                if ($coin['table'] === 'CashShopData') {
                    $sellerCoin = $seller->cash_shop_data()->lock_for_update()->first()
                        ?: $seller->cash_shop_data()->create(['AccountID' => $seller->memb___id]);
                } elseif ($coin['table'] === 'PcPointData') {
                    $sellerCoin = $seller->pc_point_data()->lock_for_update()->first()
                        ?: $seller->pc_point_data()->create(['AccountID' => $seller->memb___id]);
                } else {
                    $sellerCoin = user::where('memb___id', $seller->memb___id)->lock_for_update()->first();
                }

                $width  = max(1, (int) ($ad->proto->x ?? 1));
                $height = max(1, (int) ($ad->proto->y ?? 1));

                $buyerVault = new vault_service();
                $buyerVault->initialize($user->memb___id);
                $buyerVault->lock_warehouse();

                // Checagem 2: ainda deslogado antes de entregar
                if ($user->account_is_connected()) {
                    throw new \Exception('Conta logou durante a compra. Operação cancelada.');
                }

                // Tenta entregar o item no baú do comprador
                $itemHex = strtoupper($ad->item_hex);

                if (!$buyerVault->add_item_and_save($itemHex, $width, $height)) {
                    throw new \Exception('Não foi possível finalizar a compra. Verifique seu baú.');
                }

                // Confirma que o item entrou no baú do comprador
                if (!$buyerVault->has_item_hex($itemHex)) {
                    throw new \Exception('Item não confirmado no baú do comprador.');
                }

                // Transfere o saldo
                $userCoin->{$coin['column']} -= $ad->price;
                $userCoin->save();

                $discountPercentage = config('app.plugins.market_items.discount_percentage', 0);
                $finalSellerReceive = $ad->price - ($ad->price * ($discountPercentage / 100));
                $sellerCoin->{$coin['column']} += (int) $finalSellerReceive;
                $sellerCoin->save();

                $ad->delete();

                return true;
            });

            return $res->success('Item comprado com sucesso! Ele já está no seu baú.')->back();
        } catch (\Exception $e) {
            return $res->warning($e->getMessage())->back();
        }
    }
}
