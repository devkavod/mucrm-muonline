<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta name="robots" content="index, follow">
    <meta name="description" content="<?= e(description()) ?>">
    <link rel="canonical" href="<?= e(config('app.base_url')) ?>">

    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= e(config('app.base_url')) ?>">
    <meta property="og:title" content="<?= e(title()) ?>">
    <meta property="og:description" content="<?= e(description()) ?>">
    <meta property="og:image" content="<?= e(image()) ?>">
    <meta property="og:site_name" content="<?= e(config('app.server.name')) ?>">
    <meta property="og:locale" content="pt_BR">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="<?= e(config('app.base_url')) ?>">
    <meta name="twitter:title" content="<?= e(title()) ?>">
    <meta name="twitter:description" content="<?= e(description()) ?>">
    <meta name="twitter:image" content="<?= e(image()) ?>">
    
    <link rel="icon" href="<?= e(asset('images/favicon.ico')) ?>" type="image/x-icon">
    <link rel="shortcut icon" href="<?= e(asset('images/favicon.ico')) ?>" type="image/x-icon">
    <meta name="theme-color" content="#111827">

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
            Assets do Inertia ainda não foram gerados. Na raiz do projeto, rode <code>npm run dev</code> ou
            <code>npm run build</code>.
        </p>
    <?php endif; ?>
</body>

</html>