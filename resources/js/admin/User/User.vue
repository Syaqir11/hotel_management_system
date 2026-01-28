<script setup>
import { onMounted, ref } from 'vue'
import { Search, ChevronLeft, ChevronRight, Ellipsis } from 'lucide-vue-next'
import { Input } from '@/components/ui/input'
import { Button } from '@/components/ui/button'
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table'

import AppBreadhcrumb from '../layouts/AppBreadhcrumb.vue'
import { useUser } from './composables/useUser'
import AddUser from './AddUser.vue'

import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuGroup,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu'

import { useRouter } from 'vue-router'
const router = useRouter()

const {
    users,
    error,
    searchQuery,
    currentPage,
    lastPage,
    fetchUsers,
    deleteUser,
} = useUser()

const deletingId = ref(null)


const isSelf = (id) => {
    if (window.__USER__.id === id)
        return true
    return false
}

const canDelete = (user) => {
    if (user.roles.some(role => role.name === 'user' || window.__USER__.roles.some(role => role.name === 'admin')))
        return true
}

const handleDeleteClick = (user) => {
    if (!canDelete(user)) return
    deleteUser(user.id)
}

onMounted(() => {
    fetchUsers()
})
</script>

<template>
    <div class="text-zinc-300">
        <div class="flex flex-col gap-2 py-6">
            <h1 class="text-xl font-bold">User Management</h1>
            <AppBreadhcrumb />
        </div>

        <div class="flex flex-col gap-4">
            <AddUser />

            <div class="rounded-lg border border-zinc-800 bg-zinc-950 overflow-hidden">
                <div class="flex items-center justify-between px-4 py-4">
                    <span class="text-xl font-bold">Users</span>

                    <div class="relative w-full max-w-sm">
                        <Search class="absolute left-2.5 top-2.5 h-4 w-4 text-zinc-500" />
                        <Input v-model="searchQuery" type="search" placeholder="Search by name or email"
                            class="pl-9 bg-zinc-900 border-zinc-800 focus-visible:ring-zinc-700" />
                    </div>
                </div>

                <Table class="bg-transparent text-zinc-300">
                    <TableHeader class="bg-zinc-900/50">
                        <TableRow class="border-zinc-800 hover:bg-transparent">
                            <TableHead class="text-zinc-400">Name</TableHead>
                            <TableHead class="text-zinc-400">Email</TableHead>
                            <TableHead class="text-zinc-400">Phone number</TableHead>
                            <TableHead class="text-zinc-400">Role</TableHead>
                            <TableHead class="text-zinc-400">Action</TableHead>
                        </TableRow>
                    </TableHeader>

                    <TableBody>
                        <TableRow v-if="users.length === 0" class="border-zinc-800">
                            <TableCell colspan="5" class="text-center py-10 text-zinc-500">
                                No users found.
                            </TableCell>
                        </TableRow>

                        <TableRow v-for="user in users" :key="user.id"
                            class="border-zinc-800 hover:bg-zinc-900/50 transition-colors">
                            <TableCell class="font-medium">{{ user?.name }}</TableCell>
                            <TableCell class="text-xs text-zinc-400">{{ user?.email }}</TableCell>
                            <TableCell>{{ user?.phone_number || '—' }}</TableCell>
                            <TableCell>{{ (user?.role_names || []).join(', ') || '—' }}</TableCell>

                            <TableCell>
                                <DropdownMenu>
                                    <DropdownMenuTrigger as-child>
                                        <Button variant="outline" class="bg-zinc-900 border-zinc-800">
                                            <Ellipsis />
                                        </Button>
                                    </DropdownMenuTrigger>

                                    <DropdownMenuContent class="w-56" align="start">
                                        <DropdownMenuLabel>Actions</DropdownMenuLabel>
                                        <DropdownMenuGroup>
                                            <DropdownMenuItem @click="router.push(`/admin/user/${user.id}`)">
                                                Show
                                            </DropdownMenuItem>

                                            <DropdownMenuItem :disabled="!canDelete(user) && !isSelf(user.id)"
                                                @click="router.push(`/admin/user/${user.id}/edit`)">
                                                Edit
                                            </DropdownMenuItem>

                                            <DropdownMenuItem class="text-red-500 hover:text-red-300"
                                                :disabled="!canDelete(user) || deletingId === user.id"
                                                @click="handleDeleteClick(user)">
                                                {{ deletingId === user.id ? 'Deleting...' : 'Delete' }}
                                            </DropdownMenuItem>
                                        </DropdownMenuGroup>
                                    </DropdownMenuContent>
                                </DropdownMenu>
                            </TableCell>
                        </TableRow>
                    </TableBody>
                </Table>

                <div class="flex items-center justify-between px-4 py-4 border-t border-zinc-800 bg-zinc-900/20">
                    <div class="text-sm text-zinc-500">Showing page {{ currentPage }} of {{ lastPage }}</div>

                    <div class="flex items-center space-x-2">
                        <Button variant="outline" size="sm" class="bg-zinc-900 border-zinc-800 hover:bg-zinc-800"
                            :disabled="currentPage === 1" @click="fetchUsers(currentPage - 1)">
                            <ChevronLeft class="h-4 w-4 mr-1" />
                            Previous
                        </Button>

                        <Button variant="outline" size="sm" class="bg-zinc-900 border-zinc-800 hover:bg-zinc-800"
                            :disabled="currentPage === lastPage" @click="fetchUsers(currentPage + 1)">
                            Next
                            <ChevronRight class="h-4 w-4 ml-1" />
                        </Button>
                    </div>
                </div>

                <div v-if="error" class="px-4 pb-4 text-sm text-red-400">
                    {{ error }}
                </div>
            </div>
        </div>
    </div>
</template>
