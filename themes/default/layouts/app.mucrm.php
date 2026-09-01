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
    <meta name="theme-color" content="#111827" />

    <link rel="stylesheet" href="<?= e(src('css/mucrm.css')) ?>" />
    <link rel="stylesheet" href="<?= e(theme_src('css/style.css')) ?>" />
    <script src="<?= e(src('js/dist/tailwind.js')) ?>"></script>

    <script src="<?= e(src('js/dist/mucrm-core.min.js')) ?>" defer></script>
    <script src="<?= e(src('js/mucrm.js')) ?>"></script>
    <script src="<?= e(src('js/events.js')) ?>"></script>

    <?= \MUCRM\engine\template\view::stack('styles') ?>

    <title><?= e(title()) ?></title>

    <link rel="preconnect" href="https://fonts.bunny.net" />
    <link href="https://fonts.bunny.net/css?family=inter:100,200,300,400,500,600,700,800,900" rel="stylesheet" />
</head>

<body class="bg-[#1A1A1E] antialiased bg-no-repeat" style="background-image: url('<?= e(src("images/wallpaper.png")) ?>'); background-size: 100% auto;">

    <?= view('components.web.navigation') ?>


    <header
        class="relative flex justify-center lg:justify-end items-center max-w-[1070px] mx-auto h-[500px] pointer-events-none">
        <img
            src="<?= e(src('images/logo.png')) ?>"
            title="<?= e(config('app.server.name', 'MUCRM Game Framework')) ?>"
            class="h-64 drop-shadow-[0_20px_50px_rgba(0,0,0,1)] pointer-events-auto" />
    </header>

    <main class="relative flex flex-col lg:flex-row justify-between items-start max-w-[1070px] gap-6 mx-auto pb-20">
        <div class="flex-1 w-full max-w-[735px] space-y-6"><?= $content ?? '' ?></div>

        <aside class="w-full lg:w-[310px]"><?= view('components.web.sidebar') ?></aside>
    </main>

    <footer class="bg-zinc-950/90 backdrop-blur-md border-t border-zinc-800 py-10">
        <div class="max-w-[1070px] mx-auto px-4 flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="text-center md:text-left">
                <p class="text-zinc-100 font-bold tracking-tight text-lg uppercase">
                    <?= e(config('app.server.name', 'MUCRM Game Framework')) ?>
                </p>
                <p class="text-xs text-zinc-500 mt-1">
                    © Copyright <?= e(date('Y')) ?> | Todos os direitos reservados.
                </p>
            </div>

            <div class="flex flex-col items-center md:items-end">
                <span class="text-[10px] bg-zinc-800 px-2 py-1 rounded text-zinc-400 font-mono tracking-tighter">
                    ENGINE: MUCRM WEB 4.0
                </span>
                <p class="text-[10px] text-zinc-600 mt-2 uppercase tracking-widest italic-none">
                    Powered by MUCRM Game Framework
                </p>
            </div>
        </div>
    </footer>

    <?= \MUCRM\engine\template\view::stack('scripts') ?>
</body>

</html>