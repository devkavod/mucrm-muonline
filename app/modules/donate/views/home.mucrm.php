<div class="bg-zinc-950 text-zinc-400">
    <?= view('components.web.title', ['title' => 'Doações']) ?>

    <div class="p-4 max-w-3xl mx-auto space-y-6" x-data="{ isLoading: false }">
        <?php if(config('user.donation.mp_token')): ?>
            <?php if (logged()): ?>
            <div class="bg-zinc-900/50 border border-zinc-800 rounded-xl p-6">
                <?= view('components.web.alert-message') ?>

                <form
                    action="<?= e(to('plugin.donate.store')) ?>"
                    method="post"
                    x-data="{
                    isLoading: false,
                    @withFlash('mp_url')
                        init() { window.location.href = '<?= e($data) ?>'; }
                    @endwithFlash
                }"
                    @submit="isLoading = true">
                    <?= csrf() ?>

                    <div class="space-y-4">
                        <?= view('components.web.input', [ 'type' => 'number', 'label' => 'Valor da Doação', 'model' => 
                        'amount', 'placeholder' => '0,00' ]) ?>

                        <button
                            type="submit"
                            :disabled="isLoading"
                            class="w-full sm:w-auto px-6 py-3 rounded-xl bg-zinc-100 text-zinc-950 text-sm font-semibold transition-all duration-200 hover:bg-zinc-300 disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2">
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
            <div class="bg-yellow-500/10 border border-yellow-800 rounded-xl p-2">
                <p class="text-center text-yellow-100 text-sm font-semibold flex items-center justify-center gap-2">
                    <i data-lucide="lock" class="size-5"></i>
                    Você precisa estar logado para fazer uma doação
                </p>
            </div>
            <?php endif; ?>
        <?php endif; ?>

        <div class="grid gap-4 sm:grid-cols-2">
            <div class="bg-zinc-900 border border-zinc-800 rounded-xl p-5 transition-hover hover:border-zinc-700">
                <h3 class="text-base font-semibold text-zinc-100 flex items-center gap-2">
                    <i data-lucide="shield-check" class="w-4 h-4 text-zinc-400"></i>
                    Destino da doação
                </h3>
                <p class="mt-3 text-sm leading-relaxed text-zinc-500">
                    Sua contribuição é utilizada exclusivamente para a manutenção do servidor, garantindo estabilidade, proteção DDoS e novos conteúdos mensais.
                </p>
            </div>

            <div class="bg-zinc-900 border border-zinc-800 rounded-xl p-5 transition-hover hover:border-zinc-700">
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
