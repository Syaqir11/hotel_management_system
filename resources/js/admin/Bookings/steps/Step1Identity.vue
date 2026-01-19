<script setup>
import {
    FormField,
    FormItem,
    FormLabel,
    FormControl,
    FormMessage,
} from '@/components/ui/form'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'


defineProps({
    emailStatus: {
        type: String,
        default: null,
        validator: (value) => [null, 'found', 'not_found', 'invalid', 'error'].includes(value)
    },
    foundUser: {
        type: Object,
        default: null
    },
    checkingEmail: {
        type: Boolean,
        default: false
    },
    getError: {
        type: Function,
        required: true
    }
})

const emit = defineEmits(['checkEmail'])
</script>

<template>
    <div class="space-y-5">
        <div class="mb-4">
            <h3 class="text-lg font-semibold text-zinc-100">
                Guest Information
            </h3>
            <p class="text-sm text-zinc-500 mt-1">
                Search for existing user or create as guest
            </p>
        </div>

        <FormField name="email" v-slot="{ componentField, value }">
            <FormItem>
                <FormLabel class="text-zinc-300">Email Address</FormLabel>
                <div class="flex gap-2">
                    <FormControl class="flex-1">
                        <Input v-bind="componentField" type="email" placeholder="guest@example.com"
                            class="bg-zinc-900 border-zinc-700" :class="getError('email') && 'border-red-500'" />
                    </FormControl>

                    <Button type="button" variant="outline" :disabled="checkingEmail || !value"
                        class="bg-zinc-900 border-zinc-700" @click="emit('checkEmail', value)">
                        <span v-if="checkingEmail">Checking...</span>
                        <span v-else>Search</span>
                    </Button>
                </div>

                <div v-if="emailStatus" class="mt-2 space-y-1">
                    <p v-if="emailStatus === 'found'" class="text-sm text-green-500 flex items-center gap-1">
                        <span>✅</span>
                        <span>User found: <strong>{{ foundUser?.name }}</strong></span>
                    </p>
                    <p v-if="emailStatus === 'not_found'" class="text-sm text-yellow-500 flex items-center gap-1">
                        <span>⚠️</span>
                        <span>Email not registered. Will create as guest booking.</span>
                    </p>
                    <p v-if="emailStatus === 'invalid'" class="text-sm text-red-500">
                        Please enter a valid email address
                    </p>
                    <p v-if="emailStatus === 'error'" class="text-sm text-red-500">
                        Failed to check email. Please try again.
                    </p>
                </div>

                <p v-if="getError('email')" class="text-sm text-red-500 mt-1">
                    {{ getError('email') }}
                </p>

                <FormMessage />
            </FormItem>
        </FormField>

        <FormField name="name" v-slot="{ componentField }">
            <FormItem>
                <FormLabel class="text-zinc-300">Full Name</FormLabel>
                <FormControl>
                    <Input v-bind="componentField" placeholder="John Doe" class="bg-zinc-900 border-zinc-700"
                        :class="getError('name') && 'border-red-500'" :disabled="emailStatus === 'found'" />
                </FormControl>
                <p v-if="getError('name')" class="text-sm text-red-500 mt-1">
                    {{ getError('name') }}
                </p>
                <FormMessage />
            </FormItem>
        </FormField>

        <FormField name="phone_number" v-slot="{ componentField }">
            <FormItem>
                <FormLabel class="text-zinc-300">Phone Number</FormLabel>
                <FormControl>
                    <Input v-bind="componentField" placeholder="+60 12-345 6789" class="bg-zinc-900 border-zinc-700"
                        :class="getError('phone_number') && 'border-red-500'" :disabled="emailStatus === 'found'" />
                </FormControl>
                <p v-if="getError('phone_number')" class="text-sm text-red-500 mt-1">
                    {{ getError('phone_number') }}
                </p>
                <FormMessage />
            </FormItem>
        </FormField>
    </div>
</template>
