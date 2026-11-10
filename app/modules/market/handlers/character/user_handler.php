<?php

/**
 * ============================================================================
 * MUCRM Ecosystem - Official Plugin
 * ============================================================================
 *
 * @package    App\market\character
 * @author     MUCRM Team
 * @copyright  Todos os direitos reservados.
 * @link       https://mucrm.com.br/docs
 *
 * ============================================================================
 */

namespace MUCRM\modules\market\handlers\character;

use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;
use MUCRM\modules\account\models\character;

/**
 * Class UserController
 * Gerencia as ações do usuário dentro do Mercado de Personagens.
 */
class user_handler extends handler
{
    protected string $layout = "_layouts.app";

    public function __construct()
    {
        if (!config('app.plugins.market_character.active')) {
            res()->back('user.panel');
        }
    }

    /**
     * Lista os personagens da conta aptos para venda (CtlCode = 0)
     *
     * @param request $req
     * @param responder $res
     */
    public function index(request $req, responder $res)
    {
        auth()->load('characters');
        $characters = auth()->characters->filter(fn ($character) => $character->CtlCode == 0);

        foreach ($characters as $character) {
            $this->hide($character, ['Inventory']);
        }

        $this->title('Vender Personagem');

        return $this->inertia('market.character.user.index', [
            'characters' => $characters,
            'classes'    => config('character.classes'),
            'columns'    => config('user.character.columns_profile'),
        ]);
    }

    /**
     * Exibe os anúncios ativos do próprio usuário
     *
     * @param request $req
     * @param responder $res
     */
    public function ads(request $req, responder $res)
    {
        $characters = auth()->market_characters()->with('character')->get();

        foreach ($characters as $ad) {
            if (is_object($ad->character ?? null)) {
                $this->hide($ad->character, ['Inventory']);
            }
        }

        $this->title('Meus Anúncios');

        return $this->inertia('market.character.user.ads', [
            'characters' => $characters,
            'classes'    => config('character.classes'),
            'columns'    => config('user.character.columns_profile'),
        ]);
    }

    /**
     * Cria o anúncio do personagem no mercado
     *
     * @param request $req
     * @param responder $res
     */
    public function store(request $req, responder $res)
    {
        $req->check([
            'character' => 'required',
            'price'     => 'required|numeric',
        ]);

        $character = character::verify_and_get($req->character);

        if (!$character) {
            return $res->error('Personagem não encontrado')->back();
        }

        // Conta precisa estar deslogada para não bugar o CtlCode
        if (auth()->account_is_connected()) {
            return $res->warning('Você precisa deslogar sua conta no jogo para continuar!')->back();
        }

        // Bloqueia se o char estiver equipado ou com itens no inventário
        if ($this->verifyInventory($character->Inventory)) {
            return $res->warning('Este personagem contém itens, retire os itens antes de anunciar.')->back();
        }

        // Altera o CtlCode para 1 para ocultar o personagem na seleção do jogo
        $character->CtlCode = 1;
        $character->save();

        auth()->market_characters()->create([
            'character_name' => $character->Name,
            'price'          => $req->price,
        ]);

        return $res->success('Personagem anunciado com sucesso!')->back();
    }

    /**
     * Cancela o anúncio e devolve o personagem para a conta
     *
     * @param request $req
     * @param responder $res
     */
    public function remove_ads(request $req, responder $res)
    {
        $marketCharacter = auth()->market_characters()->with('character')->find($req->id);

        if (!$marketCharacter) {
            return $res->error('Não encontramos esse personagem. Ele pode ter sido vendido recentemente.')->back();
        }

        $marketCharacter->character->CtlCode = 0;
        $marketCharacter->character->save();

        $marketCharacter->delete();

        return $res->success('Personagem removido da venda com sucesso!')->back();
    }

    /**
     * Verifica se o inventário possui itens reais ignorando os hex vazios padrão
     */
    private function verifyInventory($inventory)
    {
        $hex      = bin2hex($inventory);
        $cleanHex = str_replace(['ffffffffff', '0000000000000000000000', 'f', 'F', '0'], '', $hex);

        if (!empty($cleanHex)) {
            return true;
        }

        return false;
    }

    private function hide(object $model, array $keys): void
    {
        try {
            $property = new \ReflectionProperty($model, 'hidden');
            $property->setAccessible(true);
            $current = (array) $property->getValue($model);
            $property->setValue($model, array_values(array_unique([...$current, ...$keys])));
        } catch (\Throwable) {
        }
    }
}
