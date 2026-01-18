<script setup>
import {
    FormField,
    FormItem,
    FormLabel,
    FormControl, FormMessage,
} from '@/components/ui/form'
import { Textarea } from '@/components/ui/textarea'
import {
    DateFormatter,
    getLocalTimeZone
} from '@internationalized/date'
// ============================================================================
// PROPS
// ============================================================================
defineProps({
    values: {
        type: Object,
        required: true
    },
    foundUser: {
        type: Object,
        default: null
    },
    getError: {
        type: Function,
        required: true
    }
})
// ============================================================================
// UTILITIES
// ============================================================================
const df = new DateFormatter('en-US', { dateStyle: 'long' })
const formatDate = (date) => {
    if (!date) return 'Not set'
    return df.format(date.toDate(getLocalTimeZone()))
}
</script>
<template>
    <div class="space-y-6">
        <div class="mb-4">
            <h3 class="text-lg font-semibold text-zinc-100">
                Additional Information
            </h3>
            <p class="text-sm text-zinc-500 mt-1">
                Add any special requests or notes
            </p>
        </div>
        <!-- Special Requests -->
        <FormField name="notes" v-slot="{ componentField }">
            <FormItem>
                <FormLabel class="text-zinc-300">
                    Special Requests
                    <span class="text-zinc-500 font-normal">(Optional)</span>
                </FormLabel>
                <FormControl>
                    <Textarea v-bind="componentField" placeholder="Early check-in, extra towels, airport pickup, etc..."
                        class="bg-zinc-900 border-zinc-700 min-h-[100px]"
                        :class="getError('notes') && 'border-red-500'" />
                </FormControl>
                <p v-if="getError('notes')" class="text-sm text-red-500 mt-1">
                    {{ getError('notes') }}
                </p>
                <FormMessage />
            </FormItem>
        </FormField>

        <!-- Booking Summary -->
        <div class="p-4 bg-zinc-900 border border-zinc-700 rounded-lg">
            <h4 class="text-sm font-semibold text-zinc-300 mb-4">
                Booking Summary
            </h4>

            <div class="space-y-3 text-sm">
                <div class="flex justify-between items-start">
                    <span class="text-zinc-500">Guest:</span>
                    <span class="text-zinc-300 text-right font-medium">
                        {{ values.name || 'Not set' }}
                    </span>
                </div>

                <div class="flex justify-between items-start">
                    <span class="text-zinc-500">Email:</span>
                    <span class="text-zinc-300 text-right">
                        {{ values.email || 'Not set' }}
                    </span>
                </div>

                <div class="flex justify-between items-start">
                    <span class="text-zinc-500">Phone:</span>
                    <span class="text-zinc-300 text-right">
                        {{ values.phone_number || 'Not set' }}
                    </span>
                </div>

                <div class="h-px bg-zinc-700 my-2"></div>

                <div class="flex justify-between items-start">
                    <span class="text-zinc-500">Room ID:</span>
                    <span class="text-zinc-300 text-right font-medium">
                        {{ values.room_id || 'Not set' }}
                    </span>
                </div>

                <div class="flex justify-between items-start">
                    <span class="text-zinc-500">Guests:</span>
                    <span class="text-zinc-300 text-right">
                        {{ values.occupancy || 1 }} {{ values.occupancy === 1 ? 'guest' : 'guests' }}
                    </span>
                </div>

                <div class="flex justify-between items-start">
                    <span class="text-zinc-500">Check-in:</span>
                    <span class="text-zinc-300 text-right">
                        {{ formatDate(values.check_in_date) }}
                    </span>
                </div>

                <div class="flex justify-between items-start">
                    <span class="text-zinc-500">Check-out:</span>
                    <span class="text-zinc-300 text-right">
                        {{ formatDate(values.check_out_date) }}
                    </span>
                </div>

                <div class="h-px bg-zinc-700 my-2"></div>

                <div class="flex justify-between items-start">
                    <span class="text-zinc-500">Booking Type:</span>
                    <span class="text-right px-2 py-0.5 rounded text-xs font-medium" :class="foundUser
                        ? 'bg-green-900/30 text-green-400'
                        : 'bg-yellow-900/30 text-yellow-400'
                        ">
                        {{ foundUser ? 'Registered User' : 'Guest Booking' }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</template>
