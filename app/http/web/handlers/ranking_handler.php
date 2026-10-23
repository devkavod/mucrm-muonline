<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\http\web\handlers;

use config;

use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;
use MUCRM\modules\account\models\{Guild, character};
use MUCRM\shared\services\platform_cache;

class ranking_handler extends handler
{
    protected string $layout = "_layouts.app";

    /**
     * Exibe a página principal de rankings.
     *
     * @return mixed
     */
    public function index()
    {
        $this->title('Ranking');

        return $this->inertia('Rankings', [
            'boards' => $this->boards(),
            'style'  => (string) config('rankings.geral_stats.style', 'box'),
            'active' => '',
        ]);
    }

    /**
     * Exibe um ranking específico com base no slug.
     *
     * @param request $req
     * @param responder $res
     * @param string $slug
     * @return mixed
     */
    public function show(request $req, responder $res, string $slug)
    {
        $config = config::get("rankings.geral_stats");

        if (!$config || !($config['enable'] ?? false)) {
            return $res->to("rankings");
        }

        $targetRanking = current(array_filter($config['rankings'], fn ($item) => isset($item['slug']) && $item['slug'] === $slug));

        if (empty($targetRanking)) {
            return $res->to("rankings");
        }

        $this->title((string) ($targetRanking['title'] ?? 'Ranking'));

        return $this->inertia('Rankings', [
            'boards' => $this->boards(),
            'style'  => (string) config('rankings.geral_stats.style', 'box'),
            'active' => $slug,
        ]);
    }

    /**
     * Todos os rankings da página, com a marca já em SVG.
     *
     * @return list<array<string, mixed>>
     */
    private function boards(): array
    {
        $config = config::get('rankings.geral_stats') ?: [];
        $boards = [];

        foreach ($config['rankings'] ?? [] as $item) {
            if (!is_array($item)) {
                continue;
            }

            try {
                $generated = self::generateRankings((int) ($config['limit'] ?? 5), $item);
            } catch (\Throwable) {
                $boards[] = [
                    'title'    => (string) ($item['title'] ?? ''),
                    'tag'      => ucfirst((string) ($item['tag'] ?? '')),
                    'slug'     => (string) ($item['slug'] ?? ''),
                    'rankings' => [],
                ];

                continue;
            }
            $rows      = [];

            foreach ($generated['rankings'] ?? [] as $row) {
                if (!is_array($row)) {
                    continue;
                }

                $mark = $row['gmark'] ?? null;
                unset($row['gmark']);

                if (is_string($mark) && $mark !== '' && function_exists('mark')) {
                    $row['mark'] = mark($mark, 64);
                }

                $rows[] = $row;
            }

            $boards[] = [
                'title'    => $generated['title'] ?? ($item['title'] ?? ''),
                'tag'      => $generated['tag'] ?? '',
                'slug'     => (string) ($item['slug'] ?? ''),
                'rankings' => $rows,
            ];
        }

        return $boards;
    }

    /**
     * Gera os dados do ranking solicitado com base na configuração.
     *
     * @param int $limit
     * @param array $ranking
     * @return array
     */
    private static function generateRankings(int $limit = 5, array $ranking): array
    {
        $slug = (string) ($ranking['slug'] ?? $ranking['column'] ?? 'default');

        return platform_cache::remember('rankings', "{$slug}:{$limit}", function () use ($limit, $ranking) {
            $table      = $ranking['table'];
            $column     = $ranking['column'];
            $setRanking = [];

            if ($table === 'Character') {
                $rows = character::select("Character.Name as name, Character.cLevel as level, Character.Strength as strength,
             Character.Class as class, Character.Avatar as avatar, Guild.G_Name as guild, Guild.G_Mark as gmark, Character.{$column} as score")
                    ->left_join("GuildMember", "GuildMember.Name", "=", "Character.Name")
                    ->left_join("Guild", "Guild.G_Name", "=", "GuildMember.G_Name")
                    ->where("Character.CtlCode", 0)
                    ->order_by("Character.{$column}", "DESC")
                    ->limit($limit)
                    ->get();
            } elseif ($table === 'Guild') {
                $rows = guild::select("G_Name as name, G_Master as master, G_Mark as mark, Character.Avatar as avatar, {$column} as score")
                    ->join("Character", "Character.Name", "=", "Guild.G_Master")
                    ->order_by($column, "DESC")
                    ->limit($limit)
                    ->get();
            } else {
                $rows = character::select("Character.Name as name, Character.cLevel as level, Character.Class as class, Character.Avatar, Guild.G_Name as guild, Guild.G_Mark as gmark, r.{$column} as score")
                    ->join($table . " as r", "r.Name", "=", "Character.Name")
                    ->left_join("GuildMember", "GuildMember.Name", "=", "Character.Name")
                    ->left_join("Guild", "Guild.G_Name", "=", "GuildMember.G_Name")
                    ->where("Character.CtlCode", 0)
                    ->order_by("r.{$column}", "DESC")
                    ->limit($limit)
                    ->get();
            }

            foreach ($rows as $index => $row) {
                if ($table === 'Guild') {
                    $setRanking[] = array_merge(['count' => $index + 1], self::mapGuildData($row));
                } else {
                    $setRanking[] = array_merge(['count' => $index + 1], self::mapCharData($row));
                }
            }

            return [
                'title'    => $ranking['title'],
                "tag"      => ucfirst($ranking['tag']),
                'rankings' => $setRanking,
            ];
        });
    }

    /**
     * Mapeia os dados do banco para o formato de ranking de personagens.
     *
     * @param object $row
     * @return array
     */
    private static function mapCharData($row)
    {
        return [
            "name"   => $row->name,
            "level"  => $row->level,
            "avatar" => avatar($row->avatar),
            "guild"  => $row->guild ?? null,
            "gmark"  => $row->gmark,
            "score"  => $row->score,
            "class"  => $row->class,
            "type"   => 'char',
            "strength" => $row->strength
        ];
    }

    /**
     * Mapeia os dados do banco para o formato de ranking de guildas.
     *
     * @param object $row
     * @return array
     */
    private static function mapGuildData($row)
    {
        return [
            "guild"  => $row->name,
            "master" => $row->master,
            "avatar" => avatar($row->avatar),
            "gmark"  => $row->mark,
            "score"  => $row->score,
            "type"   => 'guild',
        ];
    }
}
