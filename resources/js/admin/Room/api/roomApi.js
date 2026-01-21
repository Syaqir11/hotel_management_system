const BASE_URL = '/admin/room_management'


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

    if (body instanceof FormData) {
        config.body = body
    } else if (body !== undefined) {
        config.headers['Content-Type'] = 'application/json'
        config.body = JSON.stringify(body)
    }

    if (method !== 'GET') {
        config.headers['X-CSRF-TOKEN'] = getCsrfToken()
    }

    const response = await fetch(path, config)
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
            (response.status === 419
                ? 'CSRF token mismatch(419). Refresh the page.'
                : null) ||
            `Request failed (${response.status})`

        const err = new Error(message)
        err.status = response.status
        err.errors = data?.errors || null
        throw err
    }

    return data
}

function unwrapData(res) {
    if (!res)
        return null

    return res.data ?? res
}


export const roomApi = {
    async fetchRoomList({
        page = 1,
        query = '',
    }) {
        const url = new URL(`${BASE_URL}/room_list`, window.location.origin)
        url.searchParams.append('query', query)
        url.searchParams.append('page', page)

        const res = await requestJson(url.toString())
        return unwrapData(res)
    },

    async createRoom(payload) {
        return await requestJson(`${BASE_URL}/add_room`, {
            method: 'POST',
            body: payload
        })
    },

    async fetchRoomDetail(id) {
        return await requestJson(`${BASE_URL}/show_room/${id}`)
    },
    async updateRoom(id, payload) {
        return await requestJson(`${BASE_URL}/edit_room/${id}`, {
            method: 'PUT',
            body: payload,
        })
    },
    async deleteRoom(id) {
        return await requestJson(`${BASE_URL}/delete_room/${id}`, { method: 'DELETE' })
    },
}

