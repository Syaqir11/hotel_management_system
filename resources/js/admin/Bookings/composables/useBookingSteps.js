import { ref, computed } from 'vue'

export function useBookingSteps() {
    const stepIndex = ref(1)

    const steps = [
        { step: 1, title: 'Identity', description: 'Guest information' },
        { step: 2, title: 'Room Selection', description: 'Choose dates and room' },
        { step: 3, title: 'Finalize', description: 'Review and submit' },
    ]

    const isFirstStep = computed(() => stepIndex.value === 1)
    const isLastStep = computed(() => stepIndex.value === steps.length)
    const canProceedToNextStep = computed(() => {
        // Add validation logic per step if needed
        return true
    })

    const goToNextStep = () => {
        if (stepIndex.value < steps.length) {
            stepIndex.value++
        }
    }

    const goToPreviousStep = () => {
        if (stepIndex.value > 1) {
            stepIndex.value--
        }
    }

    const goToStep = (step) => {
        if (step >= 1 && step <= steps.length) {
            stepIndex.value = step
        }
    }

    const resetSteps = () => {
        stepIndex.value = 1
    }

    return {
        stepIndex,
        steps,
        isFirstStep,
        isLastStep,
        canProceedToNextStep,
        goToNextStep,
        goToPreviousStep,
        goToStep,
        resetSteps,
    }
}
