<?php

/**
 * ============================================================================
 * MUCRM Ecosystem - Official Plugin
 * ============================================================================
 * * @package    App\exchange
 * @author     MUCRM Team
 * @copyright  Todos os direitos reservados.
 * @link       https://mucrm.com.br/docs
 * * ============================================================================
 */
namespace MUCRM\exchange\handlers;

use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;
class coin_handler extends handler
{
    protected string $layout = "layouts.app";

    public $config_exchange;

    public $config_coins;

    public function __construct()
    {
        if (!config('user.exchange.active')) {
            res()->back('user.panel');
        }

        $this->config_exchange = config('user.exchange');
        $this->config_coins    = config('user.coins');
    }

    public function index()
    {
        $info               = $this->config_exchange;
        $configCoinDiscount = $this->config_coins[$this->config_exchange['coin_discount']];
        $configCoinReceive  = $this->config_coins[$this->config_exchange['coin_receive']];

        return $this->view("Exchange.coin", compact('info', 'configCoinDiscount', 'configCoinReceive'))
            ->title('Troca de Moedas');
    }

    public function trade(request $req, responder $res)
    {
        $req->check([
            'quantity' => 'required|integer|min:1',
        ], [
            'quantity.required' => 'O campo precisa ser preenchido.',
            'quantity.integer'  => 'A quantidade precisa ser um número inteiro.',
            'quantity.min'      => 'A quantidade mínima para troca é 1.',
        ]);

        $info               = $this->config_exchange;
        $configCoinDiscount = $this->config_coins[$info['coin_discount']];
        $configCoinReceive  = $this->config_coins[$info['coin_receive']];

        if ($info['coin_discount'] === $info['coin_receive']) {
            return $res->error('Configuração incompleta ou idêntica.')->back();
        }

        $quantityToTrade = (int) $req->input('quantity');
        $totalDiscount   = $info['quantity_remove'] * $quantityToTrade;
        $totalReceive    = $info['quantity_receive'] * $quantityToTrade;

        $user = auth();

        try {
            \DB::transaction(function () use ($user, $configCoinDiscount, $configCoinReceive, $totalDiscount, $totalReceive) {

                if ($configCoinDiscount['table'] === "CashShopData") {
                    $userDiscount = $user->cash_shop_data()->lock_for_update()->first();
                } elseif ($configCoinDiscount['table'] === "PcPointData") {
                    $userDiscount = $user->pc_point_data()->lock_for_update()->first();
                }else {
                    $userDiscount = get_class($user)::where('memb___id', $user->memb___id)->lock_for_update()->first();
                }

                if (!$userDiscount || $userDiscount->{$configCoinDiscount['column']} < $totalDiscount) {
                    throw new \Exception('Você não possui ' . $totalDiscount . ' ' . $configCoinDiscount['name'] . ' para realizar essa troca.');
                }

                if ($configCoinReceive['table'] === "CashShopData") {
                    $userReceive = $user->cash_shop_data()->lock_for_update()->first()
                        ?: $user->cash_shop_data()->create(['AccountID' => $user->memb___id]);
                } elseif ($configCoinReceive['table'] === "PcPointData") {
                    $userReceive = $user->pc_point_data()->lock_for_update()->first()
                        ?: $user->pc_point_data()->create(['AccountID' => $user->memb___id]);
                } else {
                    $userReceive = get_class($user)::where('memb___id', $user->memb___id)->lock_for_update()->first();
                }

                $userDiscount->{$configCoinDiscount['column']} -= $totalDiscount;
                $userDiscount->save();

                if ($configCoinDiscount['table'] === $configCoinReceive['table']) {
                    $userReceive = $userDiscount;
                }

                $userReceive->{$configCoinReceive['column']} += $totalReceive;
                $userReceive->save();
            });

            $msgSuccess = 'Troca realizada com sucesso! Você recebeu ' . $totalReceive . ' ' . $configCoinReceive['name'] . '.';

            return $res->success($msgSuccess)->back();

        } catch (\Exception $e) {
            return $res->error($e->getMessage())->back();
        }
    }
}
