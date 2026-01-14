import { createRouter, createWebHistory } from "vue-router";

import Dashboard from '@/admin/Dashboard/Dashbord.vue'
import User from '@/admin/User/App.vue'
import Bookings from '@/admin/Bookings/Booking.vue'

const routes = [
    {
        path: '/admin/dashboard',
        component: Dashboard,
    },
    {
        path: '/admin/user',
        component: User,
    },
    {
        path: '/admin/bookings',
        component: Bookings,
    }
]

export default createRouter({ history: createWebHistory(), routes })

