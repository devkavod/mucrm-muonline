
<section class="min-w-0 border border-[#E4DDD2] bg-[#FFFFFF] p-3 text-[#3B332C] sm:p-4">

    <div class="border border-[#E4DDD2] bg-[#FAF7F2] px-4 py-3">

        <?= view('_components.web.title', ['title' => 'Todos os posts']) ?>

        <p class="mt-2 text-xs leading-5 text-[#7C7268]">
            Acompanhe as notícias, novidades e atualizações de
            <span class="font-semibold text-[#B3261E]">
                <?= e(config('app.server.name')) ?>
            </span>.
        </p>

    </div>

    <div class="mt-4 space-y-4">

        <form action="<?= e(to('posts.all')) ?>"
            method="GET"
            class="grid min-w-0 grid-cols-1 gap-3 border border-[#E4DDD2] bg-[#FFFFFF] p-3 sm:grid-cols-2 sm:p-4 lg:grid-cols-[minmax(0,1fr)_180px_auto] lg:items-end">

            <div class="min-w-0">

                <label for="post-search"
                    class="mb-2 block text-xs font-semibold uppercase tracking-wide text-[#7C7268]">
                    Pesquisar publicação
                </label>

                <input type="text"
                    name="search"
                    id="post-search"
                    value="<?= e(request('search')) ?>"
                    placeholder="Pesquisar por título..."
                    autocomplete="off"
                    class="h-11 w-full min-w-0 border border-[#D8CFC1] bg-[#F7F3EE] px-3 text-sm text-[#2A211B] outline-none transition-colors placeholder:text-[#9A9086] hover:border-[#C9BEAD] focus:border-[#B3261E]" />

            </div>

            <div class="min-w-0">

                <label for="post-category"
                    class="mb-2 block text-xs font-semibold uppercase tracking-wide text-[#7C7268]">
                    Categoria
                </label>

                <select name="category"
                    id="post-category"
                    class="h-11 w-full min-w-0 border border-[#D8CFC1] bg-[#F7F3EE] px-3 text-sm text-[#2A211B] outline-none transition-colors hover:border-[#C9BEAD] focus:border-[#B3261E]">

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
                class="inline-flex min-h-11 w-full cursor-pointer items-center justify-center bg-[#B3832F] px-5 py-3 text-sm font-bold uppercase text-[#2A1A08] transition-colors hover:bg-[#C99A43] sm:col-span-2 lg:col-span-1 lg:w-auto">

                Filtrar posts

            </button>

        </form>

        <div class="flex flex-wrap items-center justify-between gap-3 border border-[#E4DDD2] bg-[#FAF7F2] px-4 py-3">

            <div class="min-w-0">

                <h2 class="text-sm font-semibold uppercase tracking-wide text-[#3B332C]">
                    Publicações
                </h2>

                <p class="mt-1 text-xs text-[#8A8178]">
                    Notícias e conteúdos publicados no servidor.
                </p>

            </div>

            <span class="shrink-0 border border-[#EBCFC6] bg-[#FBEFE9] px-3 py-2 text-xs font-semibold text-[#B3261E]">
                <?= e(count($posts ?? [])) ?> nesta página
            </span>

        </div>

        <?php if (count($posts ?? []) > 0): ?>

            <div class="space-y-2">

                <?php foreach ($posts as $post): ?>

                    <article class="group flex min-w-0 flex-col gap-3 border border-[#E0D8CB] bg-[#FFFFFF] p-3 transition-colors duration-200 hover:border-[#B3261E] hover:bg-[#F6F2EC] sm:flex-row sm:items-center sm:justify-between sm:gap-4 sm:p-4">

                        <div class="min-w-0 flex-1">

                            <div class="mb-3 flex min-w-0 flex-wrap items-center gap-2">

                                <span class="text-xs font-medium text-[#8A8178]">
                                    Categoria:
                                </span>

                                <span class="inline-flex max-w-full items-center border border-[#EAE4DA] bg-[#FAF7F2] px-2 py-1 text-xs font-semibold"
                                    style="color: #<?= e($post->category->color_tag) ?>">

                                    <span class="truncate">
                                        <?= e($post->category->name) ?>
                                    </span>

                                </span>

                            </div>

                            <h3 class="min-w-0 text-sm font-bold leading-6 text-[#2A211B] transition-colors group-hover:text-[#B3261E]">

                                <a href="<?= e(to('posts.show', ['post' => $post->slug])) ?>"
                                    class="block break-words">

                                    <?= e($post->title) ?>

                                </a>

                            </h3>

                        </div>

                        <div class="shrink-0 border-t border-[#EAE4DA] pt-3 sm:border-l sm:border-t-0 sm:py-1 sm:pl-4">

                            <a href="<?= e(to('posts.show', ['post' => $post->slug])) ?>"
                                class="inline-flex min-h-10 w-full items-center justify-center bg-[#B3832F] px-4 py-2.5 text-xs font-bold uppercase text-[#2A1A08] transition-colors hover:bg-[#C99A43] sm:w-auto">

                                Ler publicação

                            </a>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="border border-[#E4DDD2] bg-[#FFFFFF] px-5 py-12 text-center">

                <h3 class="text-sm font-semibold uppercase text-[#4A4038]">
                    Nenhuma publicação encontrada
                </h3>

                <p class="mt-3 text-xs leading-5 text-[#7C7268]">
                    Não encontramos publicações com os filtros selecionados.
                </p>

                <a href="<?= e(to('posts.all')) ?>"
                    class="mt-5 inline-flex min-h-10 items-center justify-center bg-[#B3832F] px-5 py-2.5 text-xs font-bold uppercase text-[#2A1A08] transition-colors hover:bg-[#C99A43]">

                    Ver todas as publicações

                </a>

            </div>

        <?php endif; ?>

        <?php if (isset($posts) && method_exists($posts, 'links')): ?>

            <div class="min-w-0 border-t border-[#E4DDD2] pt-5">

                <?= $posts->links() ?>

            </div>

        <?php endif; ?>

    </div>

</section>
