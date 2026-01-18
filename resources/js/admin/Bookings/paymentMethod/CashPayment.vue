<script setup>
import { ref, computed } from 'vue';
import Button from '@/components/ui/button/Button.vue';

const props = defineProps({
    totalPrice: { type: Number, default: 0 },
    loading: { type: Boolean, default: false }
});

const emit = defineEmits(['done']);

const isConfirmed = ref(false);
const cashReceived = ref(0);

const balance = computed(() => {
    return Math.max(0, cashReceived.value - props.totalPrice);
});

const handleConfirm = () => {
    if (cashReceived.value < props.totalPrice) {
        alert('Cash received must be equal to or greater than the total bill');
        return;
    }
    isConfirmed.value = true;
};

const handleDone = () => {
    emit('done', {
        amountPaid: cashReceived.value,
        change: balance.value
    });
};
</script>

<template>
    <div class="space-y-6">
        <div v-if="!isConfirmed" class="space-y-4">
            <div class="space-y-2">
                <h3 class="font-semibold text-lg">Cash Payment</h3>
                <p class="text-sm text-zinc-400">Enter the amount received from the customer.</p>
            </div>

            <div class="space-y-4">
                <div class="flex justify-between border-b border-zinc-800 pb-2">
                    <span>Total Bill</span>
                    <span class="font-bold">${{ totalPrice.toFixed(2) }}</span>
                </div>

                <div class="space-y-2">
                    <label class="text-xs uppercase text-zinc-500">Cash Received</label>
                    <input v-model.number="cashReceived" type="number"
                        class="w-full bg-zinc-900 border border-zinc-800 p-2 rounded text-right text-xl"
                        placeholder="0.00" />
                </div>

                <Button @click="handleConfirm" class="bg-green-700 hover:bg-green-600 w-full">
                    Confirm Payment
                </Button>
            </div>
        </div>

        <div v-else class="space-y-6 bg-zinc-900/50 p-4 rounded-lg border border-zinc-800">
            <h3 class="font-semibold text-center text-green-500">Payment Successful</h3>

            <div class="space-y-3">
                <div class="flex justify-between text-sm">
                    <span class="text-zinc-400">Total Bill:</span>
                    <span>${{ totalPrice.toFixed(2) }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-zinc-400">Cash Received:</span>
                    <span>${{ cashReceived.toFixed(2) }}</span>
                </div>
                <hr class="border-zinc-800" />
                <div class="flex justify-between text-lg font-bold">
                    <span>Change Due:</span>
                    <span class="text-green-400">${{ balance.toFixed(2) }}</span>
                </div>
            </div>

            <Button @click="handleDone" :disabled="loading" class="w-full bg-zinc-100 text-black hover:bg-white">
                {{ loading ? 'Processing...' : 'Done' }}
            </Button>
        </div>
    </div>
</template>
