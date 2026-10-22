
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
    <meta property="og:site_name" content="<?= e(config('app.server.name', 'MUCRM Game Framework')) ?>" />
    <meta property="og:locale" content="pt_BR" />

    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:url" content="<?= e(config('app.base_url')) ?>" />
    <meta name="twitter:title" content="<?= e(title()) ?>" />
    <meta name="twitter:description" content="<?= e(description()) ?>" />
    <meta name="twitter:image" content="<?= e(image()) ?>" />

    <link rel="icon" href="<?= e(src('images/favicon.ico')) ?>" type="image/x-icon" />
    <link rel="shortcut icon" href="<?= e(src('images/favicon.ico')) ?>" type="image/x-icon" />
    <meta name="theme-color" content="#090A0C" />

    <link rel="preconnect" href="https://fonts.bunny.net" />
    <link href="https://fonts.bunny.net/css?family=geist:400,500,600,700,800" rel="stylesheet" />

    <link rel="stylesheet" href="<?= e(src('css/mucrm.css')) ?>" />
    <link rel="stylesheet" href="<?= e(theme_src('css/style.css')) ?>" />
    <script src="<?= e(src('js/dist/tailwind.js')) ?>?v=4"></script>

    <script>
        window.addEventListener('unhandledrejection', function(event) {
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

<body class="min-h-screen overflow-x-hidden bg-[#090A0C] font-sans text-[#EAE9E5] antialiased">

    <div class="pointer-events-none absolute inset-x-0 top-0 h-[480px] bg-cover bg-top bg-no-repeat"
        style="background-image: linear-gradient(to bottom, rgba(9,10,12,0.2), rgba(9,10,12,0.4) 52%, #090A0C 100%), url('<?= e(theme_src('images/banner.png')) ?>');">
    </div>

    <div class="relative z-10">

        <?= view('_components.web.navigation') ?>

        <header class="pointer-events-none relative mx-auto flex h-48 w-full max-w-7xl items-center justify-end px-4 pt-10 sm:h-56 sm:px-6 lg:h-[500px]">
            <img src="<?= e(theme_src('images/logo.png')) ?>"
                alt="<?= e(config('app.server.name', 'MUCRM Game Framework')) ?>"
                class="h-28 w-auto object-contain drop-shadow-2xl sm:h-36 lg:h-72" />
        </header>

        <main class="mx-auto w-full max-w-7xl px-4 pb-16 sm:px-6">
            <div class="grid grid-cols-1 items-start gap-4 lg:grid-cols-[280px_minmax(0,1fr)]">

                <aside class="web-sidebar order-2 min-w-0 space-y-4 lg:order-1">
                    <?= view('_components.web.sidebar-right') ?>
                </aside>

                <div class="order-1 min-w-0 lg:order-2">
                    <?= $content ?? '' ?>
                </div>

            </div>
        </main>

        <footer class="border-t border-white/10 bg-[#101114]">
            <div class="mx-auto flex max-w-7xl flex-col justify-between gap-5 px-4 py-8 sm:flex-row sm:items-center sm:px-6">
                <div>
                    <p class="text-sm font-bold uppercase tracking-wide text-white">
                        <?= e(config('app.server.name', 'MUCRM Game Framework')) ?>
                    </p>
                    <p class="mt-2 text-xs text-[#818084]">
                        © <?= e(date('Y')) ?>. Todos os direitos reservados.
                    </p>
                </div>

                <p class="text-xs text-[#918A84]">
                    Powered by MUCRM Game Framework
                </p>
            </div>
        </footer>

    </div>

    <?= stack_scripts() ?>
</body>

</html>
