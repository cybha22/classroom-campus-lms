<template>
  <div class="admin-shell">
    <aside :class="['sidebar', { open: sidebarOpen }]">
      <div class="sidebar-brand">
        <h2>Classroom</h2>
        <small>{{ auth.user?.gelar ? auth.user.nama + ', ' + auth.user.gelar : auth.user?.nama }}</small>
      </div>
      <nav class="sidebar-menu">
        <router-link to="/dosen" @click="sidebarOpen=false"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg> Dashboard</router-link>
        <router-link to="/dosen/profil" @click="sidebarOpen=false">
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
        <span class="topbar-title">Panel Dosen</span>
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
.sidebar-brand small { font-size: 11px; color: #94a3b8; display: block; margin-top: 4px; }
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
