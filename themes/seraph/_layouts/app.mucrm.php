<?php
$serverName = (string) config('app.server.name', 'MUCRM Game Framework');
$version    = (string) filemtime(__DIR__ . '/../assets/css/style.css');
$isHome     = to('home')->is_route();

// Abre o modal de login de novo quando a tentativa falhou (erros voltam na sessão).
$loginFailed = !logged() && ((string) error('username') !== '' || (string) error('upassword') !== '');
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
    <meta property="og:site_name" content="<?= e($serverName) ?>" />
    <meta property="og:locale" content="pt_BR" />

    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:url" content="<?= e(config('app.base_url')) ?>" />
    <meta name="twitter:title" content="<?= e(title()) ?>" />
    <meta name="twitter:description" content="<?= e(description()) ?>" />
    <meta name="twitter:image" content="<?= e(image()) ?>" />

    <link rel="icon" href="<?= e(src('images/favicon.ico')) ?>" type="image/x-icon" />
    <link rel="shortcut icon" href="<?= e(src('images/favicon.ico')) ?>" type="image/x-icon" />
    <meta name="theme-color" content="#0b1017" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Russo+One&family=Exo+2:wght@500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />

    <link rel="stylesheet" href="<?= e(src('css/mucrm.css')) ?>" />
    <link rel="stylesheet" href="<?= e(theme_src('css/style.css')) ?>?v=<?= e($version) ?>" />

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

<body class="sr-body min-h-screen overflow-x-hidden antialiased">

    <div class="relative isolate flex min-h-screen flex-col"
        x-data="{ login: <?= $loginFailed ? 'true' : 'false' ?> }"
        @keydown.escape.window="login = false">

        <?= view('_components.web.navigation') ?>

        <!-- Hero: céu de tempestade, castelo e o guerreiro alado -->
        <header class="sr-hero sr-hero--compact" style="--sr-hero: url('<?= e(theme_src('images/banner.png')) ?>'); --sr-knight: url('<?= e(theme_src('images/banner.jpg')) ?>');">

            <div class="sr-hero__sky" aria-hidden="true"></div>
            <div class="sr-hero__knight" aria-hidden="true"></div>
            <div class="sr-hero__flash" aria-hidden="true"></div>

            <div class="sr-hero__inner">

                <a href="<?= e(to('home')) ?>" class="sr-crest" aria-label="<?= e($serverName) ?>">
                    
                    <span class="sr-crest__name"><?= e($serverName) ?></span>
                </a>

                <div class="sr-hero__actions">
                    <a href="<?= e(to('download')) ?>" class="sr-btn">Baixar o jogo</a>
                    <a href="<?= e(to(logged() ? 'user.panel' : 'register')) ?>" class="sr-btn sr-btn--ghost"><?= logged() ? 'Minha conta' : 'Criar conta' ?></a>
                </div>

            </div>

        </header>

        <?php if ($isHome): ?>

            <main class="sr-home">
                <?= $content ?? '' ?>
            </main>

        <?php else: ?>

            <!-- Páginas internas: faixa clara com cartões escuros (padrão da home)
                 e a barra lateral à direita com login/conta e dados do servidor. -->
            <main class="sr-page">

                <section class="sr-band sr-band--light sr-pageband">
                    <div class="sr-wrap grid grid-cols-1 items-start gap-6 lg:grid-cols-[minmax(0,1fr)_300px]">

                        <div class="sr-content min-w-0 space-y-6">
                            <?= $content ?? '' ?>
                        </div>

                        <aside class="web-sidebar sr-sidebar min-w-0">
                            <?= view('_components.web.sidebar-right') ?>
                        </aside>

                    </div>
                </section>

            </main>

        <?php endif; ?>

        <footer class="sr-footer">

            <nav class="sr-footer__nav" aria-label="Rodapé">
                <a href="<?= e(to('home')) ?>">Início</a>
                <a href="<?= e(to('download')) ?>">Downloads</a>
                <a href="<?= e(to('rankings')) ?>">Rankings</a>
                <a href="<?= e(to('info')) ?>">Informações</a>
                <a href="<?= e(to('posts.all')) ?>">Notícias</a>
                <a href="<?= e(to('donation')) ?>">Loja</a>
                <a href="<?= e(to(logged() ? 'user.panel' : 'register')) ?>"><?= logged() ? 'Minha conta' : 'Cadastrar' ?></a>
            </nav>

            <a href="<?= e(to('home')) ?>" class="sr-footer__logo"><?= e($serverName) ?></a>

            <p class="sr-footer__copy">
                © <?= e(date('Y')) ?> <span><?= e($serverName) ?></span> · Todos os direitos reservados · Powered by MUCRM Game Framework
            </p>

        </footer>

        <?php if (!logged()): ?>

            <!-- Modal de login (o Seraph não tem barra lateral na home) -->
            <div class="sr-modal" x-show="login" x-cloak x-transition.opacity @click.self="login = false" role="dialog" aria-modal="true" aria-labelledby="sr-login-title">

                <div class="sr-modal__box">

                    <button type="button" class="sr-modal__close" @click="login = false" aria-label="Fechar">×</button>

                    <h2 id="sr-login-title" class="sr-modal__title">Entrar na conta</h2>

                    <form action="<?= e(to('user.auth')) ?>" method="POST" class="space-y-3">

                        <?= csrf() ?>

                        <?= view('_components.web.alert-message') ?>

                        <label class="sr-field">
                            <span>Usuário</span>
                            <input type="text" name="username" autocomplete="username" required value="<?= e(old('username')) ?>" />
                        </label>
                        <?= view('_components.web.input-error', ['name' => 'username']) ?>

                        <label class="sr-field">
                            <span>Senha</span>
                            <input type="password" name="upassword" autocomplete="current-password" required />
                        </label>
                        <?= view('_components.web.input-error', ['name' => 'upassword']) ?>

                        <div class="flex justify-end">
                            <a href="<?= e(to('recover.password')) ?>" class="sr-modal__link">Esqueceu sua senha?</a>
                        </div>

                        <button type="submit" class="sr-btn w-full">Entrar</button>

                        <p class="sr-modal__foot">
                            Ainda não tem conta? <a href="<?= e(to('register')) ?>">Cadastre-se</a>
                        </p>

                    </form>

                </div>

            </div>

        <?php endif; ?>

    </div>

    <?= stack_scripts() ?>

</body>

</html>
