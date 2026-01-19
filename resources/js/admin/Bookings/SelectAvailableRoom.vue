<script setup>
import { ref, watch, onMounted } from 'vue'
import {
    Select,
    SelectContent,
    SelectGroup,
    SelectItem,
    SelectLabel,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select'

const props = defineProps({
    checkInDate: {
        type: String,
        default: null
    },
    checkOutDate: {
        type: String,
        default: null
    },
    occupancy: {
        type: Number,
        default: 1
    },
    modelValue: {
        type: [String, Number],
        default: null
    }
})

const emit = defineEmits(['update:modelValue'])

const availableRooms = ref([])
const loading = ref(false)
const error = ref(null)

const fetchAvailableRooms = async () => {
    // Don't fetch if required data is missing
    if (!props.checkInDate || !props.checkOutDate) {
        availableRooms.value = []
        return
    }

    try {
        loading.value = true
        error.value = null

        // ✅ Fixed: Proper URL building
        const url = new URL('/admin/booking_management/add_booking/check_room', window.location.origin)
        url.searchParams.append('check_in_date', props.checkInDate)
        url.searchParams.append('check_out_date', props.checkOutDate)
        url.searchParams.append('occupancy', props.occupancy)

        console.log('Fetching rooms from:', url.toString())

        const response = await fetch(url.toString(), {
            headers: {
                'Accept': 'application/json'
            }
        })

        if (!response.ok) {
            throw new Error('Failed to check available rooms')
        }

        const data = await response.json()
        console.log('Available rooms response:', data)

        if (data.success && data.data) {
            availableRooms.value = data.data
        } else {
            throw new Error(data.message || 'No rooms available')
        }
    } catch (err) {
        console.error('Error fetching available rooms:', err)
        error.value = err.message
        availableRooms.value = []
    } finally {
        loading.value = false
    }
}

// Watch for changes in dates and refetch
watch(
    () => [props.checkInDate, props.checkOutDate, props.occupancy],
    () => {
        fetchAvailableRooms()
    },
    { immediate: false }
)

// Fetch on mount if dates are provided
onMounted(() => {
    if (props.checkInDate && props.checkOutDate) {
        fetchAvailableRooms()
    }
})

// Handle value change
const handleValueChange = (value) => {
    emit('update:modelValue', value)
}
</script>

<template>
    <div class="space-y-2">
        <!-- Loading State -->
        <Select v-if="loading" disabled>
            <SelectTrigger class="bg-zinc-900 border-zinc-700">
                <SelectValue placeholder="Loading rooms..." />
            </SelectTrigger>
        </Select>

        <!-- Error State -->
        <Select v-else-if="error" disabled>
            <SelectTrigger class="bg-zinc-900 border-red-500">
                <SelectValue placeholder="Failed to load rooms" />
            </SelectTrigger>
        </Select>

        <!-- No Dates Selected -->
        <Select v-else-if="!checkInDate || !checkOutDate" disabled>
            <SelectTrigger class="bg-zinc-900 border-zinc-700">
                <SelectValue placeholder="Select check-in/out dates first" />
            </SelectTrigger>
        </Select>

        <!-- No Rooms Available -->
        <Select v-else-if="availableRooms.length === 0" disabled>
            <SelectTrigger class="bg-zinc-900 border-zinc-700">
                <SelectValue placeholder="No rooms available" />
            </SelectTrigger>
        </Select>

        <!-- Rooms Available -->
        <Select v-else :model-value="modelValue" @update:model-value="handleValueChange">
            <SelectTrigger class="bg-zinc-900 border-zinc-700">
                <SelectValue placeholder="Select a room" />
            </SelectTrigger>
            <SelectContent class="bg-zinc-900 border-zinc-700">
                <SelectGroup>
                    <SelectLabel class="text-zinc-400">Available Rooms</SelectLabel>
                    <!-- ✅ Fixed: Proper value binding -->
                    <SelectItem v-for="room in availableRooms" :key="room.id" :value="room.id.toString()"
                        class="text-zinc-300 hover:bg-zinc-800">
                        <div class="flex justify-between items-center w-full">
                            <span>Room {{ room.room_number || room.id }}</span>
                            <span class="text-xs text-zinc-500 ml-4">
                                {{ room.room_type?.name || 'Standard' }}
                            </span>
                        </div>
                    </SelectItem>
                </SelectGroup>
            </SelectContent>
        </Select>

        <!-- Error Message -->
        <p v-if="error" class="text-sm text-red-500">
            {{ error }}
        </p>

        <!-- Helper Text -->
        <p v-else-if="availableRooms.length > 0" class="text-xs text-zinc-500">
            {{ availableRooms.length }} room(s) available for selected dates
        </p>
    </div>
</template>
