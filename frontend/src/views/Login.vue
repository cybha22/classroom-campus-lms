<template>
  <div class="login-page-wrap">
    <header class="login-topbar">
      <div class="login-topbar-inner">
        <div class="login-logo">
          <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#6366f1" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
          <span>Classroom Campus</span>
        </div>
        <nav class="login-topbar-nav">
          <a href="#">Home</a>
          <a href="#" class="login-nav-btn">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
            LOGIN
          </a>
        </nav>
      </div>
    </header>

    <div class="login-bg">
      <div class="login-orb login-orb-1"></div>
      <div class="login-orb login-orb-2"></div>
      <div class="login-orb login-orb-3"></div>

      <div class="login-card-wrap">
        <div class="login-card-icon">
          <svg width="52" height="52" viewBox="0 0 24 24" fill="none" stroke="#6366f1" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/>
          </svg>
        </div>

        <h1>Classroom Campus</h1>
        <p class="login-subtitle">Selamat Datang! Silahkan masuk untuk melanjutkan.</p>

        <div v-if="error" class="login-error">{{ error }}</div>

        <div class="login-form-group">
          <label>NPM / NIP / Email</label>
          <div class="login-input-wrap">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            <input
              type="text"
              v-model="identifier"
              placeholder="NPM / NIP / Email"
              @keyup.enter="doLogin"
            />
          </div>
        </div>

        <div class="login-form-group">
          <label>Password</label>
          <div class="login-input-wrap">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            <input
              :type="showPw ? 'text' : 'password'"
              v-model="password"
              placeholder="Masukkan password"
              @keyup.enter="doLogin"
            />
            <button class="pw-toggle" @click="showPw = !showPw" type="button">
              <svg v-if="!showPw" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
              <svg v-else width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
            </button>
          </div>
        </div>

        <label class="remember-me">
          <input type="checkbox" v-model="rememberMe" />
          <span>Ingat Saya</span>
        </label>

        <button class="login-submit-btn" @click="doLogin" :disabled="submitting">
          <span v-if="!submitting">Masuk Sekarang →</span>
          <span v-else>Memproses...</span>
        </button>
      </div>
    </div>

    <footer class="login-footer">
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

const identifier = ref('')
const password = ref('')
const showPw = ref(false)
const rememberMe = ref(false)
const error = ref('')
const submitting = ref(false)

function detectRole(id) {
  if (id.includes('@')) return 'admin'
  if (id.length >= 18) return 'dosen'
  return 'mahasiswa'
}

async function doLogin() {
  if (!identifier.value || !password.value) {
    error.value = 'Semua field harus diisi'
    return
  }
  submitting.value = true
  error.value = ''
  try {
    const role = detectRole(identifier.value)
    await auth.login(identifier.value, password.value, role)
    const redirectMap = { mahasiswa: '/mahasiswa', dosen: '/dosen', admin: '/admin' }
    router.push(redirectMap[role] || '/')
  } catch (e) {
    error.value = e.response?.data?.message || 'Login gagal. Periksa kredensial Anda.'
  } finally {
    submitting.value = false
  }
}
</script>

<style scoped>
.login-page-wrap {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
  background: #fafbff;
}

.login-topbar {
  background: #fff;
  border-bottom: 1px solid #e5e7eb;
}

.login-topbar-inner {
  max-width: 1320px;
  margin: 0 auto;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0 28px;
  height: 60px;
}

.login-logo {
  display: flex;
  align-items: center;
  gap: 10px;
  font-size: 16px;
  font-weight: 800;
  color: #1e293b;
  letter-spacing: -0.3px;
}

.login-topbar-nav {
  display: flex;
  align-items: center;
  gap: 20px;
}

.login-topbar-nav a {
  font-size: 14px;
  font-weight: 500;
  color: #4b5563;
  text-decoration: none;
}

.login-nav-btn {
  display: flex;
  align-items: center;
  gap: 6px;
  padding: 8px 20px;
  background: linear-gradient(135deg, #6366f1, #4f46e5);
  color: #fff !important;
  border-radius: 8px;
  font-weight: 700 !important;
  font-size: 12px !important;
  letter-spacing: 0.5px;
  transition: all 0.2s;
}

.login-nav-btn:hover {
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(99,102,241,0.3);
}

.login-bg {
  flex: 1;
  background: linear-gradient(135deg, #c7d2fe 0%, #ddd6fe 30%, #e9d5ff 60%, #fbcfe8 100%);
  display: flex;
  align-items: center;
  justify-content: center;
  position: relative;
  overflow: hidden;
  padding: 40px 20px;
}

.login-orb {
  position: absolute;
  border-radius: 50%;
  pointer-events: none;
}

.login-orb-1 {
  width: 400px;
  height: 400px;
  background: radial-gradient(circle, rgba(99,102,241,0.2), transparent 70%);
  top: -100px;
  left: -100px;
  animation: floatOrb 10s ease-in-out infinite;
}

.login-orb-2 {
  width: 300px;
  height: 300px;
  background: radial-gradient(circle, rgba(168,85,247,0.15), transparent 70%);
  bottom: -80px;
  right: -60px;
  animation: floatOrb 8s ease-in-out infinite reverse;
}

.login-orb-3 {
  width: 200px;
  height: 200px;
  background: radial-gradient(circle, rgba(236,72,153,0.1), transparent 70%);
  top: 50%;
  right: 20%;
  animation: floatOrb 12s ease-in-out infinite;
}

.login-card-wrap {
  background: #fff;
  border-radius: 20px;
  padding: 44px 40px;
  width: 460px;
  max-width: 100%;
  box-shadow: 0 20px 50px rgba(0,0,0,0.06);
  position: relative;
  z-index: 1;
  border: 1px solid rgba(255,255,255,0.6);
}

.login-card-icon {
  text-align: center;
  margin-bottom: 20px;
}

.login-card-wrap h1 {
  text-align: center;
  font-size: 26px;
  font-weight: 900;
  color: #1e293b;
  margin-bottom: 6px;
  letter-spacing: -0.5px;
}

.login-subtitle {
  text-align: center;
  font-size: 14px;
  color: #94a3b8;
  margin-bottom: 28px;
}

.login-error {
  background: #fef2f2;
  border: 1px solid #fecaca;
  color: #dc2626;
  padding: 10px 16px;
  border-radius: 8px;
  font-size: 13px;
  font-weight: 500;
  margin-bottom: 16px;
}

.login-form-group {
  margin-bottom: 18px;
}

.login-form-group label {
  display: block;
  font-size: 13px;
  font-weight: 700;
  color: #374151;
  margin-bottom: 6px;
}

.login-input-wrap {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 0 16px;
  border: 1.5px solid #e5e7eb;
  border-radius: 10px;
  background: #fff;
  transition: all 0.2s;
}

.login-input-wrap:focus-within {
  border-color: #6366f1;
  box-shadow: 0 0 0 4px rgba(99,102,241,0.1);
}

.login-input-wrap input {
  flex: 1;
  border: none;
  outline: none;
  padding: 13px 0;
  font-size: 14px;
  font-family: inherit;
  background: transparent;
  color: #1e293b;
}

.login-input-wrap input::placeholder { color: #94a3b8; }

.pw-toggle {
  background: none;
  border: none;
  cursor: pointer;
  padding: 4px;
  display: flex;
}

.remember-me {
  display: flex;
  align-items: center;
  gap: 8px;
  margin-bottom: 24px;
  cursor: pointer;
  font-size: 13px;
  color: #64748b;
  font-weight: 500;
}

.remember-me input[type="checkbox"] {
  width: 16px;
  height: 16px;
  accent-color: #6366f1;
  cursor: pointer;
}

.login-submit-btn {
  width: 100%;
  padding: 14px;
  background: linear-gradient(135deg, #6366f1 0%, #7c3aed 50%, #4f46e5 100%);
  color: #fff;
  border: none;
  border-radius: 10px;
  font-size: 15px;
  font-weight: 800;
  cursor: pointer;
  font-family: inherit;
  transition: all 0.25s;
  letter-spacing: -0.2px;
}

.login-submit-btn:hover:not(:disabled) {
  transform: translateY(-2px);
  box-shadow: 0 8px 24px rgba(99,102,241,0.35);
}

.login-submit-btn:disabled {
  opacity: 0.7;
  cursor: not-allowed;
}

.login-footer {
  background: #fff;
  border-top: 1px solid #e5e7eb;
  text-align: center;
  padding: 14px;
  font-size: 12px;
  color: #94a3b8;
}

@keyframes floatOrb {
  0%, 100% { transform: translate(0, 0) scale(1); }
  33% { transform: translate(20px, -20px) scale(1.05); }
  66% { transform: translate(-10px, 15px) scale(0.95); }
}
</style>
