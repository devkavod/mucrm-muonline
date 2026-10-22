
<section class="overflow-hidden rounded-xl border border-white/10 bg-[#151619] font-sans text-[#EDEAE6]">

    <div class="border-b border-white/10 bg-[#1C1D21] px-5 py-4 sm:px-6">

        <?= view('_components.web.title', ['title' => 'Todos os posts']) ?>

        <p class="mt-2 text-xs leading-5 text-[#969398]">
            Acompanhe as notícias, novidades e atualizações de <?= e(config('app.server.name')) ?>.
        </p>

    </div>

    <div class="space-y-5 p-4 sm:p-5">

        <form action="<?= e(to('posts.all')) ?>"
            method="GET"
            class="grid grid-cols-1 gap-3 rounded-lg border border-white/10 bg-[#1C1D21] p-4 sm:grid-cols-2 lg:grid-cols-[minmax(0,1fr)_220px_auto] lg:items-end">

            <div class="min-w-0">

                <label for="post-search"
                    class="mb-2 block text-xs font-semibold text-[#C9C4BE]">
                    Pesquisar publicação
                </label>

                <input type="text"
                    name="search"
                    id="post-search"
                    value="<?= e(request('search')) ?>"
                    placeholder="Pesquisar por título..."
                    autocomplete="off"
                    class="h-11 w-full rounded-md border border-white/10 bg-[#25262A] px-3.5 text-sm text-white outline-none transition-colors placeholder:text-[#77767B] hover:border-white/20 focus:border-[#C49B6B]" />

            </div>

            <div class="min-w-0">

                <label for="post-category"
                    class="mb-2 block text-xs font-semibold text-[#C9C4BE]">
                    Categoria
                </label>

                <select name="category"
                    id="post-category"
                    class="h-11 w-full rounded-md border border-white/10 bg-[#25262A] px-3 text-sm text-[#DDD8D3] outline-none transition-colors hover:border-white/20 focus:border-[#C49B6B]">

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
                class="inline-flex h-11 w-full cursor-pointer items-center justify-center rounded-md border border-[#C39B6B] bg-[#BD9564] px-6 text-sm font-bold text-[#171411] transition-colors hover:border-[#E0B986] hover:bg-[#D4AE7D] sm:col-span-2 lg:col-span-1 lg:w-auto">

                Filtrar posts

            </button>

        </form>

        <div class="flex flex-wrap items-center justify-between gap-3 px-1">

            <div>

                <h2 class="text-sm font-bold text-[#F0ECE7]">
                    Publicações
                </h2>

                <p class="mt-1 text-xs text-[#918D91]">
                    Notícias e conteúdos publicados no servidor.
                </p>

            </div>

            <span class="rounded-md border border-[#71583C] bg-[#29241F] px-3 py-2 text-xs font-semibold text-[#D6AF80]">
                <?= e(count($posts ?? [])) ?> nesta página
            </span>

        </div>

        <?php if (count($posts ?? []) > 0): ?>

            <div class="space-y-2">

                <?php foreach ($posts as $post): ?>

                    <article class="group flex min-w-0 flex-col gap-4 rounded-lg border border-white/10 bg-[#1C1D21] p-4 transition-colors duration-200 hover:border-[#806348] hover:bg-[#222327] sm:flex-row sm:items-center sm:justify-between sm:px-5">

                        <div class="min-w-0 flex-1">

                            <div class="mb-3 flex flex-wrap items-center gap-2">

                                <span class="text-xs font-medium text-[#918D91]">
                                    Categoria
                                </span>

                                <span class="rounded-md border border-white/10 bg-[#151619] px-2.5 py-1 text-xs font-bold"
                                    style="color: #<?= e($post->category->color_tag) ?>">

                                    <?= e($post->category->name) ?>

                                </span>

                            </div>

                            <h3 class="text-sm font-bold leading-6 text-[#F0ECE7] transition-colors group-hover:text-[#E8C294] sm:text-base">

                                <a href="<?= e(to('posts.show', ['post' => $post->slug])) ?>"
                                    class="break-words">

                                    <?= e($post->title) ?>

                                </a>

                            </h3>

                        </div>

                        <div class="shrink-0 sm:border-l sm:border-white/10 sm:pl-5">

                            <a href="<?= e(to('posts.show', ['post' => $post->slug])) ?>"
                                class="inline-flex min-h-10 w-full items-center justify-center rounded-md border border-[#71583C] bg-[#30281F] px-5 py-2.5 text-xs font-bold text-[#E5BF91] transition-colors hover:border-[#C49B6B] hover:bg-[#3A2F23] hover:text-white sm:w-auto">

                                Ler publicação

                            </a>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="rounded-lg border border-white/10 bg-[#1C1D21] px-5 py-12 text-center">

                <h3 class="text-sm font-semibold text-[#D5D0CB]">
                    Nenhuma publicação encontrada
                </h3>

                <p class="mt-2 text-xs leading-5 text-[#918D91]">
                    Não encontramos publicações com os filtros selecionados.
                </p>

                <a href="<?= e(to('posts.all')) ?>"
                    class="mt-5 inline-flex min-h-10 items-center justify-center rounded-md border border-[#80613F] bg-[#30281F] px-5 py-2.5 text-xs font-bold text-[#E5BF91] transition-colors hover:border-[#C49B6B] hover:text-white">

                    Ver todas as publicações

                </a>

            </div>

        <?php endif; ?>

        <?php if (isset($posts) && method_exists($posts, 'links')): ?>

            <div class="flex justify-end border-t border-white/10 pt-5">
                <?= $posts->links() ?>
            </div>

        <?php endif; ?>

    </div>

</section>
