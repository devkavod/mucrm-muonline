
<section
    x-data="rouletteCase({
        prizes: <?= e(json_encode($prizesPayload)) ?>,
        spinUrl: '<?= e($spinUrl) ?>',
        csrf: '<?= e(session()->token()) ?>',
        cost: <?= e((int) $cost) ?>,
        balance: <?= e((int) $balance) ?>,
        coinName: <?= e(json_encode($coinName, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT)) ?>,
        loggedIn: <?= e(auth_check() ? 'true' : 'false') ?>
    })"
    class="overflow-hidden rounded-xl border border-white/10 bg-[#151619] font-sans text-[#EDEAE6]">

    <div class="border-b border-white/10 bg-[#1C1D21] px-5 py-4 sm:px-6">

        <?= view('_components.web.title', ['title' => 'Roleta da Sorte']) ?>

        <p class="mt-2 text-xs leading-5 text-[#969398]">
            Abra uma caixa e descubra qual prêmio será seu em <?= e(config('app.server.name')) ?>.
        </p>

    </div>

    <div class="space-y-6 p-4 sm:p-6">

        <?= view('_components.web.alert-message') ?>

        <div class="grid grid-cols-2 gap-2">

            <div class="rounded-lg border border-white/10 bg-[#1C1D21] p-4">

                <p class="text-xs font-semibold uppercase tracking-wide text-[#A7A0A0]">
                    Custo por abertura
                </p>

                <p class="mt-3 break-words text-lg font-bold tabular-nums text-[#E8C294]">
                    <span x-text="cost.toLocaleString('pt-BR')">0</span>
                </p>

                <p class="mt-1 truncate text-xs font-medium text-[#B9A48A]" x-text="coinName"></p>

            </div>

            <div class="rounded-lg border border-white/10 bg-[#1C1D21] p-4">

                <?php if (auth_check()): ?>

                    <p class="text-xs font-semibold uppercase tracking-wide text-[#A7A0A0]">
                        Seu saldo
                    </p>

                    <p class="mt-3 break-words text-lg font-bold tabular-nums text-[#F0ECE7]">
                        <span x-text="balance.toLocaleString('pt-BR')">0</span>
                    </p>

                    <p class="mt-1 truncate text-xs font-medium text-[#A7A0A0]" x-text="coinName"></p>

                <?php else: ?>

                    <p class="text-xs font-semibold uppercase tracking-wide text-[#A7A0A0]">
                        Sua conta
                    </p>

                    <p class="mt-3 text-sm font-bold text-[#D4C1A9]">
                        Não conectado
                    </p>

                    <p class="mt-1 text-xs leading-5 text-[#969398]">
                        Faça login para participar.
                    </p>

                <?php endif; ?>

            </div>

        </div>

        <div class="overflow-hidden rounded-lg border border-white/10 bg-[#1C1D21]">

            <div class="border-b border-white/10 bg-[#222327] px-4 py-4 text-center">

                <p class="text-xs font-semibold uppercase tracking-wide text-[#C49B6B]">
                    Sua próxima recompensa
                </p>

                <h2 class="mt-2 text-lg font-bold tracking-tight text-[#F0ECE7]">
                    Abra sua caixa da sorte
                </h2>

                <p class="mt-2 text-xs leading-5 text-[#969398]">
                    O indicador central mostrará o prêmio sorteado.
                </p>

            </div>

            <div class="px-3 py-6 sm:px-6 sm:py-8">

                <div class="relative mx-auto max-w-lg overflow-hidden rounded-md border border-[#3D352B] bg-[#101114] py-6"
                    x-ref="viewport"
                    style="mask-image: linear-gradient(to right, transparent, black 12%, black 88%, transparent); -webkit-mask-image: linear-gradient(to right, transparent, black 12%, black 88%, transparent);">

                    <div class="pointer-events-none absolute inset-y-0 left-1/2 z-20 w-0.5 -translate-x-1/2 bg-[#C49B6B]">

                        <div class="absolute -top-1 left-1/2 h-0 w-0 -translate-x-1/2 border-l-[6px] border-r-[6px] border-t-[8px] border-l-transparent border-r-transparent border-t-[#C49B6B]"></div>

                        <div class="absolute -bottom-1 left-1/2 h-0 w-0 -translate-x-1/2 border-b-[8px] border-l-[6px] border-r-[6px] border-b-[#C49B6B] border-l-transparent border-r-transparent"></div>

                    </div>

                    <div class="flex will-change-transform"
                        :style="`transform: translateX(${offset}px); transition: ${spinning ? 'transform 6s cubic-bezier(0.12, 0.75, 0.08, 1)' : 'none'};`"
                        @transitionend="onSpinEnd($event)">

                        <template x-for="(item, idx) in reel" :key="idx + '-' + item.id">

                            <div class="relative mx-1.5 flex h-[140px] w-[110px] shrink-0 flex-col items-center justify-end overflow-hidden rounded-md border border-black/40"
                                :class="rarityClass(item.rarity)">

                                <div class="absolute inset-0 opacity-20"
                                    :class="rarityGlow(item.rarity)"></div>

                                <div class="relative z-10 flex w-full flex-1 items-center justify-center p-3">

                                    <img :src="item.image || '<?= e(src('images/icon.png')) ?>'"
                                        :alt="item.name"
                                        class="max-h-20 max-w-full object-contain" />

                                </div>

                                <div class="relative z-10 h-1.5 w-full"
                                    :class="rarityBar(item.rarity)"></div>

                            </div>

                        </template>

                    </div>

                </div>

                <div class="mt-6 flex flex-col items-center gap-3">

                    <button type="button"
                        @click="spin()"
                        :disabled="busy || spinning || !loggedIn || prizes.length === 0"
                        class="inline-flex min-h-12 w-full max-w-xs cursor-pointer items-center justify-center rounded-md border border-[#C39B6B] bg-[#BD9564] px-8 py-3 text-sm font-bold text-[#171411] transition-colors hover:border-[#E0B986] hover:bg-[#D4AE7D] disabled:cursor-not-allowed disabled:border-white/10 disabled:bg-[#34353B] disabled:text-[#858087]">

                        <span x-show="!busy && !spinning">
                            Abrir caixa
                        </span>

                        <span x-show="busy && !spinning" x-cloak>
                            Sorteando...
                        </span>

                        <span x-show="spinning" x-cloak>
                            Abrindo caixa...
                        </span>

                    </button>

                    <p class="max-w-md text-center text-xs font-medium leading-6"
                        :class="messageError ? 'text-red-400' : 'text-[#C6A078]'"
                        x-text="message"></p>

                    <?php if (!auth_check()): ?>

                        <a href="<?= e(to('user.auth')) ?>"
                            class="text-xs font-semibold text-[#C49B6B] transition-colors hover:text-[#E8C294]">
                            Acessar minha conta
                        </a>

                    <?php endif; ?>

                </div>

            </div>

        </div>

        <div>

            <div class="mb-4 flex flex-wrap items-center justify-between gap-3">

                <div>

                    <h3 class="text-sm font-bold text-[#F0ECE7]">
                        Possíveis prêmios
                    </h3>

                    <p class="mt-1 text-xs leading-5 text-[#969398]">
                        Conheça os itens e recompensas disponíveis na roleta.
                    </p>

                </div>

                <?php if ($prizes->is_not_empty()): ?>

                    <span class="rounded-md border border-[#71583C] bg-[#29241F] px-3 py-2 text-xs font-semibold text-[#D6AF80]">
                        <?= e(count($prizes)) ?> prêmios
                    </span>

                <?php endif; ?>

            </div>

            <?php if ($prizes->is_not_empty()): ?>

                <div class="grid grid-cols-2 gap-2 sm:grid-cols-3 lg:grid-cols-5">

                    <?php foreach ($prizes as $prize): ?>

                        <?php
                        $rarityColor = match ($prize->rarity) {
                            'gold' => 'text-amber-400',
                            'red' => 'text-red-400',
                            'pink' => 'text-pink-400',
                            'purple' => 'text-purple-400',
                            default => 'text-stone-400',
                        };

                        $rarityBorder = match ($prize->rarity) {
                            'gold' => 'border-amber-800/50 hover:border-amber-500/60',
                            'red' => 'border-red-900/50 hover:border-red-500/60',
                            'pink' => 'border-pink-900/50 hover:border-pink-500/60',
                            'purple' => 'border-purple-900/50 hover:border-purple-500/60',
                            default => 'border-stone-900/50 hover:border-stone-500/60',
                        };
                        ?>

                        <div class="group flex min-w-0 flex-col items-center rounded-lg border bg-[#1C1D21] p-3 text-center transition-colors <?= $rarityBorder ?>">

                            <div class="mb-3 flex size-20 items-center justify-center rounded-md border border-white/10 bg-[#101114] p-2">

                                <?php if ($prize->type === 'item' && $prize->proto && $prize->proto->image): ?>

                                    <img src="<?= e(item_image($prize->proto->image)) ?>"
                                        alt="<?= e($prize->name) ?>"
                                        class="max-h-full max-w-full object-contain" />

                                <?php elseif ($prize->image): ?>

                                    <img src="<?= e(src('platform/roulette/' . $prize->image)) ?>"
                                        alt="<?= e($prize->name) ?>"
                                        class="max-h-full max-w-full object-contain" />

                                <?php else: ?>

                                    <img src="<?= e(src('images/icon.png')) ?>"
                                        alt="<?= e($prize->name) ?>"
                                        class="max-h-full max-w-full object-contain opacity-50" />

                                <?php endif; ?>

                            </div>

                            <h4 class="line-clamp-2 min-h-10 w-full break-words text-xs font-bold leading-5 text-[#EDE8E2]">
                                <?= e($prize->name) ?>
                            </h4>

                            <div class="mt-3 flex w-full justify-center border-t border-white/10 pt-3">

                                <span class="text-xs font-bold uppercase tracking-wide <?= $rarityColor ?>">
                                    <?= e($prize->rarity) ?>
                                </span>

                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="rounded-lg border border-white/10 bg-[#1C1D21] px-5 py-12 text-center">

                    <h3 class="text-sm font-semibold text-[#D5D0CB]">
                        Nenhum prêmio disponível
                    </h3>

                    <p class="mt-2 text-xs leading-5 text-[#918D91]">
                        Ainda não existem recompensas configuradas para esta roleta.
                    </p>

                </div>

            <?php endif; ?>

        </div>

    </div>

</section>

<?php plug_script('roulette', 'js/script.js'); ?>
