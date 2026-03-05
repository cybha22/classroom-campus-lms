<template>
  <div class="profil-page">
    <div class="profil-header">
      <h1>Profil Mahasiswa</h1>
    </div>

    <div class="profil-grid">
      <div class="profil-courses">
        <div class="courses-title">List Mata Kuliah</div>
        <div v-for="k in kelasList" :key="k.id" class="course-item">
          <div class="course-pct">
            <svg viewBox="0 0 36 36" class="circular-chart">
              <path class="circle-bg" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
              <path class="circle-fg" :stroke-dasharray="`${k.kehadiran_persen || 0}, 100`" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
            </svg>
            <span class="pct-text">{{ k.kehadiran_persen || 0 }}%</span>
          </div>
          <div class="course-name">{{ k.mata_kuliah?.nama }} [{{ k.kode_kelas }}]</div>
        </div>
        <div v-if="kelasList.length === 0" class="empty-courses">Belum ada mata kuliah terdaftar</div>
      </div>

      <div class="profil-card-container">
        <div class="profil-card">
          <div class="profil-avatar">
            <img v-if="profil.foto" :src="`http://localhost:8000/storage/${profil.foto}`" alt="Foto" />
            <div v-else class="avatar-placeholder">
              <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.5"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            </div>
          </div>
          <span class="npm-badge">{{ profil.npm }}</span>
          <h2 class="student-name">{{ profil.nama }}</h2>
          <div class="stats-row">
            <div class="stat-item">
              <div class="stat-value indigo">{{ kehadiranTotal }}%</div>
              <div class="stat-label">Kehadiran</div>
            </div>
            <div class="stat-divider"></div>
            <div class="stat-item">
              <div class="stat-value amber">{{ tugasSelesai }}%</div>
              <div class="stat-label">Tugas Selesai</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '../../api/axios.js'
import { useAuthStore } from '../../stores/auth.js'

const auth = useAuthStore()
const profil = ref({})
const kelasList = ref([])
const kehadiranTotal = ref(0)
const tugasSelesai = ref(0)

async function loadProfil() {
  try {
    const r = await api.get('/mahasiswa/profil')
    profil.value = r.data.user || r.data
    kehadiranTotal.value = r.data.kehadiran_persen || 0
    tugasSelesai.value = r.data.tugas_selesai_persen || 0
    kelasList.value = r.data.kelas || []
  } catch (e) {
    profil.value = auth.user || {}
  }
}

onMounted(() => { loadProfil() })
</script>

<style scoped>
.profil-page { max-width: 1100px; margin: 0 auto; }

.profil-header {
  margin-bottom: 30px;
}

.profil-header h1 {
  font-size: 30px;
  font-weight: 800;
  color: var(--text);
  letter-spacing: -0.7px;
}

.profil-grid {
  display: grid;
  grid-template-columns: 1fr 340px;
  gap: 30px;
  align-items: start;
}

.profil-courses {
  background: #fff;
  border-radius: var(--radius-xl);
  border: 1px solid var(--border);
  padding: 28px;
}

.courses-title {
  font-size: 14px;
  font-style: italic;
  color: var(--text-secondary);
  margin-bottom: 20px;
  font-weight: 600;
}

.course-item {
  display: flex;
  align-items: center;
  gap: 18px;
  padding: 16px 0;
  border-bottom: 1px solid var(--border-light);
}

.course-item:last-child { border-bottom: none; }

.course-pct {
  position: relative;
  width: 50px;
  height: 50px;
  flex-shrink: 0;
}

.circular-chart {
  width: 50px;
  height: 50px;
}

.circle-bg {
  fill: none;
  stroke: #e2e8f0;
  stroke-width: 3;
}

.circle-fg {
  fill: none;
  stroke: var(--p-500);
  stroke-width: 3;
  stroke-linecap: round;
  transition: stroke-dasharray 0.6s ease;
}

.pct-text {
  position: absolute;
  inset: 0;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 10px;
  font-weight: 800;
  color: var(--p-600);
}

.course-name {
  font-size: 15px;
  font-weight: 700;
  color: #374151;
}

.empty-courses {
  padding: 40px;
  text-align: center;
  color: var(--text-light);
  font-size: 14px;
}

.profil-card {
  background: #fff;
  border-radius: var(--radius-xl);
  border: 1px solid var(--border);
  padding: 40px 30px;
  text-align: center;
  box-shadow: var(--shadow-md);
}

.profil-avatar {
  margin-bottom: 18px;
}

.profil-avatar img {
  width: 110px;
  height: 110px;
  border-radius: 50%;
  object-fit: cover;
  border: 4px solid #e2e8f0;
}

.avatar-placeholder {
  width: 110px;
  height: 110px;
  border-radius: 50%;
  background: #f1f5f9;
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto;
  border: 4px solid #e2e8f0;
}

.npm-badge {
  display: inline-block;
  background: linear-gradient(135deg, var(--p-500), var(--p-700));
  color: #fff;
  padding: 5px 16px;
  border-radius: 20px;
  font-size: 12px;
  font-weight: 800;
  margin-bottom: 10px;
}

.student-name {
  font-size: 22px;
  font-weight: 800;
  color: var(--text);
  margin-bottom: 24px;
}

.stats-row {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 24px;
  padding-top: 24px;
  border-top: 1px solid var(--border-light);
}

.stat-divider {
  width: 1px;
  height: 40px;
  background: var(--border);
}

.stat-value {
  font-size: 24px;
  font-weight: 800;
}
.stat-value.indigo { color: var(--p-500); }
.stat-value.amber { color: var(--warning); }

.stat-label {
  font-size: 12px;
  color: var(--text-light);
  font-weight: 600;
  margin-top: 2px;
}

@media (max-width: 768px) {
  .profil-grid { grid-template-columns: 1fr; }
  .profil-card-container { order: -1; }
}
</style>
