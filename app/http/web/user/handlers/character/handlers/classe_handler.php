<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\http\web\user\handlers\character\handlers;

use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;
use MUCRM\modules\account\models\character;

class classe_handler extends handler
{
    protected string $layout = "_layouts.app";

    /**
     * Exibe o formulário de alteração de classe do personagem.
     *
     * @param request $req
     * @param responder $res
     * @param string $name
     * @return mixed
     */
    public function index(request $req, responder $res, string $name)
    {
        if (!config('user.character.previlegy.classe.active')) {
            return $res->to("user.panel");
        }

        $character = character::verify_and_get($name);

        if (!$character) {
            return $res->to("home");
        }

        return $this->view("user.character.classe", compact('character'))->title('Alterar Classe');
    }

    /**
     * Valida e atualiza a classe do personagem selecionado.
     *
     * @param request $req
     * @param responder $res
     * @param string $name
     * @return mixed
     */
    public function update(request $req, responder $res, string $name)
    {
        if (auth()->account_is_connected()) {
            return $res->warning('Você precisa deslogar sua conta no jogo para continuar!')->back();
        }

        $config = config('user.character.previlegy.classe');

        if (!$config['active']) {
            return $res->warning('Funcionalidade desativada pelo administrador')->back();
        }

        $vipTypes = config('app.vip.types');

        if ($config['vip'] > auth()->account_plan()) {
            return $res->warning('Disponível a partir do plano ' . $vipTypes[$config['vip']])->back();
        }

        $character = character::verify_and_get($name);

        if (!$character) {
            return $res->error('Personagem não encontrado')->back();
        }

        $validate = $req->check([
            'classe' => 'numeric',
        ], [
            'classe.numeric' => 'Selecione uma classe válida',
        ]);

        $classes = array_filter(config('character.classes'), fn ($q) => $q['active'] === true);

        $classSelected = $classes[$validate['classe']] ?? null;

        if (!$classSelected) {
            return $res->warning('Você selecionou uma classe inválida.')->back();
        }

        $character->Class = $validate['classe'];
        $character->save();

        return $res->success('Classe alterada para ' . $classSelected['name'])->back();
    }
}
