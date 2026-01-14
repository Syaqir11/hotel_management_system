<script setup>
import { ref } from 'vue'
import { Button } from '@/components/ui/button'
import { Plus, CalendarIcon, Search } from 'lucide-vue-next'

import {
    Dialog,
    DialogContent,
    DialogTrigger,
} from '@/components/ui/dialog'

import {
    Form,
    FormField,
    FormItem,
    FormLabel,
    FormControl,
    FormMessage,
} from '@/components/ui/form'

import { Input } from '@/components/ui/input'

import {
    Stepper,
    StepperItem,
    StepperSeparator,
    StepperTrigger,
    StepperTitle,
} from '@/components/ui/stepper'
import { Calendar } from '@/components/ui/calendar'
import {
    Popover,
    PopoverTrigger,
    PopoverContent,
} from '@/components/ui/popover'
import {
    DateFormatter,
    getLocalTimeZone,
    today
} from '@internationalized/date'
import { cn } from '@/lib/utils'

const stepIndex = ref(1)

const steps = [
    {
        step: 1,
        title: 'Identity'
    },
    {
        step: 2,
        title: 'Room Selection'
    },
    {
        step: 3,
        title: 'Finalize'
    },
]

const df = new DateFormatter('en-US', { dateStyle: 'long' })
const defaultPlaceholder = today(getLocalTimeZone())
const error = ref({})
const successMessage = ref('')
const isSubmitting = ref(false)
const checkingEmail = ref(false)
const emailStatus = ref(null)
const foundUser = ref(null)

function getError(fieldName) {
    if (error.value[fieldName] && error.value[fieldName].length > 0) {
        return error.value[fieldName][0]
    }
    return null
}

function isDateInPast(date) {
    const todayDate = today(getLocalTimeZone())
    return date.compare(todayDate) < 0
}
const checkEmail = async (email, setFieldValue) => {
    try {
        checkingEmail.value = true
        emailStatus.value = null
        foundUser.value = null

        const response = await fetch(`booking_management/add_booking/check_email?query=${email}`, {
            headers: {
                'Accept': 'application/json'
            }
        })
        if (!response.ok) {
            throw new Error('Failed to check user email')
        }
        const data = await response.json()

        if (data.success) {
            emailStatus.value = 'found'
            foundUser.value = data.data || data.data.data
            setFieldValue('name', data.data.name)
            setFieldValue('phone_number', data.data.phone_number)
        } else {
            emailStatus.value = 'not_found'
            setFieldValue('name', '')
            setFieldValue('phone_number', '')

        }
    } catch (err) {
        console.error(err)
    } finally {
        checkingEmail.value = false
    }

}
const onSubmit = async (values) => {
    try {
        error.value = {}
        successMessage.value = ''
        isSubmitting.value = true

        const payload = {
            ...values,
            user_id: foundUser.value?.id ?? null,
            is_guest: !foundUser.value,
            check_in_date: values.check_in_date?.toString(),
            check_out_date: values.check_out_date?.toString(),
        }

        const response = await fetch('/admin/booking_management/add_booking', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document
                    .querySelector('meta[name="csrf-token"]')
                    .getAttribute('content'),
            },
            body: JSON.stringify(payload),
        })
        const data = await response.json()
        console.log(data)
        if (response.status === 422) {
            error.value = data.errors || {}
            const step1Fields = ['user_id', 'email', 'phone']
            const step2Fields = ['check_in_date', 'check_out_date', 'room_id']
            const errorFields = Object.keys(error.value)

            if (errorFields.some(field => step1Fields.includes(field))) {
                stepIndex.value = 1
            } else if (errorFields.some(field => step2Fields.includes(field))) {
                stepIndex.value = 2
            }
            throw new Error('Validation failed')
        }
        if (!response.ok || !data.success) {
            throw new Error(data.message || 'Failed to create booking')
        }
        successMessage.value = data.message || 'Booking created successfully!'
        stepIndex.value = steps.length
    } catch (err) {
        console.error('Error submitting booking:', err)
    } finally {
        isSubmitting.value = false
    }
}
</script>

<template>
    <Dialog>
        <DialogTrigger as-child class="flex self-end">
            <Button variant="outline" class="bg-green-900 text-zinc-300 w-1/6">
                <Plus class="mr-2" /> Make new booking
            </Button>
        </DialogTrigger>

        <DialogContent class="bg-zinc-950 text-zinc-300 max-w-3xl">
            <div class="flex gap-10">

                <Stepper v-model="stepIndex" orientation="vertical" class="flex flex-col gap-10">
                    <StepperItem v-for="step in steps" :key="step.step" :step="step.step"
                        class="relative flex items-center gap-4">
                        <StepperSeparator v-if="step.step !== steps.length"
                            class="absolute left-4 top-10 h-full w-0.5 bg-zinc-800" />

                        <StepperTrigger as-child>
                            <Button size="icon" class="rounded-full z-10">
                                {{ step.step }}
                            </Button>
                        </StepperTrigger>

                        <StepperTitle>{{ step.title }}</StepperTitle>
                    </StepperItem>
                </Stepper>

                <div class="flex-1">

                    <div v-if="successMessage" class="mb-4 p-3 bg-green-900/20 border border-green-700 rounded-lg">
                        <p class="text-green-400 text-sm">✓ {{ successMessage }}</p>
                    </div>

                    <Form v-slot="{ handleSubmit, setFieldValue }" keep-values>
                        <form @submit.prevent="handleSubmit(onSubmit)" class="space-y-6 pt-10">

                            <div v-if="stepIndex === 1" class="space-y-4">

                                <FormField name="email" v-slot="{ componentField, value }">
                                    <FormItem>
                                        <FormLabel>Email</FormLabel>

                                        <div class="flex gap-2">
                                            <FormControl class="flex-1">
                                                <Input v-bind="componentField" placeholder="youremail@example.com"
                                                    :class="getError('email') ? 'border-red-500' : ''" />
                                            </FormControl>

                                            <Button type="button" variant="outline" :disabled="checkingEmail"
                                                @click="checkEmail(value, setFieldValue)" class="bg-zinc-900">
                                                <span v-if="checkingEmail">Checking...</span>
                                                <span v-else>Search</span>
                                            </Button>
                                        </div>

                                        <p v-if="emailStatus === 'found'" class="text-sm text-green-500 mt-1">
                                            ✅ User found: {{ foundUser.name }}
                                        </p>

                                        <p v-if="emailStatus === 'not_found'" class="text-sm text-yellow-400 mt-1">
                                            ⚠ Email not registered. Will create as guest.
                                        </p>

                                        <p v-if="getError('email')" class="text-sm text-red-500 mt-1">
                                            {{ getError('email') }}
                                        </p>

                                        <FormMessage />
                                    </FormItem>
                                </FormField>

                                <FormField name="name" v-slot="{ componentField }">
                                    <FormItem>
                                        <FormLabel>Full Name</FormLabel>
                                        <FormControl>
                                            <Input v-bind="componentField" placeholder="Your name"
                                                :class="getError('user_id') ? 'border-red-500' : ''" />
                                        </FormControl>
                                        <p v-if="getError('user_id')" class="text-sm text-red-500 mt-1">
                                            {{ getError('user_id') }}
                                        </p>
                                        <FormMessage />
                                    </FormItem>
                                </FormField>

                                <FormField name="phone_number" v-slot="{ componentField }">
                                    <FormItem>
                                        <FormLabel>Phone Number</FormLabel>
                                        <FormControl>
                                            <Input v-bind="componentField" placeholder="+60 12-345 6789"
                                                :class="getError('phone_number') ? 'border-red-500' : ''" />
                                        </FormControl>
                                        <p v-if="getError('phone_number')" class="text-sm text-red-500 mt-1">
                                            {{ getError('phone_number') }}
                                        </p>
                                        <FormMessage />
                                    </FormItem>
                                </FormField>
                            </div>

                            <div v-if="stepIndex === 2" class="space-y-4">
                                <FormField name="check_in_date" v-slot="{ value, setValue }">
                                    <FormItem>
                                        <FormLabel>Check-in Date</FormLabel>

                                        <Popover>
                                            <PopoverTrigger as-child>
                                                <Button variant="outline" :class="cn(
                                                    'w-full justify-start text-left font-normal bg-zinc-900 ',
                                                    !value && 'text-muted-foreground',
                                                    getError('check_in_date') && 'border-red-500'
                                                )">
                                                    <CalendarIcon class="mr-2 h-4 w-4" />
                                                    {{
                                                        value
                                                            ? df.format(value.toDate(getLocalTimeZone()))
                                                            : 'Pick a date'
                                                    }}
                                                </Button>
                                            </PopoverTrigger>

                                            <PopoverContent class="p-0">
                                                <Calendar :model-value="value" :default-placeholder="defaultPlaceholder"
                                                    @update:model-value="setValue" initial-focus
                                                    :isDateUnavailable="isDateInPast" />
                                            </PopoverContent>
                                        </Popover>

                                        <p v-if="getError('check_in_date')" class="text-sm text-red-500 mt-1">
                                            {{ getError('check_in_date') }}
                                        </p>
                                        <FormMessage />
                                    </FormItem>
                                </FormField>


                                <FormField name="check_out_date" v-slot="{ value, setValue }">
                                    <FormItem>
                                        <FormLabel>Check-out Date</FormLabel>

                                        <Popover>
                                            <PopoverTrigger as-child>
                                                <Button variant="outline" :class="cn(
                                                    'w-full justify-start text-left font-normal bg-zinc-900',
                                                    !value && 'text-muted-foreground',
                                                    getError('check_out_date') && 'border-red-500'
                                                )">
                                                    <CalendarIcon class="mr-2 h-4 w-4" />
                                                    {{
                                                        value
                                                            ? df.format(value.toDate(getLocalTimeZone()))
                                                            : 'Pick a date'
                                                    }}
                                                </Button>
                                            </PopoverTrigger>

                                            <PopoverContent class="p-0">
                                                <Calendar :model-value="value" :default-placeholder="defaultPlaceholder"
                                                    @update:model-value="setValue" initial-focus />
                                            </PopoverContent>
                                        </Popover>

                                        <p v-if="getError('check_out_date')" class="text-sm text-red-500 mt-1">
                                            {{ getError('check_out_date') }}
                                        </p>
                                        <FormMessage />
                                    </FormItem>
                                </FormField>

                                <FormField name="room_id" v-slot="{ componentField }">
                                    <FormItem>
                                        <FormLabel>Room Number</FormLabel>
                                        <FormControl>
                                            <Input v-bind="componentField" placeholder="101"
                                                :class="getError('room_id') ? 'border-red-500' : ''" />
                                        </FormControl>
                                        <p v-if="getError('room_id')" class="text-sm text-red-500 mt-1">
                                            {{ getError('room_id') }}
                                        </p>
                                        <FormMessage />
                                    </FormItem>
                                </FormField>

                            </div>

                            <div v-if="stepIndex === 3">
                                <FormField name="notes" v-slot="{ componentField }">
                                    <FormItem>
                                        <FormLabel>Special Requests</FormLabel>
                                        <FormControl>
                                            <Input v-bind="componentField" placeholder="Anything else?" />
                                        </FormControl>
                                        <FormMessage />
                                    </FormItem>
                                </FormField>
                            </div>

                            <div class="flex justify-between pt-6">
                                <Button type="button" :disabled="stepIndex === 1 || isSubmitting" class="bg-zinc-900"
                                    @click="stepIndex--">
                                    Back
                                </Button>

                                <Button v-if="stepIndex < steps.length" type="button" :disabled="isSubmitting"
                                    @click="stepIndex++">
                                    Next
                                </Button>

                                <Button v-else type="submit" :disabled="isSubmitting">
                                    <span v-if="isSubmitting">Submitting...</span>
                                    <span v-else>Submit</span>
                                </Button>
                            </div>

                        </form>
                    </Form>
                </div>
            </div>
        </DialogContent>
    </Dialog>
</template>
