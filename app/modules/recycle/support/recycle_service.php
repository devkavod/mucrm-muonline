<?php

namespace MUCRM\modules\recycle\support;

use MUCRM\modules\recycle\models\recycle_log;

/**
 * Crédito das moedas ganhas na reciclagem.
 */
class recycle_service
{
    /** Credita $amount da moeda $currencyType na conta (nada se $amount <= 0). */
    public static function credit_coin(object $account, int $currencyType, int $amount): void
    {
        if ($amount <= 0) {
            return;
        }

        $coin = config('user.coins')[$currencyType] ?? null;

        if (!$coin) {
            throw new \Exception('Moeda de recompensa inválida.');
        }

        if ($coin['table'] === 'CashShopData') {
            $moneyModel = $account->cash_shop_data()->lock_for_update()->first();
        } elseif ($coin['table'] === 'PcPointData') {
            $moneyModel = $account->pc_point_data()->lock_for_update()->first()
                ?: $account->pc_point_data()->create(['AccountID' => $account->memb___id]);
        } else {
            $moneyModel = get_class($account)::where('memb___id', $account->memb___id)->lock_for_update()->first();
        }

        if (!$moneyModel) {
            throw new \Exception('Conta de destino não encontrada para creditar as moedas.');
        }

        $moneyModel->{$coin['column']} = (int) $moneyModel->{$coin['column']} + $amount;
        $moneyModel->save();
    }

    /**
     * @param array<int, array<int, array<string, mixed>>> $itemsByCurrency
     */
    public static function write_logs(string $accountId, array $totalsByCurrency, array $itemsByCurrency): void
    {
        foreach ($totalsByCurrency as $currency => $total) {
            recycle_log::create([
                'account_id'        => $accountId,
                'item_details_json' => json_encode($itemsByCurrency[$currency] ?? [], JSON_UNESCAPED_UNICODE),
                'currency'          => (int) $currency,
                'total_amount'      => (int) $total,
                'created_at'        => date('Y-m-d H:i:s'),
            ]);
        }
    }
}
