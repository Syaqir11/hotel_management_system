import { ref, watch } from 'vue'
import { userApi } from '../api/userApi'

export function useUser() {
    const users = ref([])
    const error = ref(null)
    const searchQuery = ref('')

    const deletingId = ref(null)
    const currentPage = ref(1)
    const lastPage = ref(1)
    const totalItems = ref(0)

    let timeout = null

    const fetchUsers = async (page = 1) => {
        try {
            error.value = null

            const result = await userApi.fetchUserList({
                page,
                query: searchQuery.value,
            })
            console.log(result.data)
            users.value = result.data || null
            currentPage.value = result.current_page ?? 1
            lastPage.value = result.last_page ?? 1
            totalItems.value = result.total ?? 0
        } catch (err) {
            console.error(err)
            error.value = err.messsage
        }
    }
    const deleteUser = async (id) => {
        const ok = confirm('Delete this user? This action cannot be undone.')
        if (!ok) return

        deletingId.value = id

        try {
            const result = await userApi.deleteUser(id)

            alert(result.message)
            await fetchUsers(currentPage.value)
        } catch (err) {
            alert(err.message || 'Delete failed')
        } finally {
            deletingId.value = null
        }
    }

    watch(searchQuery, () => {
        clearTimeout(timeout)
        timeout = setTimeout(() => {
            fetchUsers(1)
        }, 400)
    })

    return {
        users,
        error,
        searchQuery,
        currentPage,
        lastPage,
        totalItems,
        deletingId,
        deleteUser,
        fetchUsers
    }
}
