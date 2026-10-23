import { Link } from '@inertiajs/react'
import { route } from '@mucrm/route'
import { FilterForm, Pager, Section } from '@theme/components/Section'
import { rows } from '@theme/lib/list'

export default function All({ posts, categories, filters }) {
    const list = rows(posts)

    return (
        <Section title="Todos os posts">
            <FilterForm action={route('posts.all')}>
                <div className="flex flex-col gap-3 p-4 md:flex-row">
                    <input name="search" defaultValue={filters?.search || ''} placeholder="Pesquisar por título..." className="w-full rounded border border-zinc-800 bg-zinc-950 p-2.5 text-sm text-zinc-300 md:flex-1" />
                    <select name="category" defaultValue={filters?.category || ''} className="rounded border border-zinc-800 bg-zinc-950 p-2.5 text-sm text-zinc-300">
                        <option value="">Todas as categorias</option>
                        {rows(categories).map((category) => <option key={category.id || category.slug} value={category.slug}>{category.name}</option>)}
                    </select>
                    <button type="submit">Filtrar</button>
                </div>
            </FilterForm>
            <div className="flex flex-col gap-4 px-6 pb-6">
                {list.length ? list.map((post) => (
                    <article key={post.id || post.slug} className="flex flex-col justify-between gap-4 rounded border border-zinc-900 bg-zinc-900/30 p-5 sm:flex-row sm:items-center">
                        <div>
                            <p className="mb-2 text-[11px]"><span className="text-zinc-600">Categoria </span><span className="font-semibold" style={{ color: `#${post.category?.color_tag || 'a1a1aa'}` }}>{post.category?.name}</span></p>
                            <h2 className="text-base font-semibold text-zinc-200">{post.title}</h2>
                        </div>
                        <Link href={route('posts.show', { post: post.slug })} className="rounded border border-zinc-800 px-4 py-2 text-xs font-semibold text-zinc-400 hover:bg-zinc-800 hover:text-zinc-200">Ler publicação</Link>
                    </article>
                )) : <p className="py-12 text-center text-sm text-zinc-600">Nenhum post encontrado na sua pesquisa.</p>}
            </div>
            <div className="px-6 pb-6"><Pager source={posts} /></div>
        </Section>
    )
}
