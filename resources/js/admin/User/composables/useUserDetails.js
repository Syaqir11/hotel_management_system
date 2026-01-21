import { ref } from 'vue'
import { userApi } from '../api/userApi'

export function useUserDetails() {
    const user = ref(null)
    const bookings = ref([])
    const loading = ref(false)
    const error = ref(null)

    const fetchUserDetail = async (id) => {
        loading.value = true
        error.value = null
        try {
            const res = await userApi.fetchUserDetail(id)
            user.value = res.data
            bookings.value = res.data.booking || []
        } catch (e) {
            error.value = e.message || 'Failed to load user'
        } finally {
            loading.value = false
        }
    }

    const updateUser = async (id, payload) => {
        return await userApi.updateUser(id, payload)
    }

    return { user, bookings, loading, error, fetchUserDetail, updateUser }
}
