<script setup>
import { computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { Button } from '@/components/ui/button'
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table'
import AppBreadhcrumb from '../layouts/AppBreadhcrumb.vue'
import { useStaffDetails } from './composables/useStaffDetails.js'

const router = useRouter()

const props = defineProps({
    id: {
        type: [String, Number],
        required: true,
    },
})

const {
    staff,
    bookings,
    payments,
    loading,
    error,
    fetchStaffPaymentHistory,
    fetchStaffDetail,
} = useStaffDetails()

const roleText = computed(() => {
    const roles = staff.value?.role_names || []
    return roles.length ? roles.join(', ') : '—'
})

const createdAt = computed(() => staff.value?.created_at || '—')

onMounted(() => {
    fetchStaffPaymentHistory(props.id)
    fetchStaffDetail(props.id)
})
</script>

<template>
    <div class="text-zinc-300">
        <!-- Header -->
        <div class="flex justify-between items-baseline py-6">
            <div class="flex flex-col gap-2">
                <h1 class="text-xl font-bold">Staff Details</h1>
                <AppBreadhcrumb />
            </div>

            <div class="flex gap-2">
                <Button variant="outline" class="border-zinc-700 text-zinc-950 hover:bg-zinc-300"
                    @click="router.push(`/admin/staff/${id}/edit`)">
                    Edit Staff
                </Button>

                <Button variant="outline" class="border-zinc-700 text-zinc-950 hover:bg-zinc-300"
                    @click="router.push('/admin/staff')">
                    Back
                </Button>
            </div>
        </div>

        <div v-if="loading" class="text-center py-10 text-zinc-500">
            Loading staff details...
        </div>

        <div v-else-if="error" class="bg-red-900/20 border border-red-800 rounded-lg p-4">
            <p class="text-red-400">{{ error }}</p>
        </div>

        <div v-else class="flex justify-between gap-4">
            <div class="w-1/2">
                <div class="p-6 border border-zinc-700 rounded-lg bg-zinc-900/40 space-y-6">
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg font-semibold text-white">Personal Info</h2>
                        <span class="rounded-md bg-zinc-800 px-3 py-1 text-xs font-semibold text-zinc-300">
                            STAFF #{{ staff?.id }}
                        </span>
                    </div>

                    <div class="space-y-4 text-sm">
                        <div class="flex justify-between border-b border-zinc-800 pb-2">
                            <span class="text-zinc-400">Name</span>
                            <span class="font-medium text-white">{{ staff?.name || '—' }}</span>
                        </div>

                        <div class="flex justify-between border-b border-zinc-800 pb-2">
                            <span class="text-zinc-400">Email</span>
                            <span class="font-medium text-white">{{ staff?.email || '—' }}</span>
                        </div>

                        <div class="flex justify-between border-b border-zinc-800 pb-2">
                            <span class="text-zinc-400">Phone Number</span>
                            <span class="font-medium text-white">{{ staff?.phone_number || '—' }}</span>
                        </div>

                        <div class="flex justify-between border-b border-zinc-800 pb-2">
                            <span class="text-zinc-400">Roles</span>
                            <span class="font-medium text-white">{{ roleText }}</span>
                        </div>

                        <div class="flex justify-between">
                            <span class="text-zinc-400">Created At</span>
                            <span class="font-medium text-white">{{ createdAt }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="w-1/2">
                <div class="flex flex-col gap-6">
                    <div class="h-100 p-6 border border-zinc-700 rounded-lg bg-zinc-900/40 space-y-4 overflow-y-auto">
                        <div class="flex items-center justify-between">
                            <h2 class="text-lg font-semibold text-white">Booking History</h2>
                            <span class="text-xs text-zinc-500">
                                {{ bookings.length }} record(s)
                            </span>
                        </div>

                        <Table class="bg-transparent">
                            <TableHeader class="bg-zinc-900/50">
                                <TableRow class="border-zinc-800 hover:bg-transparent">
                                    <TableHead class="text-zinc-400">Booking ID</TableHead>
                                    <TableHead class="text-zinc-400">Room</TableHead>
                                    <TableHead class="text-zinc-400">Check In</TableHead>
                                    <TableHead class="text-zinc-400">Check Out</TableHead>
                                    <TableHead class="text-zinc-400">Status</TableHead>
                                    <TableHead class="text-zinc-400">Action</TableHead>
                                </TableRow>
                            </TableHeader>

                            <TableBody>
                                <TableRow v-if="bookings.length === 0" class="border-zinc-800">
                                    <TableCell colspan="6" class="text-center py-8 text-zinc-500">
                                        No booking history found.
                                    </TableCell>
                                </TableRow>

                                <TableRow v-for="b in bookings" :key="b.id"
                                    class="border-zinc-800 hover:bg-zinc-900/50 transition-colors">
                                    <TableCell class="font-medium">#{{ b.id }}</TableCell>
                                    <TableCell>{{ b.room_id }}</TableCell>
                                    <TableCell>{{ b.check_in_date }}</TableCell>
                                    <TableCell>{{ b.check_out_date }}</TableCell>
                                    <TableCell>
                                        <span class="px-2 py-1 rounded-md text-[10px] font-bold"
                                            :class="b.status_color">
                                            {{ b.status_label }}
                                        </span>
                                    </TableCell>
                                    <TableCell>
                                        <Button size="sm" variant="outline"
                                            class="bg-zinc-900 border-zinc-800 hover:bg-zinc-800"
                                            @click="router.push(`/admin/bookings/show_booking/${b.id}`)">
                                            View
                                        </Button>
                                    </TableCell>
                                </TableRow>
                            </TableBody>
                        </Table>
                    </div>
                    <div class="p-6 border border-zinc-700 rounded-lg bg-zinc-900/40 space-y-4 h-100 overflow-y-auto">

                        <div class="flex items-center justify-between">
                            <h2 class="text-lg font-semibold text-white">Payment Handle History</h2>
                            <span class="text-xs text-zinc-500">
                                {{ payments.length }} record(s)
                            </span>
                        </div>

                        <Table class="bg-transparent">
                            <TableHeader class="bg-zinc-900/50">
                                <TableRow class="border-zinc-800 hover:bg-transparent">
                                    <TableHead class="text-zinc-400">Payment ID</TableHead>
                                    <TableHead class="text-zinc-400">Booking ID</TableHead>
                                    <TableHead class="text-zinc-400">Payment Method</TableHead>
                                    <TableHead class="text-zinc-400">Amount Paid</TableHead>
                                    <TableHead class="text-zinc-400">Status</TableHead>
                                    <TableHead class="text-zinc-400">Action</TableHead>
                                </TableRow>
                            </TableHeader>

                            <TableBody>
                                <TableRow v-if="payments.length === 0" class="border-zinc-800">
                                    <TableCell colspan="6" class="text-center py-8 text-zinc-500">
                                        No booking history found.
                                    </TableCell>
                                </TableRow>

                                <TableRow v-for="p in payments" :key="p.id"
                                    class="border-zinc-800 hover:bg-zinc-900/50 transition-colors">
                                    <TableCell class="font-medium">#{{ p.id }}</TableCell>
                                    <TableCell>{{ p.booking_id }}</TableCell>
                                    <TableCell>{{ p.payment_method }}</TableCell>
                                    <TableCell>{{ p.amount_paid }}</TableCell>
                                    <!-- <TableCell> -->
                                    <!--     <span class="px-2 py-1 rounded-md text-[10px] font-bold" -->
                                    <!--         :class="b.status_color"> -->
                                    <!--         {{ p.status_label }} -->
                                    <!--     </span> -->
                                    <!-- </TableCell> -->
                                    <TableCell>
                                        <Button size="sm" variant="outline"
                                            class="bg-zinc-900 border-zinc-800 hover:bg-zinc-800"
                                            @click="router.push(`/admin/bookings/show_booking/${p.booking_id}`)">
                                            View
                                        </Button>
                                    </TableCell>
                                </TableRow>
                            </TableBody>
                        </Table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
