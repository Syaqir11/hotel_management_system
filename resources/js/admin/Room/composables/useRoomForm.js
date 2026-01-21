import { ref } from 'vue'
import { roomApi } from '../api/roomApi'

export function useRoomForm() {
    const error = ref({})
    const dialogOpen = ref(false)
    const successMessage = ref('')
    const isSubmitting = ref(false)

    const getError = (fieldName) => error.value?.[fieldName]?.[0] || null

    const clearAllErrors = () => {
        error.value = {}
    }

    const resetForm = () => {
        error.value = {}
        successMessage.value = ''
    }


    const openDialog = () => {
        dialogOpen.value = true
        clearAllErrors()
        successMessage.value = ''
    }

    const submitRoom = async (values) => {
        clearAllErrors()
        successMessage.value = ''
        isSubmitting.value = true

        try {
            const payload = new FormData()
            payload.append('room_image', values.room_image)
            payload.append('room_types_id', values.room_types_id)
            payload.append('max_occupancy', values.max_occupancy)
            payload.append('price_per_night', values.price_per_night)

            const res = await roomApi.createRoom(payload)

            if (!res.success) {
                throw new Error(res.message)
            }
            successMessage.value = res?.message || 'Room created successfully'

            setTimeout(() => {
                dialogOpen.value = false
                resetForm()
                window.location.reload()
            }, 1200)
        } catch (err) {
            if (err?.errors) {
                error.value = err.errors
            } else {
                error.value = { general: [err?.message || 'Failed to create room'] }
            }
        } finally {
            isSubmitting.value = false
        }
    }

    return {
        dialogOpen,
        error,
        successMessage,
        isSubmitting,
        openDialog,
        getError,
        submitRoom,
        resetForm,
    }
}
