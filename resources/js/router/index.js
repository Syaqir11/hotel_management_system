import { createRouter, createWebHistory } from 'vue-router'

import Dashboard from '@/admin/Dashboard/Dashbord.vue'
import User from '@/admin/User/App.vue'
import Bookings from '@/admin/Bookings/Booking.vue'
import ShowBooking from '@/admin/Bookings/ShowBooking.vue'
import EditBooking from '@/admin/Bookings/EditBooking.vue'

const routes = [
    {
        path: '/admin/dashboard',
        component: Dashboard,
        meta: {
            breadcrumbs: [
                { label: 'Home', to: '/admin/dashboard' },
                { label: 'Dashboard' },
            ],
        },
    },
    {
        path: '/admin/user',
        component: User,
        meta: {
            breadcrumbs: [
                { label: 'Home', to: '/admin/dashboard' },
                { label: 'User' },
            ],
        },
    },
    {
        path: '/admin/bookings',
        component: Bookings,
        meta: {
            breadcrumbs: [
                { label: 'Home', to: '/admin/dashboard' },
                { label: 'Booking Management' },
            ],
        },
    },
    {
        path: '/admin/bookings/show_booking/:id',
        component: ShowBooking,
        props: true,
        meta: {
            breadcrumbs: [
                { label: 'Home', to: '/admin/dashboard' },
                { label: 'Booking Management', to: '/admin/bookings' },
                { label: 'Booking Details' }, // (we can make this dynamic later)
            ],
        },
    },
    {
        path: '/admin/bookings/edit_booking/:id',
        component: EditBooking,
        props: true,
        meta: {
            breadcrumbs: [
                { label: 'Home', to: '/admin/dashboard' },
                { label: 'Booking Management', to: '/admin/bookings' },
                { label: 'Edit Booking' }, // (can also be dynamic later)
            ],
        },
    },
]

export default createRouter({ history: createWebHistory(), routes })
