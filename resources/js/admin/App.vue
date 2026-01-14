<script setup>
import Navbar from './layouts/Navbar.vue';
import Sidebar from './layouts/Sidebar.vue'
import { RouterView } from 'vue-router'
</script>

<template>
    <div class="flex h-full overflow-hidden">
        <Sidebar class="flex-none bg-neutral-900" />
        <div class="flex flex-col flex-1 min-w-0 ">
            <Navbar />
            <main class="flex-1 overflow-y-auto bg-[#0a0a0a]">
                <div class="mx-12 py-6">
                    <RouterView />
                </div>
            </main>
        </div>
    </div>
</template>
