<?php

namespace MUCRM\http\web\api;

use MUCRM\engine\support\request;

/**
 * API do launcher: horários dos eventos.
 *
 * Exige o token Bearer fixo do launcher (mucrm-launcher-ofc).
 */
class event_time_handler
{
    /** POST /api/event_time: devolve em JSON a config events (diários e semanais). */
    public function __invoke(request $request)
    {
        if ($request->bearer_token() != 'mucrm-launcher-ofc') {
            return json([
                'success' => false,
                'message' => 'Token inválido.',
            ]);
        }

       $events = config('events');

        return json([
            'success' => true,
            'data' => $events,
        ]);
    }

}