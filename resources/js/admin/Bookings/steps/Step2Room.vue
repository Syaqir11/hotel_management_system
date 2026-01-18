<script setup>
import { ref } from 'vue'
import {
    FormField,
    FormItem,
    FormLabel,
    FormControl,
    FormMessage,
} from '@/components/ui/form'
import {
    Popover,
    PopoverTrigger,
    PopoverContent,
} from '@/components/ui/popover'
import { Button } from '@/components/ui/button'
import { CalendarIcon } from 'lucide-vue-next'
import { Calendar } from '@/components/ui/calendar'
import {
    NumberField,
    NumberFieldContent,
    NumberFieldDecrement,
    NumberFieldInput,
    NumberFieldIncrement
} from '@/components/ui/number-field'
import SelectAvailableRoom from '../SelectAvailableRoom.vue'
import { cn } from '@/lib/utils'
import {
    DateFormatter,
    getLocalTimeZone,
    today
} from '@internationalized/date'


defineProps({
    values: {
        type: Object,
        required: true
    },
    getError: {
        type: Function,
        required: true
    },
    clearError: {
        type: Function,
        required: true
    }
})

const emit = defineEmits(['updateField'])


const selectedRoomId = ref(null)
const df = new DateFormatter('en-US', { dateStyle: 'long' })
const defaultPlaceholder = today(getLocalTimeZone())


const isDateInPast = (date) => {
    const todayDate = today(getLocalTimeZone())
    return date.compare(todayDate) < 0
}

const handleDateChange = (field, value, clearField = null) => {
    emit('updateField', field, value)

    if (clearField) {
        emit('updateField', clearField, null)
    }
}
</script>

<template>
    <div class="space-y-5">
        <div class="mb-4">
            <h3 class="text-lg font-semibold text-zinc-100">
                Booking Details
            </h3>
            <p class="text-sm text-zinc-500 mt-1">
                Select check-in/out dates and room
            </p>
        </div>

        <!-- Occupancy Field -->
        <FormField name="occupancy" v-slot="{ value, setValue }">
            <FormItem>
                <FormLabel class="text-zinc-300">Number of Guests</FormLabel>
                <NumberField :model-value="value || 2" :min="1" :max="10" @update:model-value="(v) => {
                    setValue(v)
                    selectedRoomId.value = null
                    emit('updateField', 'room_id', null)
                }">
                    <NumberFieldContent>
                        <NumberFieldDecrement />
                        <NumberFieldInput />
                        <NumberFieldIncrement />
                    </NumberFieldContent>
                </NumberField>
                <p class="text-xs text-zinc-500 mt-1">
                    Maximum occupancy per room
                </p>
                <FormMessage />
            </FormItem>
        </FormField>

        <!-- Check-in Date -->
        <FormField name="check_in_date" v-slot="{ value, setValue }">
            <FormItem>
                <FormLabel class="text-zinc-300">Check-in Date</FormLabel>
                <Popover>
                    <PopoverTrigger as-child>
                        <Button variant="outline" :class="cn(
                            'w-full justify-start text-left font-normal bg-zinc-900 border-zinc-700',
                            !value && 'text-zinc-500',
                            getError('check_in_date') && 'border-red-500'
                        )">
                            <CalendarIcon class="mr-2 h-4 w-4" />
                            {{
                                value
                                    ? df.format(value.toDate(getLocalTimeZone()))
                                    : 'Select check-in date'
                            }}
                        </Button>
                    </PopoverTrigger>
                    <PopoverContent class="p-0 bg-zinc-900 border-zinc-700">
                        <Calendar :model-value="value" :default-placeholder="defaultPlaceholder" @update:model-value="(v) => {
                            setValue(v)
                            clearError('check_in_date')
                            selectedRoomId.value = null
                            emit('updateField', 'room_id', null)
                        }" initial-focus :isDateUnavailable="isDateInPast" class="bg-zinc-900" />
                    </PopoverContent>
                </Popover>
                <p v-if="getError('check_in_date')" class="text-sm text-red-500 mt-1">
                    {{ getError('check_in_date') }}
                </p>
                <FormMessage />
            </FormItem>
        </FormField>

        <!-- Check-out Date -->
        <FormField name="check_out_date" v-slot="{ value, setValue }">
            <FormItem>
                <FormLabel class="text-zinc-300">Check-out Date</FormLabel>
                <Popover>
                    <PopoverTrigger as-child>
                        <Button variant="outline" :class="cn(
                            'w-full justify-start text-left font-normal bg-zinc-900 border-zinc-700',
                            !value && 'text-zinc-500',
                            getError('check_out_date') && 'border-red-500'
                        )">
                            <CalendarIcon class="mr-2 h-4 w-4" />
                            {{
                                value
                                    ? df.format(value.toDate(getLocalTimeZone()))
                                    : 'Select check-out date'
                            }}
                        </Button>
                    </PopoverTrigger>
                    <PopoverContent class="p-0 bg-zinc-900 border-zinc-700">
                        <Calendar :model-value="value" :default-placeholder="values.check_in_date || defaultPlaceholder"
                            @update:model-value="(v) => {
                                setValue(v)
                                clearError('check_out_date')
                                selectedRoomId.value = null
                                emit('updateField', 'room_id', null)
                            }" initial-focus :isDateUnavailable="isDateInPast" :min-value="values.check_in_date"
                            class="bg-zinc-900" />
                    </PopoverContent>
                </Popover>
                <p v-if="getError('check_out_date')" class="text-sm text-red-500 mt-1">
                    {{ getError('check_out_date') }}
                </p>
                <FormMessage />
            </FormItem>
        </FormField>

        <!-- Room Selection -->
        <FormField name="room_id" v-slot="{ setValue }">
            <FormItem>
                <FormLabel class="text-zinc-300">Select Room</FormLabel>
                <FormControl>
                    <SelectAvailableRoom :check-in-date="values.check_in_date?.toString()"
                        :check-out-date="values.check_out_date?.toString()" :occupancy="values.occupancy || 1"
                        v-model="selectedRoomId" @update:model-value="(value) => {
                            setValue(value)
                            clearError('room_id')
                        }" />
                </FormControl>
                <p v-if="getError('room_id')" class="text-sm text-red-500 mt-1">
                    {{ getError('room_id') }}
                </p>
                <FormMessage />
            </FormItem>
        </FormField>
    </div>
</template>
