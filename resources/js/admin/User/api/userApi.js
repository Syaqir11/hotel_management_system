const BASE_URL = '/admin/user_management'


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

    if (body !== undefined) {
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
            (response.status === 419 ? 'CSRF token mismatch(419). Refresh the page.' : null) ||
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


export const userApi = {
    async fetchUserList({
        page = 1,
        query = '',
    }) {
        const url = new URL(`${BASE_URL}/user_list`, window.location.origin)
        url.searchParams.append('query', query)
        url.searchParams.append('page', page)

        const res = await requestJson(url.toString())
        return unwrapData(res)
    },

    async createUser(payload) {
        return await requestJson(`${BASE_URL}/add_user`, {
            method: 'POST',
            body: payload
        })
    },

    async fetchUserDetail(id) {
        return await requestJson(`${BASE_URL}/show_user/${id}`)
    },
    async updateUser(id, payload) {
        return await requestJson(`${BASE_URL}/edit_user/${id}`, {
            method: 'PUT',
            body: payload,
        })
    },
    async deleteUser(id) {
        return await requestJson(`${BASE_URL}/delete_user/${id}`, { method: 'DELETE' })
    },
}

