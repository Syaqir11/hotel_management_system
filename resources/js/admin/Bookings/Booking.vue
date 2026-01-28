<script setup>
import { onMounted, ref } from 'vue'
import { Search, ChevronLeft, ChevronRight, Ellipsis } from 'lucide-vue-next'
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
import { Badge } from '@/components/ui/badge'

import AppBreadhcrumb from '../layouts/AppBreadhcrumb.vue'
import AddBooking from './AddBooking.vue'
import { useBooking } from './composables/useBooking'

import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuGroup,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu'

import { useRouter } from 'vue-router'
const router = useRouter()

const {
    bookings,
    error,
    searchQuery,
    currentPage,
    lastPage,
    fetchBookings,
    deleteBooking, // from composable
} = useBooking('booking_management')

/**
 * Local UI state to show "Deleting..." only on one row
 */
const deletingId = ref(null)

const canDeleteEdit = (booking) => {
    const s = booking?.status
    return s !== 'checked_in' && s !== 'checked_out' && s !== 'cancelled'
}

const handleDeleteClick = (booking) => {
    if (!canDeleteEdit(booking)) return
    handleDelete(booking.id)
}

const handleDelete = async (id) => {
    const ok = confirm('Delete this booking? This action cannot be undone.')
    if (!ok) return

    deletingId.value = id
    try {
        // call your composable action
        await deleteBooking(id)

        // refresh current page
        await fetchBookings(currentPage.value)
    } catch (err) {
        alert(err.message || 'Delete failed')
    } finally {
        deletingId.value = null
    }
}

onMounted(() => {
    fetchBookings()
})
</script>

<template>
    <div class="text-zinc-300">
        <div class="flex flex-col gap-2 py-6">
            <h1 class="text-xl font-bold">Booking Management</h1>
            <AppBreadhcrumb />
        </div>

        <div class="flex flex-col gap-4">
            <AddBooking />

            <div class="rounded-lg border border-zinc-800 bg-zinc-950 overflow-hidden">
                <div class="flex items-center justify-between px-4 py-4">
                    <span class="text-xl font-bold">Recent Booking</span>

                    <div class="relative w-full max-w-sm">
                        <Search class="absolute left-2.5 top-2.5 h-4 w-4 text-zinc-500" />
                        <Input v-model="searchQuery" type="search" placeholder="Search by name or room..."
                            class="pl-9 bg-zinc-900 border-zinc-800 focus-visible:ring-zinc-700" />
                    </div>
                </div>

                <Table class="bg-transparent text-zinc-300">
                    <TableHeader class="bg-zinc-900/50">
                        <TableRow class="border-zinc-800 hover:bg-transparent">
                            <TableHead class="text-zinc-400">Name</TableHead>
                            <TableHead class="text-zinc-400">Room Number</TableHead>
                            <TableHead class="text-zinc-400">Check in date</TableHead>
                            <TableHead class="text-zinc-400">Check out date</TableHead>
                            <TableHead class="text-zinc-400">Status</TableHead>
                            <TableHead class="text-zinc-400">Action</TableHead>
                        </TableRow>
                    </TableHeader>

                    <TableBody>
                        <TableRow v-if="bookings.length === 0" class="border-zinc-800">
                            <TableCell colspan="6" class="text-center py-10 text-zinc-500">
                                No bookings found.
                            </TableCell>
                        </TableRow>

                        <TableRow v-for="booking in bookings" :key="booking.id"
                            class="border-zinc-800 hover:bg-zinc-900/50 transition-colors">
                            <TableCell class="font-medium">
                                <div class="flex flex-col">
                                    <div class="flex gap-2">
                                        <span>{{ booking.user?.name || booking.guest?.name || 'N/A' }}</span>
                                        <Badge variant="secondary" class="text-xs">
                                            {{ booking.user ? 'User' : 'Guest' }}
                                        </Badge>
                                    </div>
                                    <span class="text-xs text-zinc-500">
                                        {{ booking.user?.email || booking.guest?.email || '' }}
                                    </span>
                                </div>
                            </TableCell>

                            <TableCell>{{ booking.room_id }}</TableCell>
                            <TableCell>{{ booking.check_in_date }}</TableCell>
                            <TableCell>{{ booking.check_out_date }}</TableCell>

                            <TableCell>
                                <span class="px-2 py-1 rounded-md text-[10px] font-bold" :class="booking.status_color">
                                    {{ booking.status_label }}
                                </span>
                            </TableCell>

                            <TableCell>
                                <DropdownMenu class="bg-zinc-900">
                                    <DropdownMenuTrigger as-child>
                                        <Button>
                                            <Ellipsis />
                                        </Button>
                                    </DropdownMenuTrigger>

                                    <DropdownMenuContent class="w-56" align="start">
                                        <DropdownMenuLabel>Actions</DropdownMenuLabel>
                                        <DropdownMenuGroup>
                                            <DropdownMenuItem
                                                @click="router.push(`/admin/bookings/show_booking/${booking.id}`)">
                                                Show
                                            </DropdownMenuItem>

                                            <DropdownMenuItem
                                                @click="router.push(`/admin/bookings/edit_booking/${booking.id}`)"
                                                :disabled="!canDeleteEdit(booking)">
                                                Edit
                                            </DropdownMenuItem>

                                            <DropdownMenuItem class="text-red-500 hover:text-red-300"
                                                :disabled="!canDeleteEdit(booking) || deletingId === booking.id"
                                                @click="handleDeleteClick(booking)">
                                                {{ deletingId === booking.id ? 'Deleting...' : 'Delete' }}
                                            </DropdownMenuItem>
                                        </DropdownMenuGroup>
                                    </DropdownMenuContent>
                                </DropdownMenu>
                            </TableCell>
                        </TableRow>
                    </TableBody>
                </Table>

                <div class="flex items-center justify-between px-4 py-4 border-t border-zinc-800 bg-zinc-900/20">
                    <div class="text-sm text-zinc-500">Showing page {{ currentPage }} of {{ lastPage }}</div>

                    <div class="flex items-center space-x-2">
                        <Button variant="outline" size="sm" class="bg-zinc-900 border-zinc-800 hover:bg-zinc-800"
                            :disabled="currentPage === 1" @click="fetchBookings(currentPage - 1)">
                            <ChevronLeft class="h-4 w-4 mr-1" />
                            Previous
                        </Button>

                        <Button variant="outline" size="sm" class="bg-zinc-900 border-zinc-800 hover:bg-zinc-800"
                            :disabled="currentPage === lastPage" @click="fetchBookings(currentPage + 1)">
                            Next
                            <ChevronRight class="h-4 w-4 ml-1" />
                        </Button>
                    </div>
                </div>

                <div v-if="error" class="px-4 pb-4 text-sm text-red-400">
                    {{ error }}
                </div>
            </div>
        </div>
    </div>
</template>
