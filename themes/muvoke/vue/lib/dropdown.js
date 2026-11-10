import { onMounted, onUnmounted, ref } from 'vue'
import { router } from '@inertiajs/vue3'

/**
 * Estado aberto/fechado de um painel suspenso.
 * Fecha ao clicar fora do elemento raiz, com Esc e ao navegar.
 */
export function useDropdown() {
    const open = ref(false)
    const root = ref(null)
    let stopNavigate = null

    function close() {
        open.value = false
    }

    function toggle() {
        open.value = !open.value
    }

    function onClick(event) {
        if (open.value && root.value && !root.value.contains(event.target)) {
            close()
        }
    }

    function onKey(event) {
        if (event.key === 'Escape') {
            close()
        }
    }

    onMounted(() => {
        document.addEventListener('click', onClick)
        document.addEventListener('keydown', onKey)
        stopNavigate = router.on('navigate', close)
    })

    onUnmounted(() => {
        document.removeEventListener('click', onClick)
        document.removeEventListener('keydown', onKey)
        stopNavigate?.()
    })

    return { open, root, close, toggle }
}
