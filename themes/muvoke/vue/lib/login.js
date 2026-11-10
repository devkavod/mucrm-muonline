import { ref } from 'vue'

/** Estado único do modal de login: qualquer componente pode abrir. */
export const loginOpen = ref(false)

export function openLogin() {
    loginOpen.value = true
}

export function closeLogin() {
    loginOpen.value = false
}
