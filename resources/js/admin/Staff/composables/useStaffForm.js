import { ref } from 'vue'
import { staffApi } from '../api/staffApi'

export function useStaffForm() {
    const error = ref({})
    const dialogOpen = ref(false)
    const successMessage = ref('')
    const isSubmitting = ref(false)
    const generatedPassword = ref('')

    const getError = (fieldName) => error.value?.[fieldName]?.[0] || null

    const clearAllErrors = () => {
        error.value = {}
    }

    const resetForm = () => {
        error.value = {}
        successMessage.value = ''
        generatedPassword.value = ''
    }

    const generatePassword = (length = 10) => {
        const chars =
            'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789!@#$%'
        let pass = ''
        for (let i = 0; i < length; i++) {
            pass += chars.charAt(Math.floor(Math.random() * chars.length))
        }
        return pass
    }

    const openDialog = () => {
        dialogOpen.value = true
        generatedPassword.value = generatePassword()
        clearAllErrors()
        successMessage.value = ''
    }

    const submitStaff = async (values) => {
        clearAllErrors()
        successMessage.value = ''
        isSubmitting.value = true

        try {
            const payload = {
                name: values.name,
                email: values.email,
                phone_number: values.phone_number,
                password: generatedPassword.value,
                roles: values.role ? [values.role] : [],
            }

            const res = await staffApi.createStaff(payload)

            if (!res.success) {
                throw new Error(res.message)
            }
            successMessage.value = res?.message || 'Staff created successfully'

            setTimeout(() => {
                dialogOpen.value = false
                resetForm()
                window.location.reload()
            }, 1200)
        } catch (err) {
            if (err?.errors) {
                error.value = err.errors
            } else {
                error.value = { general: [err?.message || 'Failed to create staff'] }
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
        generatedPassword,
        openDialog,
        getError,
        submitStaff,
        resetForm,
    }
}
