<script setup>
import { computed, onMounted, ref } from 'vue'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import AppBreadhcrumb from '../layouts/AppBreadhcrumb.vue'
import RoleSelector from './components/RoleSelector.vue'
import { useRouter } from 'vue-router'
import { useStaffDetails } from './composables/useStaffDetails'

const router = useRouter()

const props = defineProps({
    id: { type: [String, Number], required: true },
})

const {
    staff,
    loading,
    error,
    fetchStaffDetail,
    updateStaff,
} = useStaffDetails()

const saving = ref(false)
const updateError = ref(null)

const formData = ref({
    name: '',
    email: '',
    phone_number: '',
    role: '',
})
const roleText = computed(() => (staff.value?.role_names || []).join(', '))

const loadForm = () => {
    if (!staff.value) return
    formData.value = {
        name: staff.value.name || '',
        email: staff.value.email || '',
        phone_number: staff.value.phone_number || '',
        role: staff.value.role_names?.[0] || '', // single role for now
    }
}

const submit = async () => {
    saving.value = true
    updateError.value = null
    try {
        await updateStaff(props.id, {
            name: formData.value.name,
            email: formData.value.email,
            phone_number: formData.value.phone_number,
            roles: formData.value.role, // backend can convert to syncRoles
        })
        alert('Staff updated!')
        router.push(`/admin/staff/${props.id}`)
    } catch (e) {
        updateError.value = e.message || 'Update failed'
    } finally {
        saving.value = false
    }
}

onMounted(async () => {
    await fetchStaffDetail(props.id)
    loadForm()
})
</script>

<template>
    <div class="text-zinc-300 ">
        <div class="flex justify-between items-baseline py-6">
            <div class="flex flex-col gap-2">
                <h1 class="text-xl font-bold">Edit Staff</h1>
                <AppBreadhcrumb />
            </div>

            <Button variant="outline" class="border-zinc-700 text-zinc-950 hover:bg-zinc-300"
                @click="router.push(`/admin/staff/${id}`)">
                Cancel
            </Button>
        </div>

        <div v-if="loading" class="text-center py-10 text-zinc-500">Loading...</div>
        <div v-else-if="error" class="bg-red-900/20 border border-red-800 rounded-lg p-4 text-red-400">
            {{ error }}
        </div>

        <div v-else class="flex justify-center">
            <div class="bg-zinc-900/50 border border-zinc-700 rounded-lg p-6 space-y-6 w-1/2">
                <div class="space-y-2">
                    <div class="text-sm text-zinc-500">Current role: <span class="text-zinc-200">{{ roleText }}</span>
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="text-sm text-zinc-400 block mb-2">Name</label>
                        <Input v-model="formData.name" class="bg-zinc-900 border-zinc-700" />
                    </div>

                    <div>
                        <label class="text-sm text-zinc-400 block mb-2">Email (readonly)</label>
                        <Input v-model="formData.email" class="bg-zinc-900 border-zinc-700 opacity-70" readonly />
                    </div>

                    <div>
                        <label class="text-sm text-zinc-400 block mb-2">Phone Number</label>
                        <Input v-model="formData.phone_number" class="bg-zinc-900 border-zinc-700" />
                    </div>

                    <div>
                        <label class="text-sm text-zinc-400 block mb-2">Role</label>
                        <RoleSelector v-model="formData.role" :options="[
                            { value: 'staff', label: 'Staff' },
                            { value: 'admin', label: 'Admin' },
                            { value: 'user', label: 'User' }
                        ]" />
                    </div>
                </div>

                <div v-if="updateError" class="bg-red-900/20 border border-red-800 rounded-lg p-4">
                    <p class="text-red-400 text-sm">{{ updateError }}</p>
                </div>

                <div class="flex gap-4 pt-2">
                    <Button class="flex-1 bg-blue-600 hover:bg-blue-700 text-white" :disabled="saving" @click="submit">
                        {{ saving ? 'Saving...' : 'Save Changes' }}
                    </Button>
                    <Button variant="outline" class="flex-1 border-zinc-700 text-zinc-950 hover:bg-zinc-300"
                        @click="router.push(`/admin/staff/${id}`)">
                        Cancel
                    </Button>
                </div>
            </div>
        </div>
    </div>
</template>
