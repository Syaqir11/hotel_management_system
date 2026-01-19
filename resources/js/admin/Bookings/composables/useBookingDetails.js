import { ref, computed } from 'vue'
import { bookingApi } from '../api/bookingApi'
import axios from 'axios'

export function useBookingDetails() {
    const booking = ref(null)
    const loading = ref(false)
    const error = ref(null)

    const fetchBookingDetail = async (id) => {
        try {
            loading.value = true
            error.value = null
            const result = await bookingApi.fetchBookingDetails(id)
            booking.value = result.data
        } catch (err) {
            error.value = err.message || 'Failed to load booking'
        } finally {
            loading.value = false
        }
    }

    const bookingData = computed(() => booking.value?.booking || null)
    const status = computed(() => bookingData.value?.status || '')

    // ✅ user OR guest
    const customer = computed(() => bookingData.value?.user || bookingData.value?.guest || null)

    const isCheckedInOrLater = computed(() => {
        const s = status.value
        return s === 'checked_in' || s === 'checked_out'
    })

    return {
        booking,
        bookingData,
        customer,
        status,
        isCheckedInOrLater,
        loading,
        error,
        fetchBookingDetail,
    }
}

export function usePayment() {
    const loading = ref(false)
    const error = ref(null)

    const processPayment = async (bookingId, paymentData) => {
        loading.value = true
        error.value = null

        try {
            const payload = {
                payment_method: paymentData.method,
                amount_paid: paymentData.amountPaid,
                change: paymentData.change || 0,
                reference_number: paymentData.referenceNumber || null,
            }

            const response = await axios.post(
                `/admin/booking_management/show_booking/${bookingId}/payment`,
                payload
            )

            return response.data
        } catch (err) {
            error.value = err.response?.data?.message || 'Payment processing failed'
            throw err
        } finally {
            loading.value = false
        }
    }

    return {
        loading,
        error,
        processPayment,
    }
}
