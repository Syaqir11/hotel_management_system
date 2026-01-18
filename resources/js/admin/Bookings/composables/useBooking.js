import { ref, watch } from 'vue'
import { bookingApi } from '../api/bookingApi'

export function useBooking(from = 'booking_management') {
    const bookings = ref([])
    const error = ref(null)
    const searchQuery = ref('')

    const deletingId = ref(null)
    const currentPage = ref(1)
    const lastPage = ref(1)
    const totalItems = ref(0)

    let timeout = null

    const fetchBookings = async (page = 1) => {
        try {
            error.value = null

            const result = await bookingApi.fetchBookingList({
                page,
                query: searchQuery.value,
                from,
            })

            bookings.value = result.data || null
            currentPage.value = result.current_page ?? 1
            lastPage.value = result.last_page ?? 1
            totalItems.value = result.total ?? 0
        } catch (err) {
            console.error(err)
            error.value = err.message
        }
    }
    watch(searchQuery, () => {
        clearTimeout(timeout)
        timeout = setTimeout(() => {
            fetchBookings(1)
        }, 400)
    })

    const deleteBooking = async (id) => {
        const ok = confirm('Delete this booking? This action cannot be undone.')
        if (!ok) return

        deletingId.value = id

        try {
            const token = document
                .querySelector('meta[name="csrf-token"]')
                ?.getAttribute('content')

            const response = await fetch(`/admin/booking_management/delete_booking/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': token,
                    Accept: 'application/json',
                },
            })

            const json = await response.json().catch(() => ({}))

            if (!response.ok) {
                throw new Error(json.message || 'Failed to delete booking')
            }

            await fetchBookings(currentPage.value)
        } catch (err) {
            alert(err.message || 'Delete failed')
        } finally {
            deletingId.value = null
        }
    }

    return {
        bookings,
        error,
        searchQuery,
        currentPage,
        lastPage,
        totalItems,
        deletingId,
        fetchBookings,
        deleteBooking
    }
}
