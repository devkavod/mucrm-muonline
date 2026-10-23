<?= view('panels.admin._components.title', ['title' => 'Notícias']) ?>

<div class="p-6 space-y-6" x-data="{ tab: '<?= e($tab ?? 'posts') ?>' }">
    <?= view('panels.admin._components.alert-message') ?>

    <div class="border-b border-zinc-200">
        <nav class="flex gap-2 -mb-px">
            <button type="button" @click="tab = 'posts'"
                :class="tab === 'posts' ? 'border-zinc-950 text-zinc-950 bg-zinc-100/80 font-semibold' : 'border-transparent text-zinc-500 hover:text-zinc-800 hover:bg-zinc-50'"
                class="pb-3 pt-2 px-4 rounded-t-lg border-b-2 text-sm transition-all">
                Notícias
            </button>
            <button type="button" @click="tab = 'categories'"
                :class="tab === 'categories' ? 'border-zinc-950 text-zinc-950 bg-zinc-100/80 font-semibold' : 'border-transparent text-zinc-500 hover:text-zinc-800 hover:bg-zinc-50'"
                class="pb-3 pt-2 px-4 rounded-t-lg border-b-2 text-sm transition-all">
                Categorias
            </button>
        </nav>
    </div>

    <!-- TAB NOTÍCIAS -->
    <div x-show="tab === 'posts'">
        <div x-data="deleteConfirm()">
        <div class="flex justify-end mb-4">
            <?= view('panels.admin._components.button-action', ['route' => 'admin.posts.create', 'label' => 'Nova notícia', 'icon' => 'plus']) ?>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php $_i = $posts;

if (count($_i ?? []) > 0): foreach ($posts as $post): ?>
            <div
                class="group relative border-zinc-200 bg-white hover:border-zinc-400 hover:shadow-xl hover:shadow-zinc-200/50 duration-300 border rounded-2xl p-5 flex flex-col justify-between">
                <div class="mb-4">
                    <div class="flex justify-between items-start">
                        <div class="flex flex-col">
                            <h3 class="text-zinc-900 font-bold text-base leading-tight mb-1"><?= e($post->title) ?></h3>

                            <?php if ($post->active): ?>
                            <span
                                class="inline-flex items-center text-[10px] font-bold uppercase tracking-wider text-emerald-600">
                                <span class="size-1.5 rounded-full bg-emerald-500 animate-pulse mr-1.5"></span> activo
                            </span>
                            <?php else: ?>
                            <span
                                class="inline-flex items-center text-[10px] font-bold uppercase tracking-wider text-red-500">
                                <span class="size-1.5 rounded-full bg-red-500 mr-1.5"></span> inativo
                            </span>
                            <?php endif; ?>

                            <form
                                action="<?= e(to('admin.posts.toggle_active', ['post' => $post->id])) ?>"
                                method="POST"
                                class="mt-3 m-0">
                                <?= csrf() ?> <?= method('PUT') ?>
                                <button
                                    type="submit"
                                    class="relative inline-flex h-5 w-9 items-center rounded-full transition-colors focus:outline-none <?= e($post->active ? 'bg-emerald-500' : 'bg-zinc-300') ?>">
                                    <span
                                        class="inline-block h-3 w-3 transform rounded-full bg-white transition-transform <?= e($post->active ? 'translate-x-5' : 'translate-x-1') ?>"></span>
                                </button>
                            </form>
                        </div>

                        <div class="flex items-center space-x-1.5">
                            <a
                                href="<?= e(to('admin.posts.edit', ['post' => $post->id])) ?>"
                                class="p-2 group/btn relative bg-zinc-100 text-zinc-500 hover:text-white hover:bg-zinc-900 rounded transition-all border border-zinc-200">
                                <i data-lucide="pencil" class="size-3.5"></i>
                                <span
                                    class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 pointer-events-none hidden group-hover/btn:block bg-zinc-900 text-[10px] text-white px-2 py-1 rounded shadow-xl whitespace-nowrap z-50">Editar</span>
                            </a>

                            <form action="<?= e(to('admin.posts.delete', ['post' => $post->id])) ?>" method="POST" class="m-0">
                                <?= csrf() ?> <?= method('DELETE') ?>
                                <button
                                    type="submit"
                                    @click="confirm($event)"
                                    class="p-2 group/btn relative bg-red-50 text-red-500 hover:bg-red-500 hover:text-white rounded transition-all border border-red-100 cursor-pointer">
                                    <i data-lucide="trash-2" class="size-3.5"></i>
                                    <span
                                        class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 pointer-events-none hidden group-hover/btn:block bg-red-600 text-[10px] text-white px-2 py-1 rounded shadow-xl whitespace-nowrap z-50">Deletar</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="space-y-4 pt-4 border-t border-zinc-100">
                    <div class="flex justify-between items-center">
                        <div class="flex items-center space-x-2">
                            <span
                                class="size-2 rounded-full"
                                style="background-color: #<?= e($post->category->color_tag) ?>"></span>
                            <span class="text-[11px] font-bold text-zinc-600 uppercase tracking-tight">
                                <?= e($post->category->name) ?>
                            </span>
                        </div>

                        <a
                            href="<?= e(to('admin.posts.comments', ['post' => $post->id])) ?>"
                            class="flex items-center gap-1.5 px-2 py-1 bg-zinc-50 text-zinc-500 hover:text-zinc-900 hover:bg-zinc-100 border border-zinc-200 rounded transition-all text-[10px] font-bold">
                            <i data-lucide="message-square" class="size-3"></i>
                            <?= e($post->comments_count) ?>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach;
else: ?>
            <div class="col-span-4 text-center py-16 border-2 border-dashed border-zinc-200  rounded bg-zinc-50/50">
                <i data-lucide="file-text" class="size-10 text-zinc-300 mx-auto mb-4"></i>
                <p class="text-zinc-400 font-medium italic">Nenhum post encontrado no momento.</p>
            </div>
            <?php endif; ?>
        </div>

        <div class="mt-8"><?= $posts->links() ?></div>

        <div x-show="open" class="fixed inset-0 z-[999] overflow-y-auto" style="display: none">
            <div x-show="open" x-transition.opacity class="fixed inset-0 bg-zinc-900/40 backdrop-blur-sm"></div>

            <div class="flex items-center justify-center min-h-screen p-4">
                <div
                    x-show="open"
                    x-transition.scale
                    @click.away="open = false"
                    class="bg-white border border-zinc-200 w-full max-w-sm  rounded p-8 shadow-2xl relative text-center">
                    <div
                        class="size-14 rounded-2xl bg-red-50 text-red-500 flex items-center justify-center mb-5 mx-auto border border-red-100 shadow-sm">
                        <i data-lucide="alert-circle" class="size-7"></i>
                    </div>

                    <h3 class="text-zinc-900 text-xl font-bold uppercase tracking-tight">Remover Post</h3>
                    <p class="text-zinc-500 text-sm mt-3 leading-relaxed">
                        Deseja realmente apagar este post? <br />
                        <span class="text-zinc-400 text-[11px]">Esta ação não poderá ser desfeita.</span>
                    </p>

                    <div class="grid grid-cols-2 gap-3 mt-8">
                        <button
                            @click="open = false"
                            class="px-4 py-3 rounded-2xl bg-zinc-100 text-zinc-600 text-sm font-bold hover:bg-zinc-200 transition-all">
                            Cancelar
                        </button>
                        <button
                            @click="formToSubmit.submit()"
                            class="px-4 py-3 rounded-2xl bg-red-600 text-white text-sm font-bold hover:bg-red-700 shadow-lg shadow-red-200 transition-all">
                            Confirmar
                        </button>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </div>

    <!-- TAB CATEGORIAS -->
    <div x-show="tab === 'categories'" x-cloak>
        <div x-data="deleteConfirm()">
        <div class="flex justify-end mb-4">
            <?= view('panels.admin._components.button-action', ['route' => 'admin.categories.create', 'label' => 'Nova categoria', 'icon' => 'plus']) ?>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php $_i = $categories;

if (count($_i ?? []) > 0): foreach ($categories as $category): ?>
            <div
                class="group relative border-zinc-200 bg-white hover:border-zinc-400 hover:shadow-xl hover:shadow-zinc-200/50 duration-300 border rounded-2xl p-5 flex flex-col justify-between">
                <div class="mb-4">
                    <div class="flex justify-between items-start">
                        <div class="flex flex-col">
                            <h3 class="font-bold text-base leading-tight mb-1" style="color: #<?= e($category->color_tag) ?>">
                                <?= e($category->name) ?>
                            </h3>

                            <?php if ($category->active): ?>
                            <span
                                class="inline-flex items-center text-[10px] font-bold uppercase tracking-wider text-emerald-600">
                                <span class="size-1.5 rounded-full bg-emerald-500 animate-pulse mr-1.5"></span> activo
                            </span>
                            <?php else: ?>
                            <span
                                class="inline-flex items-center text-[10px] font-bold uppercase tracking-wider text-zinc-400">
                                <span class="size-1.5 rounded-full bg-zinc-300 mr-1.5"></span> inativo
                            </span>
                            <?php endif; ?>

                            <div
                                class="mt-3 flex items-center gap-2 text-zinc-500 bg-zinc-50 w-fit px-2 py-1 rounded border border-zinc-100">
                                <i data-lucide="file-text" class="size-3.5"></i>
                                <span class="text-[11px] font-bold"><?= e($category->posts_count) ?> posts</span>
                            </div>
                        </div>

                        <div class="flex items-center space-x-1.5">
                            <a
                                href="<?= e(to('admin.categories.edit', ['category' => $category->id])) ?>"
                                class="p-2 group/btn relative bg-zinc-100 text-zinc-500 hover:text-white hover:bg-zinc-900 rounded transition-all border border-zinc-200">
                                <i data-lucide="pencil" class="size-3.5"></i>
                                <span
                                    class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 pointer-events-none hidden group-hover/btn:block bg-zinc-900 text-[10px] text-white px-2 py-1 rounded shadow-xl whitespace-nowrap z-50">Editar</span>
                            </a>

                            <form
                                action="<?= e(to('admin.categories.delete', ['category' => $category->id])) ?>"
                                method="POST"
                                class="m-0">
                                <?= csrf() ?> <?= method('DELETE') ?>
                                <button
                                    type="submit"
                                    @click="confirm($event)"
                                    class="p-2 group/btn relative bg-red-50 text-red-500 hover:bg-red-500 hover:text-white rounded transition-all border border-red-100 cursor-pointer">
                                    <i data-lucide="trash-2" class="size-3.5"></i>
                                    <span
                                        class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 pointer-events-none hidden group-hover/btn:block bg-red-600 text-[10px] text-white px-2 py-1 rounded shadow-xl whitespace-nowrap z-50">Deletar</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t border-zinc-100">
                    <div class="flex items-center space-x-2">
                        <i data-lucide="palette" class="size-3.5 text-zinc-400"></i>
                        <span
                            class="text-[10px] font-bold uppercase tracking-tighter"
                            style="color: #<?= e($category->color_tag) ?>">#<?= e($category->color_tag) ?></span>
                    </div>
                </div>
            </div>
            <?php endforeach;
else: ?>
            <div class="col-span-4 text-center py-16 border-2 border-dashed border-zinc-200  rounded bg-zinc-50/50">
                <i data-lucide="tag" class="size-10 text-zinc-300 mx-auto mb-4"></i>
                <p class="text-zinc-400 font-medium italic">Nenhuma categoria encontrada.</p>
            </div>
            <?php endif; ?>
        </div>

        <div x-show="open" class="fixed inset-0 z-[999] overflow-y-auto" style="display: none">
            <div x-show="open" x-transition.opacity class="fixed inset-0 bg-zinc-900/40 backdrop-blur-sm"></div>

            <div class="flex items-center justify-center min-h-screen p-4">
                <div
                    x-show="open"
                    x-transition.scale
                    @click.away="open = false"
                    class="bg-white border border-zinc-200 w-full max-w-sm  rounded p-8 shadow-2xl relative text-center">
                    <div
                        class="size-14 rounded-2xl bg-red-50 text-red-500 flex items-center justify-center mb-5 mx-auto border border-red-100 shadow-sm">
                        <i data-lucide="alert-triangle" class="size-7"></i>
                    </div>

                    <h3 class="text-zinc-900 text-xl font-bold uppercase tracking-tight">Remover Categoria</h3>
                    <p class="text-zinc-500 text-sm mt-3 leading-relaxed">
                        Deseja realmente apagar esta categoria? <br />
                        <span class="text-zinc-400 text-[11px]">Isso pode afetar os posts vinculados a ela.</span>
                    </p>

                    <div class="grid grid-cols-2 gap-3 mt-8">
                        <button
                            @click="open = false"
                            class="px-4 py-3 rounded-2xl bg-zinc-100 text-zinc-600 text-sm font-bold hover:bg-zinc-200 transition-all">
                            Cancelar
                        </button>
                        <button
                            @click="formToSubmit.submit()"
                            class="px-4 py-3 rounded-2xl bg-red-600 text-white text-sm font-bold hover:bg-red-700 shadow-lg shadow-red-200 transition-all">
                            Confirmar
                        </button>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </div>
</div>
