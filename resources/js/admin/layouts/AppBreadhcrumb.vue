<script setup>
import { computed } from 'vue'
import { useRoute } from 'vue-router'
import { ChevronRight } from 'lucide-vue-next'
import {
    Breadcrumb,
    BreadcrumbItem,
    BreadcrumbLink,
    BreadcrumbList,
    BreadcrumbPage,
    BreadcrumbSeparator,
} from '@/components/ui/breadcrumb'

const route = useRoute()

const items = computed(() => route.meta?.breadcrumbs || [])
</script>

<template>
    <Breadcrumb>
        <BreadcrumbList class="text-white">
            <template v-for="(item, i) in items" :key="i">
                <BreadcrumbItem>
                    <BreadcrumbPage v-if="i === items.length - 1" class="text-white">
                        {{ item.label }}
                    </BreadcrumbPage>

                    <BreadcrumbLink v-else as-child>
                        <a :href="item.to" class="text-zinc-400 hover:text-zinc-200">
                            {{ item.label }}
                        </a>
                    </BreadcrumbLink>
                </BreadcrumbItem>

                <BreadcrumbSeparator v-if="i !== items.length - 1">
                    <ChevronRight class="text-zinc-500" />
                </BreadcrumbSeparator>
            </template>
        </BreadcrumbList>
    </Breadcrumb>
</template>
