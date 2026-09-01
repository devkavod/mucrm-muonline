<?php

namespace MUCRM\shared\services;

use DB;
use MercadoPago\Client\Payment\PaymentClient;
use MercadoPago\Client\Preference\PreferenceClient;
use MercadoPago\MercadoPagoConfig;
use MUCRM\engine\http\web\request;
use MUCRM\engine\support\log;
use MUCRM\modules\donate\models\donation;

/**
 * Classe MercadoPagoService
 *
 * Responsável por gerenciar as integrações de pagamento com a API do Mercado Pago,
 * incluindo a criação de preferências de checkout e o processamento de webhooks (IPN).
 *
 * @package MUCRM\Plugins\Donate\Services
 */
class mercado_pago_service
{
    /**
     * Inicializa o serviço do Mercado Pago, configurando o Access Token
     * a partir das configurações globais de doação.
     */
    public function __construct()
    {
        MercadoPagoConfig::setAccessToken(config('user.donation.mp_token'));
    }

    /**
     * Cria uma nova ordem de pagamento/doação e gera uma preferência no Mercado Pago.
     *
     * Inicia uma transação no banco de dados para criar um registro pendente em `mucrm_donations`.
     * Se a geração da preferência via API for bem-sucedida, vincula o ID gerado à doação.
     *
     * @param int $price O valor da doação em centavos ou valor inteiro da moeda (BRL).
     * @param string $institution Identificador ou nome do método de pagamento/instituição (ex: 'mercadopago').
     *
     */
    public function create_order(int $price, string $institution)
    {
        return DB::transaction(function () use ($price, $institution) {
            try {
                $newPayment = account()->donations()->create([
                    'account'            => auth()->memb___id,
                    'price'              => $price,
                    'institution'        => $institution,
                    'external_reference' => null,
                    'payment_id'         => null,
                    'status'             => 'pending',
                    'coin_id'            => config('user.donation.coin'),
                ]);

                $client    = new PreferenceClient();
                $parts     = explode(' ', trim(auth()->memb_name), 2);
                $firstName = $parts[0];
                $lastName  = (isset($parts[1]) && trim($parts[1]) !== '') ? trim($parts[1]) : config('app.server.name');

                $preferenceRequest = [
                    'items' => [
                        [
                            'id'          => "DONATE-{$newPayment->id}",
                            'title'       => "Doação",
                            'description' => "Doação",
                            'quantity'    => 1,
                            'unit_price'  => $price,
                            'currency_id' => 'BRL',
                        ],
                    ],
                    'payer' => [
                        'first_name' => $firstName,
                        'last_name'  => $lastName,
                        'email'      => auth()->mail_addr,
                    ],
                    'back_urls' => [
                        'success' => str_replace('http://', 'https://', to("home")),
                        'failure' => str_replace('http://', 'https://', to("home")),
                        'pending' => str_replace('http://', 'https://', to("home")),
                    ],
                    'notification_url'   => to("plugin.donate.webhook"),
                    'auto_return'        => 'approved',
                    'external_reference' => (string) $newPayment->id,
                ];

                $preference = $client->create($preferenceRequest);

                $newPayment->update([
                    'external_reference' => $preference->id,
                ]);

                return $preference;
            } catch (\Exception $e) {
                log::error('Erro ao gerar cobrança MP: ' . $e->getMessage());

                if (method_exists($e, 'getApiResponse')) {
                    log::error('Detalhes da API MP:', (array) $e->getApiResponse()->getContent());
                }

                return null;
            }
        });
    }

    /**
     * Processa as notificações de webhook (IPN) recebidas do Mercado Pago.
     *
     * Verifica a validade do pagamento via API. Se o status for 'approved', aplica
     * um Lock Pessimista (lockForUpdate) no registro da doação para prevenir
     * race conditions, marca o status como aprovado e entrega as moedas virtuais (coins)
     * à conta ou à entidade associada (ex: CashShopData).
     *
     * @param \MUCRM\engine\http\web\request $request O objeto contendo a requisição (POST) do webhook.
     *
     * @return string Retorna um JSON padrão de status recebido com código HTTP 200, essencial para o Mercado Pago.
     */
    public function handle_webhook(request $request)
    {
        $paymentId = $request->input('data.id') ?? $request->input('id');

        if ($paymentId && ($request->input('type') === 'payment' || !$request->input('type'))) {
            try {
                $client  = new PaymentClient();
                $payment = $client->get($paymentId);

                if ($payment && $payment->status === 'approved' && $payment->external_reference) {

                    DB::transaction(function () use ($payment, $paymentId) {
                        $order = donation::query()
                            ->with('user.cashShopData', 'user.pcPointData')
                            ->where('id', $payment->external_reference)
                            ->lock_for_update()
                            ->first();

                        if (!$order || $order->status !== 'pending') {
                            return;
                        }

                        $order->update([
                            'status'     => 'approved',
                            'payment_id' => $paymentId,
                        ]);

                        $coin = config("user.coins.{$order->coin_id}");

                        if ($coin['table'] === 'CashShopData') {
                            if ($order->user->cash_shop_data) {
                                $cashShopData = $order->user->cash_shop_data;
                                $cashShopData->{$coin['column']} += $order->price;
                                $cashShopData->save();
                            } else {
                                $order->user->cash_shop_data()->create([
                                    'AccountID'     => $order->user->memb___id,
                                    $coin['column'] => $order->price,
                                ]);
                            }
                        } elseif ($coin['table'] === 'PcPointData') {
                            if ($order->user->pc_point_data) {
                                $pcPointData = $order->user->pc_point_data;
                                $pcPointData->{$coin['column']} += $order->price;
                                $pcPointData->save();
                            } else {
                                $order->user->pc_point_data()->create([
                                    'AccountID'     => $order->user->memb___id,
                                    $coin['column'] => $order->price,
                                ]);
                            }
                        } else {
                            $order->user->{$coin['column']} += $order->price;
                            $order->user->save();
                        }
                    });
                }
            } catch (\Exception $e) {
                log::error('Webhook MP Erro: ' . $e->getMessage());
            }
        }

        return json_encode(['status' => 'received'], 200);
    }
}
