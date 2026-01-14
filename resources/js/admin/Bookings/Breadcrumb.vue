<script setup>
import { ChevronRight } from 'lucide-vue-next'
import {
    Breadcrumb,
    BreadcrumbItem,
    BreadcrumbLink,
    BreadcrumbList,
    BreadcrumbPage,
    BreadcrumbSeparator,
} from '@/components/ui/breadcrumb'
</script>

<template>
    <Breadcrumb>
        <BreadcrumbList class="text-white">
            <BreadcrumbItem>
                <BreadcrumbLink as-child>
                    <a href="/admin/dashboard" class="text-zinc-400">Home</a>
                </BreadcrumbLink>
            </BreadcrumbItem>
            <BreadcrumbSeparator>
                <ChevronRight />
            </BreadcrumbSeparator>
            <BreadcrumbItem>
                <BreadcrumbPage class="text-white">Booking Management</BreadcrumbPage>
            </BreadcrumbItem>
        </BreadcrumbList>
    </Breadcrumb>
</template>
