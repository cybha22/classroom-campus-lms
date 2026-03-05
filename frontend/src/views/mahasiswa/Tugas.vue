<template>
  <div class="tugas-page">
    <div class="tugas-hero">
      <div class="hero-icon">
        <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
      </div>
      <h1>Daftar Tugas Kuliah</h1>
      <p>Sistem Pengumpulan Tugas Mahasiswa Elektronik</p>
    </div>

    <div class="tugas-filter">
      <div class="filter-title">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--p-500)" stroke-width="2.5"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
        <span>Filter Data</span>
      </div>
      <div class="filter-body-inner">
        <div class="filter-field">
          <label>Pilih Matakuliah</label>
          <select class="form-select" v-model="filterMK" @change="loadTugas">
            <option value="">-- Tampilkan Semua --</option>
            <option v-for="k in kelasList" :key="k.id" :value="k.id">{{ k.mata_kuliah?.nama }}</option>
          </select>
        </div>
      </div>
    </div>

    <div class="tugas-table-card">
      <div class="table-top-bar">
        <h3>
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--p-700)" stroke-width="2"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
          List Tugas
        </h3>
        <div class="table-controls">
          <div class="control-item">
            Show
            <select v-model.number="perPage" @change="page=1;loadTugas()" class="mini-select">
              <option :value="10">10</option><option :value="25">25</option><option :value="50">50</option>
            </select>
            entries
          </div>
          <div class="control-item">
            Search:
            <input class="form-input mini-input" v-model="search" @input="page=1;loadTugas()" placeholder="Cari tugas..." />
          </div>
        </div>
      </div>

      <div class="table-wrapper">
        <table>
          <thead>
            <tr>
              <th>NO</th>
              <th>MATAKULIAH</th>
              <th>JUDUL TUGAS</th>
              <th>FILE TUGAS</th>
              <th>STATUS</th>
              <th>FILE TERKIRIM</th>
              <th>BATAS UPLOAD</th>
              <th>AKSI</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(t, i) in tugasList" :key="t.id">
              <td>{{ (page - 1) * perPage + i + 1 }}</td>
              <td>{{ t.kelas?.mata_kuliah?.nama || '-' }}</td>
              <td><strong>{{ t.judul }}</strong></td>
              <td>
                <a v-if="t.file_pendukung" :href="`http://localhost:8000/storage/${t.file_pendukung}`" target="_blank" class="btn btn-outline btn-sm" style="display:inline-flex;align-items:center;gap:4px;font-size:12px;">
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                  Download
                </a>
                <span v-else class="text-muted">-</span>
              </td>
              <td>
                <span class="badge" :class="getStatusClass(t)">{{ getStatusText(t) }}</span>
              </td>
              <td>
                <span v-if="t.submission?.file_path" class="badge badge-info">Ada</span>
                <span v-else class="text-muted">-</span>
              </td>
              <td>{{ formatDate(t.batas_upload) }}</td>
              <td>
                <button v-if="!t.submission" class="btn btn-primary btn-sm" @click="openUpload(t)">Upload</button>
                <span v-else class="badge badge-success">Selesai</span>
              </td>
            </tr>
            <tr v-if="tugasList.length === 0">
              <td colspan="8" class="empty-row">Tidak ada data tugas untuk ditampilkan</td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="table-bottom-bar">
        <span class="info-text">Showing {{ tugasList.length > 0 ? ((page-1)*perPage+1) : 0 }} to {{ Math.min(page*perPage, total) }} of {{ total }} entries</span>
        <div class="pagination">
          <button @click="page--;loadTugas()" :disabled="page<=1">Previous</button>
          <button @click="page++;loadTugas()" :disabled="page>=totalPages">Next</button>
        </div>
      </div>
    </div>

    <div v-if="showUploadModal" class="modal-overlay" @click.self="showUploadModal=false">
      <div class="modal-content">
        <div class="modal-header">
          <h3>Upload Tugas: {{ selectedTugas?.judul }}</h3>
          <button @click="showUploadModal=false" class="close-btn">&times;</button>
        </div>
        <div class="modal-body">
          <div class="form-group"><label>File</label><input type="file" @change="e => uploadFile = e.target.files[0]" /></div>
          <div class="form-group"><label>Catatan (opsional)</label><textarea class="form-textarea" v-model="uploadNote"></textarea></div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-outline" @click="showUploadModal=false">Batal</button>
          <button class="btn btn-primary" @click="doUpload" :disabled="uploading">{{ uploading ? 'Mengirim...' : 'Kirim' }}</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '../../api/axios.js'

const tugasList = ref([])
const kelasList = ref([])
const search = ref('')
const filterMK = ref('')
const page = ref(1)
const perPage = ref(10)
const total = ref(0)
const totalPages = ref(1)

const showUploadModal = ref(false)
const selectedTugas = ref(null)
const uploadFile = ref(null)
const uploadNote = ref('')
const uploading = ref(false)

async function loadTugas() {
  try {
    const params = { page: page.value, per_page: perPage.value }
    if (search.value) params.search = search.value
    if (filterMK.value) params.kelas_id = filterMK.value
    const r = await api.get('/mahasiswa/tugas', { params })
    tugasList.value = r.data.data || []
    total.value = r.data.total || 0
    totalPages.value = r.data.last_page || 1
  } catch (e) {
    console.error(e)
  }
}

async function loadKelas() {
  try {
    const r = await api.get('/mahasiswa/dashboard')
    kelasList.value = r.data.kelas || []
  } catch (e) {
    kelasList.value = []
  }
}

function getStatusClass(t) {
  if (t.submission) return 'badge-success'
  if (new Date(t.batas_upload) < new Date()) return 'badge-danger'
  return 'badge-warning'
}

function getStatusText(t) {
  if (t.submission) return 'Sudah Dikumpulkan'
  if (new Date(t.batas_upload) < new Date()) return 'Terlambat'
  return 'Belum Dikumpulkan'
}

function formatDate(d) {
  if (!d) return '-'
  return new Date(d).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' })
}

function openUpload(t) {
  selectedTugas.value = t
  uploadFile.value = null
  uploadNote.value = ''
  showUploadModal.value = true
}

async function doUpload() {
  if (!uploadFile.value) { alert('Pilih file terlebih dahulu'); return }
  uploading.value = true
  try {
    const fd = new FormData()
    fd.append('file', uploadFile.value)
    fd.append('catatan', uploadNote.value)
    await api.post(`/mahasiswa/tugas/${selectedTugas.value.id}/submit`, fd, { headers: { 'Content-Type': 'multipart/form-data' } })
    showUploadModal.value = false
    loadTugas()
  } catch (e) {
    alert(e.response?.data?.message || 'Gagal upload')
  } finally {
    uploading.value = false
  }
}

onMounted(() => { loadTugas(); loadKelas() })
</script>

<style scoped>
.tugas-page { max-width: 1300px; margin: 0 auto; }

.tugas-hero {
  background: linear-gradient(135deg, #eef2ff 0%, #fefce8 100%);
  border-radius: var(--radius-xl);
  padding: 40px;
  text-align: center;
  margin-bottom: 24px;
  border: 1px solid #e0e7ff;
}

.hero-icon {
  margin-bottom: 12px;
  color: var(--p-700);
}

.tugas-hero h1 {
  font-size: 28px;
  font-weight: 800;
  color: var(--text);
  margin-bottom: 4px;
}

.tugas-hero p {
  font-size: 14px;
  color: var(--text-light);
}

.tugas-filter {
  background: #fff;
  border-radius: var(--radius-xl);
  border: 1px solid var(--border);
  margin-bottom: 24px;
  overflow: hidden;
}

.filter-title {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 18px 24px;
  font-size: 16px;
  font-weight: 800;
  color: var(--text);
  border-bottom: 1px solid var(--border-light);
}

.filter-body-inner { padding: 20px 24px; }

.filter-field label {
  display: block;
  font-size: 13px;
  font-weight: 700;
  color: var(--text-secondary);
  margin-bottom: 6px;
}

.filter-field .form-select {
  max-width: 400px;
}

.tugas-table-card {
  background: #fff;
  border-radius: var(--radius-xl);
  border: 1px solid var(--border);
  overflow: hidden;
}

.table-top-bar {
  padding: 18px 24px;
  border-bottom: 1px solid var(--border-light);
  display: flex;
  align-items: center;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 16px;
}

.table-top-bar h3 {
  display: flex;
  align-items: center;
  gap: 10px;
  font-size: 16px;
  font-weight: 800;
  color: var(--text);
}

.table-controls {
  display: flex;
  align-items: center;
  gap: 20px;
  font-size: 13px;
  color: var(--text-secondary);
  font-weight: 500;
}

.mini-select {
  padding: 6px 10px;
  border: 1.5px solid var(--border);
  border-radius: var(--radius-sm);
  font-size: 13px;
  margin: 0 4px;
  background: #fff;
  outline: none;
  cursor: pointer;
}

.mini-input {
  width: 180px;
  padding: 8px 14px;
  font-size: 13px;
  display: inline-block;
  margin-left: 6px;
}

.empty-row {
  text-align: center;
  padding: 40px 16px;
  color: var(--text-light);
  font-size: 14px;
}

.text-muted { color: var(--text-light); }

.table-bottom-bar {
  padding: 14px 24px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  border-top: 1px solid var(--border-light);
  flex-wrap: wrap;
  gap: 12px;
}

.info-text { font-size: 13px; color: var(--text-secondary); }

.close-btn {
  background: none;
  border: none;
  font-size: 24px;
  cursor: pointer;
  color: var(--text-secondary);
  line-height: 1;
}

@media (max-width: 768px) {
  .tugas-hero { padding: 30px 20px; }
  .tugas-hero h1 { font-size: 22px; }
  .table-top-bar { flex-direction: column; align-items: flex-start; }
  .table-controls { flex-direction: column; align-items: flex-start; gap: 10px; }
  .mini-input { width: 100%; }
  .table-bottom-bar { flex-direction: column; align-items: flex-start; }
  .filter-field .form-select { max-width: 100%; }
}
</style>
