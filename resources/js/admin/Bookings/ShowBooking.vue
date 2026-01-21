<script setup>
import { ref, computed, onMounted } from 'vue'
import Button from '@/components/ui/button/Button.vue'
import AppBreadhcrumb from '../layouts/AppBreadhcrumb.vue'

import CardPayment from './paymentMethod/CardPayment.vue'
import CashPayment from './paymentMethod/CashPayment.vue'
import QRPayment from './paymentMethod/QRPayment.vue'

import { useBookingDetails, usePayment } from './composables/useBookingDetails'
import { bookingApi } from './api/bookingApi'

const props = defineProps({
    id: {
        type: [String, Number],
        required: true,
    },
})

const {
    booking,
    bookingData,
    customer,
    status,
    isCheckedInOrLater,
    loading,
    error,
    fetchBookingDetail,
} = useBookingDetails()

const { processPayment, loading: paymentLoading } = usePayment()

const paymentMethod = ref('cash')
const isPaid = ref(false)

const transactionDetails = ref({
    method: '',
    amountPaid: 0,
    change: 0,
    staffName: 'Admin Staff',
    timestamp: '',
})

// status helpers
const canCheckIn = computed(() => status.value === 'confirmed')
const canCheckOut = computed(() => status.value === 'checked_in')
const statusUpdating = ref(false)

// delete helpers
const deleting = ref(false)
const canDelete = computed(() => {
    // you can change rules here
    // example: cannot delete after check-in/out
    return status.value !== 'checked_in' && status.value !== 'checked_out'
})

const updateStatus = async (newStatus) => {
    if (!bookingData.value) return

    statusUpdating.value = true
    try {
        const b = bookingData.value

        const payload = {
            room_id: b.room_id,
            check_in_date: b.check_in_date,
            check_out_date: b.check_out_date,
            occupancy: b.occupancy || 1,
            status: newStatus,
        }

        await bookingApi.updateBooking(props.id, payload)
        await fetchBookingDetail(props.id)
    } catch (err) {
        console.error(err)
        alert(err.message || 'Failed to update status')
    } finally {
        statusUpdating.value = false
    }
}

const deleteBooking = async () => {
    if (!canDelete.value) return

    const ok = confirm('Delete this booking? This cannot be undone.')
    if (!ok) return

    deleting.value = true
    try {
        await bookingApi.deleteBooking(props.id)
        // go back list
        window.location.href = '/admin/bookings'
    } catch (err) {
        alert(err.message || 'Delete failed')
    } finally {
        deleting.value = false
    }
}

// payment status
const checkPaymentStatus = () => {
    if (bookingData.value?.payment_status === 'paid') {
        isPaid.value = true
        if (bookingData.value.payment) {
            transactionDetails.value = {
                method: bookingData.value.payment.payment_method,
                amountPaid: bookingData.value.payment.amount_paid,
                change: bookingData.value.payment.change || 0,
                staffName: bookingData.value.payment.staff_name || 'Admin Staff',
                timestamp: bookingData.value.payment.created_at,
            }
        }
    }
}

const handlePaymentComplete = async (data) => {
    try {
        const paymentData = {
            method: data.method,
            amountPaid: data.amountPaid,
            change: data.change || 0,
            referenceNumber: data.referenceNumber || null,
        }

        await processPayment(props.id, paymentData)

        transactionDetails.value = {
            ...paymentData,
            timestamp: new Date().toLocaleString(),
            staffName: 'Admin Staff',
        }
        isPaid.value = true

        await fetchBookingDetail(props.id)
    } catch (err) {
        console.error('Payment failed:', err)
        alert('Payment processing failed. Please try again.')
    }
}

onMounted(async () => {
    await fetchBookingDetail(props.id)
    checkPaymentStatus()
})
</script>

<template>
    <div class="text-zinc-300">
        <div class="flex justify-between items-baseline py-6">
            <div class="flex flex-col gap-2">
                <h1 class="text-xl font-bold">Booking Details</h1>
                <AppBreadhcrumb />
            </div>

            <div class="flex gap-2">
                <Button @click="!isCheckedInOrLater && $router.push(`/admin/bookings/edit_booking/${id}`)"
                    variant="outline"
                    class="border-zinc-700 text-zinc-950 hover:bg-zinc-300 disabled:opacity-50 disabled:cursor-not-allowed"
                    :disabled="isCheckedInOrLater">
                    Edit Booking
                </Button>

                <Button variant="outline"
                    class="border-red-700 text-red-600 hover:bg-red-50 disabled:opacity-50 disabled:cursor-not-allowed"
                    :disabled="!canDelete || deleting" @click="deleteBooking">
                    {{ deleting ? 'Deleting…' : 'Delete' }}
                </Button>
            </div>
        </div>

        <div v-if="loading" class="text-center py-10">
            <p class="text-zinc-500">Loading booking details...</p>
        </div>

        <div v-else-if="error" class="bg-red-900/20 border border-red-800 rounded-lg p-4">
            <p class="text-red-400">{{ error }}</p>
        </div>

        <div v-else-if="booking" class="flex justify-between gap-4">
            <!-- Left: Booking summary -->
            <div class="w-1/2">
                <div class="p-4 border border-zinc-600 space-y-10">
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg font-semibold text-white">Booking Summary</h2>
                        <span class="rounded-md bg-zinc-800 px-3 py-1 text-xs font-semibold text-zinc-300">
                            BOOK #{{ booking.booking.id }}
                        </span>
                    </div>

                    <div class="space-y-4 text-sm">
                        <div class="flex justify-between border-b border-zinc-800 pb-2">
                            <span class="text-zinc-400">Guest name</span>
                            <span class="font-medium text-white">{{ customer?.name || 'N/A' }}</span>
                        </div>

                        <div class="flex justify-between border-b border-zinc-800 pb-2">
                            <span class="text-zinc-400">Email</span>
                            <span class="font-medium text-white">{{ customer?.email || 'N/A' }}</span>
                        </div>

                        <div class="flex justify-between border-b border-zinc-800 pb-2">
                            <span class="text-zinc-400">Phone number</span>
                            <span class="font-medium text-white">{{ customer?.phone_number || 'N/A' }}</span>
                        </div>

                        <div class="flex justify-between border-b border-zinc-800 pb-2">
                            <span class="text-zinc-400">Room Number</span>
                            <span class="font-medium text-white">{{ booking.booking.room.id }}</span>
                        </div>

                        <div class="flex justify-between border-b border-zinc-800 pb-2">
                            <span class="text-zinc-400">Occupancy</span>
                            <span class="font-medium text-white">{{ booking.booking.occupancy }}</span>
                        </div>

                        <div class="flex justify-between border-b border-zinc-800 pb-2">
                            <span class="text-zinc-400">Check-in Date</span>
                            <span class="font-medium text-white">{{ booking.booking.check_in_date }}</span>
                        </div>

                        <div class="flex justify-between border-b border-zinc-800 pb-2">
                            <span class="text-zinc-400">Check-out Date</span>
                            <span class="font-medium text-white">{{ booking.booking.check_out_date }}</span>
                        </div>

                        <div class="flex justify-between border-b border-zinc-800 pb-2">
                            <span class="text-zinc-400">Total Days</span>
                            <span class="font-medium text-white">
                                {{ booking.total_days ?? booking.total_nights ?? 0 }}
                            </span>
                        </div>

                        <!-- Status + action buttons -->
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex items-center gap-2">
                                <span class="text-zinc-400">Status</span>
                                <span class="px-2 py-1 rounded-md text-[10px] font-bold"
                                    :class="booking.booking.status_color">
                                    {{ booking.booking.status_label }}
                                </span>
                            </div>

                            <div class="flex gap-2">
                                <Button v-if="canCheckIn" type="button"
                                    class="bg-emerald-600 hover:bg-emerald-700 text-white" :disabled="statusUpdating"
                                    @click="updateStatus('checked_in')">
                                    {{ statusUpdating ? 'Updating…' : 'Check In' }}
                                </Button>

                                <Button v-if="canCheckOut" type="button"
                                    class="bg-indigo-600 hover:bg-indigo-700 text-white" :disabled="statusUpdating"
                                    @click="updateStatus('checked_out')">
                                    {{ statusUpdating ? 'Updating…' : 'Check Out' }}
                                </Button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Payment summary -->
            <div class="w-1/2 border border-zinc-600 p-4 space-y-10">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-white">Payment Summary</h2>
                    <span class="rounded-md bg-zinc-800 px-3 py-1 text-xs font-semibold text-zinc-300">
                        REF #{{ booking.booking.id }}
                    </span>
                </div>

                <div v-if="!isPaid" class="space-y-6">
                    <div class="grid grid-cols-3 gap-4">
                        <button @click="paymentMethod = 'cash'"
                            :class="paymentMethod === 'cash' ? 'border-zinc-400 bg-zinc-800' : 'border-zinc-700 hover:bg-zinc-900'"
                            class="rounded-lg border p-4 text-left transition">
                            <h3 class="font-semibold">Cash</h3>
                        </button>

                        <button @click="paymentMethod = 'card'"
                            :class="paymentMethod === 'card' ? 'border-zinc-400 bg-zinc-800' : 'border-zinc-700 hover:bg-zinc-900'"
                            class="rounded-lg border p-4 text-left transition">
                            <h3 class="font-semibold">Credit/Debit</h3>
                        </button>

                        <button @click="paymentMethod = 'qr'"
                            :class="paymentMethod === 'qr' ? 'border-zinc-400 bg-zinc-800' : 'border-zinc-700 hover:bg-zinc-900'"
                            class="rounded-lg border p-4 text-left transition">
                            <h3 class="font-semibold">QR</h3>
                        </button>
                    </div>

                    <div class="rounded-lg border border-zinc-700 p-6">
                        <CashPayment v-if="paymentMethod === 'cash'" :total-price="booking.total_price"
                            :loading="paymentLoading"
                            @done="(data) => handlePaymentComplete({ method: 'Cash', ...data })" />

                        <CardPayment v-if="paymentMethod === 'card'" :total-price="booking.total_price"
                            :loading="paymentLoading"
                            @done="(data) => handlePaymentComplete({ method: 'Credit Card', amountPaid: booking.total_price, change: 0, ...data })" />

                        <QRPayment v-if="paymentMethod === 'qr'" :total-price="booking.total_price"
                            :loading="paymentLoading"
                            @done="(data) => handlePaymentComplete({ method: 'QR DuitNow', amountPaid: booking.total_price, change: 0, ...data })" />
                    </div>
                </div>

                <div v-else class="bg-zinc-900/50 border border-green-900/50 rounded-xl p-8 space-y-6">
                    <div class="text-center space-y-2">
                        <div
                            class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-green-900/30 text-green-500 mb-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-white">Payment Confirmed</h3>
                        <p class="text-zinc-400 text-sm">Transaction has been processed successfully.</p>
                    </div>

                    <div class="space-y-3 border-y border-zinc-800 py-6">
                        <div class="flex justify-between">
                            <span class="text-zinc-500">Payment Method</span>
                            <span class="text-white font-medium">{{ transactionDetails.method }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-zinc-500">Total Amount</span>
                            <span class="text-white font-medium">${{ booking.total_price }}</span>
                        </div>
                        <div v-if="transactionDetails.method === 'Cash'" class="flex justify-between">
                            <span class="text-zinc-500">Cash Received</span>
                            <span class="text-white font-medium">${{ transactionDetails.amountPaid }}</span>
                        </div>
                        <div v-if="transactionDetails.method === 'Cash'" class="flex justify-between">
                            <span class="text-zinc-500">Balance Returned</span>
                            <span class="text-green-400 font-medium">${{ transactionDetails.change }}</span>
                        </div>
                    </div>

                    <div class="space-y-1 text-xs text-zinc-500">
                        <div class="flex justify-between">
                            <span>Staff Handler:</span>
                            <span>{{ transactionDetails.staffName }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Date & Time:</span>
                            <span>{{ transactionDetails.timestamp }}</span>
                        </div>
                    </div>

                    <button class="w-full py-3 bg-zinc-100 hover:bg-white text-black font-bold rounded-lg transition">
                        Print Receipt
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
