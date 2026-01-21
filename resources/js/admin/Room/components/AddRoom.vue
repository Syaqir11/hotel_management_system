<script setup>
import { ref, watch } from 'vue'
import { Form } from '@/components/ui/form'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import {
    FormControl,
    FormField,
    FormItem,
    FormLabel,
    FormMessage,
} from '@/components/ui/form'
import {
    Dialog,
    DialogContent,
    DialogTrigger,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog'
import { Plus } from 'lucide-vue-next'
import { useRoomForm } from '../composables/useRoomForm.js'
import RoomTypeSelector from './RoomTypeSelector.vue'
import {
    NumberField,
    NumberFieldContent,
    NumberFieldDecrement,
    NumberFieldInput,
    NumberFieldIncrement
} from '@/components/ui/number-field'
const {
    dialogOpen,
    error,
    successMessage,
    isSubmitting,
    openDialog,
    getError,
    submitRoom,
    resetForm,
} = useRoomForm()

const imagePreview = ref(null)

function handleImageChange(file, setValue) {
    if (!file) return

    if (imagePreview.value) {
        URL.revokeObjectURL(imagePreview.value)
    }

    setValue(file)
    imagePreview.value = URL.createObjectURL(file)
}

watch(dialogOpen, (open) => {
    if (!open && imagePreview.value) {
        URL.revokeObjectURL(imagePreview.value)
        imagePreview.value = null
    }
})

</script>

<template>
    <Dialog v-model:open="dialogOpen">
        <DialogTrigger as-child>
            <Button variant="outline" class="bg-green-900 hover:bg-green-800 text-zinc-300 w-44 self-end"
                @click="openDialog">
                <Plus class="mr-2 h-4 w-4" />
                Add New Room
            </Button>
        </DialogTrigger>

        <DialogContent class="bg-zinc-950 text-zinc-300 max-w-3xl max-h-[90vh] overflow-y-auto">
            <DialogHeader>
                <DialogTitle class="text-2xl font-bold text-zinc-100">
                    Create New Room
                </DialogTitle>
            </DialogHeader>

            <div class="mt-6 space-y-6">
                <div v-if="successMessage" class="p-4 bg-green-900/20 border border-green-700 rounded-lg">
                    <p class="text-green-400 flex items-center gap-2">
                        <span class="text-xl">✓</span>
                        <span>{{ successMessage }}</span>
                    </p>
                </div>

                <div v-if="error.general" class="p-4 bg-red-900/20 border border-red-700 rounded-lg">
                    <p class="text-red-400 flex items-center gap-2">
                        <span class="text-xl">⚠</span>
                        <span>{{ error.general[0] }}</span>
                    </p>
                </div>

                <Form v-slot="{ handleSubmit }" keep-values>
                    <form @submit.prevent="handleSubmit(submitRoom)" class="space-y-6">
                        <div class="space-y-5">
                            <h3 class="text-lg font-semibold text-zinc-100">Room Information</h3>

                            <FormField name="room_image" v-slot="{ setValue }">
                                <FormItem>
                                    <FormLabel class="text-zinc-300">Room Image</FormLabel>

                                    <FormControl>
                                        <Input type="file" accept="image/*" class="cursor-pointer bg-zinc-900 border-zinc-700 text-zinc-300
                                            file:bg-zinc-800 file:text-zinc-200
                                            file:border-0 file:px-4 file:py-2 file:mr-4
                                            file:rounded-md hover:file:bg-zinc-700"
                                            @change="(e) => handleImageChange(e.target.files?.[0], setValue)" />
                                    </FormControl>

                                    <div v-if="imagePreview" class="mt-3">
                                        <img :src="imagePreview" class="w-full max-w-sm h-40 object-cover rounded-lg
                                                border border-zinc-700" alt="Room preview" />
                                    </div>
                                    <FormMessage />
                                </FormItem>
                            </FormField>

                            <FormField name="room_types_id" v-slot="{ value, setValue }">
                                <FormItem>
                                    <FormLabel class="text-zinc-300">Room Type</FormLabel>
                                    <FormControl>
                                        <RoomTypeSelector :model-value="value" @update:modelValue="setValue" :options="[
                                            { value: '1', label: 'Single' },
                                            { value: '2', label: 'Double' },
                                            { value: '3', label: 'Deluxe' },
                                            { value: '4', label: 'Suite' },
                                        ]" placeholder="Select room type" />
                                    </FormControl>
                                    <p v-if="getError('room_type_id')" class="text-sm text-red-500 mt-1">
                                        {{ getError('room_type_id') }}
                                    </p>
                                    <FormMessage />
                                </FormItem>
                            </FormField>

                            <FormField name="max_occupancy" v-slot="{ value, setValue }">
                                <FormItem>
                                    <FormLabel class="text-zinc-300">Max occupancy</FormLabel>
                                    <NumberField :model-value="value || 2" :min="1" :max="14" @update:model-value="(v) => {
                                        setValue(v)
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

                            <FormField name="price_per_night" v-slot="{ value, setValue }">
                                <FormItem>
                                    <FormLabel class="text-zinc-300">Price per Nights</FormLabel>
                                    <NumberField :model-value="value || 80" :min="80" :max="500" @update:model-value="(v) => {
                                        setValue(v)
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

                            <Button type="submit" :disabled="isSubmitting" class="bg-green-900 hover:bg-green-800">
                                <span v-if="isSubmitting">Submitting...</span>
                                <span v-else>Create Room</span>
                            </Button>
                        </div>
                    </form>
                </Form>
            </div>
        </DialogContent>
    </Dialog>
</template>
