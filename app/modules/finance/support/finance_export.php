<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\finance\support;

/**
 * Exportação CSV e dados para PDF (HTML/print).
 */
class finance_export
{
    /**
     * Emite CSV no stdout e encerra.
     *
     * @return never
     */
    public static function csv(string $from, string $to): never
    {
        $rows     = finance_ledger::movements($from, $to);
        $summary  = finance_summary::totals($from, $to)['summary'];
        $filename = sprintf('relatorio-financeiro_%s_%s.csv', $from, $to);

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF");

        fputcsv($out, [
            'Data',
            'Tipo',
            'Origem',
            'Titulo / Conta',
            'Categoria',
            'Status',
            'Forma de pagamento',
            'Valor (R$)',
            'Referencia',
            'Descricao',
        ], ';');

        foreach ($rows as $row) {
            $tipo   = ($row['direction'] ?? '') === 'income' ? 'Entrada' : 'Saida';
            $origem = ($row['source'] ?? '') === 'donation' ? 'Mercado Pago' : 'Manual';
            $date   = !empty($row['occurred_at'])
                ? date('d/m/Y H:i', strtotime((string) $row['occurred_at']))
                : '';

            fputcsv($out, [
                $date,
                $tipo,
                $origem,
                (string) ($row['title'] ?? ''),
                (string) ($row['category'] ?? ''),
                (string) ($row['status'] ?? ''),
                (string) ($row['method'] ?? ''),
                number_format((float) ($row['amount'] ?? 0), 2, ',', '.'),
                (string) ($row['reference'] ?? ''),
                (string) ($row['description'] ?? ''),
            ], ';');
        }

        fputcsv($out, [], ';');
        fputcsv($out, ['Resumo do periodo', "{$from} ate {$to}"], ';');
        fputcsv($out, ['Total entradas (aprovadas/pagas)', number_format((float) $summary['revenue'], 2, ',', '.')], ';');
        fputcsv($out, ['  Doacoes MP', number_format((float) $summary['donations'], 2, ',', '.')], ';');
        fputcsv($out, ['  Entradas manuais', number_format((float) $summary['manual_income'], 2, ',', '.')], ';');
        fputcsv($out, ['Total saidas pagas', number_format((float) $summary['expenses'], 2, ',', '.')], ';');
        fputcsv($out, ['Lucro / Saldo', number_format((float) $summary['profit'], 2, ',', '.')], ';');
        fputcsv($out, ['Linhas exportadas', (string) count($rows)], ';');

        fclose($out);
        exit;
    }

    /**
     * Payload para a view de impressão/PDF.
     *
     * @return array{from: string, to: string, summary: array, by_category: array, by_origin: array, rows: list<array>}
     */
    public static function report_payload(string $from, string $to): array
    {
        return [
            'from'         => $from,
            'to'           => $to,
            'summary'      => finance_summary::totals($from, $to)['summary'],
            'by_category'  => finance_summary::expenses_by_category($from, $to),
            'by_origin'    => finance_summary::revenue_by_origin($from, $to),
            'rows'         => finance_ledger::movements($from, $to),
        ];
    }
}
