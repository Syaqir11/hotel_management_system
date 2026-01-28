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
import { useUserDetails } from './composables/useUserDetails.js'

const router = useRouter()

const props = defineProps({
    id: {
        type: [String, Number],
        required: true,
    },
})

const { user, bookings, loading, error, fetchUserDetail } = useUserDetails()

const authUser = computed(() => window.__USER__ ?? null)

const roleText = computed(() => {
    const roles = user.value?.role_names || []
    return roles.length ? roles.join(', ') : '—'
})

const createdAt = computed(() => user.value?.created_at || '—')

const isSelf = computed(() => {
    if (!authUser.value || !user.value) return false
    return String(authUser.value.id) === String(user.value.id)
})

const isAdmin = computed(() => {
    return authUser.value?.roles?.some(r => r.name === 'admin') ?? false
})

const canEditUser = computed(() => {
    if (!authUser.value || !user.value) return false
    return isAdmin.value || isSelf.value
})

onMounted(() => {
    fetchUserDetail(props.id)
})
</script>

<template>
    <div class="text-zinc-300">
        <div class="flex justify-between items-baseline py-6">
            <div class="flex flex-col gap-2">
                <h1 class="text-xl font-bold">User Details</h1>
                <AppBreadhcrumb />
            </div>

            <div class="flex gap-2">
                <Button variant="outline" class="border-zinc-700 text-zinc-950 hover:bg-zinc-300"
                    :disabled="!canEditUser" @click="router.push(`/admin/user/${props.id}/edit`)">
                    Edit User
                </Button>

                <Button variant="outline" class="border-zinc-700 text-zinc-950 hover:bg-zinc-300"
                    @click="router.push('/admin/user')">
                    Back
                </Button>
            </div>
        </div>

        <div v-if="loading" class="text-center py-10 text-zinc-500">
            Loading user details...
        </div>

        <div v-else-if="error" class="bg-red-900/20 border border-red-800 rounded-lg p-4">
            <p class="text-red-400">{{ error }}</p>
        </div>

        <div v-else-if="user" class="flex justify-between gap-4">
            <div class="w-1/2">
                <div class="p-6 border border-zinc-700 rounded-lg bg-zinc-900/40 space-y-6">
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg font-semibold text-white">Personal Info</h2>
                        <span class="rounded-md bg-zinc-800 px-3 py-1 text-xs font-semibold text-zinc-300">
                            USER #{{ user?.id }}
                        </span>
                    </div>

                    <div class="space-y-4 text-sm">
                        <div class="flex justify-between border-b border-zinc-800 pb-2">
                            <span class="text-zinc-400">Name</span>
                            <span class="font-medium text-white">{{ user?.name || '—' }}</span>
                        </div>

                        <div class="flex justify-between border-b border-zinc-800 pb-2">
                            <span class="text-zinc-400">Email</span>
                            <span class="font-medium text-white">{{ user?.email || '—' }}</span>
                        </div>

                        <div class="flex justify-between border-b border-zinc-800 pb-2">
                            <span class="text-zinc-400">Phone Number</span>
                            <span class="font-medium text-white">{{ user?.phone_number || '—' }}</span>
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
                <div class="p-6 border border-zinc-700 rounded-lg bg-zinc-900/40 space-y-4">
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
                                    <span class="px-2 py-1 rounded-md text-[10px] font-bold" :class="b.status_color">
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
            </div>
        </div>

        <div v-else class="text-center py-10 text-zinc-500">
            User not found.
        </div>
    </div>
</template>
