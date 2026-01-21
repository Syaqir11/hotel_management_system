import { ref } from 'vue'
import { roomApi } from '../api/roomApi'

export function useRoomDetails() {
    const room = ref(null)
    const bookings = ref([])
    const loading = ref(false)
    const error = ref(null)

    const fetchRoomDetail = async (id) => {
        loading.value = true
        error.value = null
        try {
            const res = await roomApi.fetchRoomDetail(id)
            console.log(res);
            room.value = res.data
            bookings.value = res.data.bookings || []
        } catch (e) {
            error.value = e.message || 'Failed to load room'
        } finally {
            loading.value = false
        }
    }

    const updateRoom = async (id, payload) => {
        return await roomApi.updateRoom(id, payload)
    }

    return { room, bookings, loading, error, fetchRoomDetail, updateRoom }
}
