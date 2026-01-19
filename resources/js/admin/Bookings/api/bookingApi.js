/**
 * Booking API Service
 * Handles all booking-related API calls
 */
const BASE_URL = '/admin/booking_management'

const getCsrfToken = () =>
    document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''

async function requestJson(path, { method = 'GET', body, headers = {} } = {}) {
    const config = {
        method,
        headers: {
            Accept: 'application/json',
            ...headers,
        },
    }

    // JSON body
    if (body !== undefined) {
        config.headers['Content-Type'] = 'application/json'
        config.body = JSON.stringify(body)
    }

    // CSRF only for non-GET
    if (method !== 'GET') {
        config.headers['X-CSRF-TOKEN'] = getCsrfToken()
    }

    const response = await fetch(path, config)

    // Laravel sometimes returns HTML (419/500) -> guard
    const text = await response.text()
    let data = null
    try {
        data = text ? JSON.parse(text) : null
    } catch {
        data = null
    }

    if (!response.ok) {
        const message =
            data?.message ||
            (response.status === 419 ? 'CSRF token mismatch (419). Refresh the page.' : null) ||
            `Request failed (${response.status})`

        const err = new Error(message)
        err.status = response.status
        err.errors = data?.errors || null
        throw err
    }

    return data
}

// Normalize ApiResponse::success wrappers
function unwrapData(res) {
    // common patterns:
    // { success: true, data: ... }
    // { status: 'success', data: ... }
    // { data: { data: [...] } } (paginate)
    if (!res) return null
    return res.data ?? res
}

export const bookingApi = {
    async fetchBookingDetails(id) {
        const url = new URL(`${BASE_URL}/show_booking/${id}`, window.location.origin)
        const res = await requestJson(url.toString())
        return res // keep original, composable expects res.data
    },

    async fetchBookingList({ page = 1, query = '', from = 'booking_management' }) {
        const url = new URL(`${BASE_URL}/booking_list`, window.location.origin)
        url.searchParams.append('from', from)
        url.searchParams.append('query', query)
        url.searchParams.append('page', page)

        const res = await requestJson(url.toString())
        return unwrapData(res)
    },

    async checkEmail(email) {
        const url = new URL(`${BASE_URL}/add_booking/check_email`, window.location.origin)
        url.searchParams.append('query', email)
        return await requestJson(url.toString())
    },

    async getAvailableRooms({ checkInDate, checkOutDate, occupancy = 1, excludeBookingId = null }) {
        const url = new URL(`${BASE_URL}/add_booking/check_room`, window.location.origin)
        url.searchParams.append('check_in_date', checkInDate)
        url.searchParams.append('check_out_date', checkOutDate)
        url.searchParams.append('occupancy', occupancy)

        if (excludeBookingId) {
            url.searchParams.append('exclude_booking_id', excludeBookingId)
        }

        const res = await requestJson(url.toString())
        const data = unwrapData(res)

        // handle both:
        // data = [...]
        // data = { data: [...] }
        const rooms = Array.isArray(data) ? data : data?.data || data?.rooms || []

        return Array.isArray(rooms) ? rooms : []
    },

    async createBooking(payload) {
        return await requestJson(`${BASE_URL}/add_booking`, {
            method: 'POST',
            body: payload,
        })
    },

    // IMPORTANT: matches your route -> Route::put('edit_bookings/{id}', ...)
    async updateBooking(id, payload) {
        return await requestJson(`${BASE_URL}/edit_booking/${id}`, {
            method: 'PUT',
            body: payload,
        })
    },

    // You need a backend route for this (example):
    // Route::delete('delete_bookings/{id}', [BookingController::class, 'destroy']);
    async deleteBooking(id) {
        return await requestJson(`${BASE_URL}/delete_booking/${id}`, {
            method: 'DELETE',
        })
    },
}
