<?php

/**
 * Adaptador Inertia da Engine.
 *
 * A entrada React do site é app/engine/inertia/app.jsx.
 * As páginas saem de themes/{system.theme}/react.
 * Trocar system.theme troca a pasta. Não há fallback para themes/default.
 * Um layout compartilhado, como panels.admin._layouts.app, usa só aquele tema.
 */
return [
    'version' => 'dev',

    'vite' => [
        'dev_url'    => 'http://localhost:5173',
        'build_path' => 'build',
    ],
];
