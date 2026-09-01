<?php
namespace MUCRM\recycle\handlers\admin;

use MUCRM\engine\support\config\config_write;
use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;
use MUCRM\recycle\models\recycle_rule;
use MUCRM\shop\models\shop_item;
class recycle_rule_handler extends handler
{
    protected string $layout = 'panels.admin.layouts.app';

    protected array $messages = [
        'item_proto_id.required' => 'Selecione o item do catálogo.',
        'item_proto_id.integer'  => 'Item do catálogo inválido.',
        'item_proto_id.exists'   => 'Item do shopping não encontrado.',
        'min_level.required'     => 'O level mínimo é obrigatório.',
        'min_level.integer'      => 'O level mínimo deve ser um número inteiro.',
        'min_level.min'          => 'O level mínimo deve ser no mínimo 0.',
        'min_level.max'          => 'O level mínimo deve ser no máximo 15.',
        'currency_type.required' => 'Selecione a moeda de recompensa.',
        'currency_type.integer'  => 'Moeda de recompensa inválida.',
        'reward_amount.required' => 'Informe a quantidade da recompensa.',
        'reward_amount.integer'  => 'A recompensa deve ser um número inteiro.',
        'reward_amount.min'      => 'A recompensa deve ser no mínimo 1.',
        'status.required'        => 'Informe o status da regra.',
        'status.boolean'         => 'Status inválido.',
    ];

    public function __invoke()
    {
        $rules = recycle_rule::with('proto')
            ->order_by('created_at', 'DESC')
            ->paginate(15);

        return $this->view('Recycle.admin.index', [
            'rules'   => $rules,
            'coinIds' => $this->coinOptions(),
        ])->title('Reciclagem de Itens');
    }

    public function create(request $req, responder $res)
    {
        return $this->view('Recycle.admin.create', array_merge(
            $this->formData(),
            ['coinIds' => $this->coinOptions()]
        ))->title('Nova Regra de Reciclagem');
    }

    public function edit(request $req, responder $res, recycle_rule $rule)
    {
        return $this->view('Recycle.admin.edit', array_merge(
            $this->formData(),
            [
                'rule'    => $rule,
                'coinIds' => $this->coinOptions(),
            ]
        ))->title('Editar Regra de Reciclagem');
    }

    public function store(request $req, responder $res)
    {
        $validate = $req->check([
            'item_proto_id' => 'required|integer|exists:mucrm_shop_items,id',
            'min_level'     => 'required|integer|min:0|max:15',
            'currency_type' => 'required|integer|min:0',
            'reward_amount' => 'required|integer|min:1',
            'status'        => 'required|boolean',
        ], $this->messages);

        if (!isset(config('user.coins')[(int) $validate['currency_type']])) {
            return $res->with_input('currency_type', 'Moeda de recompensa inválida.')->back();
        }

        recycle_rule::create(array_merge($validate, $this->booleanFlags($req)));

        return $res->success('Regra de reciclagem cadastrada com sucesso!')->to('admin.recycle.rules');
    }

    public function update(request $req, responder $res, recycle_rule $rule)
    {
        $validate = $req->check([
            'item_proto_id' => 'required|integer|exists:mucrm_shop_items,id',
            'min_level'     => 'required|integer|min:0|max:15',
            'currency_type' => 'required|integer|min:0',
            'reward_amount' => 'required|integer|min:1',
            'status'        => 'required|boolean',
        ], $this->messages);

        if (!isset(config('user.coins')[(int) $validate['currency_type']])) {
            return $res->with_input('currency_type', 'Moeda de recompensa inválida.')->back();
        }

        $rule->update(array_merge($validate, $this->booleanFlags($req)));

        return $res->success('Regra atualizada com sucesso!')->to('admin.recycle.rules');
    }

    public function delete(request $req, responder $res, recycle_rule $rule)
    {
        $rule->delete();

        return $res->success('Regra removida com sucesso!')->back();
    }

    public function toggleActive(request $req, responder $res, recycle_rule $rule)
    {
        $rule->status = !$rule->status;
        $rule->save();

        return $res->success('Status da regra alterado com sucesso!')->back();
    }

    public function toggleActivePlugin(request $req, responder $res)
    {
        $active = (bool) config('app.plugins.recycle.active', false);

        ConfigWrite::set('app.plugins.recycle.active', !$active);

        $message = !$active
            ? 'Plugin de reciclagem ativado com sucesso.'
            : 'Plugin de reciclagem desativado com sucesso.';

        return $res->success($message)->back();
    }

    private function booleanFlags(request $req): array
    {
        return [
            'allow_normal'    => $req->has('allow_normal') ? 1 : 0,
            'allow_excellent' => $req->has('allow_excellent') ? 1 : 0,
            'allow_ancient'   => $req->has('allow_ancient') ? 1 : 0,
            'allow_harmony'   => $req->has('allow_harmony') ? 1 : 0,
            'allow_socket'    => $req->has('allow_socket') ? 1 : 0,
            'allow_380'       => $req->has('allow_380') ? 1 : 0,
        ];
    }

    private function coinOptions(): array
    {
        $options = [];

        foreach (config('user.coins') ?? [] as $index => $coin) {
            $options[$index] = $coin['name'] ?? ('Moeda #' . $index);
        }

        return $options;
    }

    private function formData(): array
    {
        $shopItems = [];

        foreach (shop_item::order_by('section', 'ASC')->order_by('name', 'ASC')->get() as $item) {
            $shopItems[] = [
                'id'    => (int) $item->id,
                'label' => sprintf(
                    '[%s] %s (S%s / I%s)',
                    config('webshop.categories_items.' . $item->section, $item->section),
                    $item->name,
                    $item->section,
                    $item->id_item
                ),
                'image' => itemImage($item->image),
            ];
        }

        return compact('shopItems');
    }
}
