<?php

namespace MUCRM\shared\services\vault\tooltip;

/**
 * Transforma as linhas do item_tooltip_builder em HTML (helper item_tooltip_line).
 */
class item_tooltip_html_renderer
{
    /** HTML do tooltip; $isExcellent destaca o nome como item excellent. */
    public static function render(array $tooltip, bool $isExcellent = false): string
    {
        $html = [];

        foreach ($tooltip as $key => $value) {
            foreach (self::lines($value) as $line) {
                if ($line === '') {
                    continue;
                }

                $html[] = \item_tooltip_line($line, (string) $key, $isExcellent);
            }
        }

        return implode('', $html);
    }

    private static function lines(mixed $value): array
    {
        if (!is_array($value)) {
            return [is_scalar($value) ? (string) $value : ''];
        }

        $lines = [];

        foreach ($value as $child) {
            $lines = array_merge($lines, self::lines($child));
        }

        return $lines;
    }
}
