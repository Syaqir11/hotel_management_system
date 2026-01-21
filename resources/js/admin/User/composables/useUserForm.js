import { ref } from 'vue'
import { userApi } from '../api/userApi'

export function useUserForm() {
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

    const submitUser = async (values) => {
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

            const res = await userApi.createUser(payload)

            if (!res.success) {
                throw new Error(res.message)
            }
            successMessage.value = res?.message || 'User created successfully'

            setTimeout(() => {
                dialogOpen.value = false
                resetForm()
                window.location.reload()
            }, 1200)
        } catch (err) {
            if (err?.errors) {
                error.value = err.errors
            } else {
                error.value = { general: [err?.message || 'Failed to create user'] }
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
        submitUser,
        resetForm,
    }
}
