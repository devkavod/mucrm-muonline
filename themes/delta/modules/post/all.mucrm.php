
<section class="min-w-0 border border-[#3C3C39] bg-[#252424] p-3 text-[#C5C6BE] sm:p-4">

    <div class="border border-[#3A3A3A] bg-[#101010] px-4 py-3">

        <?= view('_components.web.title', ['title' => 'Todos os posts']) ?>

        <p class="mt-2 text-xs leading-5 text-[#9D9D9D]">
            Acompanhe as notícias, novidades e atualizações de
            <span class="font-semibold text-[#BAD8ED]">
                <?= e(config('app.server.name')) ?>
            </span>.
        </p>

    </div>

    <div class="mt-4 space-y-4">

        <form action="<?= e(to('posts.all')) ?>"
            method="GET"
            class="grid min-w-0 grid-cols-1 gap-3 border border-[#3C3C39] bg-[#171717] p-3 sm:grid-cols-2 sm:p-4 lg:grid-cols-[minmax(0,1fr)_180px_auto] lg:items-end">

            <div class="min-w-0">

                <label for="post-search"
                    class="mb-2 block text-xs font-semibold uppercase tracking-wide text-[#9D9D9D]">
                    Pesquisar publicação
                </label>

                <input type="text"
                    name="search"
                    id="post-search"
                    value="<?= e(request('search')) ?>"
                    placeholder="Pesquisar por título..."
                    autocomplete="off"
                    class="h-11 w-full min-w-0 border border-[#3E3E3E] bg-[#2A2929] px-3 text-sm text-white outline-none transition-colors placeholder:text-[#737376] hover:border-[#555555] focus:border-[#0D74BC]" />

            </div>

            <div class="min-w-0">

                <label for="post-category"
                    class="mb-2 block text-xs font-semibold uppercase tracking-wide text-[#9D9D9D]">
                    Categoria
                </label>

                <select name="category"
                    id="post-category"
                    class="h-11 w-full min-w-0 border border-[#3E3E3E] bg-[#2A2929] px-3 text-sm text-white outline-none transition-colors hover:border-[#555555] focus:border-[#0D74BC]">

                    <option value="">
                        Todas as categorias
                    </option>

                    <?php foreach ($categories as $category): ?>

                        <option value="<?= e($category->slug) ?>"
                            <?= request('category') == $category->slug ? 'selected' : '' ?>>

                            <?= e($category->name) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <button type="submit"
                class="inline-flex min-h-11 w-full cursor-pointer items-center justify-center bg-[#044573] px-5 py-3 text-sm font-bold uppercase text-white transition-colors hover:bg-[#1167A4] sm:col-span-2 lg:col-span-1 lg:w-auto">

                Filtrar posts

            </button>

        </form>

        <div class="flex flex-wrap items-center justify-between gap-3 border border-[#3C3C39] bg-[#101010] px-4 py-3">

            <div class="min-w-0">

                <h2 class="text-sm font-semibold uppercase tracking-wide text-[#C5C6BE]">
                    Publicações
                </h2>

                <p class="mt-1 text-xs text-[#858585]">
                    Notícias e conteúdos publicados no servidor.
                </p>

            </div>

            <span class="shrink-0 border border-[#244B65] bg-[#092F4A] px-3 py-2 text-xs font-semibold text-[#BAD8ED]">
                <?= e(count($posts ?? [])) ?> nesta página
            </span>

        </div>

        <?php if (count($posts ?? []) > 0): ?>

            <div class="space-y-2">

                <?php foreach ($posts as $post): ?>

                    <article class="group flex min-w-0 flex-col gap-3 border border-[#403F3F] bg-[#171717] p-3 transition-colors duration-200 hover:border-[#0D74BC] hover:bg-[#201F1F] sm:flex-row sm:items-center sm:justify-between sm:gap-4 sm:p-4">

                        <div class="min-w-0 flex-1">

                            <div class="mb-3 flex min-w-0 flex-wrap items-center gap-2">

                                <span class="text-xs font-medium text-[#858585]">
                                    Categoria:
                                </span>

                                <span class="inline-flex max-w-full items-center border border-[#353535] bg-[#101010] px-2 py-1 text-xs font-semibold"
                                    style="color: #<?= e($post->category->color_tag) ?>">

                                    <span class="truncate">
                                        <?= e($post->category->name) ?>
                                    </span>

                                </span>

                            </div>

                            <h3 class="min-w-0 text-sm font-bold leading-6 text-white transition-colors group-hover:text-[#BAD8ED]">

                                <a href="<?= e(to('posts.show', ['post' => $post->slug])) ?>"
                                    class="block break-words">

                                    <?= e($post->title) ?>

                                </a>

                            </h3>

                        </div>

                        <div class="shrink-0 border-t border-[#353535] pt-3 sm:border-l sm:border-t-0 sm:py-1 sm:pl-4">

                            <a href="<?= e(to('posts.show', ['post' => $post->slug])) ?>"
                                class="inline-flex min-h-10 w-full items-center justify-center bg-[#044573] px-4 py-2.5 text-xs font-bold uppercase text-white transition-colors hover:bg-[#1167A4] sm:w-auto">

                                Ler publicação

                            </a>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="border border-[#3C3C39] bg-[#171717] px-5 py-12 text-center">

                <h3 class="text-sm font-semibold uppercase text-[#D5D5D5]">
                    Nenhuma publicação encontrada
                </h3>

                <p class="mt-3 text-xs leading-5 text-[#9D9D9D]">
                    Não encontramos publicações com os filtros selecionados.
                </p>

                <a href="<?= e(to('posts.all')) ?>"
                    class="mt-5 inline-flex min-h-10 items-center justify-center bg-[#044573] px-5 py-2.5 text-xs font-bold uppercase text-white transition-colors hover:bg-[#1167A4]">

                    Ver todas as publicações

                </a>

            </div>

        <?php endif; ?>

        <?php if (isset($posts) && method_exists($posts, 'links')): ?>

            <div class="min-w-0 border-t border-[#3C3C39] pt-5">

                <?= $posts->links() ?>

            </div>

        <?php endif; ?>

    </div>

</section>
