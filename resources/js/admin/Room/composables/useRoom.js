import { ref, watch } from 'vue'
import { roomApi } from '../api/roomApi'

export function useRoom() {
    const rooms = ref([])
    const error = ref(null)
    const searchQuery = ref('')

    const deletingId = ref(null)
    const currentPage = ref(1)
    const lastPage = ref(1)
    const totalItems = ref(0)

    let timeout = null

    const fetchRooms = async (page = 1) => {
        try {
            error.value = null

            const result = await roomApi.fetchRoomList({
                page,
                query: searchQuery.value,
            })
            console.log(result.data)
            rooms.value = result.data || null
            currentPage.value = result.current_page ?? 1
            lastPage.value = result.last_page ?? 1
            totalItems.value = result.total ?? 0
        } catch (err) {
            console.error(err)
            error.value = err.messsage
        }
    }
    const deleteRoom = async (id) => {
        const ok = confirm('Delete this room? This action cannot be undone.')
        if (!ok) return

        deletingId.value = id

        try {
            const result = await roomApi.deleteRoom(id)

            alert(result.message)
            await fetchRooms(currentPage.value)
        } catch (err) {
            alert(err.message || 'Delete failed')
        } finally {
            deletingId.value = null
        }
    }

    watch(searchQuery, () => {
        clearTimeout(timeout)
        timeout = setTimeout(() => {
            fetchRooms(1)
        }, 400)
    })

    return {
        rooms,
        error,
        searchQuery,
        currentPage,
        lastPage,
        totalItems,
        deletingId,
        deleteRoom,
        fetchRooms
    }
}
