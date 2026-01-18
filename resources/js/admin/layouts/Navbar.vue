<script setup>
import { ref, onMounted } from 'vue'
import { Search } from 'lucide-vue-next'
import { Input } from '@/components/ui/input'
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar'
import {
    NavigationMenu,
    NavigationMenuItem,
    NavigationMenuList,
} from '@/components/ui/navigation-menu'
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuGroup,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu'

const authUser = ref([])
const error = ref(null)

const fetchAuthUser = async () => {
    try {
        const response = await fetch('/admin/get_auth_user', {
            header: {
                'Accept': 'application/json'
            }
        })

        if (!response.ok) {
            throw new Error('Failed to fetch auth user')
        }

        const data = await response.json()

        if (data.success) {
            authUser.value = data.data.data || data.data
        } else {
            throw new Error(data.message)
        }
    } catch (err) {
        console.error('Error fetch booking:', err)
        error.value = err.message
    }
}

onMounted(() => {
    fetchAuthUser()
})
</script>

<template>
    <header class="flex h-16 w-full items-center justify-between border-b border-zinc-800 bg-[#0a0a0a] px-6">

        <div class="flex items-center gap-6 flex-1">
            <div class="relative w-full max-w-sm k">
                <Search class="absolute left-2.5 top-2.5 h-4 w-4 text-zinc-500" />
                <Input type="search" placeholder="Search bookings..."
                    class="pl-9 bg-zinc-900 border-zinc-800 text-zinc-200 focus-visible:ring-zinc-700" />
            </div>
        </div>

        <div class="flex items-center gap-4">
            <div class="flex flex-col items-end ">
                <span class="text-sm font-medium text-zinc-100">{{ authUser.name }}</span>
                <span class="text-xs text-zinc-500">Administrator</span>
            </div>

            <NavigationMenu>
                <NavigationMenuList>
                    <NavigationMenuItem>
                        <DropdownMenu class="bg-zinc-900">
                            <DropdownMenuTrigger as-child>
                                <Avatar
                                    class="h-9 w-9 border border-zinc-800 hover:opacity-80 transition-opacity cursor-pointer">
                                    <AvatarImage src="https://github.com/shadcn.png" alt="@user" />
                                    <AvatarFallback>AR</AvatarFallback>
                                </Avatar>
                            </DropdownMenuTrigger>
                            <DropdownMenuContent class="w-56 relative" align="start">
                                <DropdownMenuGroup>
                                    <DropdownMenuItem>
                                        Profile
                                    </DropdownMenuItem>
                                    <DropdownMenuItem class="text-red-500 hover:text-red-300">
                                        Logout
                                    </DropdownMenuItem>
                                </DropdownMenuGroup>
                            </DropdownMenuContent>
                        </DropdownMenu>
                    </NavigationMenuItem>
                </NavigationMenuList>
            </NavigationMenu>
        </div>
    </header>
</template>
