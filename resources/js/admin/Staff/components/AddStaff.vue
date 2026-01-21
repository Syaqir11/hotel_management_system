<script setup>
import { watch } from 'vue'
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
import RoleSelector from './RoleSelector.vue'
import { useStaffForm } from '../composables/useStaffForm.js'

const {
    dialogOpen,
    error,
    successMessage,
    isSubmitting,
    generatedPassword,
    openDialog,
    getError,
    submitStaff,
    resetForm,
} = useStaffForm()

watch(dialogOpen, (isOpen) => {
    if (!isOpen) resetForm()
})
</script>

<template>
    <Dialog v-model:open="dialogOpen">
        <DialogTrigger as-child>
            <Button variant="outline" class="bg-green-900 hover:bg-green-800 text-zinc-300 w-44 self-end"
                @click="openDialog">
                <Plus class="mr-2 h-4 w-4" />
                Add New Staff
            </Button>
        </DialogTrigger>

        <DialogContent class="bg-zinc-950 text-zinc-300 max-w-3xl max-h-[90vh] overflow-y-auto">
            <DialogHeader>
                <DialogTitle class="text-2xl font-bold text-zinc-100">
                    Create New Staff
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
                    <form @submit.prevent="handleSubmit(submitStaff)" class="space-y-6">
                        <div class="space-y-5">
                            <h3 class="text-lg font-semibold text-zinc-100">Staff Information</h3>

                            <FormField name="name" v-slot="{ componentField }">
                                <FormItem>
                                    <FormLabel class="text-zinc-300">Full Name</FormLabel>
                                    <FormControl>
                                        <Input v-bind="componentField" placeholder="John Doe"
                                            class="bg-zinc-900 border-zinc-700"
                                            :class="getError('name') && 'border-red-500'" />
                                    </FormControl>
                                    <p v-if="getError('name')" class="text-sm text-red-500 mt-1">
                                        {{ getError('name') }}
                                    </p>
                                    <FormMessage />
                                </FormItem>
                            </FormField>

                            <FormField name="email" v-slot="{ componentField }">
                                <FormItem>
                                    <FormLabel class="text-zinc-300">Email Address</FormLabel>
                                    <FormControl>
                                        <Input v-bind="componentField" type="email" placeholder="staff@example.com"
                                            class="bg-zinc-900 border-zinc-700"
                                            :class="getError('email') && 'border-red-500'" />
                                    </FormControl>
                                    <p v-if="getError('email')" class="text-sm text-red-500 mt-1">
                                        {{ getError('email') }}
                                    </p>
                                    <FormMessage />
                                </FormItem>
                            </FormField>

                            <FormField name="phone_number" v-slot="{ componentField }">
                                <FormItem>
                                    <FormLabel class="text-zinc-300">Phone Number</FormLabel>
                                    <FormControl>
                                        <Input v-bind="componentField" placeholder="+60 12-345 6789"
                                            class="bg-zinc-900 border-zinc-700"
                                            :class="getError('phone_number') && 'border-red-500'" />
                                    </FormControl>
                                    <p v-if="getError('phone_number')" class="text-sm text-red-500 mt-1">
                                        {{ getError('phone_number') }}
                                    </p>
                                    <FormMessage />
                                </FormItem>
                            </FormField>

                            <FormField name="role" v-slot="{ value, setValue }">
                                <FormItem>
                                    <FormLabel class="text-zinc-300">Role</FormLabel>
                                    <FormControl>
                                        <RoleSelector :model-value="value" @update:modelValue="setValue" :options="[
                                            { value: 'staff', label: 'Staff' },
                                            { value: 'admin', label: 'Admin' },
                                            { value: 'user', label: 'User' }
                                        ]" placeholder="Select role" />
                                    </FormControl>
                                    <p v-if="getError('role')" class="text-sm text-red-500 mt-1">
                                        {{ getError('role') }}
                                    </p>
                                    <FormMessage />
                                </FormItem>
                            </FormField>

                            <!-- ✅ PASSWORD DISPLAY -->
                            <div class="rounded-lg border border-zinc-800 bg-zinc-900/40 p-4 space-y-2">
                                <div class="flex items-center justify-between">
                                    <p class="text-sm text-zinc-300 font-semibold">Generated Password</p>
                                </div>

                                <div
                                    class="font-mono text-sm text-zinc-100 bg-zinc-950 border border-zinc-800 rounded-md px-3 py-2">
                                    {{ generatedPassword || '—' }}
                                </div>

                                <p class="text-xs text-zinc-500">
                                    Give this password to the staff. They can change it later.
                                </p>
                            </div>
                        </div>

                        <Button type="submit" :disabled="isSubmitting" class="bg-green-900 hover:bg-green-800">
                            <span v-if="isSubmitting">Submitting...</span>
                            <span v-else>Create Staff</span>
                        </Button>
                    </form>
                </Form>
            </div>
        </DialogContent>
    </Dialog>
</template>
