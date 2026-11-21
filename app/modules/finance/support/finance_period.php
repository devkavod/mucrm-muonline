<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\finance\support;

use DateInterval;
use DatePeriod;
use DateTimeImmutable;

/**
 * Resolve filtros de período do painel financeiro.
 */
class finance_period
{
    /**
     * @return array{0: string, 1: string, 2: string, 3: string} [period, from Y-m-d, to Y-m-d, group day|month]
     */
    public static function resolve(?string $period = null, ?string $from = null, ?string $to = null): array
    {
        $period = $period ?: 'last_30';
        $today  = new DateTimeImmutable('today');

        switch ($period) {
            case 'today':
                $start = $today;
                $end   = $today;
                $group = 'day';
                break;

            case 'last_7':
                $start = $today->sub(new DateInterval('P6D'));
                $end   = $today;
                $group = 'day';
                break;

            case 'last_30':
                $start = $today->sub(new DateInterval('P29D'));
                $end   = $today;
                $group = 'day';
                break;

            case 'this_month':
                $start = $today->modify('first day of this month');
                $end   = $today;
                $group = 'day';
                break;

            case 'last_month':
                $start = $today->modify('first day of last month');
                $end   = $today->modify('last day of last month');
                $group = 'day';
                break;

            case 'between':
            case 'custom':
                $start = self::parse_date($from) ?: $today->sub(new DateInterval('P29D'));
                $end   = self::parse_date($to) ?: $today;
                if ($start > $end) {
                    [$start, $end] = [$end, $start];
                }
                $days  = (int) $start->diff($end)->days;
                $group = $days > 62 ? 'month' : 'day';
                $period = 'between';
                break;

            default:
                $start  = $today->sub(new DateInterval('P29D'));
                $end    = $today;
                $group  = 'day';
                $period = 'last_30';
                break;
        }

        return [$period, $start->format('Y-m-d'), $end->format('Y-m-d'), $group];
    }

    /**
     * Período anterior de mesma duração (para comparativo).
     *
     * @return array{0: string, 1: string}
     */
    public static function previous(string $from, string $to): array
    {
        $start = new DateTimeImmutable($from);
        $end   = new DateTimeImmutable($to);
        $days  = (int) $start->diff($end)->days + 1;

        $prevEnd   = $start->sub(new DateInterval('P1D'));
        $prevStart = $prevEnd->sub(new DateInterval('P' . ($days - 1) . 'D'));

        return [$prevStart->format('Y-m-d'), $prevEnd->format('Y-m-d')];
    }

    /**
     * Expressão SQL para agrupar por dia/mês (MySQL e SQL Server).
     */
    public static function period_expression(string $column, string $group): string
    {
        $driver = strtolower((string) config('system.database.default', 'mysql'));

        if ($group === 'month') {
            return in_array($driver, ['sqlsrv', 'mssql'], true)
                ? "CONVERT(varchar(7), {$column}, 126)"
                : "DATE_FORMAT({$column}, '%Y-%m')";
        }

        return in_array($driver, ['sqlsrv', 'mssql'], true)
            ? "CONVERT(varchar(10), {$column}, 23)"
            : "DATE({$column})";
    }

    /**
     * Preenche série contínua de datas/labels.
     *
     * @param list<array<string, mixed>> $rows
     * @param list<string> $metrics
     * @return list<array<string, mixed>>
     */
    public static function fill_series(array $rows, string $from, string $to, string $group, array $metrics = ['total']): array
    {
        $map = [];

        foreach ($rows as $row) {
            if (is_object($row)) {
                $key = (string) ($row->period_key ?? '');
                if ($key === '') {
                    continue;
                }
                $entry = ['period_key' => $key];
                foreach ($metrics as $metric) {
                    $entry[$metric] = $row->{$metric} ?? 0;
                }
                $map[$key] = $entry;
                continue;
            }

            $key = (string) ($row['period_key'] ?? '');
            if ($key === '') {
                continue;
            }
            $map[$key] = $row;
        }

        $start = new DateTimeImmutable($from);
        $end   = new DateTimeImmutable($to);
        $out   = [];

        if ($group === 'month') {
            $cursor = $start->modify('first day of this month');
            $last   = $end->modify('first day of this month');

            while ($cursor <= $last) {
                $key = $cursor->format('Y-m');
                $item = ['period_key' => $key, 'label' => $cursor->format('m/Y')];
                foreach ($metrics as $metric) {
                    $item[$metric] = isset($map[$key][$metric]) ? (float) $map[$key][$metric] : 0.0;
                }
                $out[] = $item;
                $cursor = $cursor->modify('+1 month');
            }

            return $out;
        }

        $period = new DatePeriod($start, new DateInterval('P1D'), $end->add(new DateInterval('P1D')));

        foreach ($period as $day) {
            $key = $day->format('Y-m-d');
            $item = ['period_key' => $key, 'label' => $day->format('d/m')];
            foreach ($metrics as $metric) {
                $item[$metric] = isset($map[$key][$metric]) ? (float) $map[$key][$metric] : 0.0;
            }
            $out[] = $item;
        }

        return $out;
    }

    private static function parse_date(?string $value): ?DateTimeImmutable
    {
        if (!$value) {
            return null;
        }

        $dt = DateTimeImmutable::createFromFormat('Y-m-d', substr($value, 0, 10));

        return $dt ?: null;
    }
}
