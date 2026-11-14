<?php

/**
 * Adaptador Inertia da Engine.
 *
 * React: app/engine/inertia/app.jsx e themes/{system.theme}/react.
 * Vue: app/engine/inertia/app.js e themes/{system.theme}/vue.
 * Uma pasta só escolhe a linguagem. As duas juntas obedecem stack.
 * Trocar system.theme troca a pasta. Não há fallback para themes/default.
 * Um layout compartilhado, como panels.admin._layouts.app, usa só aquele tema.
 */
return [
    'version' => 'dev',

    // Usado só quando o tema tem as pastas react/ e vue/ ao mesmo tempo.
    'stack' => 'vue',

    'vite' => [
        'dev_url'    => 'http://localhost:5173',
        'build_path' => 'build',
    ],
];
