import { ref, watch } from 'vue'
import { staffApi } from '../api/staffApi'

export function useStaff() {
    const staffs = ref([])
    const error = ref(null)
    const searchQuery = ref('')

    const deletingId = ref(null)
    const currentPage = ref(1)
    const lastPage = ref(1)
    const totalItems = ref(0)

    let timeout = null

    const fetchStaffs = async (page = 1) => {
        try {
            error.value = null

            const result = await staffApi.fetchStaffList({
                page,
                query: searchQuery.value,
                filter: 'staff_admin',
            })
            console.log(result.data)
            staffs.value = result.data || null
            currentPage.value = result.current_page ?? 1
            lastPage.value = result.last_page ?? 1
            totalItems.value = result.total ?? 0
        } catch (err) {
            console.error(err)
            error.value = err.messsage
        }
    }
    const deleteStaff = async (id) => {
        const ok = confirm('Delete this staff? This action cannot be undone.')
        if (!ok) return

        deletingId.value = id

        try {
            const result = await staffApi.deleteStaff(id)

            alert(result.message)
            await fetchStaffs(currentPage.value)
        } catch (err) {
            alert(err.message || 'Delete failed')
        } finally {
            deletingId.value = null
        }
    }

    watch(searchQuery, () => {
        clearTimeout(timeout)
        timeout = setTimeout(() => {
            fetchStaffs(1)
        }, 400)
    })

    return {
        staffs,
        error,
        searchQuery,
        currentPage,
        lastPage,
        totalItems,
        deletingId,
        deleteStaff,
        fetchStaffs,
    }
}
