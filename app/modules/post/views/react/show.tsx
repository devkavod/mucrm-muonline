import { useForm, usePage } from '@inertiajs/react'
import { src } from '@mucrm/asset'
import { route } from '@mucrm/route'
import { Field } from '@theme/components/Page'
import { Pager, Section } from '@theme/components/Section'
import { rows, when } from '@theme/lib/list'
import { commentSchema } from '@theme/lib/schemas'
import { rejectInvalid } from '@theme/lib/validate'

export default function Show({ post, comments }) {
    const { app, auth } = usePage().props
    const form = useForm({ comment: '' })

    function submit(event) {
        event.preventDefault()
        if (rejectInvalid(form, commentSchema)) return
        form.post(route('posts.comment', { post: post.slug }))
    }

    return (
        <div className="space-y-0">
            <Section title={post.title}>
                {post.image ? <img src={src(`platform/posts/${post.image}`)} alt={post.title} className="h-80 w-full border-b border-zinc-900 object-cover lg:h-[450px]" /> : null}
                <div className="flex flex-wrap items-center gap-3 border-b border-zinc-900 bg-zinc-900/20 px-6 py-3 text-[11px]">
                    <span className="text-zinc-600">Postado por</span>
                    <span className="font-semibold text-zinc-200">{app?.name}</span>
                    <span className="text-zinc-600">|</span>
                    <span className="text-zinc-300">{when(post.created_at)}</span>
                </div>
                <article className="p-6 text-zinc-300 lg:p-10" dangerouslySetInnerHTML={{ __html: post.content || '' }} />
            </Section>
            <Section title="Comentários">
                <div className="flex flex-col gap-4 p-6">
                    {rows(comments).length ? rows(comments).map((comment) => (
                        <article key={comment.id} className="rounded border border-zinc-900 bg-zinc-900/30 p-5">
                            <p className="mb-3 text-[11px] text-zinc-500"><span className="font-semibold text-zinc-200">{comment.user?.memb_name}</span> · {when(comment.created_at)}</p>
                            <p className="whitespace-pre-wrap text-sm text-zinc-400">{comment.comment}</p>
                        </article>
                    )) : <p className="py-12 text-center text-sm text-zinc-600">Nenhum comentário por aqui ainda.</p>}
                    <Pager source={comments} />
                </div>
                <div className="px-6 pb-12">
                    {post.active_comment ? (
                        auth?.user ? (
                            <form onSubmit={submit} className="space-y-4 rounded border border-zinc-900 bg-zinc-900/20 p-6">
                                <Field label="Comentário" name="comment" error={form.errors.comment}>
                                    <textarea rows={4} value={form.data.comment} onChange={(event) => form.setData('comment', event.target.value)} placeholder="Escreva sua opinião..." />
                                </Field>
                                <div className="flex justify-end"><button type="submit" disabled={form.processing}>Publicar Comentário</button></div>
                            </form>
                        ) : <p className="rounded border border-zinc-900 bg-zinc-900/10 py-8 text-center text-sm text-zinc-500">Faça login para comentar</p>
                    ) : <p className="text-center text-xs italic text-zinc-600">Os comentários estão encerrados para esta publicação.</p>}
                </div>
            </Section>
        </div>
    )
}
