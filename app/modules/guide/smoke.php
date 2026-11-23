<?php

/**
 * Smoke test completo do Guia do Jogo (portal dark + imagens).
 * Uso: php app/modules/guide/smoke.php
 */

$base = dirname(__DIR__, 3);
chdir($base);
require $base . '/vendor/autoload.php';
MUCRM\engine\foundation\autoload_runtime::boot($base);

use MUCRM\modules\guide\models\{guide_category, guide_page};
use MUCRM\modules\guide\support\{guide_html, guide_service};

$report = [];
$ok = true;
$IMGUR = 'https://i.imgur.com/Xw4XAh1.png';

function check(string $label, bool $pass, string $detail = ''): void
{
    global $report, $ok;
    if (!$pass) {
        $ok = false;
    }
    $report[] = ['ok' => $pass, 'label' => $label, 'detail' => $detail];
}

echo "=== Guia do Jogo — smoke ===\n";

// Routes
$routeFiles = MUCRM\engine\foundation\autoload_runtime::discover_route_files($base);
$hasGuide = false;
foreach ($routeFiles as $f) {
    if (str_contains(str_replace('\\', '/', $f), '/guide/')) {
        $hasGuide = true;
        break;
    }
}
check('routes.php discoverable', $hasGuide);

check('route plugins.guide', (string) to('plugins.guide') !== '');
check('route admin.guide', (string) to('admin.guide') !== '');
check('route admin.guide.upload', (string) to('admin.guide.upload') !== '');

// Tables
try {
    guide_category::query()->limit(1)->get();
    check('table mucrm_guide_categories', true);
} catch (Throwable $e) {
    check('table mucrm_guide_categories', false, $e->getMessage());
}

try {
    guide_page::query()->limit(1)->get();
    check('table mucrm_guide_pages', true);
} catch (Throwable $e) {
    check('table mucrm_guide_pages', false, $e->getMessage());
}

// Upload dir
$uploadDir = $base . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'platform' . DIRECTORY_SEPARATOR . 'guide';
if (!is_dir($uploadDir)) {
    @mkdir($uploadDir, 0755, true);
}
check('public/platform/guide writable', is_dir($uploadDir) && is_writable($uploadDir), $uploadDir);

// Sanitize keeps Imgur HTTPS
$raw = '<div><!--block--><h2>Introdução</h2><p>Texto com <script>alert(1)</script></p>'
    . '<img src="' . $IMGUR . '" alt="mapa">'
    . '<img src="javascript:alert(1)">'
    . '<img src="data:text/html;base64,xxx">'
    . '<a href="javascript:alert(1)">x</a>'
    . '<a href="https://example.com" target="_blank">ok</a>'
    . '<figure data-trix-attachment="{&quot;contentType&quot;:&quot;image&quot;,&quot;url&quot;:&quot;' . $IMGUR . '&quot;,&quot;href&quot;:&quot;' . $IMGUR . '&quot;}"></figure>'
    . '</div>';

$clean = guide_html::sanitize($raw);
check('sanitize removes script', stripos($clean, '<script') === false);
check('sanitize keeps imgur https', str_contains($clean, $IMGUR));
check('sanitize blocks javascript img', !preg_match('/src=["\']javascript:/i', $clean));
check('sanitize blocks data: img', !preg_match('/src=["\']data:/i', $clean));
check('sanitize keeps/creates figure img', stripos($clean, '<img') !== false);

$tocPack = guide_html::with_toc($clean);
check('TOC from h2', count($tocPack['toc']) >= 1, json_encode($tocPack['toc'], JSON_UNESCAPED_UNICODE));

// CRUD + publish with image
$slugCat = 'smoke-guia-' . substr(bin2hex(random_bytes(4)), 0, 8);
$slugPage = 'pagina-imagem-' . substr(bin2hex(random_bytes(3)), 0, 6);

try {
    $cat = guide_category::create([
        'name'        => 'Smoke Guia',
        'slug'        => guide_service::unique_category_slug($slugCat),
        'description' => 'Categoria de teste dark + imagem',
        'icon'        => 'book-open',
        'sort_order'  => 0,
    ]);
    check('create category', (bool) $cat->id, (string) $cat->id);

    $content = guide_html::sanitize(
        '<h2>Como usar</h2><p>Screenshot do mapa do servidor:</p>'
        . '<img src="' . $IMGUR . '" alt="Mapa MU" width="800">'
        . '<h3>Detalhes</h3><p>Imagem hospedada no Imgur.</p>'
    );

    $page = guide_page::create([
        'category_id'  => $cat->id,
        'title'        => 'Mapa com imagem Imgur',
        'slug'         => guide_service::unique_page_slug($cat->id, $slugPage),
        'description'  => 'Página de teste com imagem externa',
        'content'      => $content,
        'status'       => guide_page::STATUS_PUBLISHED,
        'sort_order'   => 0,
        'published_at' => date('Y-m-d H:i:s'),
    ]);
    check('create published page', (bool) $page->id, (string) $page->id);
    check('page content has imgur', str_contains((string) $page->content, $IMGUR));

    guide_service::touch_cache();

    $path = guide_service::page_path($page);
    check('page_path', $path !== '', $path);

    $resolved = guide_service::resolve_path($path);
    check('resolve_path page', is_array($resolved) && ($resolved['type'] ?? '') === 'page', json_encode($resolved['type'] ?? null));

    $nav = guide_service::nav_tree();
    check('nav_tree non-empty', count($nav) > 0, 'nodes=' . count($nav));

    $search = guide_service::search('Imgur');
    check('search finds page', count($search) > 0, 'hits=' . count($search));

    $publicUrl = guide_service::page_url($page);
    check('public url', str_contains($publicUrl, '/guia/'), $publicUrl);

    // HTTP: CLI base_url pode omitir /mucrm-core-v5 — força prefixo local XAMPP
    $httpBase = 'http://127.0.0.1/mucrm-core-v5';
    $homeUrl  = $httpBase . '/guia';
    $pageUrl  = $httpBase . '/guia/' . ltrim($path, '/');

    foreach ([['home', $homeUrl], ['page', $pageUrl]] as [$label, $url]) {
        $ctx = stream_context_create(['http' => ['timeout' => 5, 'ignore_errors' => true]]);
        $body = @file_get_contents($url, false, $ctx);
        if ($body === false) {
            check("HTTP {$label}", false, 'unreachable: ' . $url);
            continue;
        }
        $headers = $http_response_header ?? [];
        $statusLine = $headers[0] ?? '';
        $codeOk = str_contains($statusLine, '200');
        check("HTTP {$label} 200", $codeOk, $statusLine . ' ' . $url);
        if ($label === 'page') {
            check('HTTP page contains imgur img', str_contains($body, $IMGUR), 'bytes=' . strlen($body));
            check('HTTP page dark theme', str_contains($body, '#000000') || str_contains($body, '--guide-bg: #000'));
            check('HTTP page guide-prose', str_contains($body, 'guide-prose'));
        }
        if ($label === 'home') {
            check('HTTP home Guia do Jogo', str_contains($body, 'Guia do Jogo'));
        }
    }

    // Upload handler class exists
    check(
        'upload_handler class',
        class_exists(\MUCRM\modules\guide\handlers\admin\upload_handler::class)
    );

    // safe_image_src unit
    check('safe_image_src https imgur', guide_html::safe_image_src($IMGUR));
    check('safe_image_src local path', guide_html::safe_image_src('/public/platform/guide/x.webp'));
    check('safe_image_src rejects js', !guide_html::safe_image_src('javascript:alert(1)'));

} catch (Throwable $e) {
    check('CRUD flow', false, $e->getMessage() . "\n" . $e->getTraceAsString());
}

echo "\n";
foreach ($report as $row) {
    echo ($row['ok'] ? '[OK]  ' : '[FAIL] ') . $row['label'];
    if ($row['detail'] !== '') {
        echo ' — ' . str_replace("\n", ' ', $row['detail']);
    }
    echo "\n";
}

echo "\n" . ($ok ? "PASS\n" : "FAIL\n");
exit($ok ? 0 : 1);
