<?php
$serverName = (string) config('app.server.name', 'MUCRM Game Framework');
$version    = (string) filemtime(__DIR__ . '/../assets/css/style.css');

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
    <meta name="theme-color" content="#12081a" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Grenze+Gotisch:wght@500;600;700;800&family=Exo+2:wght@500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />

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

<body class="um-body min-h-screen overflow-x-hidden antialiased">

    <div class="relative isolate flex min-h-screen flex-col"
        x-data="{ login: <?= $loginFailed ? 'true' : 'false' ?> }"
        @keydown.escape.window="login = false">

        <?= view('_components.web.navigation') ?>

        <!-- Hero: noite roxa com lua, logo gótico e os guerreiros à direita -->
        <header class="um-hero" style="--um-hero: url('<?= e(theme_src('images/banner.png')) ?>'); --um-knight: url('<?= e(theme_src('images/banner.jpg')) ?>');">

            <div class="um-hero__sky" aria-hidden="true"></div>
            <div class="um-hero__moon" aria-hidden="true"></div>
            <div class="um-hero__knight" aria-hidden="true"></div>
            <div class="um-hero__mist" aria-hidden="true"></div>

            <div class="um-hero__inner">
                <a href="<?= e(to('home')) ?>" class="um-crest" aria-label="<?= e($serverName) ?>">
                    <img src="<?= e(theme_src('images/logo.png')) ?>" alt="<?= e($serverName) ?>" class="um-crest__logo" />
                    <span class="um-crest__sub">Desafie as trevas e conquiste a eternidade</span>
                </a>
            </div>

        </header>

        <!-- Duas colunas em todas as páginas: conteúdo e barra lateral à direita -->
        <main class="um-main">
            <div class="um-main__inner">

                <div class="um-content min-w-0">
                    <?= $content ?? '' ?>
                </div>

                <aside class="web-sidebar um-sidebar min-w-0">
                    <?= view('_components.web.sidebar-right') ?>
                </aside>

            </div>
        </main>

        <footer class="um-footer">

            <nav class="um-footer__nav" aria-label="Rodapé">
                <a href="<?= e(to('home')) ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 11 12 4l9 7M5 10v10h5v-6h4v6h5V10" /></svg>Início</a>
                <a href="<?= e(to('posts.all')) ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4h11l3 3v13H5zM8 9h8M8 13h8M8 17h5" /></svg>Notícias</a>
                <a href="<?= e(to('rankings')) ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 21h8M12 17v4M7 4h10v5a5 5 0 0 1-10 0V4Z" /></svg>Rankings</a>
                <a href="<?= e(to('download')) ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v12m0 0-4-4m4 4 4-4M5 21h14" /></svg>Downloads</a>
                <a href="<?= e(to('info')) ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9" /><path d="M12 11v6M12 7.5v.5" /></svg>Informações</a>
                <a href="<?= e(to('donation')) ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 8h14l-1 13H6L5 8Zm4 0V6a3 3 0 0 1 6 0v2" /></svg>Loja</a>
            </nav>

            <div class="um-footer__bar">
                <p>© <?= e(date('Y')) ?> <span><?= e($serverName) ?></span> · Todos os direitos reservados</p>
                <a href="<?= e(to('home')) ?>" class="um-footer__logo"><?= e($serverName) ?></a>
                <p>Powered by MUCRM Game Framework</p>
            </div>

        </footer>

        <?php if (!logged()): ?>

            <!-- Modal de login (botão "Entrar" do menu) -->
            <div class="um-modal" x-show="login" x-cloak x-transition.opacity @click.self="login = false" role="dialog" aria-modal="true" aria-labelledby="um-login-title">

                <div class="um-modal__box">

                    <button type="button" class="um-modal__close" @click="login = false" aria-label="Fechar">×</button>

                    <h2 id="um-login-title" class="um-modal__title">Entrar na conta</h2>

                    <form action="<?= e(to('user.auth')) ?>" method="POST" class="space-y-3">

                        <?= csrf() ?>

                        <?= view('_components.web.alert-message') ?>

                        <label class="um-field">
                            <span>Usuário</span>
                            <input type="text" name="username" autocomplete="username" required value="<?= e(old('username')) ?>" />
                        </label>
                        <?= view('_components.web.input-error', ['name' => 'username']) ?>

                        <label class="um-field">
                            <span>Senha</span>
                            <input type="password" name="upassword" autocomplete="current-password" required />
                        </label>
                        <?= view('_components.web.input-error', ['name' => 'upassword']) ?>

                        <div class="flex justify-end">
                            <a href="<?= e(to('recover.password')) ?>" class="um-modal__link">Esqueceu sua senha?</a>
                        </div>

                        <button type="submit" class="um-btn w-full">Entrar</button>

                        <p class="um-modal__foot">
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
