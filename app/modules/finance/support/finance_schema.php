<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\finance\support;

use MUCRM\modules\finance\models\finance_category;

/**
 * Categorias padrão + categorias cadastradas + formas de pagamento.
 */
class finance_schema
{
    /**
     * @return array<string, string>
     */
    public static function default_income_categories(): array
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
    public static function default_expense_categories(): array
    {
        return [
            'hosting'     => 'Hospedagem',
            'vps'         => 'VPS / Servidor dedicado',
            'ddos'        => 'Proteção DDoS',
            'domain'      => 'Domínio',
            'license'     => 'Licenças',
            'development' => 'Desenvolvimento',
            'marketing'   => 'Marketing',
            'salary'      => 'Funcionários',
            'other'       => 'Outros',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function income_categories(): array
    {
        return self::merge_categories('income', self::default_income_categories());
    }

    /**
     * @return array<string, string>
     */
    public static function expense_categories(): array
    {
        return self::merge_categories('expense', self::default_expense_categories());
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
            ...\MUCRM\modules\donate\support\donation_gateways::labels(),
            'other'       => 'Outro',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function recurrence_options(): array
    {
        return [
            'none'    => 'Sem recorrência',
            'monthly' => 'Mensal',
            'yearly'  => 'Anual',
        ];
    }

    /**
     * Garante categorias de sistema no banco (idempotente).
     */
    public static function seed_system_categories(): void
    {
        foreach (['income' => self::default_income_categories(), 'expense' => self::default_expense_categories()] as $type => $items) {
            foreach ($items as $slug => $name) {
                $exists = finance_category::query()
                    ->where('type', $type)
                    ->where('slug', $slug)
                    ->first();

                if ($exists) {
                    continue;
                }

                finance_category::create([
                    'type'      => $type,
                    'slug'      => $slug,
                    'name'      => $name,
                    'is_system' => true,
                ]);
            }
        }
    }

    /**
     * @param array<string, string> $defaults
     * @return array<string, string>
     */
    private static function merge_categories(string $type, array $defaults): array
    {
        $merged = $defaults;

        try {
            foreach (finance_category::query()->where('type', $type)->order_by('name', 'ASC')->get() as $row) {
                $merged[(string) $row->slug] = (string) $row->name;
            }
        } catch (\Throwable) {
            // Tabela ainda não migrada: usa só os defaults.
        }

        return $merged;
    }
}
