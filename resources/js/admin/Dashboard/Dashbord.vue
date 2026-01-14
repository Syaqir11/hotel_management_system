<script setup>
import { ref, onMounted } from 'vue'
import Breadcrumb from '../layouts/Breadcrumb.vue'
import Card from './Card.vue'
import LatestBookingTable from './LatestBookingTable.vue'
import RecentComment from './RecentComment.vue';
import Calendar from './Calendar.vue'
</script>

<template>
    <div>
        <div class="flex justify-between items-baseline py-6">
            <h1 class="text-xl font-bold text-white">Dashboard</h1>
            <Breadcrumb />
        </div>
        <div class="flex flex-col gap-10">
            <Card />
            <LatestBookingTable />
            <div class="grid grid-cols-2 w-full">
                <RecentComment />
                <Calendar class="text-black bg-white" />
            </div>
        </div>
    </div>
</template>
