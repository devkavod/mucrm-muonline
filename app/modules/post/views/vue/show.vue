<script setup>
import { computed } from 'vue'
import { useForm, usePage } from '@inertiajs/vue3'
import { src } from '@mucrm/asset'
import Field from '@theme/components/Field.vue'
import Section from '@theme/components/Section.vue'
import Pager from '@theme/components/Pager.vue'
import { rows, when } from '@theme/lib/list'
import { commentSchema } from '@theme/lib/schemas'
import { rejectInvalid } from '@theme/lib/validate'

const props = defineProps(['post', 'comments'])

const page = usePage()
const form = useForm({ comment: '' })
const commentList = computed(() => rows(props.comments))
const appName = computed(() => page.props.app?.name)
const logged = computed(() => Boolean(page.props.auth?.user))

function submit() {
    if (rejectInvalid(form, commentSchema)) return
    form.post(route('posts.comment', { post: props.post.slug }))
}
</script>

<template>
    <div class="space-y-0">
        <Section :title="post.title">
            <img v-if="post.image" :src="src(`platform/posts/${post.image}`)" :alt="post.title" class="h-80 w-full border-b border-zinc-900 object-cover lg:h-[450px]" />
            <div class="flex flex-wrap items-center gap-3 border-b border-zinc-900 bg-zinc-900/20 px-6 py-3 text-[11px]">
                <span class="text-zinc-600">Postado por</span>
                <span class="font-semibold text-zinc-200">{{ appName }}</span>
                <span class="text-zinc-600">|</span>
                <span class="text-zinc-300">{{ when(post.created_at) }}</span>
            </div>
            <article class="p-6 text-zinc-300 lg:p-10" v-html="post.content || ''" />
        </Section>
        <Section title="Comentários">
            <div class="flex flex-col gap-4 p-6">
                <template v-if="commentList.length">
                    <article v-for="comment in commentList" :key="comment.id" class="rounded border border-zinc-900 bg-zinc-900/30 p-5">
                        <p class="mb-3 text-[11px] text-zinc-500"><span class="font-semibold text-zinc-200">{{ comment.user?.memb_name }}</span> · {{ when(comment.created_at) }}</p>
                        <p class="whitespace-pre-wrap text-sm text-zinc-400">{{ comment.comment }}</p>
                    </article>
                </template>
                <p v-else class="py-12 text-center text-sm text-zinc-600">Nenhum comentário por aqui ainda.</p>
                <Pager :source="comments" />
            </div>
            <div class="px-6 pb-12">
                <template v-if="post.active_comment">
                    <form v-if="logged" class="space-y-4 rounded border border-zinc-900 bg-zinc-900/20 p-6" @submit.prevent="submit">
                        <Field label="Comentário" name="comment" :error="form.errors.comment">
                            <textarea v-model="form.comment" rows="4" placeholder="Escreva sua opinião..." />
                        </Field>
                        <div class="flex justify-end"><button type="submit" :disabled="form.processing">Publicar Comentário</button></div>
                    </form>
                    <p v-else class="rounded border border-zinc-900 bg-zinc-900/10 py-8 text-center text-sm text-zinc-500">Faça login para comentar</p>
                </template>
                <p v-else class="text-center text-xs italic text-zinc-600">Os comentários estão encerrados para esta publicação.</p>
            </div>
        </Section>
    </div>
</template>
