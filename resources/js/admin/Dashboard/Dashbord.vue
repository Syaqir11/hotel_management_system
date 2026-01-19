<script setup>
import { ref, onMounted } from 'vue'
import AppBreadhcrumb from '../layouts/AppBreadhcrumb.vue';
import Card from './Card.vue'
import LatestBookingTable from './LatestBookingTable.vue'
import RecentComment from './RecentComment.vue';
import Calendar from './Calendar.vue'
</script>

<template>
    <div>
        <div class="flex flex-col gap-2 py-6">
            <h1 class="text-xl font-bold text-white">Dashboard</h1>
            <AppBreadhcrumb />
        </div>
        <div class="flex flex-col gap-10">
            <Card />
            <LatestBookingTable />
            <div class="grid grid-cols-2 gap-4 w-full">
                <RecentComment />
                <div class="border-zinc-800 border">
                    <Calendar class="bg-zinc-950 h-full" />
                </div>
            </div>
        </div>
    </div>
</template>
