<script setup>
import { ref } from 'vue';
import { Button } from '@/components/ui/button';

const props = defineProps({
    totalPrice: { type: Number, default: 0 },
    loading: { type: Boolean, default: false }
});

const emit = defineEmits(['done']);

const isProcessing = ref(false);
const isDone = ref(false);

const startTransaction = () => {
    isProcessing.value = true;
    setTimeout(() => {
        isProcessing.value = false;
        isDone.value = true;
    }, 2000);
};

const handleDone = () => {
    // Emit payment data including amount
    emit('done', {
        amountPaid: props.totalPrice,
        change: 0
    });
};
</script>

<template>
    <div class="space-y-6">
        <div v-if="!isDone" class="space-y-4">
            <h3 class="font-semibold text-lg">Card Payment</h3>

            <div class="p-4 bg-blue-900/20 border border-blue-800 rounded-lg flex gap-3 items-center">
                <div class="h-2 w-2 bg-blue-500 rounded-full animate-pulse"></div>
                <p class="text-sm text-blue-200">
                    Please swipe or insert card into the merchant terminal.
                </p>
            </div>

            <div class="flex justify-between items-center bg-zinc-900 p-4 rounded-lg">
                <span class="text-zinc-400">Amount to Charge:</span>
                <span class="text-2xl font-bold">${{ totalPrice.toFixed(2) }}</span>
            </div>

            <Button @click="startTransaction" :disabled="isProcessing" class="w-full bg-green-700">
                {{ isProcessing ? 'Waiting for Terminal...' : 'Confirm Transaction' }}
            </Button>
        </div>

        <div v-else class="space-y-4 text-center">
            <div class="py-4">
                <div class="text-5xl mb-2">✅</div>
                <h3 class="font-bold text-xl">Transaction Approved</h3>
                <p class="text-zinc-400">Card Payment of ${{ totalPrice.toFixed(2) }} settled.</p>
            </div>
            <Button @click="handleDone" :disabled="loading" class="w-full">
                {{ loading ? 'Processing...' : 'Done' }}
            </Button>
        </div>
    </div>
</template>
