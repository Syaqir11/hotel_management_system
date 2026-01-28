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
            requiresAuth: true,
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
            requiresAuth: true,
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
            requiresAuth: true,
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
            requiresAuth: true,
            canEditUser: true,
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
            requiresAuth: true,
            requiresAdmin: true,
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
            requiresAuth: true,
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
            requiresAuth: true,
            canEditStaff: true,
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
            requiresAuth: true,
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
            requiresAuth: true,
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
            requiresAuth: true,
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
            requiresAuth: true,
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
            requiresAuth: true,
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
            requiresAuth: true,
            breadcrumbs: (to) => [
                { label: 'Home', to: '/admin/dashboard' },
                { label: 'Room', to: '/admin/room' },
                { label: `ROOM #${to.params.id}`, to: `/admin/room/${to.params.id}` },
                { label: 'Edit' },
            ],
        },
    },
]

const router = createRouter({
    history: createWebHistory(),
    routes,
})

const hasRole = (u, role) => u?.roles?.some((r) => r.name === role) ?? false

router.beforeEach((to) => {
    const auth = window.__USER__ ?? null

    if ((to.meta.requiresAuth || to.path.startsWith('/admin')) && !auth) {
        return '/login'
    }

    const isAdmin = hasRole(auth, 'admin')
    const isStaff = hasRole(auth, 'staff')

    if (to.meta.requiresAdmin && !isAdmin) {
        return '/admin/dashboard'
    }

    if (to.meta.canEditUser) {
        if (isAdmin) return true
        if (isStaff) return true
        return '/admin/dashboard'
    }

    if (to.meta.canEditStaff) {
        if (isAdmin) return true

        const targetId = String(to.params.id)
        const selfId = String(auth?.id)

        if (isStaff && targetId === selfId) return true
        return '/admin/dashboard'
    }

    return true
})

export default router
