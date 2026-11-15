<?php
/*
 * Layout do tema Muvoke — Shell + Public + Account do tema Vue original.
 * Barra superior, header fixo, toasts, modal de login, conteúdo (max-w-[1400px]) e footer.
 * Nas páginas da conta (/user/*) o conteúdo ganha a barra lateral da conta.
 */
require_once dirname(__DIR__) . '/_helpers.php';

$vokeAsset = static fn(string $path): string => theme_src($path) . '?v=' . (@filemtime(base_path('themes/' . config('system.theme') . '/assets/' . $path)) ?: '1');

$vokeName    = (string) config('app.server.name', 'MUCRM Game Framework');
$vokeLogo    = src('images/logo.png');
$vokeAccount = muvoke_account();
$vokeMenu    = muvoke_menu();
$vokeFlash   = flash_message();
$vokeFlash   = $vokeFlash && !empty($vokeFlash['message']) ? ['type' => (string) ($vokeFlash['type'] ?? 'success'), 'message' => (string) $vokeFlash['message']] : null;

try {
    $vokeInAccount = $vokeAccount !== null && to('user.panel')->is_route('*');
    $vokeFull      = to('home')->is_route(); // Home.vue usava só o Shell: seções ocupam a largura toda
} catch (\Throwable) {
    $vokeInAccount = false;
    $vokeFull      = false;
}
?>
<!DOCTYPE html>
<html lang="pt-BR" class="scroll-smooth">

<head>
    <meta charset="UTF-8" />
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0" />
    <meta name="robots" content="index, follow" />
    <meta name="description" content="<?= e(description()) ?>" />
    <link rel="canonical" href="<?= e(config('app.base_url')) ?>" />

    <meta property="og:type" content="website" />
    <meta property="og:url" content="<?= e(config('app.base_url')) ?>" />
    <meta property="og:title" content="<?= e(title()) ?>" />
    <meta property="og:description" content="<?= e(description()) ?>" />
    <meta property="og:image" content="<?= e(image()) ?>" />
    <meta property="og:site_name" content="<?= e($vokeName) ?>" />
    <meta property="og:locale" content="pt_BR" />

    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:url" content="<?= e(config('app.base_url')) ?>" />
    <meta name="twitter:title" content="<?= e(title()) ?>" />
    <meta name="twitter:description" content="<?= e(description()) ?>" />
    <meta name="twitter:image" content="<?= e(image()) ?>" />

    <link rel="icon" href="<?= e(src('images/favicon.ico')) ?>" type="image/x-icon" />
    <link rel="shortcut icon" href="<?= e(src('images/favicon.ico')) ?>" type="image/x-icon" />
    <meta name="theme-color" content="#0b0a09" />

    <link rel="stylesheet" href="<?= e(src('css/mucrm.css')) ?>" />
    <link rel="stylesheet" href="<?= e($vokeAsset('css/style.css')) ?>" />
    <script src="<?= e(src('js/dist/tailwind.js')) ?>?v=4"></script>
    <script>
        (function () {
            // Mesma paleta do style.css (variáveis --color-*): zinc quente, blue = chama laranja, blood = vermelho.
            var zinc = {
                50: '#faf7f2', 100: '#f2ede6', 200: '#e2dcd3', 300: '#c9c1b6', 400: '#a3998c',
                500: '#7d7468', 600: '#5b544b', 700: '#3e3832', 800: '#2a2520', 900: '#1b1814', 950: '#13110e'
            };
            var blue = {
                50: '#fff7e6', 100: '#ffeac2', 200: '#ffd68a', 300: '#ffc04d', 400: '#ffa62b',
                500: '#ff8a1c', 600: '#e8650f', 700: '#b8480d', 800: '#7a2f0e', 900: '#4a1c09', 950: '#2a0f05'
            };
            var blood = {
                50: '#fff1ee', 100: '#ffe0da', 200: '#ffc2b7', 300: '#ff9b8a', 400: '#ff6047',
                500: '#ef3b24', 600: '#d02a17', 700: '#a32114', 800: '#701a10', 900: '#46110b', 950: '#280906'
            };

            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            zinc: zinc,
                            blue: blue,
                            blood: blood,
                            page: '#0b0a09',
                            panel: '#12100d'
                        },
                        fontFamily: {
                            sans: ['Geist', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                            display: ['Montserrat', 'Geist', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                            serif: ['Montserrat', 'Geist', 'ui-sans-serif', 'system-ui', 'sans-serif']
                        }
                    }
                }
            };
        })();

        window.addEventListener('unhandledrejection', function (event) {
            var msg = event && event.reason ? String(event.reason.message || event.reason) : '';
            if (msg.indexOf("reading 'before'") !== -1) {
                event.preventDefault();
            }
        });
    </script>

    <script src="<?= e(src('js/dist/mucrm-core.min.js')) ?>" defer></script>
    <script src="<?= e(src('js/mucrm.js')) ?>"></script>
    <script src="<?= e(src('js/events.js')) ?>"></script>
    <script src="<?= e($vokeAsset('js/muvoke.js')) ?>"></script>

    <?= stack_styles() ?>

    <title><?= e(title()) ?></title>

    <link rel="preconnect" href="https://fonts.bunny.net" />
    <link href="https://fonts.bunny.net/css?family=Geist:100,200,300,400,500,600,700,800,900" rel="stylesheet" />
</head>

<body class="flex min-h-screen flex-col bg-page font-sans text-zinc-300 antialiased">
    <?= view('_components.web.toast', ['flash' => $vokeFlash]) ?>

    <?= view('_components.web.top-bar', ['logged' => $vokeAccount !== null]) ?>
    <?= view('_components.web.navigation', ['menu' => $vokeMenu, 'account' => $vokeAccount, 'logo' => $vokeLogo, 'name' => $vokeName]) ?>

    <?php if ($vokeAccount === null): ?>
        <?= view('_components.web.login-modal') ?>
    <?php endif; ?>

    <main class="flex-1">
        <?php if ($vokeFull): ?>
            <?= $content ?? '' ?>
        <?php else: ?>
        <div class="relative">
            <div class="pointer-events-none absolute inset-x-0 top-0 h-64 bg-[radial-gradient(ellipse_at_top,rgba(255,120,28,0.08),transparent_70%)]"></div>

            <?php if ($vokeInAccount): ?>
                <div class="relative mx-auto grid w-full max-w-[1400px] items-start gap-6 px-4 py-10 sm:px-6 lg:grid-cols-[290px_1fr] lg:py-12">
                    <?= view('_components.web.account-sidebar', ['account' => $vokeAccount]) ?>
                    <div class="min-w-0 space-y-6"><?= $content ?? '' ?></div>
                </div>
            <?php else: ?>
                <div class="relative mx-auto w-full max-w-[1400px] space-y-8 px-4 py-10 sm:px-6 lg:py-12">
                    <?= $content ?? '' ?>
                </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </main>

    <?= view('_components.web.footer', ['menu' => $vokeMenu, 'account' => $vokeAccount, 'logo' => $vokeLogo, 'name' => $vokeName]) ?>

    <?= stack_scripts() ?>
</body>

</html>
