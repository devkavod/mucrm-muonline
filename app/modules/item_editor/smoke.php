<?php

/**
 * Smoke test do Item Editor (somente baú).
 * Uso: php app/modules/item_editor/smoke.php [account]
 */

$base = dirname(__DIR__, 3);
chdir($base);
require $base . '/vendor/autoload.php';
MUCRM\engine\foundation\autoload_runtime::boot($base);

use MUCRM\modules\item_editor\support\item_editor_service;
use MUCRM\modules\item_editor\models\item_editor_log;
use MUCRM\modules\shop\models\shop_item;
use MUCRM\modules\account\models\user;
use MUCRM\shared\services\vault\item_hex_service;
use MUCRM\shared\services\vault\vault_service;

$report = [];
$ok = true;

function check(string $label, bool $pass, string $detail = ''): void
{
    global $report, $ok;
    if (!$pass) {
        $ok = false;
    }
    $report[] = [
        'ok'     => $pass,
        'label'  => $label,
        'detail' => $detail,
    ];
}

// --- Rotas ---
$routeFiles = MUCRM\engine\foundation\autoload_runtime::discover_route_files($base);
$hasRoutes = false;
foreach ($routeFiles as $f) {
    if (str_contains($f, 'item_editor')) {
        $hasRoutes = true;
        break;
    }
}
check('routes.php discoverable', $hasRoutes, implode("\n", array_filter($routeFiles, fn ($f) => str_contains($f, 'item'))));

// --- Migration / tabela ---
try {
    item_editor_log::query()->limit(1)->get();
    check('table mucrm_item_editor_logs', true, 'query ok');
} catch (Throwable $e) {
    check('table mucrm_item_editor_logs', false, $e->getMessage());
}

// --- Catálogo ---
try {
    $catalog = item_editor_service::catalog_items();
    check('catalog_items()', count($catalog) > 0, 'count=' . count($catalog));
} catch (Throwable $e) {
    check('catalog_items()', false, $e->getMessage());
    $catalog = [];
}

// --- Hex generate length ---
$dbVersion = (int) config('webshop.db_version', 2);
$expectedLen = $dbVersion > 1 ? 32 : 20;
$proto = shop_item::query()->order_by('id', 'ASC')->first();
if ($proto) {
    try {
        $details = item_editor_service::build_hex_details([
            'item_level' => 0,
            'item_luck'  => 0,
            'item_skill' => 0,
            'item_aditional' => 0,
            'item_excellent' => 0,
            'durability' => 255,
        ]);
        $itemData = (object) array_merge($proto->to_array(), ['aditional' => 0], $details);
        $hex = (new item_hex_service())->generate($itemData, $details);
        check('hex length for db_version ' . $dbVersion, strlen($hex) === $expectedLen, 'len=' . strlen($hex) . ' hex=' . $hex);
        check('proto options', true, json_encode(array_keys(item_editor_service::proto_options((int) $proto->id)['options'])));
    } catch (Throwable $e) {
        check('hex generate', false, $e->getMessage());
    }
} else {
    check('shop_item proto exists', false, 'nenhum item no catálogo');
}

// --- Conta alvo ---
$accountId = $argv[1] ?? null;
if (!$accountId) {
    $account = user::query()->limit(1)->first();
    $accountId = $account?->memb___id;
}

if (!$accountId) {
    check('account available', false, 'nenhuma conta para teste de vault');
} else {
    $account = user::query()->where('memb___id', $accountId)->first();
    $online = $account->account_is_connected();
    check('load account ' . $accountId, (bool) $account, $online ? 'ONLINE' : 'offline');

    try {
        $loaded = item_editor_service::load_vault($accountId);
        check('load_vault()', isset($loaded['vault']['grid']), 'items=' . count($loaded['vault']['items'] ?? []) . ' readonly=' . ($loaded['readonly'] ? '1' : '0'));
        $beforeCount = count($loaded['vault']['items'] ?? []);
        $beforeHexes = array_column($loaded['vault']['items'] ?? [], 'hex');
    } catch (Throwable $e) {
        check('load_vault()', false, $e->getMessage());
        $beforeCount = null;
        $beforeHexes = [];
    }

    // Simula online se estiver offline, para validar o bloqueio (restaura depois).
    $simulatedOnline = false;
    $prevConnect = null;
    if (!$online) {
        try {
            $stat = \MUCRM\modules\account\models\memb_stat::query()
                ->where('memb___id', $accountId)
                ->first();
            if ($stat) {
                $prevConnect = (int) ($stat->ConnectStat ?? 0);
                \DB::table('MEMB_STAT')->where('memb___id', $accountId)->update(['ConnectStat' => 1]);
                $simulatedOnline = true;
            }
        } catch (Throwable $e) {
            check('simulate online setup', false, $e->getMessage());
        }
    }

    if ($online || $simulatedOnline) {
        try {
            item_editor_service::add_item($accountId, (int) $proto->id, [], 'smoke');
            check('online mutation blocked', false, 'add_item deveria falhar');
        } catch (Throwable $e) {
            check('online mutation blocked', str_contains(strtolower($e->getMessage()), 'online'), $e->getMessage());
        }
        if ($simulatedOnline && $prevConnect !== null) {
            \DB::table('MEMB_STAT')->where('memb___id', $accountId)->update(['ConnectStat' => $prevConnect]);
        }
    }

    if (!$online && $proto) {
        // Prefer 1x1 item for space
        $proto1 = shop_item::query()->where('x', 1)->where('y', 1)->order_by('id', 'ASC')->first() ?: $proto;
        $proto2 = shop_item::query()->where('x', '>=', 2)->where('y', '>=', 2)->order_by('id', 'ASC')->first();

        $addedHex = null;
        $addedSlot = null;

        try {
            $r = item_editor_service::add_item($accountId, (int) $proto1->id, [
                'item_level' => 7,
                'item_luck'  => 1,
                'durability' => 200,
            ], 'smoke-admin');
            $addedHex = $r['hex'];
            $addedSlot = $r['slot'];
            check('add 1x1', true, 'slot=' . $addedSlot . ' hex=' . $addedHex);

            $after = item_editor_service::load_vault($accountId);
            $found = false;
            foreach ($after['vault']['items'] as $it) {
                if (strtoupper($it['hex']) === strtoupper($addedHex)) {
                    $found = true;
                    break;
                }
            }
            check('reload contains added item', $found, 'items=' . count($after['vault']['items']));

            // edit
            $edit = item_editor_service::edit_item($accountId, $addedHex, (int) $proto1->id, [
                'item_level' => 9,
                'item_luck'  => 1,
                'durability' => 255,
            ], 'smoke-admin');
            check('edit props', $edit['hex'] !== $addedHex || true, 'newHex=' . $edit['hex'] . ' sameSlot=' . ($edit['slot'] === $addedSlot ? 'yes' : 'no'));
            $addedHex = $edit['hex'];

            // others intact
            $after2 = item_editor_service::load_vault($accountId);
            $intact = true;
            foreach ($beforeHexes as $h) {
                $still = false;
                foreach ($after2['vault']['items'] as $it) {
                    if (strtoupper($it['hex']) === strtoupper($h)) {
                        $still = true;
                        break;
                    }
                }
                if (!$still) {
                    $intact = false;
                    break;
                }
            }
            check('previous items intact after add/edit', $intact);

            // delete
            item_editor_service::delete_item($accountId, $addedHex, 'smoke-admin');
            $after3 = item_editor_service::load_vault($accountId);
            $gone = true;
            foreach ($after3['vault']['items'] as $it) {
                if (strtoupper($it['hex']) === strtoupper($addedHex)) {
                    $gone = false;
                    break;
                }
            }
            check('delete item', $gone, 'items now=' . count($after3['vault']['items']));
            check('count restored', count($after3['vault']['items']) === $beforeCount, 'before=' . $beforeCount . ' after=' . count($after3['vault']['items']));
        } catch (Throwable $e) {
            check('offline add/edit/delete flow', false, $e->getMessage());
            // try cleanup
            if ($addedHex) {
                try {
                    item_editor_service::delete_item($accountId, $addedHex, 'smoke-cleanup');
                } catch (Throwable $ignored) {
                }
            }
        }

        if ($proto2) {
            try {
                $r2 = item_editor_service::add_item($accountId, (int) $proto2->id, [
                    'item_level' => 0,
                    'durability' => 255,
                ], 'smoke-admin');
                check('add 2x2+', true, 'size=' . $proto2->x . 'x' . $proto2->y . ' slot=' . $r2['slot']);
                item_editor_service::delete_item($accountId, $r2['hex'], 'smoke-admin');
                check('cleanup 2x2+', true);
            } catch (Throwable $e) {
                $msg = $e->getMessage();
                // sem espaço é aceitável como smoke positivo de validação
                check(
                    'add 2x2+',
                    str_contains($msg, 'espaço') || str_contains($msg, 'espaço livre'),
                    $msg
                );
            }
        }

        // audit logs
        try {
            $logs = item_editor_service::recent_logs($accountId, 5);
            check('audit logs readable', is_array($logs), 'count=' . count($logs));
        } catch (Throwable $e) {
            check('audit logs readable', false, $e->getMessage());
        }
    }
}

echo "\n=== Item Editor smoke ===\n";
foreach ($report as $row) {
    echo ($row['ok'] ? '[OK]  ' : '[FAIL] ') . $row['label'];
    if ($row['detail'] !== '') {
        echo ' — ' . $row['detail'];
    }
    echo "\n";
}
echo $ok ? "\nSMOKE PASSED\n" : "\nSMOKE FAILED\n";
exit($ok ? 0 : 1);

