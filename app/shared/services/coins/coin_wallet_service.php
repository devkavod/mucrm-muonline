<?php

namespace MUCRM\shared\services\coins;

/**
 * Leitura e débito de moedas (MEMB_INFO / CashShopData / PcPointData).
 */
class coin_wallet_service
{
    /**
     * Configuração da moeda de índice $coinIndex em config('user.coins') (tabela, coluna, nome), ou
     * null se não existir.
     */
    public static function config(int $coinIndex): ?array
    {
        return config('user.coins')[$coinIndex] ?? null;
    }

    /** Índice em config('user.coins') da moeda com a mesma tabela e coluna, ou null. */
    public static function index_of(array $coin): ?int
    {
        foreach (config('user.coins') ?? [] as $index => $entry) {
            if (($entry['table'] ?? '') === ($coin['table'] ?? '')
                && ($entry['column'] ?? '') === ($coin['column'] ?? '')) {
                return (int) $index;
            }
        }

        return null;
    }

    /**
     * Valida gasto considerando moedas comprometidas em leilões abertos.
     */
    public static function assert_spendable($account, int $coinIndex, int $amount, int $rawBalance): void
    {
        $coin = self::config($coinIndex);
        $committed = coin_commitment_service::committed((string) $account->memb___id, $coinIndex);
        $available = max(0, $rawBalance - $committed);

        if ($available < $amount) {
            $name = $coin['name'] ?? 'moedas';
            throw new \Exception(
                'Saldo disponível insuficiente. Você precisa de ' . $amount . ' ' . $name
                . ' livres (disponível: ' . $available . ', comprometido em leilões: ' . $committed . ').'
            );
        }
    }

    /**
     * Registro onde fica o saldo da moeda: CashShopData, PcPointData ou a própria conta
     * (MEMB_INFO).
     *
     * Com $lock, a linha é lida com lock_for_update (usar dentro de transação).
     */
    public static function resolve_model($account, array $coin, bool $lock = false)
    {
        if (($coin['table'] ?? '') === 'CashShopData') {
            $q = $account->cash_shop_data();

            return $lock ? $q->lock_for_update()->first() : $q->first();
        }

        if (($coin['table'] ?? '') === 'PcPointData') {
            $q = $account->pc_point_data();
            $model = $lock ? $q->lock_for_update()->first() : $q->first();

            if (!$model && method_exists($account, 'pc_point_data')) {
                $model = $account->pc_point_data()->create(['AccountID' => $account->memb___id]);
                if ($lock) {
                    $model = $account->pc_point_data()->lock_for_update()->first();
                }
            }

            return $model;
        }

        $q = get_class($account)::where('memb___id', $account->memb___id);

        return $lock ? $q->lock_for_update()->first() : $q->first();
    }

    /** Saldo bruto gravado no banco, sem descontar o que está comprometido em leilões. */
    public static function raw_balance($account, int $coinIndex): int
    {
        $coin = self::config($coinIndex);

        if (!$coin) {
            return 0;
        }

        $model = self::resolve_model($account, $coin, false);

        return $model ? (int) ($model->{$coin['column']} ?? 0) : 0;
    }

    /**
     * Saldo que pode ser gasto: bruto menos o comprometido em lances de leilões abertos (pode
     * ignorar um leilão, com $excludeAuctionId).
     */
    public static function available_balance($account, int $coinIndex, ?string $excludeAuctionId = null): int
    {
        $raw = self::raw_balance($account, $coinIndex);
        $committed = coin_commitment_service::committed((string) $account->memb___id, $coinIndex, $excludeAuctionId);

        return max(0, $raw - $committed);
    }

    /**
     * Debita $amount da moeda e grava.
     *
     * Lança exceção se a moeda não existir, o valor for inválido, a carteira não existir ou o saldo
     * for insuficiente. Por padrão lê com lock: chame dentro de uma transação.
     */
    public static function debit($account, int $coinIndex, int $amount, bool $lock = true): void
    {
        $coin = self::config($coinIndex);

        if (!$coin) {
            throw new \Exception('Moeda inválida.');
        }

        if ($amount <= 0) {
            throw new \Exception('Valor de débito inválido.');
        }

        $model = self::resolve_model($account, $coin, $lock);

        if (!$model) {
            throw new \Exception('Carteira não encontrada.');
        }

        $column = $coin['column'];
        $balance = (int) ($model->{$column} ?? 0);

        if ($balance < $amount) {
            throw new \Exception('Saldo insuficiente em ' . ($coin['name'] ?? 'moedas') . '.');
        }

        $model->{$column} = $balance - $amount;
        $model->save();
    }
}
