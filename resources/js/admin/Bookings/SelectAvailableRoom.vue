<script setup>
import { ref, watch, onMounted, computed } from 'vue'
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
    checkInDate: { type: String, default: null },
    checkOutDate: { type: String, default: null },
    occupancy: { type: Number, default: 1 },
    excludeBookingId: { type: [String, Number], default: null },
    modelValue: { type: [String, Number], default: null },
})

const emit = defineEmits(['update:modelValue', 'room-selected'])

const availableRooms = ref([])
const loading = ref(false)
const error = ref(null)

// ✅ Select expects string values
const normalizedModelValue = computed(() => {
    if (props.modelValue === null || props.modelValue === undefined || props.modelValue === '') return undefined
    return String(props.modelValue)
})

const fetchAvailableRooms = async () => {
    if (!props.checkInDate || !props.checkOutDate) {
        availableRooms.value = []
        return
    }

    try {
        loading.value = true
        error.value = null

        const url = new URL('/admin/booking_management/add_booking/check_room', window.location.origin)
        url.searchParams.append('check_in_date', props.checkInDate)
        url.searchParams.append('check_out_date', props.checkOutDate)
        url.searchParams.append('occupancy', String(props.occupancy ?? 1))

        // ✅ only append if exists
        if (props.excludeBookingId !== null && props.excludeBookingId !== undefined && props.excludeBookingId !== '') {
            url.searchParams.append('exclude_booking_id', String(props.excludeBookingId))
        }

        const response = await fetch(url.toString(), { headers: { Accept: 'application/json' } })
        if (!response.ok) throw new Error('Failed to check available rooms')

        const data = await response.json()

        if (data.success && Array.isArray(data.data)) {
            availableRooms.value = data.data
        } else {
            availableRooms.value = []
            throw new Error(data.message || 'No rooms available')
        }
    } catch (err) {
        error.value = err?.message || 'Failed to fetch available rooms'
        availableRooms.value = []
    } finally {
        loading.value = false
    }
}

watch(
    () => [props.checkInDate, props.checkOutDate, props.occupancy, props.excludeBookingId],
    fetchAvailableRooms
)

onMounted(() => {
    if (props.checkInDate && props.checkOutDate) fetchAvailableRooms()
})

const handleValueChange = (value) => {
    // value is string (room id)
    emit('update:modelValue', Number(value)) // keep room_id as number for backend

    const room = availableRooms.value.find(r => String(r.id) === String(value)) || null
    emit('room-selected', room)
}
</script>

<template>
    <div class="space-y-2">
        <Select v-if="loading" disabled>
            <SelectTrigger class="bg-zinc-900 border-zinc-700">
                <SelectValue placeholder="Loading rooms..." />
            </SelectTrigger>
        </Select>

        <Select v-else-if="error" disabled>
            <SelectTrigger class="bg-zinc-900 border-red-500">
                <SelectValue placeholder="Failed to load rooms" />
            </SelectTrigger>
        </Select>

        <Select v-else-if="!checkInDate || !checkOutDate" disabled>
            <SelectTrigger class="bg-zinc-900 border-zinc-700">
                <SelectValue placeholder="Select check-in/out dates first" />
            </SelectTrigger>
        </Select>

        <Select v-else-if="availableRooms.length === 0" disabled>
            <SelectTrigger class="bg-zinc-900 border-zinc-700">
                <SelectValue placeholder="No rooms available" />
            </SelectTrigger>
        </Select>

        <!-- ✅ correct binding -->
        <Select v-else :model-value="normalizedModelValue" @update:model-value="handleValueChange">
            <SelectTrigger class="bg-zinc-900 border-zinc-700">
                <SelectValue placeholder="Select a room" />
            </SelectTrigger>

            <SelectContent class="bg-zinc-900 border-zinc-700">
                <SelectGroup>
                    <SelectLabel class="text-zinc-400">Available Rooms</SelectLabel>

                    <!-- ✅ value must be string/number, NOT object -->
                    <SelectItem v-for="room in availableRooms" :key="room.id" :value="String(room.id)"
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

        <p v-if="error" class="text-sm text-red-500">{{ error }}</p>
    </div>
</template>
