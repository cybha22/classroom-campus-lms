import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '../stores/auth.js'

const routes = [
    {
        path: '/login',
        name: 'Login',
        component: () => import('../views/Login.vue'),
        meta: { guest: true },
    },
    {
        path: '/mahasiswa',
        component: () => import('../layouts/MahasiswaLayout.vue'),
        meta: { requiresAuth: true, role: 'mahasiswa' },
        children: [
            { path: '', name: 'MhsDashboard', component: () => import('../views/mahasiswa/Dashboard.vue') },
            { path: 'tugas', name: 'MhsTugas', component: () => import('../views/mahasiswa/Tugas.vue') },
            { path: 'profil', name: 'MhsProfil', component: () => import('../views/mahasiswa/Profil.vue') },
            { path: 'profil/edit', name: 'MhsProfilEdit', component: () => import('../views/mahasiswa/ProfilEdit.vue') },
            { path: 'kelas/:id', name: 'MhsKelas', component: () => import('../views/mahasiswa/Kelas.vue'), props: true },
        ],
    },
    {
        path: '/dosen',
        component: () => import('../layouts/DosenLayout.vue'),
        meta: { requiresAuth: true, role: 'dosen' },
        children: [
            { path: '', name: 'DosenDashboard', component: () => import('../views/dosen/Dashboard.vue') },
            { path: 'kelas/:id', name: 'DosenKelas', component: () => import('../views/dosen/Kelas.vue'), props: true },
            { path: 'profil', name: 'DosenProfil', component: () => import('../views/dosen/Profil.vue') },
        ],
    },
    {
        path: '/admin',
        component: () => import('../layouts/AdminLayout.vue'),
        meta: { requiresAuth: true, role: 'admin' },
        children: [
            { path: '', name: 'AdminDashboard', component: () => import('../views/admin/Dashboard.vue') },
            { path: 'mahasiswa', name: 'AdminMahasiswa', component: () => import('../views/admin/Mahasiswa.vue') },
            { path: 'dosen', name: 'AdminDosen', component: () => import('../views/admin/Dosen.vue') },
            { path: 'mata-kuliah', name: 'AdminMataKuliah', component: () => import('../views/admin/MataKuliah.vue') },
            { path: 'tahun-ajaran', name: 'AdminTahunAjaran', component: () => import('../views/admin/TahunAjaran.vue') },
            { path: 'kelas', name: 'AdminKelas', component: () => import('../views/admin/KelasAdmin.vue') },
            { path: 'ruangan', name: 'AdminRuangan', component: () => import('../views/admin/Ruangan.vue') },
            { path: 'program-studi', name: 'AdminProdi', component: () => import('../views/admin/ProgramStudi.vue') },
            { path: 'profil', name: 'AdminProfil', component: () => import('../views/admin/Profil.vue') },
        ],
    },
    {
        path: '/',
        redirect: '/login',
    },
    {
        path: '/:pathMatch(.*)*',
        redirect: '/login',
    },
]

const router = createRouter({
    history: createWebHistory(),
    routes,
})

router.beforeEach((to, from, next) => {
    const auth = useAuthStore()

    if (to.meta.requiresAuth && !auth.isAuthenticated) {
        return next('/login')
    }

    if (to.meta.guest && auth.isAuthenticated) {
        return next(`/${auth.role}`)
    }

    if (to.meta.role && auth.role !== to.meta.role) {
        return next(`/${auth.role}`)
    }

    next()
})

export default router
