<?php

/**
 * Smoke do visualizador de equipamentos.
 * Uso: php app/shared/services/character/smoke_equipment.php [CharName]
 */

$base = dirname(__DIR__, 4);
chdir($base);
require $base . '/vendor/autoload.php';
MUCRM\engine\foundation\autoload_runtime::boot($base);

use MUCRM\modules\account\models\character;
use MUCRM\shared\services\character\character_equipment_service;

$ok = true;
$report = [];

function check(string $label, bool $pass, string $detail = ''): void
{
    global $ok, $report;
    if (!$pass) {
        $ok = false;
    }
    $report[] = [$pass, $label, $detail];
}

echo "=== Character Equipment Viewer — smoke ===\n";

check('service class', class_exists(character_equipment_service::class));
check('layout has 12 slots', count(character_equipment_service::layout()) === 12);

$charName = $argv[1] ?? null;
if (!$charName) {
    try {
        $sample = character::select('Name')->order_by('Name', 'ASC')->first();
        $charName = $sample->Name ?? null;
    } catch (Throwable $e) {
        check('sample character', false, $e->getMessage());
        $charName = null;
    }
}

if ($charName) {
    check('using character', true, (string) $charName);
    try {
        $equip = character_equipment_service::for_character((string) $charName);
        check('for_character returns slots', isset($equip['slots']) && count($equip['slots']) === 12);
        check('layout present', !empty($equip['layout']));
        $filled = 0;
        foreach ($equip['slots'] as $slot => $item) {
            if ($item === null) {
                continue;
            }
            $filled++;
            check(
                "slot {$slot} has image_url",
                !empty($item['image_url']),
                ($item['display_name'] ?? '?') . ' lvl+' . ($item['level'] ?? 0)
            );
        }
        check('filled slots counted', true, 'filled=' . $filled . ' has_any=' . ($equip['has_any'] ? '1' : '0'));
    } catch (Throwable $e) {
        check('for_character', false, $e->getMessage());
    }
} else {
    check('character available', false, 'nenhum personagem no banco');
}

echo "\n";
foreach ($report as [$pass, $label, $detail]) {
    echo ($pass ? '[OK]  ' : '[FAIL] ') . $label;
    if ($detail !== '') {
        echo ' — ' . $detail;
    }
    echo "\n";
}
echo "\n" . ($ok ? "PASS\n" : "FAIL\n");
exit($ok ? 0 : 1);
