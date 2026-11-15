<?php
/* Account/Avatar.vue */
require_once base_path('themes/muvoke/_helpers.php');

$current = avatar($character->Avatar);
?>
<?= view('_components.web.page-start', [
    'title'       => 'Trocar avatar',
    'description' => 'PNG, JPG ou GIF de até 1 MB.',
    'crumbs'      => [
        ['label' => 'Painel', 'href' => (string) to('user.panel')],
        ['label' => $character->Name, 'href' => (string) to('user.character.profile', ['name' => $character->Name])],
    ],
]) ?>
    <form action="<?= e(to('user.character.profile.avatar.update', ['name' => $character->Name])) ?>" method="POST" enctype="multipart/form-data"
        class="grid max-w-2xl items-center gap-6 sm:grid-cols-[160px_1fr]"
        x-data="{ preview: '', fileName: '', dragging: false,
            pick(file) { this.fileName = file ? file.name : ''; this.preview = file ? URL.createObjectURL(file) : ''; },
            drop(event) { this.dragging = false; const file = event.dataTransfer.files[0]; if (file) { this.$refs.input.files = event.dataTransfer.files; this.pick(file); } } }">
        <?= csrf() ?>

        <img :src="preview || '<?= e($current) ?>'" src="<?= e($current) ?>" alt="" class="h-40 w-40 rounded-2xl border-2 border-blue-500/40 object-cover" />

        <div class="space-y-4">
            <label class="flex cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed px-6 py-8 text-center transition-colors"
                :class="dragging ? 'border-blue-400 bg-blue-950/40' : 'border-zinc-700 hover:border-blue-500/60 hover:bg-zinc-900/50'"
                @dragover.prevent="dragging = true" @dragleave.prevent="dragging = false" @drop.prevent="drop($event)">
                <span class="font-semibold text-zinc-100" x-text="fileName || 'Escolher imagem'">Escolher imagem</span>
                <span class="mt-1 text-xs text-zinc-500">Clique ou arraste o arquivo aqui</span>
                <input x-ref="input" type="file" name="avatar_image" id="avatar_image" class="sr-only" accept="image/png,image/jpeg,image/gif"
                    @change="pick($event.target.files[0])" />
            </label>
            <?php if (($avatarError = error('avatar_image')) !== ''): ?>
                <p class="text-xs text-blood-300"><?= e($avatarError) ?></p>
            <?php endif; ?>

            <button type="submit" class="btn-primary" :disabled="!fileName">Salvar avatar</button>
        </div>
    </form>
<?= view('_components.web.page-end') ?>
