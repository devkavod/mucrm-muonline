<?php

namespace MUCRM\modules\shop_guardian\handlers\admin;

use MUCRM\engine\support\{request, responder, uploaded_file};
use MUCRM\http\handler;
use MUCRM\modules\shop_guardian\models\guardian;

/**
 * Pacotes do Guardião no painel admin (/admin/guardian/packages): preço, moeda, estoque limitado e
 * itens.
 *
 * Ligado por config app.plugins.shop_guardian.
 */
class package_handler extends handler
{
    protected string $layout = "panels.admin._layouts.app";

    /** Bloqueia o acesso com o Guardião desligado. */
    public function __construct()
    {
        if (!config('app.plugins.shop_guardian')) {
            res()->error('Plugin desativado')->back('admin.dashboard');
        }
    }

    /** GET /admin/guardian/packages: lista os pacotes. */
    public function __invoke()
    {
        $shoppings = guardian::query()->paginate(10);

        return $this->view("ShopGuardian.admin.index", compact('shoppings'))->title('Shopping Guardião');
    }

    /** GET /admin/guardian/package/create: formulário de novo pacote. */
    public function create()
    {
        $coins = config('user.coins');

        return $this->view("ShopGuardian.admin.create", compact('coins'))->title('Criar Pacote - Shopping Guardião');
    }

    /** POST /admin/guardian/package/store: cria o pacote. */
    public function store(request $req, responder $res)
    {
        $validate = $req->check([
            'name'          => 'required|string',
            'price'         => 'required|numeric|min:0',
            'description'   => 'nullable|string',
            'limited'       => 'nullable|boolean',
            'quantity'      => 'nullable|integer|min:0',
            'coin_discount' => 'nullable|integer|min:0',
        ]);

        if (uploaded_file::has('imagem')) {
            $file = uploaded_file::resolve('imagem');

            if (!$file->is_valid_mime(['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'])) {
                return $res->error('Selecione um formato correto (JPG,JPEG,PNG,GIF,WEBP)')->back();
            }

            if (!$file->is_valid_size(2)) {
                return $res->error('O arquivo excedeu o tamanho limite de 2MB')->back();
            }

            $fileName = md5($file->get_client_original_name()) . '.' . "webp";
            $file->store_as_webp('platform/guardian/packages', $fileName, 400, 400);
            $validate['imagem'] = $fileName;
        }

        guardian::create($validate);

        return $res->success('Pacote criado com sucesso!')->back();
    }

    /**
     * @param request $req
     * @param responder $res
     */
    public function edit(request $req, responder $res, guardian $package)
    {
        $coins = config('user.coins');

        return $this->view("ShopGuardian.admin.edit", compact('package', 'coins'))->title('Editar Pacote - Shopping Guardião');
    }

    /** PUT /admin/guardian/package/{package}: salva o pacote. */
    public function update(request $req, responder $res, guardian $package)
    {
        if (!config('app.plugins.shop_guardian')) {
            return $res->error('Plugin desativado')->back('admin.dashboard');
        }

        $validate = $req->check([
            'name'          => 'required|string',
            'price'         => 'required|numeric|min:0',
            'description'   => 'nullable|string',
            'limited'       => 'nullable|boolean',
            'quantity'      => 'nullable|integer|min:0',
            'coin_discount' => 'nullable|integer|min:0',
        ]);

        if (uploaded_file::has('imagem')) {
            $file = uploaded_file::resolve('imagem');

            if (!$file->is_valid_mime(['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'])) {
                return $res->error('Selecione um formato correto (JPG,JPEG,PNG,GIF,WEBP)')->back();
            }

            if (!$file->is_valid_size(2)) {
                return $res->error('O arquivo excedeu o tamanho limite de 2MB')->back();
            }

            uploaded_file::delete("platform/guardian/packages/$package->imagem");

            $fileName = md5($file->get_client_original_name()) . '.' . "webp";
            $file->store_as_webp('platform/guardian/packages', $fileName, 400, 400);
            $validate['imagem'] = $fileName;
        }

        $package->update($validate);

        return $res->success('Pacote atualizado com sucesso!')->back();
    }

    /** PATCH /admin/guardian/package/{package}: mostra/esconde o pacote. */
    public function toggle_active(request $req, responder $res, guardian $package)
    {
        $package->update(['active' => !$package->active]);

        return $res->success('Status do pacote atualizado com sucesso!')->back("admin.guardian.packages");
    }

    /** DELETE /admin/guardian/package/{package}: remove o pacote. */
    public function delete(request $req, responder $res, guardian $package)
    {
        $package->items()->delete();
        uploaded_file::delete("platform/guardian/packages/$package->imagem");
        $package->delete();

        return $res->success('Pacote deletado com sucesso!')->back("admin.guardian.packages");
    }
}
