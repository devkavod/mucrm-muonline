<?php

namespace MUCRM\modules\hall_fame\strategies;

use MUCRM\modules\account\models\guild;

/**
 * Ranking de guilds por uma coluna da tabela Guild (ex.: G_Score), com o avatar do mestre.
 */
class guild_ranking_strategy implements ranking_strategy_interface
{
    /** As $limit primeiras guilds por $ranking['column']. */
    public function fetch(array $ranking, int $limit): array
    {
        $column = $ranking['column'];

        $rows = guild::query()
            ->select("G_Name as name, G_Master as master, G_Mark as mark, Character.Avatar as avatar, {$column} as score")
            ->join("Character", "Character.Name", "=", "Guild.G_Master")
            ->order_by($column, "DESC")
            ->limit($limit)
            ->get();

        return $rows->map(fn ($row) => [
            "guild"  => $row->name,
            "master" => $row->master,
            "avatar" => avatar($row->avatar),
            "gmark"  => $row->mark,
            "score"  => $row->score,
            "type"   => 'guild',
            "tag"    => ucfirst($ranking['tag']),
            "title"  => $ranking['title'],
        ])->get_items();
    }
}
