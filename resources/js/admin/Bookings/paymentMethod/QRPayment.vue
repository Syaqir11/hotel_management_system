<script setup>
import { ref } from 'vue';
import { Button } from '@/components/ui/button';

const props = defineProps({
    totalPrice: { type: Number, default: 0 },
    loading: { type: Boolean, default: false }
});

const emit = defineEmits(['done']);

const isPaid = ref(false);
const referenceNumber = ref('');

const handleConfirmReceived = () => {
    referenceNumber.value = `QR-${Math.floor(Math.random() * 100000)}`;
    isPaid.value = true;
};

const handleDone = () => {
    // Emit payment data including amount
    emit('done', {
        amountPaid: props.totalPrice,
        change: 0,
        referenceNumber: referenceNumber.value
    });
};
</script>

<template>
    <div class="space-y-6">
        <div v-if="!isPaid" class="space-y-6">
            <div class="text-center space-y-2">
                <h3 class="font-semibold text-lg">Scan to Pay</h3>
                <p class="text-2xl font-mono font-bold">${{ totalPrice.toFixed(2) }}</p>
            </div>

            <div class="mx-auto h-48 w-48 bg-white p-2 rounded-lg flex items-center justify-center">
                <div
                    class="w-full h-full bg-zinc-200 flex items-center justify-center text-zinc-800 text-xs text-center font-bold">
                    QR CODE GENERATED FOR<br />${{ totalPrice.toFixed(2) }}
                </div>
            </div>

            <p class="text-center text-xs text-zinc-500">
                Supports all major e-wallets and banking apps.
            </p>

            <Button @click="handleConfirmReceived" class="w-full bg-green-700">
                Confirm Received
            </Button>
        </div>

        <div v-else class="space-y-4">
            <div class="bg-zinc-900 p-6 rounded-lg border border-zinc-800 text-center">
                <h3 class="font-bold text-green-500 mb-2">QR Payment Completed</h3>
                <p class="text-sm text-zinc-400">Reference: {{ referenceNumber }}</p>
                <div class="mt-4 text-xl font-bold">${{ totalPrice.toFixed(2) }}</div>
            </div>
            <Button @click="handleDone" :disabled="loading" class="w-full">
                {{ loading ? 'Processing...' : 'Done' }}
            </Button>
        </div>
    </div>
</template>
