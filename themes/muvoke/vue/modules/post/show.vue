<script setup>
import { computed } from 'vue'
import { Link, useForm, usePage } from '@inertiajs/vue3'
import { src } from '@mucrm/asset'
import Field from '@theme/components/Field.vue'
import Pager from '@theme/components/Pager.vue'
import { rows, when } from '@theme/lib/list'
import { commentSchema } from '@theme/lib/schemas'
import { rejectInvalid } from '@theme/lib/validate'
import { openLogin } from '@theme/lib/login'

const props = defineProps(['post', 'comments'])

const page = usePage()
const form = useForm({ comment: '' })
const commentList = computed(() => rows(props.comments))
const appName = computed(() => page.props.shell?.server?.name || page.props.app?.name)
const logged = computed(() => Boolean(page.props.auth?.user))

function submit() {
    if (rejectInvalid(form, commentSchema)) return
    form.post(route('posts.comment', { post: props.post.slug }), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    })
}

function initial(name) {
    return String(name || '?').trim().charAt(0).toUpperCase()
}
</script>

<template>
    <article class="card overflow-hidden">
        <div class="relative">
            <img v-if="post.image" :src="src(`platform/posts/${post.image}`)" :alt="post.title" class="h-64 w-full object-cover sm:h-96" />
            <div v-else class="h-24 bg-[radial-gradient(circle_at_20%_0%,rgba(255,120,28,0.2),transparent_60%)]" />
            <div class="absolute inset-0 bg-gradient-to-t from-panel via-panel/30 to-transparent" />
        </div>

        <div class="relative mx-auto -mt-20 max-w-3xl px-5 pb-10 sm:px-8">
            <nav class="mb-3 flex items-center gap-1.5 text-xs text-zinc-400">
                <Link :href="route('posts.all')" class="hover:text-blue-300">Notícias</Link>
                <span class="text-zinc-700">/</span>
                <span v-if="post.category?.name" class="font-semibold" :style="{ color: `#${post.category.color_tag || 'ff8a1c'}` }">{{ post.category.name }}</span>
            </nav>
            <h1 class="display text-3xl sm:text-5xl">{{ post.title }}</h1>
            <p class="mt-4 text-sm text-zinc-500">Por <span class="font-semibold text-zinc-200">{{ appName }}</span> · {{ when(post.created_at) }}</p>

            <div class="post-content mt-8 border-t border-zinc-800 pt-8" v-html="post.content || ''" />
        </div>
    </article>

    <section class="card mx-auto w-full max-w-3xl overflow-hidden">
        <div class="card-head">
            <h2 class="card-title">Comentários</h2>
            <span class="chip">{{ commentList.length }}</span>
        </div>

        <div class="space-y-4 p-5 sm:p-6">
            <template v-if="post.active_comment">
                <form v-if="logged" class="space-y-3" novalidate @submit.prevent="submit">
                    <Field label="Seu comentário" name="comment" :error="form.errors.comment">
                        <textarea v-model="form.comment" rows="3" placeholder="Escreva sua opinião..." />
                    </Field>
                    <div class="flex justify-end">
                        <button type="submit" :disabled="form.processing">{{ form.processing ? 'Publicando...' : 'Publicar' }}</button>
                    </div>
                </form>
                <div v-else class="flex flex-col items-center gap-3 rounded-2xl border border-dashed border-zinc-800 px-6 py-6 text-center text-sm text-zinc-400 sm:flex-row sm:justify-between sm:text-left">
                    Entre na sua conta para comentar.
                    <button type="button" class="btn-ghost btn-sm" @click="openLogin">Entrar</button>
                </div>
            </template>
            <p v-else class="text-center text-xs text-zinc-500">Os comentários estão encerrados para esta publicação.</p>

            <ul v-if="commentList.length" class="space-y-3">
                <li v-for="comment in commentList" :key="comment.id" class="flex gap-3">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-zinc-800 font-display text-sm font-extrabold text-zinc-200">{{ initial(comment.user?.memb_name) }}</span>
                    <div class="min-w-0 flex-1 rounded-2xl rounded-tl-md border border-zinc-800 bg-black/25 px-4 py-3">
                        <p class="text-xs text-zinc-500"><span class="font-semibold text-zinc-100">{{ comment.user?.memb_name }}</span> · {{ when(comment.created_at) }}</p>
                        <p class="mt-1 whitespace-pre-wrap break-words text-sm text-zinc-300">{{ comment.comment }}</p>
                    </div>
                </li>
            </ul>
            <p v-else class="py-6 text-center text-sm text-zinc-500">Nenhum comentário ainda. Seja o primeiro.</p>

            <Pager :source="comments" />
        </div>
    </section>
</template>

<style scoped>
.post-content {
    color: var(--color-zinc-300);
    font-size: 1rem;
    line-height: 1.8;
    overflow-wrap: anywhere;
}

.post-content :deep(h1),
.post-content :deep(h2),
.post-content :deep(h3),
.post-content :deep(h4) {
    margin: 1.8em 0 0.6em;
    font-family: var(--font-display);
    font-weight: 800;
    line-height: 1.25;
    color: #fff;
}

.post-content :deep(h2) {
    font-size: 1.5rem;
}

.post-content :deep(h3) {
    font-size: 1.25rem;
}

.post-content :deep(p) {
    margin: 0 0 1.1em;
}

.post-content :deep(a) {
    color: var(--color-blue-400);
    text-decoration: underline;
    text-underline-offset: 3px;
}

.post-content :deep(ul),
.post-content :deep(ol) {
    margin: 0 0 1.1em;
    padding-left: 1.4em;
}

.post-content :deep(ul) {
    list-style: disc;
}

.post-content :deep(ol) {
    list-style: decimal;
}

.post-content :deep(li) {
    margin: 0.3em 0;
}

.post-content :deep(img) {
    max-width: 100%;
    height: auto;
    border-radius: 1rem;
    margin: 1.2em 0;
}

.post-content :deep(blockquote) {
    margin: 1.2em 0;
    border-left: 3px solid var(--color-blue-500);
    padding: 0.4em 0 0.4em 1em;
    color: var(--color-zinc-400);
}

.post-content :deep(strong) {
    color: #fff;
}

.post-content :deep(table) {
    width: 100%;
    border-collapse: collapse;
    margin: 1.2em 0;
    font-size: 0.875rem;
}

.post-content :deep(th),
.post-content :deep(td) {
    border: 1px solid var(--color-zinc-800);
    padding: 0.5em 0.75em;
}
</style>
