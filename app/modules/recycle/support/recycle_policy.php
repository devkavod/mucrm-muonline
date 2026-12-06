<?php

namespace MUCRM\modules\recycle\support;

use MUCRM\modules\recycle\models\recycle_rule;

/**
 * Validação estrita de itens do baú contra regras de reciclagem cadastradas pelo admin.
 */
class recycle_policy
{
    /**
     * @return array{valid: bool, rule: ?recycle_rule, reason: ?string, reward: int, currency: ?int}
     */
    public static function evaluate(array $details, int $itemProtoId): array
    {
        if ($itemProtoId <= 0) {
            return self::denied(null, 'Item inválido ou não reconhecido.');
        }

        $rules = recycle_rule::query()
            ->where('item_proto_id', $itemProtoId)
            ->where('status', 1)
            ->get();

        if ($rules->is_empty()) {
            return self::denied(null, 'Nenhuma regra de reciclagem para este item.');
        }

        foreach ($rules as $rule) {
            $reason = self::deny_reason($details, $rule);

            if ($reason === null) {
                return [
                    'valid'    => true,
                    'rule'     => $rule,
                    'reason'   => null,
                    'reward'   => max(0, (int) $rule->reward_amount),
                    'currency' => (int) $rule->currency_type,
                ];
            }
        }

        $lastReason = self::deny_reason($details, $rules->last());

        return self::denied(null, $lastReason ?? 'Item não atende aos requisitos de reciclagem.');
    }

    /**
     * Se o item (detalhes do item_presenter) pode ser reciclado por alguma regra ativa do
     * $itemProtoId.
     */
    public static function allows(array $details, int $itemProtoId): bool
    {
        return self::evaluate($details, $itemProtoId)['valid'];
    }

    /** Motivo para a regra recusar o item (nível baixo, tipo não aceito…), ou null se aceita. */
    public static function deny_reason(array $details, recycle_rule $rule): ?string
    {
        $level = (int) ($details['level'] ?? 0);

        if ($level < (int) $rule->min_level) {
            return 'Level mínimo exigido: +' . (int) $rule->min_level . '.';
        }

        $isExcellent = !empty($details['is_excellent']);
        $isAncient   = !empty($details['is_ancient']);
        $hasHarmony  = self::hasHarmony($details);
        $hasSocket   = self::hasSocket($details);
        $has380      = !empty($details['is_380']);

        if (!$isExcellent && !(bool) $rule->allow_normal) {
            return 'Itens normais (sem Excellent) não são aceitos nesta regra.';
        }

        if ($isExcellent && !(bool) $rule->allow_excellent) {
            return 'Itens Excellent não são aceitos nesta regra.';
        }

        if ($isAncient && !(bool) $rule->allow_ancient) {
            return 'Itens Ancient não são aceitos nesta regra.';
        }

        if ($hasHarmony && !(bool) $rule->allow_harmony) {
            return 'Itens com Harmony não são aceitos nesta regra.';
        }

        if ($hasSocket && !(bool) $rule->allow_socket) {
            return 'Itens com Socket não são aceitos nesta regra.';
        }

        if ($has380 && !(bool) $rule->allow_380) {
            return 'Itens com opção 380 não são aceitos nesta regra.';
        }

        if ((int) $rule->reward_amount <= 0) {
            return 'Recompensa não configurada para esta regra.';
        }

        if (!isset(config('user.coins')[(int) $rule->currency_type])) {
            return 'Moeda de recompensa inválida na regra de reciclagem.';
        }

        return null;
    }

    /** Se o item tem opção harmony. */
    public static function hasHarmony(array $details): bool
    {
        if (!empty($details['has_harmony'])) {
            return true;
        }

        return !empty($details['harmony']['has_harmony']);
    }

    /** Se o item tem sockets (vazios ou preenchidos). */
    public static function hasSocket(array $details): bool
    {
        if (!empty($details['has_socket'])) {
            return true;
        }

        foreach ((array) ($details['sockets'] ?? []) as $socket) {
            $status = (string) ($socket['status'] ?? 'no_socket');

            if ($status === 'empty_socket' || $status === 'equipped') {
                return true;
            }
        }

        return false;
    }

    /**
     * @return array{valid: bool, rule: ?recycle_rule, reason: ?string, reward: int, currency: ?int}
     */
    private static function denied(?recycle_rule $rule, string $reason): array
    {
        return [
            'valid'    => false,
            'rule'     => $rule,
            'reason'   => $reason,
            'reward'   => 0,
            'currency' => null,
        ];
    }
}
