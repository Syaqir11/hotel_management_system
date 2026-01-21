<script setup>
import { onMounted, ref } from 'vue'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import AppBreadhcrumb from '../layouts/AppBreadhcrumb.vue'
import { useRouter } from 'vue-router'
import { useRoomDetails } from './composables/useRoomDetails'
import RoomTypeSelector from './components/RoomTypeSelector.vue'

const router = useRouter()

const props = defineProps({
    id: { type: [String, Number], required: true },
})

const { room, loading, error, fetchRoomDetail, updateRoom } = useRoomDetails()

const saving = ref(false)
const updateError = ref(null)

// ✅ room edit form state
const formData = ref({
    room_image: null, // File | null
    room_types_id: '',
    max_occupancy: 2,
    price_per_night: 80,
})

const imagePreview = ref(null)
const currentImageUrl = ref('')

const loadForm = () => {
    if (!room.value) return

    formData.value.room_types_id = String(room.value.room_types_id ?? '')
    formData.value.max_occupancy = Number(room.value.max_occupancy ?? 2)
    formData.value.price_per_night = Number(room.value.price_per_night ?? 80)

    currentImageUrl.value =
        room.value.room_image_url ||
        room.value.room_image ||
        room.value?.media?.[0]?.original_url ||
        ''
}

function handleImageChange(file) {
    if (!file) return
    if (!file.type?.startsWith('image/')) {
        updateError.value = 'Please select an image file.'
        return
    }

    if (imagePreview.value) URL.revokeObjectURL(imagePreview.value)

    formData.value.room_image = file
    imagePreview.value = URL.createObjectURL(file)
}

const submit = async () => {
    saving.value = true
    updateError.value = null

    try {
        const payload = new FormData()

        if (formData.value.room_image instanceof File) {
            payload.append('room_image', formData.value.room_image)
        }

        payload.append('room_types_id', String(formData.value.room_types_id))
        payload.append('max_occupancy', String(formData.value.max_occupancy))
        payload.append('price_per_night', String(formData.value.price_per_night))

        await updateRoom(props.id, payload)

        router.push(`/admin/room/${props.id}`)
    } catch (e) {
        updateError.value = e?.message || 'Update failed'
    } finally {
        saving.value = false
    }
}

onMounted(async () => {
    await fetchRoomDetail(props.id)
    loadForm()
})
</script>

<template>
    <div class="text-zinc-300">
        <div class="flex justify-between items-baseline py-6">
            <div class="flex flex-col gap-2">
                <h1 class="text-xl font-bold">Edit Room</h1>
                <AppBreadhcrumb />
            </div>

            <Button variant="outline" class="border-zinc-700 text-zinc-950 hover:bg-zinc-300"
                @click="router.push(`/admin/room/${id}`)">
                Cancel
            </Button>
        </div>

        <div v-if="loading" class="text-center py-10 text-zinc-500">Loading...</div>
        <div v-else-if="error" class="bg-red-900/20 border border-red-800 rounded-lg p-4 text-red-400">
            {{ error }}
        </div>

        <div v-else class="flex justify-center">
            <div class="bg-zinc-900/50 border border-zinc-700 rounded-lg p-6 space-y-6 w-1/2">
                <!-- Image -->
                <div class="space-y-2">
                    <label class="text-sm text-zinc-400 block">Room Image</label>

                    <img v-if="imagePreview" :src="imagePreview"
                        class="w-full max-w-sm h-40 object-cover rounded-lg border border-zinc-700"
                        alt="Room preview" />
                    <img v-else-if="currentImageUrl" :src="currentImageUrl"
                        class="w-full max-w-sm h-40 object-cover rounded-lg border border-zinc-700"
                        alt="Current room image" />
                    <div v-else
                        class="w-full max-w-sm h-40 rounded-lg border border-zinc-700 grid place-items-center text-zinc-500">
                        No image
                    </div>

                    <Input type="file" accept="image/*" class="cursor-pointer bg-zinc-900 border-zinc-700 text-zinc-300
                   file:bg-zinc-800 file:text-zinc-200
                   file:border-0 file:px-4 file:py-2 file:mr-4
                   file:rounded-md hover:file:bg-zinc-700" @change="(e) => handleImageChange(e.target.files?.[0])" />
                </div>

                <!-- Room Type -->
                <div class="space-y-2">
                    <label class="text-sm text-zinc-400 block">Room Type</label>
                    <RoomTypeSelector :model-value="formData.room_types_id"
                        @update:modelValue="(v) => (formData.room_types_id = v)" :options="[
                            { value: '1', label: 'Single' },
                            { value: '2', label: 'Double' },
                            { value: '3', label: 'Deluxe' },
                            { value: '4', label: 'Suite' },
                        ]" placeholder="Select room type" />
                </div>

                <!-- Max Occupancy -->
                <div class="space-y-2">
                    <label class="text-sm text-zinc-400 block">Max Occupancy</label>
                    <Input v-model.number="formData.max_occupancy" type="number" min="1" max="14"
                        class="bg-zinc-900 border-zinc-700" />
                </div>

                <!-- Price -->
                <div class="space-y-2">
                    <label class="text-sm text-zinc-400 block">Price per Night</label>
                    <Input v-model.number="formData.price_per_night" type="number" min="0" step="1"
                        class="bg-zinc-900 border-zinc-700" />
                </div>

                <div v-if="updateError" class="bg-red-900/20 border border-red-800 rounded-lg p-4">
                    <p class="text-red-400 text-sm">{{ updateError }}</p>
                </div>

                <div class="flex gap-4 pt-2">
                    <Button class="flex-1 bg-blue-600 hover:bg-blue-700 text-white" :disabled="saving" @click="submit">
                        {{ saving ? 'Saving...' : 'Save Changes' }}
                    </Button>

                    <Button variant="outline" class="flex-1 border-zinc-700 text-zinc-950 hover:bg-zinc-300"
                        @click="router.push(`/admin/room/${id}`)">
                        Cancel
                    </Button>
                </div>
            </div>
        </div>
    </div>
</template>
