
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
    <meta name="theme-color" content="#000000" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Maven+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

    <link rel="stylesheet" href="<?= e(src('css/mucrm.css')) ?>" />
    <link rel="stylesheet" href="<?= e(theme_src('css/style.css')) ?>" />

    <script src="<?= e(src('js/dist/tailwind.js')) ?>?v=4"></script>

    <style>
        body {
            font-family: 'Maven Pro', sans-serif;
        }
    </style>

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

<body
    class="min-h-screen overflow-x-hidden bg-black bg-top bg-no-repeat text-[#C5C6BE] antialiased"
    style="background-image: url('<?= e(theme_src('images/banner.jpg')) ?>');">

    <div class="relative isolate min-h-screen">

        <?= view('_components.web.navigation') ?>

        <header class="pointer-events-none relative mx-auto flex h-64 w-full max-w-[1100px] items-center justify-center px-4 pt-16 sm:h-[380px] lg:h-[480px] lg:justify-start lg:px-0">

            <img
                src="<?= e(theme_src('images/logo.png')) ?>"
                alt="<?= e(config('app.server.name', 'MUCRM Game Framework')) ?>"
                class="h-40 w-40 select-none object-contain sm:h-52 sm:w-52 lg:h-[250px] lg:w-[250px]" />

        </header>

        <main class="relative mx-auto w-full max-w-[1100px] px-4 pb-16 sm:px-6 lg:-mt-20 lg:px-0">

            <div class="grid grid-cols-1 items-start gap-4 lg:grid-cols-[320px_minmax(0,1fr)]">

                <aside
                    class="web-sidebar order-2 min-w-0 border border-[#3C3C39] bg-[#111111] p-4 lg:order-1">

                    <?= view('_components.web.sidebar-right') ?>

                </aside>

                <div class="order-1 min-w-0 space-y-4 lg:order-2">

                    <?= $content ?? '' ?>

                </div>

            </div>

        </main>

        <footer class="relative mt-auto border-t border-[#252525] bg-[#030202]">

            <div class="mx-auto flex w-full max-w-[1100px] flex-col items-center justify-between gap-5 px-4 py-8 text-center sm:px-6 lg:flex-row lg:px-0 lg:text-left">

                <div class="space-y-2">

                    <p class="text-sm font-bold uppercase tracking-wide text-white">
                        <?= e(config('app.server.name', 'MUCRM Game Framework')) ?>
                    </p>

                    <p class="text-xs text-[#8F8F8F]">
                        © <?= e(date('Y')) ?>. Todos os direitos reservados.
                    </p>

                </div>

                <p class="text-xs text-[#777777]">
                    Powered by MUCRM Game Framework
                </p>

            </div>

        </footer>

    </div>

    <?= stack_scripts() ?>

</body>

</html>
