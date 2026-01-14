<script setup>
import {
    Home,
    Inbox,
    Settings,
    Users,
    KeySquare,
    UsersRound,
    Thermometer,
    Building2,
    ChevronDown,
    Form,
} from 'lucide-vue-next'

import {
    Sidebar,
    SidebarContent,
    SidebarGroup,
    SidebarGroupContent,
    SidebarGroupLabel,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar'

import {
    Collapsible,
    CollapsibleContent,
    CollapsibleTrigger,
} from '@/components/ui/collapsible'

import { useRouter } from 'vue-router'
const router = useRouter()

const items = [
    {
        title: 'Dashboard',
        url: 'dashboard',
        icon: Home,
    },
    {
        title: 'User',
        url: 'user',
        icon: Users,
    },
    {
        title: 'Roles',
        url: '#',
        icon: KeySquare,
    },
    {
        title: 'Staff',
        url: '#',
        icon: UsersRound,
        children: [
            {
                title: 'All Staff',
                url: '#',
                icon: null,
            },
            {
                title: 'Add Staff',
                url: '#',
                icon: null,
            },
        ]
    },
    {
        title: 'Bookings Management',
        url: 'bookings',
        icon: Form,
    },
    {
        title: 'Company',
        url: '#',
        icon: Building2,
    },
    {
        title: 'Inbox',
        url: '#',
        icon: Inbox,
    },
    {
        title: 'Settings',
        url: '#', icon: Settings,
    },
]
</script>

<template>
    <Sidebar collapsible="icon" class="text-white border-r-zinc-800">
        <SidebarContent>
            <SidebarGroup>
                <SidebarGroupLabel>KOYO Management</SidebarGroupLabel>
                <SidebarGroupContent>
                    <SidebarMenu>
                        <SidebarMenuItem v-for="item in items" :key="item.title">
                            <Collapsible v-if="item.children" as-child class="group/collapsible">
                                <div>
                                    <CollapsibleTrigger as-child>
                                        <SidebarMenuButton class="flex gap-2">
                                            <component :is="item.icon" class="w-4 h-4" />
                                            <span>{{ item.title }}</span>
                                            <ChevronDown
                                                class="ml-auto h-4 w-4 transition-transform duration-200 group-data-[state=open]/collapsible:rotate-180" />
                                        </SidebarMenuButton>
                                    </CollapsibleTrigger>

                                    <CollapsibleContent>
                                        <div class="ml-4 mt-1 border-l pl-2 flex flex-col gap-1">
                                            <SidebarMenuButton v-for="child in item.children" :key="child.title"
                                                as-child size=" sm">
                                                <span @click="router.push(child.url)">{{ child.title }}</span>
                                            </SidebarMenuButton>
                                        </div>
                                    </CollapsibleContent>
                                </div>
                            </Collapsible>

                            <SidebarMenuButton v-else as-child @click="router.push(item.url)">
                                <span class="flex gap-1">
                                    <component :is="item.icon" class="w-4 h-4" />
                                    <span>{{ item.title }}</span>
                                </span>
                            </SidebarMenuButton>
                        </SidebarMenuItem>
                    </SidebarMenu>
                </SidebarGroupContent>
            </SidebarGroup>
        </SidebarContent>
    </Sidebar>
</template>
