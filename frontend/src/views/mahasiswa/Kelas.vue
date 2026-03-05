<template>
  <div>
    <div class="kelas-hero" :style="{ background: heroGradient }">
      <h1>{{ kelas.mata_kuliah?.nama }} ({{ kelas.kode_kelas }})</h1>
      <p>[{{ kelas.hari?.charAt(0) }}] {{ kelas.hari }}, {{ kelas.jam_mulai?.slice(0,5) }}–{{ kelas.jam_selesai?.slice(0,5) }} WIB, {{ kelas.ruangan?.kode }}</p>
    </div>

    <div class="kelas-tabs">
      <button v-for="tab in tabs" :key="tab.key" :class="{ active: activeTab === tab.key }" @click="activeTab = tab.key">{{ tab.label }}</button>
    </div>

    <div v-if="activeTab === 'forum'" class="kelas-section">
      <div class="forum-section">
        <div class="forum-left">
          <h3>
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="margin-right:8px"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
            Tugas Aktif
          </h3>
          <div v-if="tugasAktif.length === 0" style="padding:20px 0;color:#94a3b8;font-size:14px">Tidak ada tugas aktif</div>
          <div v-for="t in tugasAktif" :key="t.id" class="tugas-item">
            <strong>{{ t.judul }}</strong>
            <div style="font-size:12px;color:#64748b">Deadline: {{ formatDateTime(t.batas_upload) }}</div>
          </div>
          <button class="btn btn-primary" style="margin-top:12px" @click="activeTab='tugas'">Lihat Semua</button>
        </div>
        <div class="forum-right">
          <div class="forum-compose">
            <div class="forum-post-avatar"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></div>
            <div class="forum-input-wrapper">
              <input class="form-input" v-model="forumText" placeholder="Umumkan sesuatu ke kelas Anda..." @keyup.enter="postForum" />
              <button class="btn-send-forum" @click="postForum" :disabled="!forumText.trim()">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                  <line x1="22" y1="2" x2="11" y2="13"></line>
                  <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                </svg>
              </button>
            </div>
          </div>
          <div v-for="post in forumPosts" :key="post.id" class="forum-post">
            <div class="forum-post-avatar">
               <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            </div>
            <div class="forum-post-content">
              <div class="forum-post-time">{{ formatDateTime(post.created_at) }}</div>
              <strong>{{ post.author_nama }} <span v-if="post.user_type === 'dosen'" class="badge badge-info" style="font-size:10px;margin-left:4px;padding:2px 6px">Dosen</span></strong>
              <p>{{ post.konten }}</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div v-if="activeTab === 'presensi'" class="kelas-section">
      <div class="section-card">
        <h3>Presensi</h3>
        <div v-for="week in presensiWeeks" :key="week.minggu_ke" class="presensi-row" :class="presensiRowClass(week)">
          <div class="presensi-row-info">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" :stroke="presensiIconColor(week)" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            <span>Minggu Ke - {{ week.minggu_ke }}</span>
          </div>
          <div class="presensi-row-action">
            <span v-if="week.status === 'Hadir'" class="presensi-badge presensi-hadir">Telah Presensi [M] Closed</span>
            <span v-else-if="week.status === 'Closed'" class="presensi-badge presensi-closed">Closed</span>
            <button v-else-if="week.status === 'Belum'" class="presensi-badge presensi-open" @click="doPresensi(week)">Presensi Sekarang</button>
          </div>
        </div>
        <div v-if="presensiWeeks.length === 0" style="padding:30px;text-align:center;color:#94a3b8">Belum ada data pertemuan</div>
      </div>
    </div>

    <div v-if="activeTab === 'tugas'" class="kelas-section">
      <div class="section-card">
        <h2 class="section-title-blue">Materi & Tugas</h2>
        <h3>{{ kelas.mata_kuliah?.nama }} - {{ kelas.kode_kelas }}</h3>
        <div v-for="p in pertemuanList" :key="p.id" class="materi-week">
          <div class="materi-week-header">
            <h4>Minggu ke-{{ p.minggu_ke }}</h4>
            <span class="badge" :class="p.is_open ? 'badge-info' : 'badge-secondary'">{{ p.is_open ? 'online' : 'offline' }}</span>
          </div>
          <div v-if="p.silabus" class="materi-detail">
            <div><strong>Capaian Pembelajaran:</strong></div>
            <p>{{ p.silabus?.capaian_pembelajaran || '-' }}</p>
            <div><strong>Rencana Pembelajaran:</strong></div>
            <p>{{ p.silabus?.rencana_pembelajaran || '-' }}</p>
          </div>
          <div v-for="m in p.materi || []" :key="m.id" class="materi-file">
            <a :href="`http://localhost:8000/storage/${m.file_path}`" target="_blank" class="btn btn-primary btn-sm">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" style="margin-right:4px"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
              {{ m.judul }}
            </a>
          </div>
          <div v-if="!p.materi?.length" class="badge badge-danger" style="margin-top:8px">Tidak Ada Materi</div>
        </div>
        
        <div class="tugas-list" v-if="tugasAktif.length > 0" style="margin-top:20px;">
          <h4 style="margin-bottom:12px">Daftar Tugas Kelas Ini:</h4>
          <div v-for="t in tugasAktif" :key="t.id" style="background:#f8fafc;padding:14px 16px;border-radius:10px;margin-bottom:10px;border:1px solid #e2e8f0;">
            <div style="display:flex;justify-content:space-between;align-items:center;">
              <div>
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#ea580c" stroke-width="2.5" style="margin-right:4px"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                <strong>{{ t.judul }}</strong> — Batas: {{ formatDateTime(t.batas_upload) }}
                <div v-if="t.deskripsi" style="font-size:13px;color:#64748b;margin-top:4px;">{{ t.deskripsi }}</div>
              </div>
              <router-link to="/mahasiswa/tugas" class="btn btn-primary btn-sm">Kerjakan</router-link>
            </div>
            <div v-if="t.file_pendukung" style="margin-top:8px;">
              <a :href="`http://localhost:8000/storage/${t.file_pendukung}`" target="_blank" style="display:inline-flex;align-items:center;gap:6px;padding:6px 14px;background:#eff6ff;color:#2563eb;border-radius:8px;font-size:13px;font-weight:600;text-decoration:none;border:1px solid #bfdbfe;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                Download File Tugas
              </a>
            </div>
          </div>
        </div>
        <div v-if="pertemuanList.length === 0" style="padding:30px;text-align:center;color:#94a3b8">Belum ada data</div>
      </div>
    </div>

    <div v-if="activeTab === 'rekap'" class="kelas-section">
      <div class="section-card">
        <h2 style="text-align:center;margin-bottom:20px">Rekapitulasi Nilai</h2>
        <div class="table-wrapper">
          <table>
            <thead><tr><th>NO.</th><th>JENIS</th><th>JUDUL TUGAS</th><th>NILAI</th></tr></thead>
            <tbody>
              <tr v-for="(n, i) in nilaiList" :key="n.id">
                <td>{{ i + 1 }}</td>
                <td>{{ n.jenis || 'Tugas' }}</td>
                <td>{{ n.tugas?.judul || '-' }}</td>
                <td><strong>{{ n.nilai }}</strong></td>
              </tr>
              <tr v-if="nilaiList.length === 0"><td colspan="4" style="text-align:center;padding:30px;color:#94a3b8">Tidak ada data nilai</td></tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div v-if="activeTab === 'mahasiswa'" class="kelas-section">
      <div class="section-card">
        <h2 style="text-align:center;margin-bottom:20px">Kelas Mahasiswa</h2>
        <div class="dosen-card">
          <h4>Dosen Pengampu</h4>
          <div class="dosen-info">
            <div class="dosen-avatar">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            </div>
            <div>
              <strong>{{ kelas.dosen?.gelar ? kelas.dosen.nama + ', ' + kelas.dosen.gelar : kelas.dosen?.nama }}</strong>
              <div style="font-size:13px;color:#64748b">{{ kelas.dosen?.nip }}</div>
            </div>
          </div>
        </div>
        <h4 style="margin-top:24px;margin-bottom:12px">Daftar Mahasiswa</h4>
        <div v-for="m in mahasiswaList" :key="m.npm" class="mhs-row">
          <div class="mhs-row-info">
            <div class="mhs-row-avatar"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></div>
            <div>
              <strong>{{ m.nama }}</strong>
              <div style="font-size:12px;color:#94a3b8">{{ m.npm }}</div>
            </div>
          </div>
          <div class="mhs-row-presensi">
            <span>Presensi Kehadiran</span>
            <strong>{{ m.kehadiran_persen || 0 }}%</strong>
          </div>
        </div>
        <div v-if="mahasiswaList.length === 0" style="padding:30px;text-align:center;color:#94a3b8">Tidak ada data mahasiswa</div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed, watch } from 'vue'
import { useRoute } from 'vue-router'
import api from '../../api/axios.js'

const route = useRoute()
const kelasId = computed(() => route.params.id)

const kelas = ref({})
const activeTab = ref(route.query.tab || 'forum')

watch(() => route.query.tab, (newTab) => {
  if (newTab) activeTab.value = newTab
})

const tabs = [
  { key: 'forum', label: 'Forum' },
  { key: 'presensi', label: 'Presensi' },
  { key: 'tugas', label: 'Tugas' },
  { key: 'rekap', label: 'Rekap' },
  { key: 'mahasiswa', label: 'Mahasiswa' },
]

const forumPosts = ref([])
const forumText = ref('')
const pertemuanList = ref([])
const tugasAktif = ref([])
const nilaiList = ref([])
const mahasiswaList = ref([])

const heroGradients = [
  'linear-gradient(135deg, #a78bfa, #7c3aed)',
  'linear-gradient(135deg, #fbbf24, #f59e0b)',
  'linear-gradient(135deg, #34d399, #10b981)',
  'linear-gradient(135deg, #60a5fa, #3b82f6)',
  'linear-gradient(135deg, #f472b6, #ec4899)',
]
const heroGradient = computed(() => heroGradients[(kelasId.value || 0) % heroGradients.length])

function formatDate(d) {
  if (!d) return ''
  return new Date(d).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' })
}

function formatDateTime(d) {
  if (!d) return ''
  return new Date(d).toLocaleString('id-ID', { day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' })
}

async function loadKelas() {
  try {
    const r = await api.get(`/mahasiswa/kelas/${kelasId.value}`)
    kelas.value = r.data.data || r.data
  } catch (e) {
    console.error(e)
  }
}

async function loadForum() {
  try {
    const r = await api.get(`/mahasiswa/kelas/${kelasId.value}/forum`)
    forumPosts.value = r.data.data || r.data || []
  } catch (e) { forumPosts.value = [] }
}

async function postForum() {
  if (!forumText.value.trim()) return
  try {
    await api.post(`/mahasiswa/kelas/${kelasId.value}/forum`, { konten: forumText.value })
    forumText.value = ''
    loadForum()
  } catch (e) {
    alert(e.response?.data?.message || 'Gagal posting')
  }
}

const presensiWeeks = ref([])

async function loadPertemuan() {
  try {
    const r = await api.get(`/mahasiswa/kelas/${kelasId.value}/presensi`)
    presensiWeeks.value = r.data.data || r.data || []
    pertemuanList.value = presensiWeeks.value.filter(w => w.pertemuan_id)
  } catch (e) { presensiWeeks.value = []; pertemuanList.value = [] }
}

function presensiRowClass(week) {
  if (week.status === 'Hadir') return 'row-hadir'
  if (week.status === 'Closed') return 'row-closed'
  if (week.status === 'Belum') return 'row-open'
  return ''
}

function presensiIconColor(week) {
  if (week.status === 'Hadir') return '#10b981'
  if (week.status === 'Closed') return '#ef4444'
  if (week.status === 'Belum') return '#3b82f6'
  return '#06b6d4'
}

async function doPresensi(week) {
  if (!week.pertemuan_id) return
  try {
    await api.post(`/mahasiswa/presensi/${week.pertemuan_id}`)
    loadPertemuan()
  } catch (e) {
    alert(e.response?.data?.message || 'Gagal melakukan presensi')
  }
}

async function loadNilai() {
  try {
    const r = await api.get(`/mahasiswa/kelas/${kelasId.value}/rekap`)
    nilaiList.value = r.data.data || r.data || []
  } catch (e) { nilaiList.value = [] }
}

async function loadTugas() {
  try {
    const r = await api.get(`/mahasiswa/tugas?kelas_id=${kelasId.value}`)
    tugasAktif.value = r.data.data || r.data || []
  } catch (e) { tugasAktif.value = [] }
}

async function loadMahasiswa() {
  try {
    const r = await api.get(`/mahasiswa/kelas/${kelasId.value}/mahasiswa`)
    mahasiswaList.value = r.data.mahasiswa || []
  } catch (e) { mahasiswaList.value = [] }
}

onMounted(() => {
  loadKelas()
  loadForum()
  loadPertemuan()
  loadNilai()
  loadTugas()
  loadMahasiswa()
})
</script>

<style scoped>
.kelas-hero {
  border-radius: 14px;
  padding: 60px 40px 40px;
  color: #fff;
  margin-bottom: 0;
  position: relative;
}

.kelas-hero h1 {
  font-size: 28px;
  font-weight: 900;
  letter-spacing: -0.5px;
  text-shadow: 0 2px 8px rgba(0,0,0,0.2);
}

.kelas-hero p {
  font-size: 15px;
  margin-top: 6px;
  opacity: 0.9;
}

.kelas-tabs {
  display: flex;
  background: #fff;
  border-bottom: 2px solid #e5e7eb;
  margin-bottom: 24px;
  gap: 0;
  border-radius: 0;
  padding: 0 20px;
}

.kelas-tabs button {
  padding: 14px 24px;
  font-size: 14px;
  font-weight: 500;
  color: #4b5563;
  background: none;
  border: none;
  cursor: pointer;
  border-bottom: 3px solid transparent;
  margin-bottom: -2px;
  transition: all 0.2s;
  font-family: inherit;
}

.kelas-tabs button:hover { color: #4338ca; }

.kelas-tabs button.active {
  color: #4338ca;
  font-weight: 700;
  border-bottom-color: #4338ca;
}

.kelas-section { margin-bottom: 24px; }

.section-card {
  background: #fff;
  border-radius: 14px;
  border: 1px solid #e5e7eb;
  padding: 28px;
}

.section-title-blue {
  color: #4338ca;
  font-size: 20px;
  font-weight: 800;
  margin-bottom: 4px;
}

.forum-section {
  display: grid;
  grid-template-columns: 340px 1fr;
  gap: 20px;
}

.forum-left {
  background: #fff;
  border-radius: 14px;
  border: 1px solid #e5e7eb;
  padding: 24px;
}

.forum-left h3 { font-size: 16px; font-weight: 700; margin-bottom: 12px; }

.tugas-item {
  padding: 10px 0;
  border-bottom: 1px solid #f1f5f9;
}

.forum-right {
  background: #fff;
  border-radius: 14px;
  border: 1px solid #e5e7eb;
  padding: 24px;
}

.forum-compose {
  display: flex;
  align-items: center;
  gap: 12px;
  margin-bottom: 20px;
}

.forum-input-wrapper {
  position: relative;
  flex: 1;
  display: flex;
  align-items: center;
}

.forum-input-wrapper .form-input {
  padding-right: 45px;
  width: 100%;
}

.btn-send-forum {
  position: absolute;
  right: 5px;
  background: #6366f1;
  color: #fff;
  border: none;
  border-radius: 8px;
  width: 32px;
  height: 32px;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: all 0.2s;
}

.btn-send-forum:hover:not(:disabled) {
  background: #4f46e5;
  transform: translateY(-1px);
}

.btn-send-forum:disabled {
  background: #cbd5e1;
  cursor: not-allowed;
}

.forum-compose-avatar {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  background: #f1f5f9;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 18px;
}

.forum-post {
  display: flex;
  gap: 12px;
  padding: 14px 0;
  border-bottom: 1px solid #f8fafc;
}

.forum-post-avatar {
  width: 36px;
  height: 36px;
  border-radius: 50%;
  background: #eef2ff;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 16px;
  flex-shrink: 0;
}

.forum-post-content { display: flex; flex-direction: column; }
.forum-post-time { font-size: 11px; color: #94a3b8; margin-bottom: 2px; }
.forum-post-content strong { font-size: 14px; margin-bottom: 4px; color: #1e1b4b; }
.forum-post-content p { font-size: 14px; color: #4b5563; line-height: 1.5; white-space: pre-wrap; }

.presensi-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 16px 20px;
  border: 1px solid #e5e7eb;
  border-radius: 10px;
  margin-bottom: 8px;
  transition: all 0.15s;
}

.presensi-row:hover { border-color: #c7d2fe; background: #fafaff; }

.presensi-row-info {
  display: flex;
  align-items: center;
  gap: 10px;
  font-size: 15px;
  font-weight: 600;
}

.materi-week {
  border: 1px solid #e5e7eb;
  border-radius: 12px;
  padding: 20px 24px;
  margin-bottom: 16px;
}

.materi-week-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 12px;
}

.materi-week-header h4 { font-size: 18px; font-weight: 800; }

.materi-detail { font-size: 14px; color: #4b5563; line-height: 1.7; }
.materi-detail strong { color: #1e293b; }

.materi-file { margin-top: 10px; }

.tugas-inline {
  margin-top: 10px;
  padding: 10px 14px;
  background: #fef9c3;
  border-radius: 8px;
  font-size: 13px;
}

.dosen-card {
  background: #fff;
  border: 1px solid #e5e7eb;
  border-radius: 12px;
  padding: 20px;
}

.dosen-card h4 { margin-bottom: 14px; font-weight: 700; font-size: 15px; }

.dosen-info {
  display: flex;
  align-items: center;
  gap: 14px;
}

.dosen-avatar {
  width: 50px;
  height: 50px;
  border-radius: 50%;
  background: #f1f5f9;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 24px;
}

.mhs-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 14px 18px;
  border: 1px solid #e5e7eb;
  border-radius: 10px;
  margin-bottom: 8px;
}

.mhs-row-info {
  display: flex;
  align-items: center;
  gap: 12px;
}

.mhs-row-avatar {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  background: #f1f5f9;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 18px;
}

.mhs-row-presensi {
  display: flex;
  align-items: center;
  gap: 12px;
  font-size: 13px;
  color: #64748b;
}

.mhs-row-presensi strong { color: #1e293b; }

@media (max-width: 768px) {
  .forum-section { grid-template-columns: 1fr; }
  .presensi-row { flex-direction: column; align-items: flex-start; gap: 10px; }
}

.presensi-row-action { flex-shrink: 0; }

.presensi-badge {
  display: inline-flex;
  align-items: center;
  padding: 8px 20px;
  border-radius: 20px;
  font-size: 13px;
  font-weight: 700;
  border: none;
  cursor: default;
  font-family: inherit;
}

.presensi-hadir {
  background: #10b981;
  color: #fff;
}

.presensi-closed {
  background: #ef4444;
  color: #fff;
}

.presensi-open {
  background: #3b82f6;
  color: #fff;
  cursor: pointer;
  transition: all 0.2s;
}

.presensi-open:hover {
  background: #2563eb;
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(59, 130, 246, 0.35);
}

.row-hadir { border-color: #a7f3d0; background: #f0fdf4; }
.row-closed { border-color: #fecaca; background: #fef2f2; }
.row-open { border-color: #bfdbfe; background: #eff6ff; }
</style>
