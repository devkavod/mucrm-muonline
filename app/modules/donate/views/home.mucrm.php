<div class="bg-zinc-950 text-zinc-400">
    <div class="p-2 border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent flex items-center justify-between">
        <?= view('_components.web.title', ['title' => 'Doações']) ?>
    </div>

    <div class="p-4 space-y-6">
        <?php if (config('user.donation.mp_token')): ?>
            <?php if (logged()): ?>
                <?php
                    $mpUrl = flash('mp_url', '');
                    $mpUrl = is_string($mpUrl) ? $mpUrl : '';
                ?>
                <div class="bg-zinc-900/50 border border-zinc-800  rounded p-6">

                    <?= view('_components.web.alert-message') ?>

                    <form
                        action="<?= e(to('plugin.donate.store')) ?>"
                        method="post"
                        x-data="{ isLoading: false }"
                        <?php if ($mpUrl !== ''): ?>
                            x-init='window.location.href = <?= json_encode($mpUrl, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP) ?>'
                        <?php endif; ?>
                        @submit="isLoading = true">
                        <?= csrf() ?>

                        <div class="space-y-4">
                            <?= view('_components.web.input', ['type' => 'number', 'label' => 'Valor da Doação', 'model' => 'amount', 'placeholder' => '0,00']) ?>

                            <button
                                type="submit"
                                :disabled="isLoading"
                                class="group relative rounded flex items-center justify-center px-4 py-2 bg-gradient-to-r from-blue-700/50 
    via-blue-800/50 to-blue-900/50 hover:from-blue-600/50 hover:via-blue-700/50 hover:to-blue-800/50 border 
    border-blue-500/50 hover:border-blue-400/50 text-white text-xs font-bold uppercase tracking-wider transition-all duration-200 cursor-pointer overflow-hidden select-none">
                                <template x-if="!isLoading">
                                    <div class="flex items-center gap-2">
                                        <i data-lucide="heart" class="w-4 h-4"></i>
                                        <span>Confirmar Doação</span>
                                    </div>
                                </template>

                                <template x-if="isLoading">
                                    <div class="flex items-center gap-2">
                                        <i data-lucide="loader-2" class="w-4 h-4 animate-spin"></i>
                                        <span>Processando...</span>
                                    </div>
                                </template>
                            </button>
                        </div>
                    </form>
                </div>
            <?php else: ?>
                <div class="bg-yellow-500/10 border border-yellow-800  rounded p-2">
                    <p class="text-center text-yellow-100 text-sm font-semibold flex items-center justify-center gap-2">
                        <i data-lucide="lock" class="size-5"></i>
                        Você precisa estar logado para fazer uma doação
                    </p>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <div class="grid gap-4 sm:grid-cols-2">
            <div class="bg-zinc-900 border border-zinc-800  rounded p-5 transition-hover hover:border-zinc-700">
                <h3 class="text-base font-semibold text-zinc-100 flex items-center gap-2">
                    <i data-lucide="shield-check" class="w-4 h-4 text-zinc-400"></i>
                    Destino da doação
                </h3>
                <p class="mt-3 text-sm leading-relaxed text-zinc-500">
                    Sua contribuição é utilizada exclusivamente para a manutenção do servidor, garantindo estabilidade, proteção DDoS e novos conteúdos mensais.
                </p>
            </div>

            <div class="bg-zinc-900 border border-zinc-800  rounded p-5 transition-hover hover:border-zinc-700">
                <h3 class="text-base font-semibold text-zinc-100 flex items-center gap-2">
                    <i data-lucide="gem" class="w-4 h-4 text-zinc-400"></i>
                    Vantagens VIP
                </h3>
                <p class="mt-3 text-sm leading-relaxed text-zinc-500">
                    Ao contribuir, você recebe créditos automaticamente em sua conta, que podem ser trocados por itens cosméticos e pacotes de experiência.
                </p>
            </div>
        </div>
    </div>
</div>
