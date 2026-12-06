<?php

namespace MUCRM\http\admin\handlers\config;

use MUCRM\engine\support\config\config_write;
use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;

/**
 * Links da página /links (gate) no painel admin: título, descrição, ícone e URL de cada link
 * (config gate.gates).
 */
class gate_handler extends handler
{
    protected string $layout = "panels.admin._layouts.app";

    /** GET /admin/config/gate: lista os links. */
    public function __invoke(request $req, responder $res)
    {
        $gates = config('gate.gates') ?? [];

        return $this->view("panels.admin.configs.gate", ['gates' => $gates])
            ->title('Configurações do Gate');
    }

    /** POST /admin/config/gate/add: adiciona um link no fim da lista. */
    public function store(request $req, responder $res)
    {
        $validate = $req->check([
            'title'       => 'required|string',
            'description' => 'required|string',
            'icon'        => 'required|string',
            'link'        => 'required|string',
        ]);

        $currentGates = config('gate.gates') ?? [];

        $currentGates[] = [
            'title'       => trim($validate['title']),
            'description' => trim($validate['description']),
            'icon'        => trim($validate['icon']),
            'link'        => trim($validate['link']),
        ];

        config_write::set('gate.gates', array_values($currentGates));

        return $res->success('Link adicionado com sucesso!')
            ->back('admin.config.gate');
    }

    /**
     * POST /admin/config/gate/update: regrava a lista inteira (links sem título são descartados).
     */
    public function update(request $req, responder $res)
    {
        $req->check([
            'gates' => 'nullable|array',
        ]);

        $gates          = $req->input('gates', []);
        $sanitizedGates = [];

        foreach ($gates as $gate) {
            if (empty($gate['title'])) {
                continue;
            }

            $sanitizedGates[] = [
                'title'       => trim($gate['title']),
                'description' => trim($gate['description'] ?? ''),
                'icon'        => trim($gate['icon'] ?? ''),
                'link'        => trim($gate['link'] ?? '#'),
            ];
        }

        config_write::set('gate.gates', $sanitizedGates);

        return $res->success('Link atualizado com sucesso!')
            ->back('admin.config.gate');
    }

    /** DELETE /admin/config/gate/delete/{id}: remove o link pela posição na lista. */
    public function delete(request $req, responder $res, $index)
    {
        $currentGates = config('gate.gates') ?? [];

        if (isset($currentGates[$index])) {
            unset($currentGates[$index]);
        }

        config_write::set('gate.gates', array_values($currentGates));

        return $res->success('Link excluído com sucesso!')
            ->back('admin.config.gate');
    }
}
