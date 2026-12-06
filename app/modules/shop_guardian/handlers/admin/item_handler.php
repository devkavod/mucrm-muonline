<?php

namespace MUCRM\modules\shop_guardian\handlers\admin;

use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;
use MUCRM\modules\shop_guardian\models\{guardian, guardian_item};

/**
 * Itens de um pacote do Guardião no painel admin (/admin/guardian/{package}/items): seção, índice,
 * nível, opções e dias de duração.
 */
class item_handler extends handler
{
    protected string $layout = "panels.admin._layouts.app";

    /**
     * Bloqueia o acesso com a loja desligada (confere app.plugins.shopping, não
     * app.plugins.shop_guardian).
     */
    public function __construct()
    {
        if (!config('app.plugins.shopping')) {
            res()->error('Plugin desativado')->back('admin.dashboard');
        }
    }

    /** GET /admin/guardian/{package}/items: itens do pacote. */
    public function __invoke(guardian $package)
    {
        $items = $package->items()->paginate(10);

        return $this->view("ShopGuardian.admin.item", compact('package', 'items'))->title('Itens do Pacote - Shopping Guardião');
    }

    protected function messages(): array
    {
        return [
            'name.required'    => 'O nome do item é obrigatório.',
            'section.required' => 'A seção do item é obrigatória.',
            'id_item.required' => 'O ID do item é obrigatório.',
            'level.required'   => 'O nível do item é obrigatória.',
            'skill.required'   => 'A skill do item é obrigatória.',
            'luck.required'    => 'A sorte do item é obrigatória.',
            'opt.required'     => 'A opção do item é obrigatória.',
            'exc.required'     => 'A excelência do item é obrigatória.',
            'dur.required'     => 'A durabilidade do item é obrigatória.',
        ];
    }

    /** POST /admin/guardian/{package}/items/store: adiciona um item ao pacote. */
    public function store(request $req, responder $res, guardian $package)
    {
        $validate = $req->check([
            'name'    => 'required|string',
            'section' => 'required|numeric|min:0',
            'id_item' => 'required|numeric|min:0',
            'level'   => 'required|numeric|min:0',
            'skill'   => 'required|numeric|min:0',
            'luck'    => 'required|numeric|min:0',
            'opt'     => 'required|numeric|min:0',
            'exc'     => 'required|numeric|min:0',
            'dur'     => 'required|numeric|min:0',
        ], $this->messages());

        $package->items()->create($validate);

        return $res->success('Item criado com sucesso!')->back();
    }

    /** DELETE /admin/guardian/items/{item}: remove o item. */
    public function delete(responder $res, guardian_item $item)
    {
        $item->delete();

        return $res->success('Item deletado com sucesso!')->back();
    }
}
