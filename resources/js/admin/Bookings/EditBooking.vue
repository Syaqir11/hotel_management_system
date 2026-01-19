<script setup>
import { ref, computed, onMounted, watch } from 'vue'
import { useRouter } from 'vue-router'
import AppBreadhcrumb from '../layouts/AppBreadhcrumb.vue'
import Button from '@/components/ui/button/Button.vue'

import { useBookingDetails } from './composables/useBookingDetails'
import { bookingApi } from './api/bookingApi'

const router = useRouter()

const props = defineProps({
    id: {
        type: [String, Number],
        required: true,
    },
})

const { booking, bookingData, customer, loading, error, fetchBookingDetail } = useBookingDetails()

const formData = ref({
    room_id: null,
    check_in_date: '',
    check_out_date: '',
    occupancy: 1,
    status: '',
})

const submitting = ref(false)
const updateError = ref(null)

const availableStatuses = [
    { value: 'pending', label: 'Pending' },
    { value: 'confirmed', label: 'Confirmed' },
    { value: 'checked_in', label: 'Checked In' },
    { value: 'checked_out', label: 'Checked Out' },
    { value: 'cancelled', label: 'Cancelled' },
]

const availableRooms = ref([])
const fetchingRooms = ref(false)

const canFetchRooms = computed(() => {
    return formData.value.check_in_date && formData.value.check_out_date && formData.value.occupancy > 0
})

const loadBookingData = () => {
    if (!bookingData.value) return
    const b = bookingData.value
    formData.value = {
        room_id: b.room_id,
        check_in_date: b.check_in_date,
        check_out_date: b.check_out_date,
        occupancy: b.occupancy || 1,
        status: b.status,
    }
}

const fetchRooms = async () => {
    if (!canFetchRooms.value) {
        availableRooms.value = []
        return
    }

    fetchingRooms.value = true
    try {
        const rooms = await bookingApi.getAvailableRooms({
            checkInDate: formData.value.check_in_date,
            checkOutDate: formData.value.check_out_date,
            occupancy: formData.value.occupancy,
            excludeBookingId: props.id,
        })

        availableRooms.value = rooms

        // keep selected room if it is still available
        if (formData.value.room_id) {
            const exists = rooms.some((r) => r.id === formData.value.room_id)
            if (!exists) {
                formData.value.room_id = null
                updateError.value = 'The selected room is not available for these dates/occupancy. Please select another room.'
            }
        }
    } catch (err) {
        availableRooms.value = []
        updateError.value = err.message || 'Failed to fetch available rooms'
    } finally {
        fetchingRooms.value = false
    }
}

watch(
    () => [formData.value.check_in_date, formData.value.check_out_date, formData.value.occupancy],
    () => {
        if (canFetchRooms.value) fetchRooms()
    }
)

const totalDays = computed(() => {
    if (!formData.value.check_in_date || !formData.value.check_out_date) return 0
    const inDate = new Date(formData.value.check_in_date)
    const outDate = new Date(formData.value.check_out_date)
    return Math.ceil((outDate - inDate) / (1000 * 60 * 60 * 24))
})

const totalPrice = computed(() => {
    const room = availableRooms.value.find((r) => r.id === formData.value.room_id)
    if (!room) return 0
    return totalDays.value * Number(room.price_per_night || 0)
})

const updateBooking = async () => {
    if (!formData.value.room_id) {
        updateError.value = 'Please select a room'
        return
    }

    submitting.value = true
    updateError.value = null

    try {
        await bookingApi.updateBooking(props.id, formData.value)
        alert('Booking updated successfully')
        router.push(`/admin/bookings/show_booking/${props.id}`)
    } catch (err) {
        updateError.value = err.message || 'Update failed'
    } finally {
        submitting.value = false
    }
}

const cancelEdit = () => {
    router.push(`/admin/bookings/show_booking/${props.id}`)
}

onMounted(async () => {
    await fetchBookingDetail(props.id)
    loadBookingData()
    await fetchRooms()
})
</script>

<template>
    <div class="text-zinc-300 flex flex-col">
        <div class="flex justify-between items-baseline py-6">
            <div class="flex flex-col gap-2">
                <h1 class="text-xl font-bold">Edit Booking</h1>
                <AppBreadhcrumb />
            </div>
            <Button @click="cancelEdit" variant="outline" class="text-zinc-950 hover:text-zinc-300">
                Cancel
            </Button>
        </div>

        <div v-if="loading" class="text-center py-10 text-zinc-500">
            Loading booking details...
        </div>

        <div v-else-if="error" class="bg-red-900/20 border border-red-800 p-4 rounded">
            <p class="text-red-400">{{ error }}</p>
        </div>

        <div v-else-if="booking" class="w-1/2 self-center">
            <div class="bg-zinc-900/50 border border-zinc-700 rounded-lg p-6 space-y-6">
                <!-- Guest Info -->
                <div class="border-b border-zinc-800 pb-6 space-y-4">
                    <h2 class="text-lg font-semibold text-white">Guest Information</h2>

                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <label class="text-zinc-500">Name</label>
                            <p class="text-white">{{ customer?.name || 'N/A' }}</p>
                        </div>
                        <div>
                            <label class="text-zinc-500">Email</label>
                            <p class="text-white">{{ customer?.email || 'N/A' }}</p>
                        </div>
                        <div>
                            <label class="text-zinc-500">Phone</label>
                            <p class="text-white">{{ customer?.phone_number || 'N/A' }}</p>
                        </div>
                        <div>
                            <label class="text-zinc-500">Booking ID</label>
                            <p class="text-white font-mono">#{{ booking.booking.id }}</p>
                        </div>
                    </div>
                </div>

                <!-- Editable Form -->
                <form @submit.prevent="updateBooking" class="space-y-6">
                    <h2 class="text-lg font-semibold text-white">Booking Details</h2>

                    <div class="grid grid-cols-2 gap-4">
                        <input v-model="formData.check_in_date" type="date"
                            class="w-full bg-zinc-800 border border-zinc-700 rounded-lg px-4 py-2 text-white"
                            required />
                        <input v-model="formData.check_out_date" type="date"
                            class="w-full bg-zinc-800 border border-zinc-700 rounded-lg px-4 py-2 text-white"
                            required />
                    </div>

                    <div>
                        <label class="text-sm text-zinc-400 block mb-2">Occupancy</label>
                        <input v-model.number="formData.occupancy" type="number" min="1"
                            class="w-full bg-zinc-800 border border-zinc-700 rounded-lg px-4 py-2 text-white"
                            required />
                    </div>

                    <div>
                        <label class="text-sm text-zinc-400 block mb-2">
                            Room
                            <span v-if="fetchingRooms" class="text-xs text-zinc-500 ml-2">(Loading...)</span>
                        </label>

                        <select v-model="formData.room_id" :disabled="fetchingRooms || availableRooms.length === 0"
                            class="w-full bg-zinc-800 border border-zinc-700 rounded-lg px-4 py-2 text-white disabled:opacity-50"
                            required>
                            <option disabled :value="null">
                                {{
                                    fetchingRooms
                                        ? 'Loading rooms...'
                                        : availableRooms.length === 0
                                            ? 'No rooms available'
                                : 'Select room'
                                }}
                            </option>

                            <option v-for="room in availableRooms" :key="room.id" :value="room.id">
                                Room {{ room.id }} – {{ room.room_type.name }} (Max: {{ room.max_occupancy }}) – ${{
                                room.price_per_night }}/night
                            </option>
                        </select>
                    </div>

                    <div>
                        <label class="text-sm text-zinc-400 block mb-2">Status</label>
                        <select v-model="formData.status"
                            class="w-full bg-zinc-800 border border-zinc-700 rounded-lg px-4 py-2 text-white" required>
                            <option v-for="s in availableStatuses" :key="s.value" :value="s.value">
                                {{ s.label }}
                            </option>
                        </select>
                    </div>

                    <div class="bg-zinc-800/50 border border-zinc-700 rounded-lg p-4 space-y-2">
                        <div class="flex justify-between">
                            <span class="text-zinc-400">Total Days</span>
                            <span class="text-white font-medium">{{ totalDays }}</span>
                        </div>
                        <div class="flex justify-between font-bold">
                            <span class="text-zinc-400">Total Price</span>
                            <span class="text-white">${{ totalPrice.toFixed(2) }}</span>
                        </div>
                    </div>

                    <div v-if="updateError" class="bg-red-900/20 border border-red-800 p-3 rounded">
                        <p class="text-red-400 text-sm">{{ updateError }}</p>
                    </div>

                    <div class="flex gap-4">
                        <Button type="submit"
                            class="flex-1 bg-blue-600 hover:bg-blue-700 text-white disabled:opacity-50"
                            :disabled="submitting || fetchingRooms || !formData.room_id">
                            {{ submitting ? 'Updating…' : 'Update Booking' }}
                        </Button>

                        <Button type="button" variant="outline" class="flex-1 text-zinc-950 hover:text-zinc-300"
                            @click="cancelEdit">
                            Cancel
                        </Button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>
