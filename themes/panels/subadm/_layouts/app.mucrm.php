<!DOCTYPE html>
<html lang="pt-br" class="scroll-smooth">
    <head>
        <meta charset="UTF-8" />
        <meta name="csrf-token" content="<?= e(csrf_token()) ?>" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0" />
        <meta name="robots" content="index, follow" />
        <meta name="description" content="<?= e(description()) ?>" />
        <link rel="canonical" href="<?= e(config('app.base_url')) ?>" />

        <meta property="og:type" content="website" />
        <meta property="og:viewrl" content="<?= e(config('app.base_url')) ?>" />
        <meta property="og:title" content="<?= e(title()) ?>" />
        <meta property="og:description" content="<?= e(description()) ?>" />
        <meta property="og:image" content="<?= e(image()) ?>" />
        <meta property="og:site_name" content="<?= e(config('app.server.name', 'MUCRM Game Framework')) ?>" />
        <meta property="og:locale" content="pt_BR" />

        <meta name="twitter:card" content="summary_large_image" />
        <meta name="twitter:viewrl" content="<?= e(config('app.base_url')) ?>" />
        <meta name="twitter:title" content="<?= e(title()) ?>" />
        <meta name="twitter:description" content="<?= e(description()) ?>" />
        <meta name="twitter:image" content="<?= e(image()) ?>" />

        <link rel="icon" href="<?= e(src('images/favicon.ico')) ?>" type="image/x-icon" />
        <link rel="shortcut icon" href="<?= e(src('images/favicon.ico')) ?>" type="image/x-icon" />
        <meta name="theme-color" content="#111827" />

        <link rel="stylesheet" href="<?= e(src('css/mucrm.css')) ?>" />
        <script src="<?= e(src('js/dist/tailwind.js')) ?>?v=4"></script>
        <script>
            window.addEventListener('unhandledrejection', function (event) {
                var msg = event && event.reason ? String(event.reason.message || event.reason) : '';
                if (msg.indexOf("reading 'before'") !== -1) {
                    event.preventDefault();
                }
            });
        </script>

        <script src="<?= e(src('js/sortable.min.js')) ?>"></script>
        <script src="<?= e(src('js/dist/mucrm-core.min.js')) ?>" defer></script>
        <script src="<?= e(src('js/mucrm.js')) ?>"></script>

        <?= stack_styles() ?>

        <title><?= e(title()) ?></title>

        <link rel="preconnect" href="https://fonts.bunny.net" />
        <link href="https://fonts.bunny.net/css?family=Geist:100,200,300,400,500,600,700,800,900" rel="stylesheet" />

        <link rel="stylesheet" type="text/css" href="https://unpkg.com/trix@2.0.8/dist/trix.css" />
        <script type="text/javascript" src="https://unpkg.com/trix@2.0.8/dist/trix.umd.min.js"></script>

        <style>
            * {
                font-family: "Geist", sans-serif;
            }
        </style>

    </head>

    <body
        class="!bg-zinc-50 font-inter antialiased text-zinc-900 selection:bg-zinc-900 selection:text-white"
        x-data="{sidebar: false}">
        <?= view('panels.subadm._components.sidebar') ?>

        <div class="flex flex-col min-h-screen lg:ml-72">
            <header
                class="h-16 flex items-center justify-between px-8 border-b border-zinc-200 bg-white/80 backdrop-blur-md sticky top-0 z-40">
                <div class="flex items-center gap-2 text-xs text-zinc-500 uppercase tracking-widest">
                    <button type="button" class="lg:hidden" @click="sidebar = !sidebar">
                        <i data-lucide="menu" class="w-4 h-4"></i>
                    </button>
                    <span>Painel SUBAdministrador</span>
                </div>
            </header>

            <main class="flex-1 p-8"><?= $content ?? '' ?></main>

            <footer class="px-8 py-6 border-t border-zinc-200 bg-white">
                <div class="flex justify-between items-center text-[11px] text-zinc-400 font-medium">
                    <p>&copy; <?= e(date('Y')) ?> MUCRM Game Framework.</p>
                    <div class="flex items-center gap-4">
                        <a href="#" class="hover:text-zinc-900 transition-colors">Documentação</a>
                        <a href="#" class="hover:text-zinc-900 transition-colors">Suporte</a>
                    </div>
                </div>
            </footer>
        </div>

        <?= stack_scripts() ?>
    </body>
</html>
