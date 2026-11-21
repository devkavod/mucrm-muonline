<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?= e($title ?? 'Relatório financeiro') ?></title>
    <style>
        :root { color-scheme: light; }
        * { box-sizing: border-box; }
        body { font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, sans-serif; color: #18181b; margin: 0; padding: 24px; background: #fff; }
        h1 { font-size: 22px; margin: 0 0 4px; }
        h2 { font-size: 14px; margin: 24px 0 8px; text-transform: uppercase; letter-spacing: .08em; color: #71717a; }
        p, td, th { font-size: 12px; }
        .muted { color: #71717a; }
        .grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin: 16px 0 8px; }
        .card { border: 1px solid #e4e4e7; border-radius: 12px; padding: 12px; }
        .card strong { display: block; font-size: 16px; margin-top: 4px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border-bottom: 1px solid #f4f4f5; padding: 8px 6px; text-align: left; }
        th { color: #a1a1aa; font-size: 10px; text-transform: uppercase; letter-spacing: .06em; }
        .actions { display: flex; gap: 8px; margin-bottom: 16px; }
        .btn { display: inline-block; padding: 8px 12px; border-radius: 8px; background: #18181b; color: #fff; text-decoration: none; font-size: 12px; border: 0; cursor: pointer; }
        .btn.secondary { background: #f4f4f5; color: #18181b; }
        @media print {
            .actions { display: none !important; }
            body { padding: 0; }
        }
    </style>
</head>
<body>
    <?= $content ?? '' ?>
</body>
</html>
