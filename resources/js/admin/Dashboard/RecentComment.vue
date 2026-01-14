<script setup>
import { ScrollArea } from '@/components/ui/scroll-area'
import { Separator } from '@/components/ui/separator'

const tags = Array.from({ length: 50 }).map(
    (_, i, a) => `Comment ${a.length - i}`,
)
</script>

<template>
    <div class="px-2 py-4 rounded-lg border border-zinc-800 bg-zinc-950 text-white">
        <span class=" text-xl font-bold ">Recent Comments</span>
        <ScrollArea class=" h-72 w-full">
            <div class="p-4">
                <template v-for="tag in tags" :key="tag">
                    <div class="text-sm">
                        {{ tag }}
                    </div>
                    <Separator class="my-2" />
                </template>
            </div>
        </ScrollArea>
    </div>
</template>
