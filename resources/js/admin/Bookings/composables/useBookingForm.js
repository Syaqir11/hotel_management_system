import { ref } from 'vue'
import { bookingApi } from '../api/bookingApi'

export function useBookingForm(stepIndex) {
    const dialogOpen = ref(false)
    const error = ref({})
    const successMessage = ref('')
    const isSubmitting = ref(false)
    const checkingEmail = ref(false)
    const emailStatus = ref(null)
    const foundUser = ref(null)

    const getError = (fieldName) => error.value[fieldName]?.[0] || null

    const clearError = (fieldName) => {
        if (error.value[fieldName]) delete error.value[fieldName]
    }

    const clearAllErrors = () => {
        error.value = {}
    }

    const resetForm = () => {
        stepIndex.value = 1
        error.value = {}
        successMessage.value = ''
        emailStatus.value = null
        foundUser.value = null
    }

    const checkEmail = async (email, setFieldValue) => {
        if (!email || !email.includes('@')) {
            emailStatus.value = 'invalid'
            return
        }

        try {
            checkingEmail.value = true
            emailStatus.value = null
            foundUser.value = null
            clearError('email')

            const data = await bookingApi.checkEmail(email)

            if (data.success && data.data) {
                emailStatus.value = 'found'
                foundUser.value = data.data

                // Auto-fill form fields
                setFieldValue('name', data.data.name || '')
                setFieldValue('phone_number', data.data.phone_number || '')
            } else {
                emailStatus.value = 'not_found'
                setFieldValue('name', '')
                setFieldValue('phone_number', '')
            }
        } catch (err) {
            emailStatus.value = 'error'
            error.value.email = ['Failed to check email. Please try again.']
        } finally {
            checkingEmail.value = false
        }
    }

    const submitBooking = async (values) => {
        try {
            clearAllErrors()
            successMessage.value = ''
            isSubmitting.value = true

            // Backend rule:
            // - If email exists in users => booking links to user_id
            // - Else => backend creates Guest and links booking to guest_id
            const payload = {
                email: values.email,
                name: values.name,
                phone_number: values.phone_number,
                check_in_date: values.check_in_date?.toString(),
                check_out_date: values.check_out_date?.toString(),
                room_id: values.room_id,
                occupancy: values.occupancy || 1,
                notes: values.notes || '',
            }
            console.log(payload)
            const data = await bookingApi.createBooking(payload)

            if (data.success) {
                successMessage.value = data.message || 'Booking created successfully!'
                setTimeout(() => {
                    dialogOpen.value = false
                    resetForm()
                    window.location.reload()
                }, 2000)
            }
        } catch (err) {
            if (err?.status === 422) {
                error.value = err.errors || {}

                // Step routing based on errors
                const step1Fields = ['email', 'name', 'phone_number']
                const step2Fields = ['check_in_date', 'check_out_date', 'room_id', 'occupancy']
                const errorFields = Object.keys(error.value)

                if (errorFields.some((field) => step1Fields.includes(field))) {
                    stepIndex.value = 1
                } else if (errorFields.some((field) => step2Fields.includes(field))) {
                    stepIndex.value = 2
                }
            } else {
                console.error('Error submitting booking:', err)
                error.value.general = [err.message || 'An unexpected error occurred']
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
        checkingEmail,
        emailStatus,
        foundUser,
        getError,
        clearError,
        clearAllErrors,
        checkEmail,
        submitBooking,
        resetForm,
    }
}
