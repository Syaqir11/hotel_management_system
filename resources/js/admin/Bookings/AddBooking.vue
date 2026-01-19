<script setup>
import { ref, computed, watch } from 'vue'
import { useBookingForm } from './composables/useBookingForm'
import { useBookingSteps } from './composables/useBookingSteps'
import { Form } from '@/components/ui/form'
import { Button } from '@/components/ui/button'
import {
    Dialog,
    DialogContent,
    DialogTrigger,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog'
import { Plus } from 'lucide-vue-next'
import {
    Stepper,
    StepperItem,
    StepperSeparator,
    StepperTrigger,
    StepperTitle,
} from '@/components/ui/stepper'

import Step1Identity from './steps/Step1Identity.vue'
import Step2Room from './steps/Step2Room.vue'
import Step3Finalize from './steps/Step3Finalize.vue'


const {
    stepIndex,
    steps,
    isFirstStep,
    isLastStep,
    canProceedToNextStep,
    goToNextStep,
    goToPreviousStep,
} = useBookingSteps()

const {
    dialogOpen,
    error,
    successMessage,
    isSubmitting,
    checkingEmail,
    emailStatus,
    foundUser,
    getError,
    clearError,
    checkEmail,
    submitBooking,
    resetForm,
} = useBookingForm(stepIndex)


watch(dialogOpen, (isOpen) => {
    if (!isOpen) {
        resetForm()
    }
})
</script>

<template>
    <Dialog v-model:open="dialogOpen">
        <DialogTrigger as-child>
            <Button variant="outline" class="bg-green-900 hover:bg-green-800 text-zinc-300 w-44 self-end">
                <Plus class="mr-2 h-4 w-4" />
                Make New Booking
            </Button>
        </DialogTrigger>

        <DialogContent class="bg-zinc-950 text-zinc-300 max-w-4xl max-h-[90vh] overflow-y-auto">
            <DialogHeader>
                <DialogTitle class="text-2xl font-bold text-zinc-100">
                    Create New Booking
                </DialogTitle>
            </DialogHeader>

            <div class="flex gap-8 mt-6">
                <div class="w-48 flex-shrink-0">
                    <Stepper v-model="stepIndex" orientation="vertical" class="flex flex-col gap-8">
                        <StepperItem v-for="step in steps" :key="step.step" :step="step.step"
                            class="relative flex items-start gap-4">
                            <StepperSeparator v-if="step.step !== steps.length"
                                class="absolute left-5 top-12 h-full w-0.5 bg-zinc-800" />

                            <StepperTrigger as-child>
                                <Button size="icon" variant="outline" :class="[
                                    'rounded-full z-10 h-10 w-10',
                                    stepIndex === step.step
                                        ? 'bg-green-900 border-green-700 text-white'
                                        : 'bg-zinc-900 border-zinc-700'
                                ]">
                                    {{ step.step }}
                                </Button>
                            </StepperTrigger>

                            <div class="flex flex-col">
                                <StepperTitle :class="[
                                    'text-sm font-medium',
                                    stepIndex === step.step ? 'text-zinc-100' : 'text-zinc-500'
                                ]">
                                    {{ step.title }}
                                </StepperTitle>
                                <p class="text-xs text-zinc-600 mt-0.5">
                                    {{ step.description }}
                                </p>
                            </div>
                        </StepperItem>
                    </Stepper>
                </div>

                <div class="flex-1">
                    <div v-if="successMessage" class="mb-6 p-4 bg-green-900/20 border border-green-700 rounded-lg">
                        <p class="text-green-400 flex items-center gap-2">
                            <span class="text-xl">✓</span>
                            <span>{{ successMessage }}</span>
                        </p>
                    </div>

                    <div v-if="error.general" class="mb-6 p-4 bg-red-900/20 border border-red-700 rounded-lg">
                        <p class="text-red-400 flex items-center gap-2">
                            <span class="text-xl">⚠</span>
                            <span>{{ error.general[0] }}</span>
                        </p>
                    </div>

                    <Form v-slot="{ handleSubmit, setFieldValue, values }" keep-values>
                        <form @submit.prevent="handleSubmit(submitBooking)" class="space-y-6">

                            <Step1Identity v-if="stepIndex === 1" :email-status="emailStatus" :found-user="foundUser"
                                :checking-email="checkingEmail" :get-error="getError"
                                @check-email="(email) => checkEmail(email, setFieldValue)" />

                            <Step2Room v-if="stepIndex === 2" :values="values" :get-error="getError"
                                :clear-error="clearError" @update-field="setFieldValue" />

                            <Step3Finalize v-if="stepIndex === 3" :values="values" :found-user="foundUser"
                                :get-error="getError" />

                            <div class="flex justify-between pt-6 border-t border-zinc-800">
                                <Button type="button" variant="outline" :disabled="isFirstStep || isSubmitting"
                                    class="bg-zinc-900 border-zinc-700 hover:bg-zinc-800" @click="goToPreviousStep">
                                    Back
                                </Button>

                                <Button v-if="!isLastStep" type="button"
                                    :disabled="isSubmitting || !canProceedToNextStep"
                                    class="bg-green-900 hover:bg-green-800" @click="goToNextStep">
                                    Next Step
                                </Button>

                                <Button v-else type="submit" :disabled="isSubmitting"
                                    class="bg-green-900 hover:bg-green-800">
                                    <span v-if="isSubmitting">Submitting...</span>
                                    <span v-else>Create Booking</span>
                                </Button>
                            </div>

                        </form>
                    </Form>
                </div>
            </div>
        </DialogContent>
    </Dialog>
</template>
