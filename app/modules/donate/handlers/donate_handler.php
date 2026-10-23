<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\donate\handlers;

use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;
use MUCRM\shared\services\mercado_pago_service;

class donate_handler extends handler
{
    protected string $layout = "_layouts.app";

    /**
     * Exibe a página principal de doações.
     *
     * @return mixed
     */
    public function index()
    {
        $checkout = flash('mp_url', '');
        $this->title('Doações');

        return $this->inertia('donate.home', [
            'payments' => (bool) config('user.donation.mp_token'),
            'checkout' => is_string($checkout) ? $checkout : '',
        ]);
    }

    /**
     * Valida o valor e gera a ordem de cobrança via Mercado Pago.
     *
     * @param request $req
     * @param responder $res
     * @return mixed
     */
    public function store(request $req, responder $res)
    {
        $req->check([
            'amount' => 'required|numeric',
        ],  [
            'amount.required' => 'O campo valor é obrigatório.',
            'amount.numeric' => 'O campo valor deve ser um número.',
        ]);

        if ($req->amount < 5) {
            return $res->error('O valor da doação deve ser maior que R$ 5,00.')->back();
        }

        if ($req->amount > 10000) {
            return $res->error('O valor máximo de doação é R$ 10.000,00.')->back();
        }

        try {
            $preference = (new mercado_pago_service())->create_order(
                (float) $req->amount,
                'mercadopago'
            );

            if (!$preference) {
                return $res->error('Erro ao gerar ordem de cobrança.')->back();
            }

            $checkoutUrl = $preference->init_point
                ?? $preference->sandbox_init_point
                ?? null;

            if (!is_string($checkoutUrl) || $checkoutUrl === '') {
                return $res->error('Erro ao gerar link de pagamento.')->back();
            }

            $req->with('mp_url', $checkoutUrl);

            return $res->success('Seu pedido foi gerado, com sucesso')->back();
        } catch (\Exception $e) {
            return $res->error('Erro ao gerar ordem de cobrança.')->back();
        }
    }
}
