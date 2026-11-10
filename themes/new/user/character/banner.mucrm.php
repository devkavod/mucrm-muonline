<div class="overflow-hidden rounded-sm border border-zinc-800/60 bg-zinc-950" x-data="{ preview: <?= e(json_encode($banner)) ?>, fileName: '' }">
    <?= view('_components.web.panel-head', ['title' => $title, 'link' => $back, 'link_label' => 'voltar']) ?>

    <div class="space-y-4 p-6">

        <div class="relative h-44 overflow-hidden rounded-sm border border-zinc-800/60 bg-zinc-950 sm:h-60">
            <div class="absolute inset-0 bg-hero bg-cover bg-center opacity-20"></div>
            <span class="absolute inset-0 flex items-center justify-center text-xs font-medium uppercase tracking-[0.2em] text-zinc-500">Sem imagem de perfil</span>
            <img x-show="preview" :src="preview" alt="Prévia do banner" class="absolute inset-0 h-full w-full object-cover" x-cloak />
        </div>

        <form action="<?= e($update) ?>" method="POST" enctype="multipart/form-data" class="space-y-4">
            <?= csrf() ?>

            <label for="banner_image" class="flex h-32 cursor-pointer flex-col items-center justify-center gap-1 rounded-sm border border-dashed border-zinc-700 bg-zinc-900/50 p-4 text-center transition-colors hover:border-brand-500/60">
                <input id="banner_image" type="file" name="banner_image" accept="image/jpeg,image/png,image/webp" class="sr-only" required @change="const file = $event.target.files[0]; if (file) { preview = URL.createObjectURL(file); fileName = file.name; }" />
                <i data-lucide="image-up" class="h-6 w-6 text-bronze-300"></i>
                <strong class="text-sm text-zinc-100" x-text="fileName || 'Clique para escolher uma imagem'"></strong>
                <span class="text-xs text-zinc-500">JPG, PNG ou WebP · até 5 MB · recomendado 1600 x 400</span>
            </label>

            <button type="submit" class="inline-flex h-11 items-center rounded bg-gradient-to-r from-brand-600 to-brand-400 px-6 text-sm font-semibold text-white transition-colors hover:from-brand-500 hover:to-brand-300">Salvar banner</button>
        </form>

        <?php if ($banner): ?>
            <form action="<?= e($remove) ?>" method="POST">
                <?= csrf() ?>
                <button type="submit" class="text-xs text-red-400 underline underline-offset-2 transition-colors hover:text-red-300">Remover banner</button>
            </form>
        <?php endif; ?>
    </div>
</div>
