<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\http\web\handlers;

use DateTimeImmutable;
use MUCRM\http\handler;
use MUCRM\modules\account\models\{character, guild};
use MUCRM\shared\services\platform_cache;

/**
 * Página de eventos (/events) e cálculo dos horários.
 *
 * Lê config events (diários e semanais) e calcula próximas ocorrências e agenda; os métodos
 * estáticos também alimentam a home.
 */
class events_handler extends handler
{
    protected string $layout = "_layouts.app";

    /** Minutos que um evento fica "em andamento" quando o config não informa `duration`. */
    private const DEFAULT_DURATION = 10;

    /**
     * Exibe o calendário completo dos eventos automáticos.
     *
     * @return mixed
     */
    public function index()
    {
        $schedule = self::schedule();
        $timeline = self::timeline();

        return $this->view("events", compact('schedule', 'timeline'))->title('Calendário de Eventos');
    }

    /**
     * Cada evento ativo com todas as suas ocorrências de hoje em diante (até 7 dias),
     * para a página montar a lista e trocar sozinha para o próximo horário quando um passar.
     *
     * @return list<array{name: string, type: string, days: list<int>, times: list<string>, occurrences: list<array{t: int, time: string, date: string, dow: int}>}>
     */
    public static function timeline(): array
    {
        $today = (new DateTimeImmutable('now'))->setTime(0, 0);
        $list  = [];

        foreach (['daily', 'weekly'] as $type) {
            foreach (self::active_events($type) as $event) {
                $occurrences = [];

                for ($offset = 0; $offset <= ($type === 'daily' ? 1 : 7); $offset++) {
                    $date = $today->modify('+' . $offset . ' day');

                    if ($type === 'weekly' && !in_array((int) $date->format('w'), $event['days'], true)) {
                        continue;
                    }

                    foreach ($event['times'] as $time) {
                        [$hours, $minutes] = array_map('intval', explode(':', $time));
                        $start             = $date->setTime($hours, $minutes);

                        $occurrences[] = ['t' => $start->getTimestamp(), 'time' => $time, 'date' => $start->format('Y-m-d'), 'dow' => (int) $start->format('w')];
                    }
                }

                $list[] = ['name' => $event['name'], 'type' => $type, 'days' => $event['days'], 'times' => $event['times'], 'occurrences' => $occurrences];
            }
        }

        return $list;
    }

    /**
     * Próximas ocorrências (diárias e semanais) em ordem cronológica,
     * incluindo as que ainda estão em andamento.
     *
     * @return list<array{name: string, image: string, time: string, day: string, starts_at: int, duration: int, type: string}>
     */
    public static function upcoming(int $limit = 15): array
    {
        $now   = new DateTimeImmutable('now');
        $today = $now->setTime(0, 0);
        $items = [];

        foreach (self::active_events('daily') as $event) {
            foreach ([0, 1] as $offset) {
                $date = $today->modify('+' . $offset . ' day');

                foreach ($event['times'] as $time) {
                    $items[] = self::occurrence($event, $date, $time, 'daily');
                }
            }
        }

        foreach (self::active_events('weekly') as $event) {
            for ($offset = 0; $offset <= 7; $offset++) {
                $date = $today->modify('+' . $offset . ' day');

                if (!in_array((int) $date->format('w'), $event['days'], true)) {
                    continue;
                }

                foreach ($event['times'] as $time) {
                    $items[] = self::occurrence($event, $date, $time, 'weekly');
                }
            }
        }

        $timestamp = $now->getTimestamp();
        $items     = array_filter($items, static fn(array $item): bool => $item['starts_at'] + $item['duration'] > $timestamp);

        usort($items, static fn(array $a, array $b): int => $a['starts_at'] <=> $b['starts_at']);

        return array_slice(array_values($items), 0, $limit);
    }

    /**
     * Dados de UM evento de config/events_custom.php (título, dica e vencedores com avatar/escudo).
     * Só devolve informação: o card é escrito à mão na view, que chama champion('chave') para preencher.
     * Chave que não existe no config volta com os vencedores vazios.
     *
     * @return array{title: string, hint: string, type: string, winners: list<array{name: string, found: bool, avatar: ?string, gmark: ?string, guild: ?string}>}
     */
    public static function champion(string $key): array
    {
        $event = (array) config('events_custom.' . $key, []);
        $type  = ($event['type'] ?? 'char') === 'guild' ? 'guild' : 'char';
        $names = isset($event['names']) ? (array) $event['names'] : [$event['name'] ?? ''];

        /* Uma vaga por posição de 'names'; vaga vazia mostra "A definir". */
        $winners = [];

        foreach ($names as $name) {
            $name      = trim((string) $name);
            $details   = $name === '' ? ['avatar' => null, 'gmark' => null, 'guild' => null] : self::champion_details($type, $name);
            $winners[] = ['name' => $name, 'found' => $name !== '' && ($type === 'guild' ? $details['guild'] !== null : $details['avatar'] !== null)] + $details;
        }

        return [
            'title'   => (string) ($event['title'] ?? ''),
            'hint'    => (string) ($event['hint'] ?? ''),
            'type'    => $type,
            'winners' => $winners,
        ];
    }

    /**
     * @return array{avatar: ?string, gmark: ?string, guild: ?string}
     */
    private static function champion_details(string $type, string $name): array
    {
        return platform_cache::remember('home_rankings', 'champion_' . $type . '_' . md5($name), static function () use ($type, $name): array {
            try {
                if ($type === 'guild') {
                    $row = guild::query()->select('G_Name as name, G_Mark as mark')->where('G_Name', $name)->first();

                    return ['avatar' => null, 'gmark' => $row->mark ?? null, 'guild' => $row->name ?? null];
                }

                $row = character::query()
                    ->select('Character.Avatar as avatar, Guild.G_Name as guild, Guild.G_Mark as gmark')
                    ->left_join('GuildMember', 'GuildMember.Name', '=', 'Character.Name')
                    ->left_join('Guild', 'Guild.G_Name', '=', 'GuildMember.G_Name')
                    ->where('Character.Name', $name)
                    ->first();

                return ['avatar' => $row ? avatar($row->avatar) : null, 'gmark' => $row->gmark ?? null, 'guild' => $row->guild ?? null];
            } catch (\Throwable $e) {
                return ['avatar' => null, 'gmark' => null, 'guild' => null];
            }
        });
    }

    /**
     * Eventos ativos agrupados por tipo, com o próximo horário de cada um.
     *
     * @return array{daily: list<array<string, mixed>>, weekly: list<array<string, mixed>>}
     */
    public static function schedule(): array
    {
        $next = [];

        foreach (self::upcoming(PHP_INT_MAX) as $item) {
            $next[$item['type'] . ':' . $item['name']] ??= $item;
        }

        $schedule = ['daily' => [], 'weekly' => []];

        foreach (array_keys($schedule) as $type) {
            foreach (self::active_events($type) as $event) {
                $event['next']     = $next[$type . ':' . $event['name']] ?? null;
                $schedule[$type][] = $event;
            }
        }

        return $schedule;
    }

    /**
     * Eventos ativos do config já normalizados.
     *
     * @return list<array{name: string, image: string, times: list<string>, days: list<int>, duration: int}>
     */
    private static function active_events(string $type): array
    {
        $events = [];

        foreach ((array) config('events.' . $type, []) as $event) {
            if (!is_array($event) || ($event['active'] ?? true) === false) {
                continue;
            }

            $times = [];

            foreach ((array) ($event['times'] ?? []) as $time) {
                if (preg_match('/^(\d{1,2}):(\d{2})$/', trim((string) $time), $match) && (int) $match[1] < 24 && (int) $match[2] < 60) {
                    $times[] = sprintf('%02d:%02d', (int) $match[1], (int) $match[2]);
                }
            }

            $times = array_values(array_unique($times));

            $days = array_values(array_unique(array_map('intval', (array) ($event['days'] ?? []))));

            if (!$times || ($type === 'weekly' && !$days)) {
                continue;
            }

            sort($times);
            sort($days);

            $events[] = [
                'name'     => (string) ($event['name'] ?? ''),
                'image'    => (string) ($event['image'] ?? ''),
                'times'    => $times,
                'days'     => $days,
                'duration' => max(1, (int) ($event['duration'] ?? self::DEFAULT_DURATION)) * 60,
            ];
        }

        return $events;
    }

    private static function occurrence(array $event, DateTimeImmutable $date, string $time, string $type): array
    {
        [$hours, $minutes] = array_map('intval', explode(':', $time));

        $start = $date->setTime($hours, $minutes);

        return [
            'name'      => $event['name'],
            'image'     => $event['image'],
            'time'      => $start->format('H:i'),
            'day'       => $start->format('w'),
            'starts_at' => $start->getTimestamp(),
            'duration'  => $event['duration'],
            'type'      => $type,
        ];
    }
}
