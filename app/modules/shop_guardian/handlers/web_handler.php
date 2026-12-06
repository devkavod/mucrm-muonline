<?php

namespace MUCRM\modules\shop_guardian\handlers;

use MUCRM\engine\support\{rate_limiter, request, responder};
use MUCRM\http\handler;
use MUCRM\modules\shop_guardian\models\guardian;

/**
 * Loja do Guardião no site (/shop/guardian): pacotes entregues pelo NPC do jogo.
 *
 * A compra gera um código em NPCPremio_Codigos (válido por 100 dias) com os itens em NPCPremio; o
 * jogador resgata no NPC dentro do jogo.
 */
class web_handler extends handler
{
    protected string $layout = "_layouts.app";

    /** Volta para a home com o Guardião desligado. */
    public function __construct()
    {
        if (!config('app.plugins.shop_guardian')) {
            res()->error('Plugin desativado')->back('admin.dashboard');
        }
    }

    /** GET /shop/guardian: pacotes ativos. */
    public function __invoke(request $req, responder $res)
    {
        $items = guardian::query()->where('active', true)->paginate(10);

        return $this->view("ShopGuardian.index", compact('items'))->title('Novidades exclusivas para você!');
    }

    /**
     * POST /pacotes/{item}/buy: compra a quantidade escolhida do pacote, respeitando o estoque,
     * debita a moeda e gera o código de resgate.
     */
    public function buy(request $req, responder $res, guardian $package)
    {
        $rasLimitKey = "buy_package_limit:" . auth()->memb___id . ':' . $req->ip();

        $rateLimiter = new rate_limiter();

        if ($rateLimiter->too_many_attempts($rasLimitKey, 1)) {
            $segundos = $rateLimiter->available_in($rasLimitKey);
            $tempoMsg = $segundos >= 60 ? floor($segundos / 60) . " " . 'minutos' : $segundos . " " . 'segundos';

            return $res->error('Aguarde ' . $tempoMsg . ' para comprar novamente.')->back("guardian.packages.index");
        }

        if (!auth_check()) {
            return $res->error('Faça login para comprar')->back("guardian.packages.index");
        }

        if ($package->active == false) {
            return $res->error('Pacote indisponível para compra.')->back("guardian.packages.index");
        }

        $validate = $req->check([
            'qty' => 'required|integer|min:1',
        ]);

        $package->load('items');

        if ($package->limited && ($validate['qty'] + $package->sold) > (int) $package->quantity) {
            return $res->error('Quantidade indisponível em estoque.')->back("guardian.packages.index");
        }

        $account = auth();
        $account->load('cash_shop_data', 'pc_point_data');
        $coin       = config('user.coins')[$package->coin_discount];
        $moneyModel = ($coin["table"] == "CashShopData") ? $account->cash_shop_data : $account;
        $moneyModel = ($coin["table"] == "PcPointData") ? $account->pc_point_data : $moneyModel;

        if ($moneyModel->{$coin['column']} < $package->price * $validate['qty']) {
            return $res->error('Você não tem saldo suficiente.')->back("guardian.packages.index");
        }

        $price_total = $package->price * $validate['qty'];

        $response = \DB::transaction(function () use ($moneyModel, $coin, $package, $validate, $price_total) {

            $codding = strtoupper(substr(md5(uniqid() . time()), 0, 16));

            $delivery = \DB::table("NPCPremio_Codigos")->create([
                'AccountID'  => auth()->memb___id,
                'Codigo'     => $codding,
                'NomePremio' => $package->name,
                'DataInicio' => date("Y-m-d\TH:i:s"),
                'DataFim'    => date("Y-m-d\TH:i:s", strtotime("+100 day")),
                'Validade'   => 0,
            ]);

            if ($delivery) {
                for ($i = 1; $i <= $validate['qty']; $i++) {
                    foreach ($package->items as $item) {
                        \DB::table("NPCPremio")->insert([
                            'Codigo'       => $codding,
                            'Section'      => $item->section,
                            'Id'           => (int) $item->id_item,
                            'Level'        => (int) $item->level,
                            'Durabilidade' => (int) $item->dur,
                            'Skill'        => (int) $item->skill,
                            'Luck'         => (int) $item->luck,
                            'Opt'          => (int) $item->opt,
                            'Excelente'    => (int) $item->exc,
                            'Dias'         => (int) $item->days,
                            'Nome'         => $item->name,
                        ]);
                    }
                }
                $column                = $coin['column'];
                $moneyModel->{$column} = (int) $moneyModel->{$column} - (int) $price_total;
                $moneyModel->save();

                $package->sold += $validate['qty'];
                $package->save();

                return true;
            }

            return false;
        });

        $rateLimiter->hit($rasLimitKey);

        if ($response) {
            return $res->success('Parabéns você comprou o pacote ' . $package->name)->back("guardian.packages.index");
        }

        return $res->error('Algum erro ocorreu ao tentar comprar o pacote.')->back("guardian.packages.index");
    }
}
