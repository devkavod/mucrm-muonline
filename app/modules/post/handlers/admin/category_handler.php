<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\post\handlers\admin;

use MUCRM\engine\foundation\f_controller;
use MUCRM\engine\support\{request, responder, str};
use MUCRM\modules\post\models\post_category;

class category_handler extends f_controller
{
    protected string $layout = "panels.admin.layouts.app";

    /**
     * Exibe a listagem de categorias de posts com paginação.
     *
     * @return mixed
     */
    public function __invoke()
    {
        $categories = post_category::with_count('posts')->order_by('id', 'desc')->paginate(10);

        return $this->view("Post.admin.categories.index", compact("categories"))->title("Categorias");
    }

    protected array $messages = [];

    public function __construct()
    {
        $this->messages = [
            'name.exists'        => 'A categoria selecionada não existe',
            'name.required'      => 'O campo categoria é obrigatório',
            'name.max'           => 'O campo categoria deve ter no máximo 150 caracteres',
            'color_tag.max'      => 'O campo cor deve ter no máximo 7 caracteres',
            'color_tag.required' => 'O campo cor é obrigatório',
            'active.boolean'     => 'O campo ativo deve ser verdadeiro ou falso',
            'active.required'    => 'O campo ativo é obrigatório',
        ];
    }

    /**
     * Exibe o formulário de criação de nova categoria.
     *
     * @return mixed
     */
    public function create()
    {
        return $this->view("Post.admin.categories.create")
        ->title("Nova Categoria");
    }

    /**
     * Valida e armazena uma nova categoria no banco de dados.
     *
     * @param request $req
     * @param responder $res
     * @return mixed
     */
    public function store(request $req, responder $res)
    {
        $validate = $req->check([
            'name'      => 'required|max:150|unique:mucrm_post_categories,name',
            'color_tag' => 'required|max:6|unique:mucrm_post_categories,color_tag',
            'active'    => 'required|boolean',
        ], $this->messages);

        $validate['slug'] = str::slugfy($validate['name']);

        post_category::create($validate);

        return $res->success('Categoria criada com sucesso')->back();
    }

    /**
     * Exibe o formulário de edição de uma categoria específica.
     *
     * @param post_category $postCategory
     * @return mixed
     */
    public function edit(post_category $postCategory)
    {
        return $this->view("Post.admin.categories.edit", [
            'category' => $postCategory,
        ])->title("Editar Categoria");
    }

    /**
     * Valida e atualiza os dados de uma categoria existente.
     *
     * @param request $req
     * @param responder $res
     * @param post_category $postCategory
     * @return mixed
     */
    public function update(request $req, responder $res, post_category $postCategory)
    {
        $validate = $req->check([
            'name'      => 'required|max:150|unique:mucrm_post_categories,name,' . $postCategory->id,
            'color_tag' => 'required|max:6',
            'active'    => 'required|boolean',
        ], $this->messages);

        $validate['slug'] = str::slugfy($validate['name']);
        $postCategory->update($validate);

        return $res->success('Categoria atualizada com sucesso')->back();
    }

    /**
     * Exclui uma categoria do banco de dados.
     *
     * @param request $req
     * @param responder $res
     * @param post_category $postCategory
     * @return mixed
     */
    public function delete(request $req, responder $res, post_category $postCategory)
    {
        $postCategory->delete();

        return $res->success('Categoria removida com sucesso')->back("admin.categories");
    }
}
