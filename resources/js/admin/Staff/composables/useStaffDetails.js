import { ref } from 'vue'
import { staffApi } from '../api/staffApi'

export function useStaffDetails() {
    const staff = ref(null)
    const bookings = ref([])
    const payments = ref([])
    const loading = ref(false)
    const error = ref(null)

    const fetchStaffDetail = async (id) => {
        loading.value = true
        error.value = null
        try {
            const res = await staffApi.fetchStaffDetail(id)
            staff.value = res.data
            bookings.value = res.data.booking || []
        } catch (e) {
            error.value = e.message || 'Failed to load staff'
        } finally {
            loading.value = false
        }
    }

    const updateStaff = async (id, payload) => {
        return await staffApi.updateStaff(id, payload)
    }

    const fetchStaffPaymentHistory = async (id) => {
        try {
            const res = await staffApi.fetchStaffPaymentHistory(id)
            payments.value = res.data || []
        } catch (e) {
            error.value = e.message || 'Failed to load payments'
        }
    }

    return {
        staff,
        bookings,
        loading,
        payments,
        error,
        fetchStaffDetail,
        updateStaff,
        fetchStaffPaymentHistory
    }
}
