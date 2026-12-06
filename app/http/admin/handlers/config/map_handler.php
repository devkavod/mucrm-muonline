<?php

namespace MUCRM\http\admin\handlers\config;

use MUCRM\engine\support\config\config_write;
use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;

/**
 * Mapas no painel admin (/admin/config/maps): ativa/desativa, renomeia e define o ponto de
 * nascimento de cada mapa (config map). Usado pelo "mover personagem".
 */
class map_handler extends handler
{
    protected string $layout = "panels.admin._layouts.app";

    /** GET /admin/config/maps: lista os mapas. */
    public function __invoke(request $req, responder $res)
    {
        return $this->view("panels.admin.configs.maps")->title('Configurações de Mapas');
    }

    /**
     * POST /admin/config/maps/update: grava nome, status e coordenada (born = "XxY") de cada mapa.
     */
    public function update(request $req, responder $res)
    {
        $req->check([
            'maps' => 'required|array',
        ]);

        $mapsInput     = $req->input('maps', []);
        $updatePayload = [];

        foreach ($mapsInput as $id => $data) {
            $isActive = ($data['active'] === 'true');

            $bornCoord = trim($data['born_x']) . 'x' . trim($data['born_y']);

            $updatePayload["map.{$id}.active"] = $isActive;
            $updatePayload["map.{$id}.name"]   = trim($data['name']);
            $updatePayload["map.{$id}.born"]   = $bornCoord;
        }

        config_write::set_many($updatePayload);

        return $res->success('Configurações de mapas salvas com sucesso!')->back('admin.config.maps');
    }
}
