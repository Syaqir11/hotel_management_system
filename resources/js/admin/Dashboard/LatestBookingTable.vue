<script setup>
import { ref, onMounted } from 'vue'
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table'

const bookings = ref([])
const loading = ref(false)
const error = ref(null)
const from = 'dashboard'

const fetchBookingList = async () => {
    try {
        loading.value = true
        error.value = null

        const response = await fetch(`dashboard/booking_list?from=${from}`, {
            headers: {
                'Accept': 'application/json'
            }
        })

        if (!response.ok) {
            throw new Error('Failed to fetch booking list')
        }

        const data = await response.json()

        if (data.success) {
            bookings.value = data.data.data || data.data
        } else {
            throw new Error(data.message)
        }
    } catch (err) {
        console.error('Error fetch booking:', err)
        error.value = err.message
    } finally {
        loading.value = false
    }
}

onMounted(() => {
    fetchBookingList()
})
</script>

<template>
    <div>
        <div class="rounded-lg border border-zinc-800 bg-zinc-950 overflow-hidden">
            <div class="flex items-center justify-between px-4 py-4 text-zinc-300">
                <span class="text-xl font-bold ">Recent Booking</span>
                <a href="/admin/bookings">More ></a>
            </div>

            <Table class="bg-transparent text-zinc-300">
                <TableHeader class="bg-zinc-900/50">
                    <TableRow class="border-zinc-800 hover:bg-transparent">
                        <TableHead class="text-zinc-400">Name</TableHead>
                        <TableHead class="text-zinc-400">Room Number</TableHead>
                        <TableHead class="text-zinc-400">Check in date</TableHead>
                        <TableHead class="text-zinc-400">Check out date</TableHead>
                        <TableHead class="text-zinc-400 text-right">Status</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow v-if="bookings.length === 0" class="border-zinc-800">
                        <TableCell colspan="5" class="text-center py-10 text-zinc-500">No bookings found.</TableCell>
                    </TableRow>

                    <TableRow v-for="booking in bookings" :key="booking.id"
                        class="border-zinc-800 hover:bg-zinc-900/50 transition-colors">
                        <TableCell class="font-medium text-white">{{ booking.user?.name || 'N/A' }}</TableCell>
                        <TableCell>{{ booking.room_id }}</TableCell>
                        <TableCell>{{ booking.check_in_date }}</TableCell>
                        <TableCell>{{ booking.check_out_date }}</TableCell>
                        <TableCell class="text-right">
                            <span class="capitalize px-2 py-1 rounded-md text-[10px] font-bold"
                                :class="booking.status_color">
                                {{ booking.status_label }}
                            </span>
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>
        </div>
    </div>
</template>
