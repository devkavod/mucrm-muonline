
<section class="min-w-0 border border-[#E4DDD2] bg-[#FFFFFF] p-3 text-[#3B332C] sm:p-4">

    <div class="flex flex-wrap items-center justify-between gap-3 border border-[#E4DDD2] bg-[#FAF7F2] px-4 py-3">

        <div class="min-w-0">

            <?= view('_components.web.title', ['title' => 'Alterar Avatar']) ?>

            <p class="mt-2 text-xs leading-5 text-[#7C7268]">
                Personalize a imagem de perfil do seu personagem.
            </p>

        </div>

        <a
            href="<?= e(to('user.character.profile', [
                'name' => $character->Name
            ])) ?>"
            class="inline-flex min-h-10 shrink-0 items-center justify-center border border-[#E4DDD2] bg-[#FFFFFF] px-4 py-2 text-xs font-semibold text-[#3B332C] transition-colors hover:border-[#B3261E] hover:bg-[#FBEFE9] hover:text-[#2A211B]">

            Voltar ao Personagem

        </a>

    </div>

    <div class="mt-3">

        <div class="mx-auto max-w-xl space-y-3">

            <?= view('_components.web.alert-message') ?>

            <div class="border border-[#E4DDD2] bg-[#FFFFFF]">

                <div class="border-b border-[#E4DDD2] bg-[#FAF7F2] px-4 py-3">

                    <h2 class="text-xs font-bold uppercase tracking-wide text-[#B3261E]">
                        Atualização de Avatar
                    </h2>

                    <p class="mt-2 text-xs leading-5 text-[#7C7268]">
                        Selecione uma nova imagem para utilizar no perfil do personagem.
                    </p>

                </div>

                <form
                    action="<?= e(to('user.character.profile.avatar.update', [
                        'name' => $character->Name
                    ])) ?>"
                    method="POST"
                    enctype="multipart/form-data"
                    x-data="{ fileName: '', isSubmitting: false }"
                    @submit="isSubmitting = true"
                    class="space-y-4 p-4 sm:p-5">

                    <?= csrf() ?>

                    <div class="flex flex-col items-center border-b border-[#E4DDD2] pb-5">

                        <div class="flex size-24 items-center justify-center border border-[#EBCFC6] bg-[#FAF7F2] p-1">

                            <div class="flex size-full items-center justify-center overflow-hidden bg-[#F6F2EC]">

                                <img
                                    src="<?= e(avatar($character->Avatar)) ?>"
                                    alt="<?= e($character->Name) ?>"
                                    class="size-full object-cover" />

                            </div>

                        </div>

                        <h3 class="mt-3 break-words text-sm font-bold text-[#2A211B]">
                            <?= e($character->Name) ?>
                        </h3>

                        <p class="mt-1 text-xs text-[#7C7268]">
                            Avatar atual
                        </p>

                    </div>

                    <div class="min-w-0 space-y-2">

                        <label
                            for="avatar_image"
                            class="block text-xs font-semibold text-[#3B332C]">
                            Nova imagem
                        </label>

                        <label
                            for="avatar_image"
                            class="group flex min-h-44 w-full cursor-pointer flex-col items-center justify-center border border-dashed border-[#E4DDD2] bg-[#F6F2EC] p-5 text-center transition-colors hover:border-[#B3261E] hover:bg-[#FBEFE9]/30 focus-within:border-[#B3261E] focus-within:ring-1 focus-within:ring-[#B3261E] sm:p-6">

                            <input
                                type="file"
                                name="avatar_image"
                                id="avatar_image"
                                accept=".png,.jpg,.jpeg,.gif"
                                class="sr-only"
                                @change="fileName = $event.target.files?.[0]?.name ?? ''" />

                            <div
                                x-show="!fileName"
                                class="flex min-w-0 flex-col items-center">

                                <span class="text-sm font-bold text-[#B3261E] transition-colors group-hover:text-[#2A211B]">
                                    Clique para selecionar uma imagem
                                </span>

                                <span class="mt-2 text-xs leading-5 text-[#7C7268]">
                                    PNG, JPG ou GIF
                                </span>

                                <span class="mt-1 text-xs text-[#8A8178]">
                                    Tamanho máximo: 1 MB
                                </span>

                            </div>

                            <div
                                x-show="fileName"
                                x-cloak
                                class="flex min-w-0 max-w-full flex-col items-center">

                                <span class="text-xs font-semibold uppercase tracking-wide text-[#B3261E]">
                                    Arquivo selecionado
                                </span>

                                <span
                                    class="mt-3 max-w-full break-all text-sm font-bold text-[#2A211B]"
                                    x-text="fileName">
                                </span>

                                <span class="mt-2 text-xs text-[#7C7268]">
                                    Clique para escolher outra imagem
                                </span>

                            </div>

                        </label>

                        <?php if (error('avatar_image')): ?>

                            <p class="text-xs text-[#C0392B]">
                                <?= e(error('avatar_image')) ?>
                            </p>

                        <?php endif; ?>

                    </div>

                    <div class="border-t border-[#E4DDD2] pt-4">

                        <button
                            type="submit"
                            :disabled="isSubmitting"
                            class="inline-flex min-h-11 w-full cursor-pointer items-center justify-center bg-[#B3832F] px-6 py-3 text-sm font-bold uppercase text-[#2A1A08] transition-colors hover:bg-[#C99A43] disabled:cursor-not-allowed disabled:opacity-60">

                            <span x-show="!isSubmitting">
                                Confirmar Alteração
                            </span>

                            <span x-show="isSubmitting" x-cloak>
                                Processando...
                            </span>

                        </button>

                    </div>

                </form>

            </div>

            <p class="px-2 text-center text-xs leading-5 text-[#8A8178]">
                A nova imagem será aplicada ao personagem após a confirmação.
            </p>

        </div>

    </div>

</section>
