<?php

namespace MUCRM\modules\hall_fame\strategies;

use MUCRM\modules\account\models\character;

/**
 * Ranking por uma coluna da tabela Character (resets, nível…), com guild e avatar.
 */
class character_ranking_strategy implements ranking_strategy_interface
{
    /** Os $limit primeiros por $ranking['column']. */
    public function fetch(array $ranking, int $limit): array
    {
        $column = $ranking['column'];

        $rows = character::query()
            ->select("Character.Name as name, Character.cLevel as level, Character.Avatar as avatar, Guild.G_Name as guild, Guild.G_Mark as gmark, Character.{$column} as score")
            ->left_join("GuildMember", "GuildMember.Name", "=", "Character.Name")
            ->left_join("Guild", "Guild.G_Name", "=", "GuildMember.G_Name")
            ->where("CtlCode", 0)
            ->order_by($column, "DESC")
            ->limit($limit)
            ->get();

        return $rows->map(fn ($row) => [
            "name"   => $row->name,
            "level"  => $row->level,
            "avatar" => avatar($row->avatar),
            "guild"  => $row->guild ?? null,
            "gmark"  => $row->gmark,
            "score"  => $row->score,
            "type"   => 'char',
            "tag"    => ucfirst($ranking['tag']),
            "title"  => $ranking['title'],
        ])->get_items();
    }
}
