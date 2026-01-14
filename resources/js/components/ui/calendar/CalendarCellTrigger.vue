<script setup>
import { reactiveOmit } from "@vueuse/core";
import { CalendarCellTrigger, useForwardProps } from "reka-ui";
import { cn } from "@/lib/utils";
import { buttonVariants } from '@/components/ui/button';

const props = defineProps({
    day: { type: null, required: true },
    month: { type: null, required: true },
    asChild: { type: Boolean, required: false },
    as: { type: null, required: false, default: "button" },
    class: { type: null, required: false },
});

const delegatedProps = reactiveOmit(props, "class");

const forwardedProps = useForwardProps(delegatedProps);
</script>

<template>
    <CalendarCellTrigger data-slot="calendar-cell-trigger" :class="cn(
        buttonVariants({ variant: 'ghost' }),
        'size-8 p-0 font-normal aria-selected:opacity-100 cursor-default',
        '[&[data-today]:not([data-selected])]:bg-zinc-700 [&[data-today]:not([data-selected])]:text-accent',
        // Selected
        'data-[selected]:bg-white data-[selected]:text-primary data-[selected]:opacity-100 data-[selected]:hover:bg-white data-[selected]:hover:text-primary-foreground data-[selected]:focus:bg-white data-[selected]:focus:text-zinc-950',
        // Disabled
        'data-[disabled]:text-muted-foreground data-[disabled]:opacity-50',
        // Unavailable
        'data-[unavailable]:text-zinc-600 data-[unavailable]:line-through',
        // Outside months
        'data-[outside-view]:text-muted-foreground',
        props.class,
    )
        " v-bind="forwardedProps">
        <slot />
    </CalendarCellTrigger>
</template>
