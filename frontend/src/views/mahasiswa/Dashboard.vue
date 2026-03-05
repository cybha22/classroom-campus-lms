<template>
  <div class="mhs-dashboard">
    <!-- Welcome Header Section -->
    <section class="welcome-section">
      <div class="welcome-content">
        <h1 class="animate-up">Selamat Datang, {{ auth.user?.nama }}</h1>
        <p class="animate-up" style="animation-delay: 0.1s">Anda memiliki <span class="highlight">{{ mkCount }}</span> Mata Kuliah di semester ini.</p>
      </div>
      <div class="welcome-image-wrapper animate-fade">
        <div class="decoration-blob"></div>
      </div>
    </section>

    <!-- Today's Attendance Banner (Only if exists) -->
    <transition name="fade">
      <div v-if="presensiHariIni.length > 0" class="presensi-banner-premium animate-up">
        <div class="pb-info">
          <div class="pb-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
          </div>
          <div class="pb-text">
             <h4>Presensi Tersedia</h4>
             <p>Anda punya {{ presensiHariIni.length }} kelas yang sedang berlangsung hari ini.</p>
          </div>
        </div>
        <button class="btn-premium btn-today" @click="goToPresensi">Cek Sekarang</button>
      </div>
    </transition>

    <div class="dashboard-controls animate-up" style="animation-delay: 0.2s">
      <div class="glass-card control-inner">
        <div class="filter-group">
          <label>Tahun Ajaran</label>
          <div class="select-wrapper">
            <select v-model="filterTA" class="premium-select" @change="loadDashboard">
              <option v-for="ta in tahunAjaranList" :key="ta.id" :value="ta.id">
                {{ ta.nama }} - {{ ta.semester }} {{ ta.is_aktif ? '(Aktif)' : '' }}
              </option>
            </select>
          </div>
        </div>
      </div>
    </div>

    <!-- Classes Grid -->
    <div class="classes-grid">
      <div v-for="(k, idx) in kelasList" :key="k.id" 
           class="class-card-premium animate-up" 
           :style="`animation-delay: ${0.1 * (idx + 3)}s`"
           @click="goKelas(k.id)">
        
        <div class="card-banner-top" :style="{ background: getGradient(idx) }">
           <h2 style="font-size:32px; font-weight:700; color:#fff; text-align:center;">
             {{ k.mata_kuliah?.nama?.split(' ').map(w => w[0]).join('').substring(0,2).toUpperCase() }}
           </h2>
           <div class="sks-badge">{{ k.mata_kuliah?.sks || 0 }} SKS</div>
        </div>

        <div class="card-body">
          <div class="card-meta">
            <span class="badge-tugas">0 Tugas Aktif</span>
            <span class="badge-kelas">{{ k.kode_kelas }}</span>
          </div>
          <h3 class="course-name">{{ k.mata_kuliah?.nama || 'Mata Kuliah' }}</h3>
          
          <div class="lecturer-info">
            <div class="lecturer-avatar">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="2.5"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            </div>
            <div class="lecturer-name">{{ k.dosen?.nama }}</div>
          </div>

          <div class="schedule-info">
            <div class="sch-item">
              <span class="sch-icon">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
              </span>
              <span>{{ k.hari }}, {{ k.jam_mulai?.slice(0,5) }} WIB</span>
            </div>
            <div class="sch-item">
              <span class="sch-icon">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
              </span>
              <span>Ruang {{ k.ruangan?.kode }}</span>
            </div>
          </div>

          <button class="btn-go-kelas">
            Pergi Ke Kelas
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </button>
        </div>
      </div>
    </div>

    <div v-if="kelasList.length === 0" class="empty-state animate-fade">
      <div class="empty-icon">
        <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="#cbd5e1" stroke-width="1.5"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
      </div>
      <h3>Tidak Ada Mata Kuliah</h3>
      <p>Mungkin Anda belum terdaftar di semester ini.</p>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '../../api/axios.js'
import { useRouter } from 'vue-router'

import { useAuthStore } from '../../stores/auth.js'

const auth = useAuthStore()
const router = useRouter()
const mkCount = ref(0)
const kelasList = ref([])
const presensiHariIni = ref([])
const tahunAjaranList = ref([])
const filterTA = ref(null)

const gradients = [
  'linear-gradient(135deg, #6366f1, #8b5cf6)',
  'linear-gradient(135deg, #10b981, #059669)',
  'linear-gradient(135deg, #f59e0b, #d97706)',
  'linear-gradient(135deg, #3b82f6, #1d4ed8)',
  'linear-gradient(135deg, #ec4899, #be185d)'
]

const getGradient = (i) => gradients[i % gradients.length]

async function loadDashboard() {
  try {
    const params = filterTA.value ? { tahun_ajaran_id: filterTA.value } : {}
    const r = await api.get('/mahasiswa/dashboard', { params })
    mkCount.value = r.data.jumlah_mata_kuliah || 0
    kelasList.value = r.data.kelas || []
    presensiHariIni.value = r.data.presensi_hari_ini || []
    tahunAjaranList.value = r.data.tahun_ajaran_list || []
    if (!filterTA.value) filterTA.value = r.data.tahun_ajaran_aktif
  } catch (e) {
    console.error(e)
  }
}

const goKelas = (id) => router.push(`/mahasiswa/kelas/${id}`)

function goToPresensi() {
  if (presensiHariIni.value.length > 0) {
    const kelasId = presensiHariIni.value[0].kelas_id
    router.push(`/mahasiswa/kelas/${kelasId}?tab=presensi`)
  }
}

onMounted(loadDashboard)
</script>

<style scoped>
.mhs-dashboard {
  max-width: 1300px;
  margin: 0 auto;
}

/* Welcome Section */
.welcome-section {
  padding: 40px 0;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 30px;
}

.welcome-content h1 {
  font-size: 42px;
  font-weight: 800;
  color: #1e293b;
  letter-spacing: -1.5px;
  margin-bottom: 8px;
}

.welcome-content p {
  font-size: 18px;
  color: #64748b;
  font-weight: 500;
}

.welcome-content .highlight {
  color: var(--p-600);
  font-weight: 800;
  background: var(--p-100);
  padding: 0 8px;
  border-radius: 6px;
}

.welcome-image-wrapper {
  position: relative;
  width: 120px;
  height: 120px;
}

.decoration-blob {
  position: absolute;
  inset: 0;
  background: radial-gradient(circle, var(--p-200) 0%, transparent 70%);
  filter: blur(20px);
  animation: pulse 4s infinite;
}

@keyframes pulse {
  0% { transform: scale(1); opacity: 0.5; }
  50% { transform: scale(1.5); opacity: 0.8; }
  100% { transform: scale(1); opacity: 0.5; }
}

/* Presensi Banner */
.presensi-banner-premium {
  display: flex;
  align-items: center;
  justify-content: space-between;
  background: linear-gradient(to right, #10b981, #059669);
  padding: 20px 30px;
  border-radius: var(--radius-lg);
  color: white;
  margin-bottom: 30px;
  box-shadow: 0 10px 30px rgba(16, 185, 129, 0.3);
}

.pb-info { display: flex; align-items: center; gap: 20px; }
.pb-icon { font-size: 30px; }
.pb-text h4 { font-size: 18px; font-weight: 800; }
.pb-text p { font-size: 14px; opacity: 0.9; }

.btn-premium {
  padding: 10px 24px;
  border-radius: 8px;
  font-weight: 700;
  cursor: pointer;
  font-family: inherit;
  transition: all 0.3s;
  font-size: 14px;
}

.btn-today {
  background: rgba(255, 255, 255, 0.2);
  color: white;
  backdrop-filter: blur(10px);
  border: 1px solid rgba(255, 255, 255, 0.3);
}

.btn-today:hover { background: rgba(255, 255, 255, 0.3); }

/* Controls */
.dashboard-controls { margin-bottom: 40px; }
.control-inner {
  padding: 20px 30px;
  display: flex;
  align-items: flex-end;
  gap: 20px;
}

.filter-group { flex: 1; }
.filter-group label {
  display: block;
  font-size: 12px;
  font-weight: 800;
  color: #94a3b8;
  margin-bottom: 8px;
  text-transform: uppercase;
  letter-spacing: 1px;
}

.select-wrapper {
  position: relative;
  background: white;
  border: 1.5px solid #e2e8f0;
  border-radius: 12px;
  overflow: hidden;
}

.premium-select {
  width: 100%;
  padding: 12px 18px;
  border: none;
  background: transparent;
  font-size: 15px;
  font-weight: 600;
  color: #334155;
  outline: none;
  cursor: pointer;
}

/* Classes Grid */
.classes-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
  gap: 25px;
}

.class-card-premium {
  background: white;
  border-radius: var(--radius-lg);
  overflow: hidden;
  box-shadow: 0 4px 6px rgba(0,0,0,0.02);
  border: 1px solid #f1f5f9;
  transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
  cursor: pointer;
  display: flex;
  flex-direction: column;
}

.class-card-premium:hover {
  transform: translateY(-5px) scale(1.01);
  box-shadow: 0 20px 40px rgba(0,0,0,0.06);
  border-color: var(--p-200);
}

.card-banner-top {
  height: 110px;
  position: relative;
  display: flex;
  align-items: center;
  justify-content: center;
}

.sks-badge {
  position: absolute;
  top: 15px;
  right: 15px;
  background: rgba(255, 255, 255, 0.25);
  color: #fff;
  font-size: 11px;
  font-weight: 800;
  padding: 5px 12px;
  border-radius: 12px;
}

.card-body {
  padding: 24px;
  display: flex;
  flex-direction: column;
  flex: 1;
}

.card-meta {
  display: flex;
  justify-content: space-between;
  margin-bottom: 15px;
}

.badge-tugas {
  padding: 4px 10px;
  background: #fff7ed;
  color: #ea580c;
  font-size: 11px;
  font-weight: 700;
  border-radius: 6px;
}

.badge-kelas {
  padding: 4px 10px;
  background: #f8fafc;
  color: var(--p-600);
  font-size: 11px;
  font-weight: 800;
  border-radius: 6px;
}

.course-name {
  font-size: 20px;
  font-weight: 800;
  color: #1e1b4b;
  margin-bottom: 15px;
  line-height: 1.3;
}

.lecturer-info {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 20px;
}

.lecturer-avatar {
  width: 32px;
  height: 32px;
  background: #f1f5f9;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 14px;
}

.lecturer-name { font-size: 14px; color: #64748b; font-weight: 600; }

.schedule-info {
  display: flex;
  flex-direction: column;
  gap: 8px;
  margin-bottom: 25px;
  padding: 15px;
  background: #f8fafc;
  border-radius: 12px;
}

.sch-item {
  display: flex;
  align-items: center;
  gap: 10px;
  font-size: 13px;
  color: #475569;
  font-weight: 500;
}

.btn-go-kelas {
  margin-top: auto;
  width: 100%;
  padding: 14px;
  background: #fff;
  border: 1.5px solid #f1f5f9;
  border-radius: 12px;
  color: var(--p-600);
  font-weight: 800;
  font-size: 14px;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  cursor: pointer;
  transition: all 0.3s;
}

.class-card-premium:hover .btn-go-kelas {
  background: var(--p-600);
  color: white;
  border-color: var(--p-600);
}

.empty-state {
  text-align: center;
  padding: 100px 0;
}

.empty-icon { font-size: 60px; margin-bottom: 20px; }
.empty-state h3 { font-size: 24px; font-weight: 800; color: #334155; }
.empty-state p { color: #94a3b8; }

/* RESPONSIVE */
@media (max-width: 768px) {
  .welcome-section { padding: 30px 0 10px; flex-direction: column; text-align: center; }
  .welcome-image-wrapper { display: none; }
  .welcome-content h1 { font-size: 32px; }
  
  .control-inner { flex-direction: column; align-items: stretch; }
  .btn-primary-premium { width: 100%; }
  
  .presensi-banner-premium { flex-direction: column; gap: 15px; text-align: center; padding: 20px; }
  
  .classes-grid { grid-template-columns: 1fr; }
}
</style>
