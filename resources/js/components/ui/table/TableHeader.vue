<script setup>
import { cn } from "@/lib/utils";

const props = defineProps({
    class: { type: null, required: false },
});
</script>

<template>
    <thead data-slot="table-header" :class="cn('[&_tr]:border-b-2', props.class)">
        <slot />
    </thead>
</template>
