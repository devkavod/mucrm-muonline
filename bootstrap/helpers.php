<?php

/**
 * Retorna o avatar do usuário, caso não existe retorna o default.
 * Uso: avatar(caminho da imagem)
 *
 * @param string|null $imagem
 * @return string
 */
function avatar(?string $imagem): string
{
    return (!empty($imagem)) ? asset("platform/avatar/{$imagem}") : asset("platform/avatar/no-avatar.png");
}

/**
 * Retorna o emblema da guild.
 * Uso: mark(hexa da guild)
 *
 * @param string|null $hexa
 * @return string
 */
function mark(string $hexa, int $size): string
{
    if (class_exists(\MUCRM\shared\services\guild_mark::class)) {
        return \MUCRM\shared\services\guild_mark::get($hexa, $size);
    }

    return asset('platform/guildmark/default.gif');
}

/**
 * Retorna a imagem do item.
 * Uso: item_image(id do item)
 *
 * @param string|null $imagem
 * @return string
 */
function item_image(?string $imagem): string
{
    return (!empty($imagem)) ? asset("platform/items/{$imagem}") : asset("plataform/items/no-photo.png");
}

/**
 * Nome de exibição do item (Fenrir usa Protection/Destruction/Illusion do hex).
 */
function item_display_name(?string $baseName, array $details = []): string
{
    if (!empty($details['is_fenrir'])) {
        return \MUCRM\shared\services\vault\support\item_identity::fenrirLabel(
            (string) ($details['fenrir_type'] ?? 'red')
        );
    }

    return $baseName ?: 'Item';
}

/**
 * Renderiza uma linha do tooltip de item já colorida conforme o tipo da opção.
 * Uso: itemTooltipLine($texto, $chave, $itemEhExcelente)
 *
 * @param string $text Texto da opção.
 * @param string $key Chave retornada pelo ItemTooltipBuilder.
 * @param bool $isExcellent Se o item possui opções excelentes.
 * @return string
 */
function item_tooltip_line(string $text, string $key, bool $isExcellent = false): string
{
    $line = htmlspecialchars($text, ENT_QUOTES, 'UTF-8');

    if (str_starts_with($key, 'fenrir_type')) {
        $color = match ($key) {
            'fenrir_type_golden' => 'text-yellow-400',
            'fenrir_type_black'  => 'text-zinc-300',
            'fenrir_type_blue'   => 'text-blue-400',
            default              => 'text-red-400',
        };

        return '<p class="' . $color . ' font-bold tracking-wide">' . $line . '</p>';
    }

    $class = match (true) {
        $key === 'fenrir_stats'                           => 'text-orange-300 font-semibold',
        $key === 'wing_stats'                             => 'text-zinc-200',
        $key === 'skill'                                  => 'text-zinc-200 font-semibold',
        $key === 'attack_power'                           => 'text-zinc-200',
        $key === 'ancient_header'                         => 'text-yellow-500 font-bold mt-2 mb-0.5 text-xs tracking-wider',
        $key === 'ancient_options'                        => 'text-cyan-300 font-medium',
        $key === 'harmony'                                => 'text-fuchsia-400 font-semibold',
        $key === 'options_380'                            => 'text-amber-300 font-semibold',
        $key === 'quantity'                               => 'text-[#d4af37] font-bold',
        in_array($key, ['sockets', 'bonus_socket'], true) => 'text-emerald-400 font-semibold',
        $key === 'class_requirements'                     => 'text-red-400 mt-1',
        $key === 'excellent'                              => 'text-blue-400 font-semibold',
        $key === 'luck'                                   => 'text-blue-400 font-semibold',
        $isExcellent && $key === 'additional'             => 'text-blue-400 font-semibold',
        default                                           => 'text-zinc-300',
    };

    return '<p class="' . $class . '">' . $line . '</p>';
}

/**
 * Summary of getStaffs
 * @return array{name: mixed, status: string[]}
 */
function get_staffs()
{
    $staffs = \MUCRM\modules\account\models\character::get_staffs();

    foreach ($staffs as $staff) {
        $staff_list[] = [
            'name'   => $staff->Name,
            'status' => $staff->ConnectStat == 1 && $staff->Name === $staff->GameIDC ? 'online' : 'offline',
        ];
    }

    return $staff_list ?? [];
}

/**
 * Retorna a quantidade de contas online.
 * Uso: get_accounts_online()
 *
 * @return array
 */
function get_accounts_online(): array
{
    $accountsOnline = \MUCRM\modules\account\models\memb_stat::query()
        ->select('ServerName', 'COUNT(*) as online')
        ->where('ConnectStat', 1)
        ->group_by('ServerName')
        ->get();

    $servers = [];

    foreach ($accountsOnline as $accountOnline) {
        $servers[$accountOnline->ServerName] = $accountOnline->online;
    }

    return $servers;
}
