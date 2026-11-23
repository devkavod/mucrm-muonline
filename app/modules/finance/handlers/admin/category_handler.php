<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\finance\handlers\admin;

use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;
use MUCRM\modules\finance\models\finance_category;
use MUCRM\modules\finance\support\finance_schema;

class category_handler extends handler
{
    protected string $layout = 'panels.admin._layouts.app';

    public function __construct()
    {
        // authorize_plugin('finance', [
        //     'title'   => 'Financeiro bloqueado',
        //     'message' => 'Este módulo não está disponível na sua instalação atual.',
        // ]);
    }

    public function __invoke()
    {
        finance_schema::seed_system_categories();

        $categories = finance_category::query()
            ->order_by('type', 'ASC')
            ->order_by('name', 'ASC')
            ->get();

        return $this->view('finance.admin.categories', [
            'categories' => $categories,
        ])->title('Categorias financeiras');
    }

    public function store(request $req, responder $res)
    {
        $validate = $req->check([
            'type' => 'required|in:income,expense',
            'name' => 'required|string|max:100',
            'slug' => 'nullable|string|max:50',
        ], [
            'type.required' => 'Selecione o tipo.',
            'type.in'       => 'Tipo inválido.',
            'name.required' => 'Informe o nome da categoria.',
        ]);

        $slug = $validate['slug'] ?: $this->slugify($validate['name']);

        $exists = finance_category::query()
            ->where('type', $validate['type'])
            ->where('slug', $slug)
            ->first();

        if ($exists) {
            return $res->error('Já existe uma categoria com esse identificador.')->back();
        }

        finance_category::create([
            'type'      => $validate['type'],
            'slug'      => $slug,
            'name'      => $validate['name'],
            'is_system' => false,
        ]);

        return $res->success('Categoria criada.')->back();
    }

    public function delete(responder $res, finance_category $category)
    {
        if ($category->is_system) {
            return $res->error('Categorias de sistema não podem ser removidas.')->back();
        }

        $category->delete();

        return $res->success('Categoria removida.')->back();
    }

    private function slugify(string $name): string
    {
        $slug = strtolower(trim($name));
        $slug = preg_replace('/[^a-z0-9]+/i', '_', $slug) ?: 'categoria';
        $slug = trim($slug, '_');

        return substr($slug, 0, 50);
    }
}
