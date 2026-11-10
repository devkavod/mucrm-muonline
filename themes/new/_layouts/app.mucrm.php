<?php
$isHome = to('home')->is_route();
/* URL de asset do tema com ?v=data de modificação: o navegador baixa de novo sempre que o arquivo muda. */
$weosAsset = static fn(string $path): string => theme_src($path) . '?v=' . (@filemtime(base_path('themes/' . config('system.theme') . '/assets/' . $path)) ?: '1');
?>
<!DOCTYPE html>
<html lang="pt-BR" class="scroll-smooth bg-surface [color-scheme:dark]">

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
    <meta property="og:site_name" content="<?= e(config('app.server.name', 'MUCRM Game Framework')) ?>" />
    <meta property="og:locale" content="pt_BR" />

    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:url" content="<?= e(config('app.base_url')) ?>" />
    <meta name="twitter:title" content="<?= e(title()) ?>" />
    <meta name="twitter:description" content="<?= e(description()) ?>" />
    <meta name="twitter:image" content="<?= e(image()) ?>" />

    <link rel="icon" href="<?= e(src('images/favicon.ico')) ?>" type="image/x-icon" />
    <link rel="shortcut icon" href="<?= e(src('images/favicon.ico')) ?>" type="image/x-icon" />
    <meta name="theme-color" content="#0C0C0D" />

    <link rel="preconnect" href="https://fonts.bunny.net" />
    <link href="https://fonts.bunny.net/css?family=work-sans:300,400,500,600,700|platypi:400,600,700,800|jetbrains-mono:400,500" rel="stylesheet" />

    <link rel="stylesheet" href="<?= e(src('css/mucrm.css')) ?>" />
    <script src="<?= e(src('js/dist/tailwind.js')) ?>?v=4"></script>
    <script>
        /* Design tokens do tema: todas as views (tema + módulos) herdam daqui. */
        (function () {
            var zinc = {
                50: '#EFEFF0', 100: '#EFEFF0', 200: '#D4D4D8', 300: '#BABABF', 400: '#9D9DA4',
                500: '#76767E', 600: '#5A5A61', 700: '#434347', 800: '#2C2C30', 850: '#222225',
                900: '#18181A', 950: '#111113'
            };
            /* Azul da logo do servidor (antes era verde-água). */
            var brand = {
                50: '#E8F4FF', 100: '#CBE6FF', 200: '#9DD0FF', 300: '#63B4FF', 400: '#2F98FF',
                500: '#1479E6', 600: '#0E5FBF', 700: '#0B4793', 800: '#08336A', 900: '#041D3F'
            };
            var bronze = {
                50: '#EFEDE7', 100: '#E2DCCB', 200: '#CEC2A1', 300: '#CBB990', 400: '#B79A66',
                500: '#826635', 600: '#4D381A', 700: '#31200C', 800: '#251404', 900: '#180C01'
            };
            /* As views dos módulos usam blue-* como destaque: 50-700 viram brand e os tons escuros viram bronze. emerald-* também vira brand. */
            var accent = {
                50: brand[50], 100: brand[100], 200: brand[200], 300: brand[300], 400: brand[400],
                500: brand[500], 600: brand[600], 700: brand[700], 800: bronze[700], 900: bronze[600],
                950: bronze[800]
            };

            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            surface: '#0C0C0D',
                            brand: brand,
                            bronze: bronze,
                            zinc: zinc, neutral: zinc, gray: zinc, slate: zinc, stone: zinc,
                            blue: accent, sky: accent, cyan: accent, emerald: brand
                        },
                        fontFamily: {
                            sans: ['"Work Sans"', 'Arial', 'sans-serif'],
                            serif: ['Platypi', '"Times New Roman"', 'serif'],
                            mono: ['"JetBrains Mono"', 'Courier', 'monospace']
                        },
                        borderRadius: {
                            sm: '1px', DEFAULT: '2px', md: '2px', lg: '4px', xl: '4px', '2xl': '4px', '3xl': '4px'
                        },
                        backgroundImage: {
                            hero: <?= json_encode("url('" . theme_src('images/hero.jpg') . "')", JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?>,
                            'hero-fade': 'linear-gradient(to bottom, rgba(12,12,13,.35) 0%, rgba(12,12,13,.2) 40%, rgba(12,12,13,.85) 82%, #0C0C0D 100%)',
                            card: 'linear-gradient(180deg, #4343473F 0%, #2C2C303F 100%)',
                            'bronze-glow': 'radial-gradient(ellipse at 78% 50%, rgba(183,154,102,.26), transparent 62%)',
                            'footer-glow': 'radial-gradient(ellipse 60% 70% at 50% 100%, rgba(47,152,255,.12), transparent 70%)'
                        },
                        boxShadow: {
                            nav: '0 0 12px 4px rgba(0,0,0,.1), 0 12px 32px rgba(0,0,0,.45)'
                        },
                        dropShadow: {
                            logo: '0 12px 30px rgba(0,0,0,.85)',
                            text: '0 1px 2px rgba(0,0,0,.8)'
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

    <?= stack_styles() ?>

    <title><?= e(title()) ?></title>
</head>

<body class="relative min-h-screen overflow-x-hidden bg-surface font-sans text-sm text-zinc-300 antialiased">
    <div class="pointer-events-none absolute inset-x-0 top-0 z-0 h-[720px] overflow-hidden">
        <div class="absolute inset-0 bg-hero bg-cover bg-[position:62%_top] bg-no-repeat"></div>
        <div class="absolute inset-0 bg-hero-fade"></div>
    </div>

    <header class="relative z-30">
        <?= view('_components.web.navigation') ?>

        <?php /* Hero limpo: só a arte de destaque (bg-hero) aparecendo atrás. */ ?>
        <div class="h-[260px] sm:h-[340px] lg:h-[420px]" aria-hidden="true"></div>
    </header>

    <main class="relative z-10 pb-12">
        <div class="mx-auto max-w-7xl px-4 lg:px-0">
            <div class="grid grid-cols-1 items-start gap-2 lg:grid-cols-[minmax(0,1fr)_320px]">
                <div class="flex min-w-0 flex-col gap-2"><?= $content ?? '' ?></div>
                <aside class="flex flex-col gap-2">
                    <?= view('_components.web.sidebar-left') ?>
                </aside>
            </div>
        </div>
    </main>

    <?= view('_components.web.footer') ?>

    <?= view('_components.web.toast') ?>

    <?php if ($isHome): ?>
        <?= module('slider.modal') ?>
    <?php endif; ?>

    <script src="<?= e($weosAsset('js/theme.js')) ?>"></script>

    <?php if ($isHome): ?>
        <script src="<?= e($weosAsset('js/swiper-bundle.min.js')) ?>"></script>
        <script src="<?= e($weosAsset('js/sliders.js')) ?>"></script>
    <?php endif; ?>

    <?= stack_scripts() ?>
</body>

</html>
