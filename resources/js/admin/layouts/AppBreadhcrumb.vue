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

const crumbs = computed(() => {
    const bc = route.meta?.breadcrumbs
    if (!bc) return []
    return typeof bc === 'function' ? bc(route) : bc
})
</script>

<template>
    <Breadcrumb>
        <BreadcrumbList class="text-white">
            <template v-for="(c, i) in crumbs" :key="i">
                <BreadcrumbItem>
                    <BreadcrumbLink v-if="c.to" as-child>
                        <a :href="c.to" class="text-zinc-400 hover:text-zinc-200">{{ c.label }}</a>
                    </BreadcrumbLink>

                    <BreadcrumbPage v-else class="text-white">
                        {{ c.label }}
                    </BreadcrumbPage>
                </BreadcrumbItem>

                <BreadcrumbSeparator v-if="i < crumbs.length - 1">
                    <ChevronRight />
                </BreadcrumbSeparator>
            </template>
        </BreadcrumbList>
    </Breadcrumb>
</template>
