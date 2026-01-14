<script setup>
import { ref, onMounted } from 'vue'
import {
    Card,
    CardContent,
    CardDescription,
    CardFooter,
    CardHeader,
    CardTitle,
} from '@/components/ui/card'

const totalUser = ref(0)
const totalStaff = ref(0)
const totalBooking = ref(0)

const fetchTotalUser = async () => {
    try {
        const response = await fetch('/admin/dashboard/total_user', {
            headers: { Accept: 'application/json' }
        })

        const data = await response.json()
        totalUser.value = data.data
    } catch (e) {
        console.error(e)
    }
}
const fetchTotalStaff = async () => {
    try {
        const response = await fetch('/admin/dashboard/total_staff', {
            headers: { Accept: 'application/json' }
        })

        const data = await response.json()
        totalStaff.value = data.data
    } catch (e) {
        console.error(e)
    }
}
const fetchTotalBooking = async () => {
    try {
        const response = await fetch('/admin/dashboard/total_booking', {
            headers: { Accept: 'application/json' }
        })

        const data = await response.json()
        totalBooking.value = data.data
    } catch (e) {
        console.error(e)
    }
}

onMounted(() => {
    fetchTotalUser()
    fetchTotalStaff()
    fetchTotalBooking()
}
)

const items = ref([
    {
        title: 'Users',
        desc: 'Total user',
        data: totalUser
    },
    {
        title: 'Staff',
        desc: 'Total staff',
        data: totalStaff
    },
    {
        title: 'Earnings',
        desc: 'Total earnings',
        data: 222222
    },
    {
        title: 'Bookings',
        desc: 'Total bookings',
        data: totalBooking
    },
])
</script>

<template>
    <div class="grid grid-cols-2 gap-4">
        <Card v-for="item in items" :key="item.title" class="rounded-lg border border-zinc-800 bg-zinc-950">
            <CardHeader class="flex flex-col gap-6 w-full">
                <CardTitle class="text-lg font-bold text-white border-b-2 border-zinc-600 w-full pb-4">{{ item.title }}
                </CardTitle>
                <CardDescription>{{ item.desc }}</CardDescription>
            </CardHeader>
            <CardContent>
                <p class="text-white">{{ item.data }}</p>
            </CardContent>
        </Card>
    </div>
</template>
