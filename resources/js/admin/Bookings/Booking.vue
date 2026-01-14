<script setup>
import { ref, onMounted, watch } from 'vue'
import {
    Search,
    ChevronLeft,
    ChevronRight,
} from 'lucide-vue-next'
import { Input } from '@/components/ui/input'
import { Button } from '@/components/ui/button'
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table'
import Breadcrumb from './Breadcrumb.vue'
import AddBooking from './AddBooking.vue'

const bookings = ref([])
const error = ref(null)
const searchQuery = ref('')
const from = 'booking_management'

const currentPage = ref(1)
const lastPage = ref(1)
const totalItems = ref(0)

const fetchBookingList = async (page = 1) => {
    try {
        error.value = null

        const response = await fetch(`dashboard/booking_list?from=${from}&query=${searchQuery.value}&page=${page}`, {
            headers: {
                'Accept': 'application/json'
            }
        })

        if (!response.ok) throw new Error('Failed to fetch booking list')

        const data = await response.json()

        if (data.success) {
            const result = data.data
            bookings.value = result.data || result
            currentPage.value = result.current_page || 1
            lastPage.value = result.last_page || 1
            totalItems.value = result.total || 0
        } else {
            throw new Error(data.message)
        }
    } catch (err) {
        console.error('Error fetch booking:', err)
        error.value = err.message
    }
}

let timeout = null
watch(searchQuery, () => {
    clearTimeout(timeout)
    timeout = setTimeout(() => {
        fetchBookingList(1)
    }, 400)
})

onMounted(() => {
    fetchBookingList()
})
</script>

<template>
    <div>
        <div class="flex justify-between items-baseline py-6">
            <h1 class="text-xl font-bold text-white">Booking Management</h1>
            <Breadcrumb />
        </div>

        <div class="flex flex-col gap-4 ">
            <AddBooking />
            <div class="rounded-lg border border-zinc-800 bg-zinc-950 overflow-hidden">
                <div class="flex items-center justify-between px-4 py-4">
                    <span class="text-xl font-bold text-white">Recent Booking</span>

                    <div class="relative w-full max-w-sm">
                        <Search class="absolute left-2.5 top-2.5 h-4 w-4 text-zinc-500" />
                        <Input v-model="searchQuery" type="search" placeholder="Search by name or room..."
                            class="pl-9 bg-zinc-900 border-zinc-800 text-white focus-visible:ring-zinc-700" />
                    </div>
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
                            <TableCell colspan="5" class="text-center py-10 text-zinc-500">No bookings found.
                            </TableCell>
                        </TableRow>

                        <TableRow v-for="booking in bookings" :key="booking.id"
                            class="border-zinc-800 hover:bg-zinc-900/50 transition-colors">
                            <TableCell class="font-medium text-white">{{ booking.user?.name || 'N/A' }}</TableCell>
                            <TableCell>{{ booking.room_id }}</TableCell>
                            <TableCell>{{ booking.check_in_date }}</TableCell>
                            <TableCell>{{ booking.check_out_date }}</TableCell>
                            <TableCell class="text-right">
                                <span class="px-2 py-1 rounded-md text-[10px] font-bold" :class="booking.status_color">
                                    {{ booking.status_label }}
                                </span>
                            </TableCell>
                        </TableRow>
                    </TableBody>
                </Table>

                <div class="flex items-center justify-between px-4 py-4 border-t border-zinc-800 bg-zinc-900/20">
                    <div class="text-sm text-zinc-500">
                        Showing page {{ currentPage }} of {{ lastPage }}
                    </div>
                    <div class="flex items-center space-x-2">
                        <Button variant="outline" size="sm"
                            class="bg-zinc-900 border-zinc-800 text-white hover:bg-zinc-800"
                            :disabled="currentPage === 1" @click="fetchBookingList(currentPage - 1)">
                            <ChevronLeft class="h-4 w-4 mr-1" />
                            Previous
                        </Button>
                        <Button variant="outline" size="sm"
                            class="bg-zinc-900 border-zinc-800 text-white hover:bg-zinc-800"
                            :disabled="currentPage === lastPage" @click="fetchBookingList(currentPage + 1)">
                            Next
                            <ChevronRight class="h-4 w-4 ml-1" />
                        </Button>
                    </div>
                </div>
            </div>
        </div>

    </div>
</template>
