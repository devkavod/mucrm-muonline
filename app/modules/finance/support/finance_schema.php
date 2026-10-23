<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\finance\support;

/**
 * Helpers de domínio financeiro (categorias e formas de pagamento).
 * A tabela mucrm_finance_entries é criada via install/finance_tables.sql.
 */
class finance_schema
{
    /**
     * @return array<string, string>
     */
    public static function income_categories(): array
    {
        return [
            'manual'       => 'Entrada manual',
            'pix'          => 'PIX recebido',
            'transfer'     => 'Transferência',
            'cash'         => 'Dinheiro',
            'other_income' => 'Outras entradas',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function expense_categories(): array
    {
        return [
            'hosting'   => 'Hospedagem / VPS',
            'domain'    => 'Domínio',
            'marketing' => 'Marketing / Ads',
            'salary'    => 'Salário / Staff',
            'license'   => 'Licença / Software',
            'hardware'  => 'Hardware',
            'supplier'  => 'Fornecedor',
            'tax'       => 'Taxas / Impostos',
            'other'     => 'Outras despesas',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function payment_methods(): array
    {
        return [
            'pix'         => 'PIX',
            'boleto'      => 'Boleto',
            'card'        => 'Cartão',
            'transfer'    => 'Transferência',
            'cash'        => 'Dinheiro',
            'mercadopago' => 'Mercado Pago',
            'other'       => 'Outro',
        ];
    }
}
