<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= e($csrf) ?>">
    <meta name="theme-color" content="#111827">
    <link rel="icon" href="<?= e(function_exists('src') ? src('images/favicon.ico') : '') ?>" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Geist:400,500,600,700,800" rel="stylesheet">
    <title><?= e($document_title) ?></title>
    <?= $routes_tag ?>
    <?= $assets ?>
</head>
<body>
    <div id="app" data-page="<?= e($page_json) ?>"></div>
    <?php if (!$assets_ready): ?>
        <p style="font-family: ui-sans-serif, system-ui, sans-serif; padding: 24px; color: #3f3f46;">
            Assets do Inertia ainda não foram gerados. Na raiz do projeto, rode <code>npm run dev</code> ou <code>npm run build</code>.
        </p>
    <?php endif; ?>
</body>
</html>
