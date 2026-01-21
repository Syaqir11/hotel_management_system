import { createRouter, createWebHistory } from 'vue-router'

import Dashboard from '@/admin/Dashboard/Dashbord.vue'
import User from '@/admin/User/User.vue'
import ShowUser from '@/admin/User/ShowUser.vue'
import EditUser from '@/admin/User/EditUser.vue'
import Staff from '@/admin/Staff/Staff.vue'
import ShowStaff from '@/admin/Staff/ShowStaff.vue'
import EditStaff from '@/admin/Staff/EditStaff.vue'
import Bookings from '@/admin/Bookings/Booking.vue'
import ShowBooking from '@/admin/Bookings/ShowBooking.vue'
import EditBooking from '@/admin/Bookings/EditBooking.vue'
import Room from '@/admin/Room/Room.vue'
import ShowRoom from '@/admin/Room/ShowRoom.vue'
import EditRoom from '@/admin/Room/EditRoom.vue'

const routes = [
    {
        path: '/admin/dashboard',
        component: Dashboard,
        meta: {
            breadcrumbs: () => [
                { label: 'Home', to: '/admin/dashboard' },
                { label: 'Dashboard' },
            ],
        },
    },
    {
        path: '/admin/user',
        component: User,
        meta: {
            breadcrumbs: () => [
                { label: 'Home', to: '/admin/dashboard' },
                { label: 'User' },
            ],
        },
    },
    {
        path: '/admin/user/:id',
        component: ShowUser,
        props: true,
        meta: {
            breadcrumbs: (to) => [
                { label: 'Home', to: '/admin/dashboard' },
                { label: 'User', to: '/admin/user' },
                { label: `USER #${to.params.id}` },
            ],
        },
    },
    {
        path: '/admin/user/:id/edit',
        component: EditUser,
        props: true,
        meta: {
            breadcrumbs: (to) => [
                { label: 'Home', to: '/admin/dashboard' },
                { label: 'User', to: '/admin/user' },
                { label: `USER #${to.params.id}`, to: `/admin/user/${to.params.id}` },
                { label: 'Edit' },
            ],
        },
    },
    {
        path: '/admin/staff',
        component: Staff,
        meta: {
            breadcrumbs: () => [
                { label: 'Home', to: '/admin/dashboard' },
                { label: 'Staff' },
            ],
        },
    },
    {
        path: '/admin/staff/:id',
        component: ShowStaff,
        props: true,
        meta: {
            breadcrumbs: (to) => [
                { label: 'Home', to: '/admin/dashboard' },
                { label: 'Staff', to: '/admin/staff' },
                { label: `STAFF #${to.params.id}` },
            ],
        },
    },
    {
        path: '/admin/staff/:id/edit',
        component: EditStaff,
        props: true,
        meta: {
            breadcrumbs: (to) => [
                { label: 'Home', to: '/admin/dashboard' },
                { label: 'Staff', to: '/admin/staff' },
                { label: `STAFF #${to.params.id}`, to: `/admin/staff/${to.params.id}` },
                { label: 'Edit' },
            ],
        },
    },

    {
        path: '/admin/bookings',
        component: Bookings,
        meta: {
            breadcrumbs: () => [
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
            breadcrumbs: (to) => [
                { label: 'Home', to: '/admin/dashboard' },
                { label: 'Booking Management', to: '/admin/bookings' },
                { label: `BOOKING #${to.params.id}` },
            ],
        },
    },
    {
        path: '/admin/bookings/edit_booking/:id',
        component: EditBooking,
        props: true,
        meta: {
            breadcrumbs: (to) => [
                { label: 'Home', to: '/admin/dashboard' },
                { label: 'Booking Management', to: '/admin/bookings' },
                { label: `BOOKING #${to.params.id}`, to: `/admin/bookings/show_booking/${to.params.id}` },
                { label: 'Edit' },
            ],
        },
    },
    {
        path: '/admin/room',
        component: Room,
        meta: {
            breadcrumbs: () => [
                { label: 'Home', to: '/admin/dashboard' },
                { label: 'Room' },
            ],
        },
    },
    {
        path: '/admin/room/:id',
        component: ShowRoom,
        props: true,
        meta: {
            breadcrumbs: (to) => [
                { label: 'Home', to: '/admin/dashboard' },
                { label: 'Room', to: '/admin/room' },
                { label: `ROOM #${to.params.id}` },
            ],
        },
    },
    {
        path: '/admin/room/:id/edit',
        component: EditRoom,
        props: true,
        meta: {
            breadcrumbs: (to) => [
                { label: 'Home', to: '/admin/dashboard' },
                { label: 'Room', to: '/admin/room' },
                { label: `ROOM #${to.params.id}`, to: `/admin/room/${to.params.id}` },
                { label: 'Edit' },
            ],
        },
    },
]

export default createRouter({ history: createWebHistory(), routes })
