<script setup>
import { provide, ref } from 'vue'

const props = defineProps({
    side: {
        type: String,
        default: 'left',
        validator: (value) => ['left', 'right'].includes(value)
    },
    variant: {
        type: String,
        default: 'sidebar',
        validator: (value) => ['sidebar', 'floating', 'inset'].includes(value)
    },
    collapsible: {
        type: String,
        default: 'offcanvas',
        validator: (value) => ['offcanvas', 'icon', 'none'].includes(value)
    }
})

const isOpen = ref(true)

provide('sidebar', {
    isOpen,
    side: props.side,
    variant: props.variant,
    collapsible: props.collapsible
})
</script>

<template>
    <aside :class="[
        'relative flex h-screen w-64 flex-col border-r bg-background',
        side === 'right' ? 'border-l' : 'border-r'
    ]">
        <slot />
    </aside>
</template>
