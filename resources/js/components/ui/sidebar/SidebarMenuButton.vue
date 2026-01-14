<script setup>
import { computed } from 'vue'

const props = defineProps({
    asChild: {
        type: Boolean,
        default: false
    },
    isActive: {
        type: Boolean,
        default: false
    },
    variant: {
        type: String,
        default: 'default',
        validator: (value) => ['default', 'outline'].includes(value)
    }
})

const classes = computed(() => {
    return [
        'flex w-full items-center gap-2 rounded-md px-2 py-1.5 text-sm font-medium transition-colors',
        props.isActive
            ? 'bg-accent text-accent-foreground'
            : 'hover:bg-accent hover:text-accent-foreground',
        'outline-none focus-visible:ring-2 focus-visible:ring-ring'
    ]
})
</script>

<template>
    <component :is="asChild ? 'div' : 'button'" :class="classes">
        <slot />
    </component>
</template>
