<template>
  <div class="admin-shell">
    <aside :class="['sidebar', { open: sidebarOpen }]">
      <div class="sidebar-brand">
        <h2>Classroom</h2>
        <small>Admin Panel</small>
      </div>
      <nav class="sidebar-menu">
        <router-link to="/admin" @click="sidebarOpen=false"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg> Dashboard</router-link>
        <router-link to="/admin/mahasiswa" @click="sidebarOpen=false"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg> Mahasiswa</router-link>
        <router-link to="/admin/dosen" @click="sidebarOpen=false"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg> Dosen</router-link>
        <router-link to="/admin/mata-kuliah" @click="sidebarOpen=false"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg> Mata Kuliah</router-link>
        <router-link to="/admin/tahun-ajaran" @click="sidebarOpen=false"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg> Tahun Ajaran</router-link>
        <router-link to="/admin/kelas" @click="sidebarOpen=false">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="3 10 12 3 21 10"></polyline>
            <path d="M6 10v9"></path>
            <path d="M18 10v9"></path>
            <circle cx="6" cy="20" r="2"></circle>
            <circle cx="18" cy="20" r="2"></circle>
            <line x1="8" y1="20" x2="16" y2="20"></line>
            <path d="M10 20v-4a2 2 0 0 1 4 0v4"></path>
          </svg> Kelas & Plotting
        </router-link>
        <router-link to="/admin/ruangan" @click="sidebarOpen=false">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M13 4h3a2 2 0 0 1 2 2v14"></path>
            <path d="M2 20h3"></path>
            <path d="M13 20v-14l-8 2v12l8 2z"></path>
            <path d="M9 12h.01"></path>
          </svg> Ruangan
        </router-link>
        <router-link to="/admin/program-studi" @click="sidebarOpen=false">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10"></circle>
            <polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"></polygon>
          </svg> Program Studi
        </router-link>
        <router-link to="/admin/profil" @click="sidebarOpen=false">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10"></circle>
            <circle cx="12" cy="10" r="3"></circle>
            <path d="M7 20.662V19a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v1.662"></path>
          </svg> Profil
        </router-link>
      </nav>
      <div class="sidebar-bottom">
        <button @click="handleLogout">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M13 4h3a2 2 0 0 1 2 2v14"></path>
            <path d="M13 20v-14l-8 2v12l8 2z"></path>
            <polyline points="18 9 21 12 18 15"></polyline>
            <line x1="9" y1="12" x2="21" y2="12"></line>
          </svg> Logout
        </button>
      </div>
    </aside>
    <div v-if="sidebarOpen" class="sidebar-backdrop" @click="sidebarOpen=false"></div>
    <div class="admin-body">
      <header class="topbar">
        <button class="menu-toggle" @click="sidebarOpen=!sidebarOpen"><span></span><span></span><span></span></button>
        <span class="topbar-title">Admin Panel</span>
      </header>
      <main class="admin-main"><router-view /></main>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth.js'
const router = useRouter()
const auth = useAuthStore()
const sidebarOpen = ref(false)
async function handleLogout() { await auth.logout(); router.push('/login') }
</script>

<style scoped>
.admin-shell { display: flex; min-height: 100vh; }

.sidebar {
  width: 260px; background: linear-gradient(180deg, #1e293b, #0f172a); color: #fff;
  display: flex; flex-direction: column; position: fixed; top: 0; left: 0; bottom: 0; z-index: 200; overflow-y: auto;
}
.sidebar-brand { padding: 24px 20px; border-bottom: 1px solid rgba(255,255,255,0.08); }
.sidebar-brand h2 { font-size: 18px; font-weight: 800; }
.sidebar-brand small { font-size: 11px; color: #94a3b8; }
.sidebar-menu { flex: 1; padding: 12px 10px; display: flex; flex-direction: column; gap: 2px; }
.sidebar-menu a {
  display: flex; align-items: center; gap: 12px; padding: 11px 16px; border-radius: 8px;
  font-size: 14px; font-weight: 600; color: #cbd5e1; text-decoration: none; transition: all 0.2s;
}
.sidebar-menu a svg { flex-shrink: 0; }
.sidebar-menu a:hover { background: rgba(255,255,255,0.08); color: #fff; }
.sidebar-menu a.router-link-exact-active, .sidebar-menu a.router-link-active { background: rgba(99,102,241,0.2); color: #a5b4fc; }
.sidebar-bottom { padding: 16px; border-top: 1px solid rgba(255,255,255,0.08); }
.sidebar-bottom button {
  width: 100%; display: flex; align-items: center; gap: 12px; padding: 11px 16px; border-radius: 8px;
  font-size: 14px; font-weight: 700; color: #fca5a5; background: rgba(239,68,68,0.1);
  border: none; cursor: pointer; font-family: inherit; transition: all 0.2s;
}
.sidebar-bottom button:hover { background: rgba(239,68,68,0.2); }
.sidebar-backdrop { display: none; }
.admin-body { flex: 1; margin-left: 260px; }
.topbar { display: none; }
.admin-main { padding: 30px; }

@media (max-width: 992px) {
  .sidebar { transform: translateX(-100%); transition: transform 0.3s ease; }
  .sidebar.open { transform: translateX(0); }
  .sidebar-backdrop { display: block; position: fixed; inset: 0; background: rgba(0,0,0,0.4); z-index: 199; }
  .admin-body { margin-left: 0; }
  .topbar {
    display: flex; align-items: center; gap: 14px; padding: 14px 20px;
    background: #fff; border-bottom: 1px solid #e5e7eb; position: sticky; top: 0; z-index: 50;
  }
  .topbar-title { font-size: 15px; font-weight: 700; color: #1e293b; }
  .menu-toggle { background: none; border: none; cursor: pointer; padding: 4px; display: flex; flex-direction: column; gap: 4px; }
  .menu-toggle span { display: block; width: 20px; height: 2px; background: #1e293b; border-radius: 2px; }
  .admin-main { padding: 20px 16px; }
}
</style>
