import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import api from '../api/axios.js'

export const useAuthStore = defineStore('auth', () => {
    const user = ref(JSON.parse(localStorage.getItem('user') || 'null'))
    const role = ref(localStorage.getItem('role') || '')
    const token = ref(localStorage.getItem('token') || '')

    const isAuthenticated = computed(() => !!token.value)
    const isAdmin = computed(() => role.value === 'admin')
    const isDosen = computed(() => role.value === 'dosen')
    const isMahasiswa = computed(() => role.value === 'mahasiswa')

    async function login(identifier, password, selectedRole) {
        const res = await api.post('/auth/login', {
            identifier,
            password,
            role: selectedRole,
        })
        token.value = res.data.token
        user.value = res.data.user
        role.value = res.data.role
        localStorage.setItem('token', res.data.token)
        localStorage.setItem('user', JSON.stringify(res.data.user))
        localStorage.setItem('role', res.data.role)
        return res.data
    }

    async function logout() {
        token.value = ''
        user.value = null
        role.value = ''
        localStorage.removeItem('token')
        localStorage.removeItem('user')
        localStorage.removeItem('role')

        try {
            await api.post('/auth/logout')
        } catch (e) { }
    }

    async function fetchMe() {
        const res = await api.get('/auth/me')
        user.value = res.data.user
        role.value = res.data.role
        localStorage.setItem('user', JSON.stringify(res.data.user))
        localStorage.setItem('role', res.data.role)
    }

    return { user, role, token, isAuthenticated, isAdmin, isDosen, isMahasiswa, login, logout, fetchMe }
})
