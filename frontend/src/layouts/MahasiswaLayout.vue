<template>
  <div class="mhs-app">
    <header class="mhs-header">
      <div class="header-inner">
        <div class="header-left" @click="$router.push('/mahasiswa')">
          <span class="logo-text">Classroom <strong>Campus</strong></span>
        </div>

        <nav class="header-nav">
          <router-link to="/mahasiswa" class="nav-item" exact-active-class="active">Home</router-link>
          <router-link to="/mahasiswa/tugas" class="nav-item" active-class="active">List Tugas</router-link>
          <div class="nav-item-dropdown">
            <button class="nav-item dropdown-trigger" @click="showProfileDropdown = !showProfileDropdown">
              Profile
              <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m6 9 6 6 6-6"/></svg>
            </button>
            <transition name="dd">
              <div v-if="showProfileDropdown" class="dd-menu">
                <router-link to="/mahasiswa/profil" @click="showProfileDropdown = false">Lihat Profil</router-link>
                <router-link to="/mahasiswa/profil/edit" @click="showProfileDropdown = false">Edit Profil</router-link>
              </div>
            </transition>
          </div>
        </nav>

        <button class="header-logout" @click="doLogout">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
          LOGOUT
        </button>

        <button class="mobile-menu-btn" @click="mobileOpen = !mobileOpen">
          <div :class="['hb', { open: mobileOpen }]"><span></span><span></span><span></span></div>
        </button>
      </div>
    </header>

    <transition name="slide-down">
      <div v-if="mobileOpen" class="mobile-nav">
        <router-link to="/mahasiswa" @click="mobileOpen = false">Home</router-link>
        <router-link to="/mahasiswa/tugas" @click="mobileOpen = false">List Tugas</router-link>
        <router-link to="/mahasiswa/profil" @click="mobileOpen = false">Profil Saya</router-link>
        <router-link to="/mahasiswa/profil/edit" @click="mobileOpen = false">Edit Profil</router-link>
        <button @click="doLogout" class="mobile-logout">LOGOUT</button>
      </div>
    </transition>

    <main class="mhs-main">
      <div class="mhs-container">
        <router-view />
      </div>
    </main>

    <footer class="mhs-footer">
      <p>Copyright &copy; 2026 | Developed by Cybha.</p>
    </footer>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useAuthStore } from '../stores/auth.js'
import { useRouter } from 'vue-router'

const auth = useAuthStore()
const router = useRouter()
const showProfileDropdown = ref(false)
const mobileOpen = ref(false)

const doLogout = async () => {
  await auth.logout()
  router.push('/login')
}
</script>

<style scoped>
.mhs-app {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
  background: #f8fafc;
}

.mhs-header {
  position: sticky;
  top: 0;
  z-index: 100;
  background: #fff;
  border-bottom: 1px solid #e5e7eb;
  height: 60px;
}

.header-inner {
  max-width: 1360px;
  margin: 0 auto;
  padding: 0 24px;
  height: 100%;
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.header-left {
  cursor: pointer;
  user-select: none;
}

.logo-text {
  font-size: 18px;
  color: #1e293b;
  letter-spacing: -0.3px;
}

.logo-text strong {
  color: var(--p-600);
  font-weight: 800;
}

.header-nav {
  display: flex;
  align-items: center;
  gap: 4px;
}

.nav-item {
  padding: 8px 16px;
  font-size: 14px;
  font-weight: 600;
  color: #64748b;
  border-radius: 8px;
  transition: all 0.2s;
  text-decoration: none;
  background: none;
  border: none;
  cursor: pointer;
  font-family: inherit;
}

.nav-item:hover { color: #1e293b; background: #f1f5f9; }
.nav-item.active { color: var(--p-600); background: var(--p-50); }

.nav-item-dropdown { position: relative; }

.dropdown-trigger {
  display: inline-flex;
  align-items: center;
  gap: 4px;
}

.dd-menu {
  position: absolute;
  top: calc(100% + 8px);
  right: 0;
  min-width: 180px;
  background: #fff;
  border: 1px solid #e5e7eb;
  border-radius: 10px;
  padding: 6px;
  box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1);
  z-index: 200;
}

.dd-menu a {
  display: block;
  padding: 10px 14px;
  font-size: 14px;
  font-weight: 600;
  color: #374151;
  border-radius: 6px;
  text-decoration: none;
}

.dd-menu a:hover { background: #f9fafb; color: var(--p-600); }

.header-logout {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 7px 14px;
  background: #1e293b;
  color: #fff;
  border: none;
  border-radius: 8px;
  font-size: 12px;
  font-weight: 700;
  cursor: pointer;
  transition: all 0.2s;
  font-family: inherit;
  letter-spacing: 0.5px;
}

.header-logout:hover { background: #334155; }

.mobile-menu-btn {
  display: none;
  background: none;
  border: none;
  cursor: pointer;
  padding: 6px;
}

.hb { width: 22px; display: flex; flex-direction: column; gap: 5px; }
.hb span { width: 100%; height: 2px; background: #1e293b; border-radius: 2px; transition: all 0.25s; }
.hb.open span:nth-child(1) { transform: translateY(7px) rotate(45deg); }
.hb.open span:nth-child(2) { opacity: 0; }
.hb.open span:nth-child(3) { transform: translateY(-7px) rotate(-45deg); }

.mobile-nav {
  position: sticky;
  top: 60px;
  z-index: 99;
  background: #fff;
  border-bottom: 1px solid #e5e7eb;
  display: flex;
  flex-direction: column;
  padding: 8px 16px;
}

.mobile-nav a {
  padding: 14px 16px;
  font-size: 15px;
  font-weight: 600;
  color: #374151;
  text-decoration: none;
  border-radius: 8px;
}

.mobile-nav a:active { background: #f1f5f9; }

.mobile-logout {
  margin-top: 8px;
  padding: 12px;
  background: #1e293b;
  color: #fff;
  border: none;
  border-radius: 8px;
  font-weight: 700;
  font-size: 13px;
  cursor: pointer;
  font-family: inherit;
}

.mhs-main {
  flex: 1;
  padding: 28px 0 40px;
}

.mhs-container {
  max-width: 1360px;
  margin: 0 auto;
  padding: 0 24px;
}

.mhs-footer {
  padding: 30px 0;
  text-align: center;
  border-top: 1px solid #f1f5f9;
}

.mhs-footer p { font-size: 13px; color: #94a3b8; }

.dd-enter-active, .dd-leave-active { transition: all 0.15s ease; }
.dd-enter-from, .dd-leave-to { opacity: 0; transform: translateY(-6px); }

.slide-down-enter-active, .slide-down-leave-active { transition: all 0.2s ease; }
.slide-down-enter-from, .slide-down-leave-to { opacity: 0; transform: translateY(-10px); }

@media (max-width: 768px) {
  .header-nav, .header-logout { display: none; }
  .mobile-menu-btn { display: block; }
}
</style>
