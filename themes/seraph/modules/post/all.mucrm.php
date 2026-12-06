
<section class="min-w-0 border border-[#263244] bg-[#121821] p-3 text-[#C9D3E0] sm:p-4">

    <div class="border border-[#263244] bg-[#161D28] px-4 py-3">

        <?= view('_components.web.title', ['title' => 'Todos os posts']) ?>

        <p class="mt-2 text-xs leading-5 text-[#8A97AA]">
            Acompanhe as notícias, novidades e atualizações de
            <span class="font-semibold text-[#38D3F2]">
                <?= e(config('app.server.name')) ?>
            </span>.
        </p>

    </div>

    <div class="mt-4 space-y-4">

        <form action="<?= e(to('posts.all')) ?>"
            method="GET"
            class="grid min-w-0 grid-cols-1 gap-3 border border-[#263244] bg-[#121821] p-3 sm:grid-cols-2 sm:p-4 lg:grid-cols-[minmax(0,1fr)_180px_auto] lg:items-end">

            <div class="min-w-0">

                <label for="post-search"
                    class="mb-2 block text-xs font-semibold uppercase tracking-wide text-[#8A97AA]">
                    Pesquisar publicação
                </label>

                <input type="text"
                    name="search"
                    id="post-search"
                    value="<?= e(request('search')) ?>"
                    placeholder="Pesquisar por título..."
                    autocomplete="off"
                    class="h-11 w-full min-w-0 border border-[#2E3B50] bg-[#0B1017] px-3 text-sm text-[#E8EEF6] outline-none transition-colors placeholder:text-[#5F6C7F] hover:border-[#335069] focus:border-[#38D3F2]" />

            </div>

            <div class="min-w-0">

                <label for="post-category"
                    class="mb-2 block text-xs font-semibold uppercase tracking-wide text-[#8A97AA]">
                    Categoria
                </label>

                <select name="category"
                    id="post-category"
                    class="h-11 w-full min-w-0 border border-[#2E3B50] bg-[#0B1017] px-3 text-sm text-[#E8EEF6] outline-none transition-colors hover:border-[#335069] focus:border-[#38D3F2]">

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
                class="inline-flex min-h-11 w-full cursor-pointer items-center justify-center bg-[#16B4D8] px-5 py-3 text-sm font-bold uppercase text-[#06222C] transition-colors hover:bg-[#3CCBEA] sm:col-span-2 lg:col-span-1 lg:w-auto">

                Filtrar posts

            </button>

        </form>

        <div class="flex flex-wrap items-center justify-between gap-3 border border-[#263244] bg-[#161D28] px-4 py-3">

            <div class="min-w-0">

                <h2 class="text-sm font-semibold uppercase tracking-wide text-[#C9D3E0]">
                    Publicações
                </h2>

                <p class="mt-1 text-xs text-[#7F8C9F]">
                    Notícias e conteúdos publicados no servidor.
                </p>

            </div>

            <span class="shrink-0 border border-[#335069] bg-[#0E2A36] px-3 py-2 text-xs font-semibold text-[#38D3F2]">
                <?= e(count($posts ?? [])) ?> nesta página
            </span>

        </div>

        <?php if (count($posts ?? []) > 0): ?>

            <div class="space-y-2">

                <?php foreach ($posts as $post): ?>

                    <article class="group flex min-w-0 flex-col gap-3 border border-[#263244] bg-[#121821] p-3 transition-colors duration-200 hover:border-[#38D3F2] hover:bg-[#19212D] sm:flex-row sm:items-center sm:justify-between sm:gap-4 sm:p-4">

                        <div class="min-w-0 flex-1">

                            <div class="mb-3 flex min-w-0 flex-wrap items-center gap-2">

                                <span class="text-xs font-medium text-[#7F8C9F]">
                                    Categoria:
                                </span>

                                <span class="inline-flex max-w-full items-center border border-[#202B3A] bg-[#161D28] px-2 py-1 text-xs font-semibold"
                                    style="color: #<?= e($post->category->color_tag) ?>">

                                    <span class="truncate">
                                        <?= e($post->category->name) ?>
                                    </span>

                                </span>

                            </div>

                            <h3 class="min-w-0 text-sm font-bold leading-6 text-[#E8EEF6] transition-colors group-hover:text-[#38D3F2]">

                                <a href="<?= e(to('posts.show', ['post' => $post->slug])) ?>"
                                    class="block break-words">

                                    <?= e($post->title) ?>

                                </a>

                            </h3>

                        </div>

                        <div class="shrink-0 border-t border-[#202B3A] pt-3 sm:border-l sm:border-t-0 sm:py-1 sm:pl-4">

                            <a href="<?= e(to('posts.show', ['post' => $post->slug])) ?>"
                                class="inline-flex min-h-10 w-full items-center justify-center bg-[#16B4D8] px-4 py-2.5 text-xs font-bold uppercase text-[#06222C] transition-colors hover:bg-[#3CCBEA] sm:w-auto">

                                Ler publicação

                            </a>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="border border-[#263244] bg-[#121821] px-5 py-12 text-center">

                <h3 class="text-sm font-semibold uppercase text-[#BAC6D5]">
                    Nenhuma publicação encontrada
                </h3>

                <p class="mt-3 text-xs leading-5 text-[#8A97AA]">
                    Não encontramos publicações com os filtros selecionados.
                </p>

                <a href="<?= e(to('posts.all')) ?>"
                    class="mt-5 inline-flex min-h-10 items-center justify-center bg-[#16B4D8] px-5 py-2.5 text-xs font-bold uppercase text-[#06222C] transition-colors hover:bg-[#3CCBEA]">

                    Ver todas as publicações

                </a>

            </div>

        <?php endif; ?>

        <?php if (isset($posts) && method_exists($posts, 'links')): ?>

            <div class="min-w-0 border-t border-[#263244] pt-5">

                <?= $posts->links() ?>

            </div>

        <?php endif; ?>

    </div>

</section>
