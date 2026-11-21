<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\finance\support;

use DateInterval;
use DateTimeImmutable;
use MUCRM\modules\finance\models\finance_entry;

/**
 * Gera lançamentos a partir de templates recorrentes (mensal/anual).
 *
 * Templates: is_template = 1, recurrence in (monthly, yearly), next_run_at <= hoje.
 * Cada geração cria um filho com recurrence_of = template.id e avança next_run_at.
 */
class finance_recurrence
{
    /**
     * Processa templates vencidos. Retorna quantidade de lançamentos gerados.
     */
    public static function process_due(?string $today = null): int
    {
        $today = $today ?: date('Y-m-d');
        $created = 0;

        $templates = finance_entry::query()
            ->where('is_template', 1)
            ->where_in('recurrence', ['monthly', 'yearly'])
            ->where_raw('next_run_at IS NOT NULL')
            ->where_date('next_run_at', '<=', $today)
            ->order_by('next_run_at', 'ASC')
            ->limit(200)
            ->get();

        foreach ($templates as $template) {
            $created += self::materialize($template, $today);
        }

        return $created;
    }

    /**
     * Materializa um template até a data alvo (pode gerar múltiplos se atrasado).
     */
    public static function materialize(finance_entry $template, ?string $today = null): int
    {
        $today   = $today ?: date('Y-m-d');
        $created = 0;
        $guard   = 0;

        while ($template->next_run_at && $guard < 36) {
            $runAt = self::as_date($template->next_run_at);

            if (!$runAt || $runAt > $today) {
                break;
            }

            if (self::already_generated($template->id, $runAt)) {
                $template->update([
                    'next_run_at' => self::advance($runAt, (string) $template->recurrence),
                ]);
                $template->next_run_at = self::advance($runAt, (string) $template->recurrence);
                $guard++;
                continue;
            }

            $status = $template->type === 'income' ? 'paid' : 'pending';
            $paidAt = null;

            if ($status === 'paid') {
                $paidAt = $runAt . ' 12:00:00';
            }

            finance_entry::create([
                'type'           => $template->type,
                'title'          => $template->title,
                'description'    => $template->description,
                'category'       => $template->category,
                'amount'         => $template->amount,
                'status'         => $status,
                'due_date'       => $runAt,
                'paid_at'        => $paidAt,
                'payment_method' => $template->payment_method,
                'receipt'        => null,
                'reference'      => $template->reference,
                'recurrence'     => 'none',
                'recurrence_of'  => $template->id,
                'next_run_at'    => null,
                'is_template'    => false,
            ]);

            $next = self::advance($runAt, (string) $template->recurrence);
            $template->update(['next_run_at' => $next]);
            $template->next_run_at = $next;
            $created++;
            $guard++;
        }

        return $created;
    }

    /**
     * Calcula a próxima data de execução a partir de uma data base.
     */
    public static function advance(string $from, string $recurrence): string
    {
        $dt = new DateTimeImmutable($from);

        return match ($recurrence) {
            'yearly'  => $dt->add(new DateInterval('P1Y'))->format('Y-m-d'),
            default   => $dt->add(new DateInterval('P1M'))->format('Y-m-d'),
        };
    }

    /**
     * Define next_run_at inicial ao salvar um template.
     */
    public static function initial_next_run(?string $dueDate, string $recurrence): ?string
    {
        if (!in_array($recurrence, ['monthly', 'yearly'], true)) {
            return null;
        }

        $base = $dueDate ?: date('Y-m-d');

        return self::as_date($base);
    }

    private static function already_generated(string $templateId, string $runAt): bool
    {
        return finance_entry::query()
            ->where('recurrence_of', $templateId)
            ->where('is_template', 0)
            ->where_date('due_date', '=', $runAt)
            ->exists();
    }

    private static function as_date(mixed $value): ?string
    {
        if (!$value) {
            return null;
        }

        if (is_object($value) && method_exists($value, 'format')) {
            return $value->format('Y-m-d');
        }

        $raw = substr((string) $value, 0, 10);
        $dt  = DateTimeImmutable::createFromFormat('Y-m-d', $raw);

        return $dt ? $dt->format('Y-m-d') : null;
    }
}
