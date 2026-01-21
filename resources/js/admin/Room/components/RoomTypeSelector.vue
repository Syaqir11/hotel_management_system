<script setup>
import { computed } from 'vue'
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select'

const props = defineProps({
    modelValue: {
        type: String,
        default: '',
    },
    options: {
        type: Array,
        default: () => [
            { value: '1', label: 'Single' },
            { value: '2', label: 'Double' },
            { value: '3', label: 'Deluxe' },
            { value: '4', label: 'Suite' },
        ],
    },
    placeholder: {
        type: String,
        default: 'Select room type',
    },
    disabled: {
        type: Boolean,
        default: false,
    },
})

const emit = defineEmits(['update:modelValue'])

const value = computed({
    get: () => props.modelValue,
    set: (v) => emit('update:modelValue', v),
})
</script>

<template>
    <Select v-model="value" :disabled="disabled">
        <SelectTrigger class="bg-zinc-900 border-zinc-700">
            <SelectValue :placeholder="placeholder" />
        </SelectTrigger>

        <SelectContent class="bg-zinc-950 text-zinc-200 border-zinc-800">
            <SelectItem v-for="opt in options" :key="opt.value" :value="opt.value">
                {{ opt.label }}
            </SelectItem>
        </SelectContent>
    </Select>
</template>
