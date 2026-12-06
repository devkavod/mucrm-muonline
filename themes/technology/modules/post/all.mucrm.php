
<section class="min-w-0 border border-[#1a1a1a] bg-[#0d0d0d] p-3 text-[#D4D4D4] sm:p-4">

    <div class="border border-[#1a1a1a] bg-[#101010] px-4 py-3">

        <?= view('_components.web.title', ['title' => 'Todos os posts']) ?>

        <p class="mt-2 text-xs leading-5 text-[#9A9A9A]">
            Acompanhe as notícias, novidades e atualizações de
            <span class="font-semibold text-[#4EA4A5]">
                <?= e(config('app.server.name')) ?>
            </span>.
        </p>

    </div>

    <div class="mt-4 space-y-4">

        <form action="<?= e(to('posts.all')) ?>"
            method="GET"
            class="grid min-w-0 grid-cols-1 gap-3 border border-[#1a1a1a] bg-[#0d0d0d] p-3 sm:grid-cols-2 sm:p-4 lg:grid-cols-[minmax(0,1fr)_180px_auto] lg:items-end">

            <div class="min-w-0">

                <label for="post-search"
                    class="mb-2 block text-xs font-semibold uppercase tracking-wide text-[#9A9A9A]">
                    Pesquisar publicação
                </label>

                <input type="text"
                    name="search"
                    id="post-search"
                    value="<?= e(request('search')) ?>"
                    placeholder="Pesquisar por título..."
                    autocomplete="off"
                    class="h-11 w-full min-w-0 border border-[#202020] bg-[#080808] px-3 text-sm text-[#EFEFEF] outline-none transition-colors placeholder:text-[#8c8c8c] hover:border-[#191919] focus:border-[#4EA4A5]" />

            </div>

            <div class="min-w-0">

                <label for="post-category"
                    class="mb-2 block text-xs font-semibold uppercase tracking-wide text-[#9A9A9A]">
                    Categoria
                </label>

                <select name="category"
                    id="post-category"
                    class="h-11 w-full min-w-0 border border-[#202020] bg-[#080808] px-3 text-sm text-[#EFEFEF] outline-none transition-colors hover:border-[#191919] focus:border-[#4EA4A5]">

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
                class="inline-flex min-h-11 w-full cursor-pointer items-center justify-center bg-[#4EA4A5] px-5 py-3 text-sm font-bold uppercase text-[#0D0D0D] transition-colors hover:bg-[#4EA4A5] sm:col-span-2 lg:col-span-1 lg:w-auto">

                Filtrar posts

            </button>

        </form>

        <div class="flex flex-wrap items-center justify-between gap-3 border border-[#1a1a1a] bg-[#101010] px-4 py-3">

            <div class="min-w-0">

                <h2 class="text-sm font-semibold uppercase tracking-wide text-[#D4D4D4]">
                    Publicações
                </h2>

                <p class="mt-1 text-xs text-[#8F8F8F]">
                    Notícias e conteúdos publicados no servidor.
                </p>

            </div>

            <span class="shrink-0 text-xs font-bold text-[#4EA4A5]">
                <?= e(count($posts ?? [])) ?> nesta página
            </span>

        </div>

        <?php if (count($posts ?? []) > 0): ?>

            <div class="space-y-2">

                <?php foreach ($posts as $post): ?>

                    <article class="group flex min-w-0 flex-col gap-3 border border-[#1a1a1a] bg-[#0d0d0d] p-3 transition-colors duration-200 hover:border-[#4EA4A5] hover:bg-[#121212] sm:flex-row sm:items-center sm:justify-between sm:gap-4 sm:p-4">

                        <div class="min-w-0 flex-1">

                            <div class="mb-3 flex min-w-0 flex-wrap items-center gap-2">

                                <span class="text-xs font-medium text-[#8F8F8F]">
                                    Categoria:
                                </span>

                                <span class="inline-flex max-w-full items-center border border-[#161616] bg-[#101010] px-2 py-1 text-xs font-semibold"
                                    style="color: #<?= e($post->category->color_tag) ?>">

                                    <span class="truncate">
                                        <?= e($post->category->name) ?>
                                    </span>

                                </span>

                            </div>

                            <h3 class="min-w-0 text-sm font-bold leading-6 text-[#EFEFEF] transition-colors group-hover:text-[#4EA4A5]">

                                <a href="<?= e(to('posts.show', ['post' => $post->slug])) ?>"
                                    class="block break-words">

                                    <?= e($post->title) ?>

                                </a>

                            </h3>

                        </div>

                        <div class="shrink-0 border-t border-[#161616] pt-3 sm:border-l sm:border-t-0 sm:py-1 sm:pl-4">

                            <a href="<?= e(to('posts.show', ['post' => $post->slug])) ?>"
                                class="inline-flex min-h-10 w-full items-center justify-center bg-[#4EA4A5] px-4 py-2.5 text-xs font-bold uppercase text-[#0D0D0D] transition-colors hover:bg-[#4EA4A5] sm:w-auto">

                                Ler publicação

                            </a>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="border border-[#1a1a1a] bg-[#0d0d0d] px-5 py-12 text-center">

                <h3 class="text-sm font-semibold uppercase text-[#C8C8C8]">
                    Nenhuma publicação encontrada
                </h3>

                <p class="mt-3 text-xs leading-5 text-[#9A9A9A]">
                    Não encontramos publicações com os filtros selecionados.
                </p>

                <a href="<?= e(to('posts.all')) ?>"
                    class="mt-5 inline-flex min-h-10 items-center justify-center bg-[#4EA4A5] px-5 py-2.5 text-xs font-bold uppercase text-[#0D0D0D] transition-colors hover:bg-[#4EA4A5]">

                    Ver todas as publicações

                </a>

            </div>

        <?php endif; ?>

        <?php if (isset($posts) && method_exists($posts, 'links')): ?>

            <div class="min-w-0 border-t border-[#1a1a1a] pt-5">

                <?= $posts->links() ?>

            </div>

        <?php endif; ?>

    </div>

</section>
