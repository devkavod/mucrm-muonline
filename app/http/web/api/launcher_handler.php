<?php

namespace MUCRM\http\web\api;

use MUCRM\engine\support\request;
use MUCRM\modules\post\models\post;
use MUCRM\modules\slider\models\slider;

/**
 * API do launcher: notícias, banners e dados do servidor.
 *
 * Todas as rotas exigem o token Bearer fixo do launcher (mucrm-launcher-ofc) e respondem em JSON.
 */
class launcher_handler
{
    /** POST /api/posts: as 5 notícias ativas mais recentes. */
    public function posts(request $request)
    {
        if ($request->bearer_token() != 'mucrm-launcher-ofc') {
            return json([
                'success' => false,
                'message' => 'Token inválido.',
            ]);
        }

        $posts = post::query()
            ->select('title', 'created_at', 'description', 'slug')
            ->where('active', true)
            ->order_by('created_at', 'desc')
            ->limit(5)
            ->get();

        return json([
            'success' => true,
            'data' => $posts,
        ]);
    }

    /** POST /api/sliders: banners (sliders) ativos. */
    public function sliders(request $request)
    {
        if ($request->bearer_token() != 'mucrm-launcher-ofc') {
            return json([
                'success' => false,
                'message' => 'Token inválido.',
            ]);
        }

        $sliders = slider::query()
            ->select('description', 'image', 'url')
            ->where('active', true)
            ->where('type', 'slider')
            ->get();

        foreach($sliders as $slider) {
            $slider->image = src('platform/sliders/' . $slider->image);
        }

        return json([
            'success' => true,
            'data' => $sliders,
        ]);
    }

    /** POST /api/info_server: nome, versão, experiência e demais dados de config('app.server'). */
    public function info_server(request $request)
    {
        if ($request->bearer_token() != 'mucrm-launcher-ofc') {
            return json([
                'success' => false,
                'message' => 'Token inválido.',
            ]);
        }

        $data = [
            'server_name' => config('app.server.name'),
            'server_version' => config('app.server.version'),
            'server_experience' => config('app.server.experience'),
            'server_bug_bless' => config('app.server.bug_bless'),
            'server_max_points' => config('app.server.max_points'),
            'server_max_level' => config('app.server.max_level'),
        ];

        return json([
            'success' => true,
            'data' => $data,
        ]);
    }
}