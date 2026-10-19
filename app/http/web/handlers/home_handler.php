<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\http\web\handlers;

use MUCRM\http\handler;
use MUCRM\modules\account\models\{character};

class home_handler extends handler
{
    protected string $layout = "_layouts.app";

    /**
     * Exibe a página inicial (Home) do site.
     *
     * @return mixed
     */
    public function index()
    {
        $top_class = $this->get_top_class();

        return $this->view("home", compact('top_class'))->title('Início');
    }

    public function players_online()
    {
        $players_online = character::get_players_online();

        return $this->view("players_online", compact('players_online'))->title('Jogadores Online');
    }

    private function get_top_class()
    {
        if (!config('app.top_class.active')) {
            return null;
        }

        $classes = collect([
            'sm' => [0, 1],
            'bk' => [16, 17],
            'fe' => [32, 33],
            'mg' => [48],
            'dl' => [64, 65],
        ]);

        $column_resets = config('user.character.columns_profile.resets');

        return $classes->map(function ($class) use ($column_resets) {
            return character::query()
                ->select('Name, Avatar,Class,' . $column_resets . ' as resets')
                ->where_in('Class', $class)
                ->order_by($column_resets, 'desc')
                ->first();
        });
    }
}
