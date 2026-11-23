<?= view('panels.admin._components.title', ['title' => 'Editar Leilão']) ?>

<div class="relative mt-6 space-y-4" x-data="deleteConfirm()">
    <?= view('panels.admin._components.alert-message') ?>

    <div class="flex flex-wrap gap-2">
        <?= view('panels.admin._components.button-action', ['route' => 'admin.auction', 'label' => 'Voltar', 'icon' => 'arrow-left']) ?>
        <?= view('panels.admin._components.button-action', [
            'route' => 'admin.auction.items', 'params' => ['auction' => $auction->id],
            'label' => 'Itens da premiação', 'icon' => 'package',
        ]) ?>

        <?php if (!in_array($auction->status, ['finished', 'cancelled'], true)): ?>
            <form action="<?= e(to('admin.auction.settle', ['auction' => $auction->id])) ?>" method="POST">
                <?= csrf() ?>
                <button type="submit" @click="confirm($event)"
                    data-confirm-title="Finalizar leilão"
                    data-confirm-message="Ao confirmar, o sistema apura o vencedor, debita as moedas e envia os prêmios. Deseja continuar?"
                    data-confirm-label="Finalizar"
                    class="inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-3 py-2 text-xs font-bold text-white hover:bg-emerald-700">
                    Finalizar leilão
                </button>
            </form>
            <form action="<?= e(to('admin.auction.cancel', ['auction' => $auction->id])) ?>" method="POST">
                <?= csrf() ?>
                <button type="submit" @click="confirm($event)"
                    data-confirm-title="Cancelar leilão"
                    data-confirm-message="Os lances comprometidos serão liberados e o leilão será cancelado. Deseja continuar?"
                    data-confirm-label="Cancelar leilão"
                    class="inline-flex items-center gap-2 rounded-lg bg-amber-500 px-3 py-2 text-xs font-bold text-white hover:bg-amber-600">
                    Cancelar
                </button>
            </form>
        <?php endif; ?>

        <?php if (!$hasBids): ?>
            <form action="<?= e(to('admin.auction.delete', ['auction' => $auction->id])) ?>" method="POST">
                <?= csrf() ?>
                <input type="hidden" name="_method" value="DELETE">
                <button type="submit" @click="confirm($event)"
                    data-confirm-title="Excluir leilão"
                    data-confirm-message="Esta ação não pode ser desfeita. Deseja realmente excluir este leilão?"
                    data-confirm-label="Excluir"
                    class="inline-flex items-center gap-2 rounded-lg bg-red-600 px-3 py-2 text-xs font-bold text-white hover:bg-red-700">
                    Excluir
                </button>
            </form>
        <?php endif; ?>
    </div>

    <form action="<?= e(to('admin.auction.update', ['auction' => $auction->id])) ?>" method="POST" enctype="multipart/form-data"
        class="rounded-lg border border-[#222222] bg-[#0A0A0A] p-4 shadow-sm space-y-4">
        <?= csrf() ?>
        <input type="hidden" name="_method" value="PUT">

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <?= view('panels.admin._components.input', [
                'label' => 'Nome', 'model' => 'name', 'value' => old('name', $auction->name),
            ]) ?>
            <?= view('panels.admin._components.input', [
                'label' => 'Nova imagem', 'model' => 'image', 'type' => 'file', 'value' => '',
            ]) ?>
            <?= view('panels.admin._components.select', [
                'label' => 'Moeda', 'model' => 'coin', 'value' => old('coin', (string) $auction->coin),
                'options' => $coinIds, 'placeholder' => 'Moeda',
            ]) ?>
            <?= view('panels.admin._components.input', [
                'label' => 'Lance mínimo', 'model' => 'min_bid', 'value' => old('min_bid', (string) $auction->min_bid),
            ]) ?>
            <?php
                $endsAtValue = old('ends_at', '');
                if ($endsAtValue === '' && $auction->ends_at) {
                    $endsAtValue = format_date($auction->ends_at, 'Y-m-d\TH:i');
                }
            ?>
            <?= view('panels.admin._components.input', [
                'label' => 'Encerramento', 'model' => 'ends_at', 'type' => 'datetime-local',
                'value' => $endsAtValue,
            ]) ?>
            <?= view('panels.admin._components.select', [
                'label' => 'Status', 'model' => 'status',
                'value' => old('status', in_array($auction->status, ['draft', 'active'], true) ? $auction->status : 'active'),
                'options' => ['draft' => 'Rascunho', 'active' => 'Ativo'], 'placeholder' => 'Status',
            ]) ?>
        </div>

        <div>
            <label class="mb-1 block text-xs font-semibold text-[#A1A1A1]">Descrição</label>
            <textarea name="description" rows="5"
                class="w-full rounded border border-[#222222] px-3 py-2.5 text-sm text-[#FAFAFA] outline-none focus:border-[#3B82F6]"><?= e(old('description', (string) $auction->description)) ?></textarea>
        </div>

        <?php if (!empty($auction->image)): ?>
            <img src="<?= e($auction->image_url()) ?>" alt="" class="h-28 rounded border border-[#222222] object-cover">
        <?php endif; ?>

        <div class="flex justify-end border-t border-[#222222] pt-4">
            <button type="submit" class="rounded bg-zinc-900 px-6 py-2 text-xs font-bold text-white hover:bg-black">
                Salvar alterações
            </button>
        </div>
    </form>

    <div class="rounded-lg border border-[#222222] bg-[#0A0A0A] p-4 shadow-sm space-y-3">
        <h3 class="text-sm font-bold text-[#FAFAFA]">Lances atuais</h3>
        <section class="admin-list overflow-hidden rounded-lg border border-[#222222]">
            <?php
                $bids = $auction->bids()->order_by('amount', 'DESC')->get();
            ?>
            <?php if (count($bids) === 0): ?>
                <p class="px-3 py-8 text-center text-sm text-[#737373]">Nenhum lance.</p>
            <?php else: ?>
                <div class="admin-list-head hidden grid-cols-[1.2fr_0.8fr_1fr] gap-3 px-3 py-2 lg:grid">
                    <div>Conta</div>
                    <div>Valor</div>
                    <div>Atualizado</div>
                </div>
                <?php foreach ($bids as $bid): ?>
                    <div class="admin-list-row grid gap-3 px-3 py-2.5 lg:grid-cols-[1.2fr_0.8fr_1fr] lg:items-center">
                        <div class="min-w-0">
                            <span class="admin-list-label">Conta</span>
                            <p class="truncate text-[#FAFAFA]"><?= e($bid->account) ?></p>
                        </div>
                        <div>
                            <span class="admin-list-label">Valor</span>
                            <p class="font-semibold text-[#FAFAFA]"><?= e(number_format((int) $bid->amount, 0, ',', '.')) ?></p>
                        </div>
                        <div>
                            <span class="admin-list-label">Atualizado</span>
                            <p class="text-[#A1A1A1]"><?= e(format_date($bid->updated_at, 'd/m/Y H:i')) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>
    </div>

    <div class="rounded-lg border border-[#222222] bg-[#0A0A0A] p-4 shadow-sm space-y-3">
        <h3 class="text-sm font-bold text-[#FAFAFA]">Histórico de lances</h3>
        <div class="max-h-72 overflow-y-auto">
            <section class="admin-list overflow-hidden rounded-lg border border-[#222222]">
                <?php
                    $bidLogs = $auction->bid_logs()->order_by('created_at', 'DESC')->limit(100)->get();
                ?>
                <?php if (count($bidLogs) === 0): ?>
                    <p class="px-3 py-8 text-center text-sm text-[#737373]">Nenhum histórico.</p>
                <?php else: ?>
                    <div class="admin-list-head hidden grid-cols-[1.2fr_0.8fr_1fr] gap-3 px-3 py-2 lg:grid">
                        <div>Conta</div>
                        <div>Valor</div>
                        <div>Quando</div>
                    </div>
                    <?php foreach ($bidLogs as $log): ?>
                        <div class="admin-list-row grid gap-3 px-3 py-2.5 lg:grid-cols-[1.2fr_0.8fr_1fr] lg:items-center">
                            <div class="min-w-0">
                                <span class="admin-list-label">Conta</span>
                                <p class="truncate text-[#FAFAFA]"><?= e($log->account) ?></p>
                            </div>
                            <div>
                                <span class="admin-list-label">Valor</span>
                                <p class="text-[#A1A1A1]"><?= e(number_format((int) $log->amount, 0, ',', '.')) ?></p>
                            </div>
                            <div>
                                <span class="admin-list-label">Quando</span>
                                <p class="text-[#A1A1A1]"><?= e(format_date($log->created_at, 'd/m/Y H:i')) ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </section>
        </div>
    </div>

    <div x-show="open" class="fixed inset-0 z-[999] overflow-y-auto" style="display: none" x-cloak>
        <div x-show="open" x-transition.opacity class="fixed inset-0 bg-zinc-900/40 backdrop-blur-sm"></div>
        <div class="flex min-h-screen items-center justify-center p-4">
            <div x-show="open" x-transition.scale @click.away="cancel()"
                class="relative w-full max-w-sm rounded border border-[#222222] bg-[#0A0A0A] p-8 shadow-2xl">
                <div class="flex flex-col items-center text-center">
                    <div class="mb-5 flex size-14 items-center justify-center rounded-lg border border-amber-900/40 bg-amber-950/30 text-amber-500 shadow-sm">
                        <i data-lucide="alert-triangle" class="size-7"></i>
                    </div>
                    <h3 class="text-xl font-bold uppercase tracking-tight text-[#FAFAFA]" x-text="title">Confirmar ação</h3>
                    <p class="mt-2 text-sm text-[#A1A1A1]" x-text="message">Deseja continuar?</p>
                </div>
                <div class="mt-5 grid grid-cols-2 gap-3">
                    <button type="button" @click="cancel()"
                        class="rounded-lg bg-[#111111] px-4 py-3 text-sm font-bold text-[#A1A1A1] transition-all hover:bg-[#333333]">
                        Voltar
                    </button>
                    <button type="button" @click="submit()"
                        class="rounded-lg bg-zinc-900 px-4 py-3 text-sm font-bold text-white transition-all hover:bg-black"
                        x-text="confirmLabel">
                        Confirmar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
