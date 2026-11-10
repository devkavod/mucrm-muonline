<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\http\web\user\handlers\character\handlers;

use MUCRM\engine\support\{request, responder, uploaded_file};
use MUCRM\http\handler;
use MUCRM\modules\account\models\{character, guild};
use MUCRM\shared\services\profile_banner;

class banner_handler extends handler
{
    protected string $layout = "_layouts.app";

    public function index(request $req, responder $res, string $name)
    {
        $character = character::verify_and_get($name);

        if (!$character) {
            return $res->to("user.panel");
        }

        return $this->view("user.character.banner", [
            'title'  => 'Banner do Personagem',
            'banner' => profile_banner::url('char', $character->Name),
            'update' => to('user.character.profile.banner.update', ['name' => $character->Name]),
            'remove' => to('user.character.profile.banner.remove', ['name' => $character->Name]),
            'back'   => to('user.character.profile', ['name' => $character->Name]),
        ])->title('Banner do Personagem');
    }

    public function update(request $req, responder $res, string $name)
    {
        $character = character::verify_and_get($name);

        if (!$character) {
            return $res->error('Personagem não encontrado')->back();
        }

        return $this->save($res, 'char', $character->Name);
    }

    public function remove(request $req, responder $res, string $name)
    {
        $character = character::verify_and_get($name);

        if (!$character) {
            return $res->error('Personagem não encontrado')->back();
        }

        profile_banner::delete('char', $character->Name);

        return $res->success('Banner removido')->back();
    }

    public function guild_index(request $req, responder $res, string $name)
    {
        $guild = $this->owned_guild($name);

        if (!$guild) {
            return $res->to("user.panel");
        }

        return $this->view("user.character.banner", [
            'title'  => 'Banner da Guild ' . $guild->G_Name,
            'banner' => profile_banner::url('guild', $guild->G_Name),
            'update' => to('user.character.profile.guild-banner.update', ['name' => $name]),
            'remove' => to('user.character.profile.guild-banner.remove', ['name' => $name]),
            'back'   => to('user.character.profile', ['name' => $name]),
        ])->title('Banner da Guild');
    }

    public function guild_update(request $req, responder $res, string $name)
    {
        $guild = $this->owned_guild($name);

        if (!$guild) {
            return $res->error('Somente o Guild Master pode alterar o banner')->back();
        }

        return $this->save($res, 'guild', $guild->G_Name);
    }

    public function guild_remove(request $req, responder $res, string $name)
    {
        $guild = $this->owned_guild($name);

        if (!$guild) {
            return $res->error('Somente o Guild Master pode alterar o banner')->back();
        }

        profile_banner::delete('guild', $guild->G_Name);

        return $res->success('Banner removido')->back();
    }

    /**
     * Guild em que o personagem da conta logada é o Guild Master.
     */
    private function owned_guild(string $name)
    {
        $character = character::verify_and_get($name);

        return $character ? guild::select('G_Name')->where('G_Master', $character->Name)->first() : null;
    }

    private function save(responder $res, string $type, string $name)
    {
        if (!uploaded_file::has('banner_image')) {
            return $res->error('Selecione uma imagem para o banner')->back();
        }

        $file = uploaded_file::resolve('banner_image');

        if (!$file->is_valid_mime(['image/jpeg', 'image/png', 'image/webp'])) {
            return $res->error('Formato inválido. Use JPG, PNG ou WebP.')->back();
        }

        if (!$file->is_valid_size(5)) {
            return $res->error('A imagem precisa ter no máximo 5 MB.')->back();
        }

        if (!profile_banner::store($file, $type, $name)) {
            return $res->error('Não foi possível salvar a imagem.')->back();
        }

        return $res->success('Banner atualizado')->back();
    }
}
