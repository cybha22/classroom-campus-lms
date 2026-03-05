<template>
  <div>
    <div class="page-header"><h1>Kelola Kelas</h1><p>{{ kelasInfo }}</p></div>
    <div class="tab-nav">
      <button class="tab-btn" :class="{active:tab==='presensi'}" @click="tab='presensi'">Presensi</button>
      <button class="tab-btn" :class="{active:tab==='silabus'}" @click="tab='silabus';loadSilabus()">Silabus</button>
      <button class="tab-btn" :class="{active:tab==='tugas'}" @click="tab='tugas';loadTugas()">Tugas</button>
      <button class="tab-btn" :class="{active:tab==='forum'}" @click="tab='forum';loadForum()">Forum</button>
      <button class="tab-btn" :class="{active:tab==='mahasiswa'}" @click="tab='mahasiswa';loadMhs()">Mahasiswa</button>
    </div>

    <div v-if="tab==='presensi'" class="card">
      <div class="card-header"><h3>Kelola Sesi Presensi</h3></div>
      <div class="card-body">
        <div v-for="week in pertemuanList" :key="week.minggu_ke" class="dosen-presensi-row" :class="dosenRowClass(week)">
          <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" :stroke="dosenIconColor(week)" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            <strong>Minggu Ke - {{ week.minggu_ke }}</strong>
            <span v-if="week.tanggal" style="font-size:12px;color:#64748b">{{ formatDate(week.tanggal) }}</span>
            <span v-if="week.batas_presensi && week.has_session" style="font-size:11px;color:#94a3b8">Batas: {{ formatDateTime(week.batas_presensi) }}</span>
          </div>
          <div style="display:flex;gap:8px;align-items:center;flex-shrink:0">
            <span v-if="week.has_session && week.is_open" class="badge badge-success">Open</span>
            <span v-else-if="week.has_session && !week.is_open" class="badge badge-danger">Closed</span>
            <button v-if="week.has_session && week.is_open" class="btn btn-danger btn-sm" @click="closePertemuan(week.id)">Tutup Sesi</button>
            <button v-if="!week.has_session" class="btn btn-primary btn-sm" @click="openSessionModal(week.minggu_ke)">Buka Sesi</button>
          </div>
        </div>
      </div>
    </div>

    <div v-if="showOpenModal" class="modal-overlay" @click.self="showOpenModal=false">
      <div class="modal-content">
        <div class="modal-header"><h3>Buka Sesi Presensi - Minggu {{ openForm.minggu_ke }}</h3><button @click="showOpenModal=false" style="background:none;border:none;font-size:20px;cursor:pointer">&#10005;</button></div>
        <div class="modal-body">
          <div class="form-group"><label>Tanggal</label><input class="form-input" type="date" v-model="openForm.tanggal" /></div>
          <div class="form-group"><label>Batas Waktu Presensi</label><input class="form-input" type="datetime-local" v-model="openForm.batas_presensi" /><small style="color:#64748b;font-size:11px;margin-top:4px;display:block">Sesi akan otomatis tertutup setelah waktu ini</small></div>
        </div>
        <div class="modal-footer"><button class="btn btn-outline" @click="showOpenModal=false">Batal</button><button class="btn btn-primary" @click="submitOpenSession">Buka Sesi</button></div>
      </div>
    </div>

    <div v-if="tab==='silabus'" class="card">
      <div class="card-header"><h3>Silabus & Materi</h3><button class="btn btn-primary btn-sm" @click="showSilabusForm=true">+ Tambah</button></div>
      <div class="card-body">
        <div v-for="s in silabusList" :key="s.id" style="padding:12px 0;border-bottom:1px solid var(--border)">
          <strong>Minggu {{ s.minggu_ke }}</strong> <span class="badge badge-secondary">{{ s.mode }}</span>
          <p v-if="s.capaian_pembelajaran" style="font-size:13px;margin-top:4px">{{ s.capaian_pembelajaran }}</p>
          <p v-if="s.rencana_pembelajaran" style="font-size:13px">{{ s.rencana_pembelajaran }}</p>
          <div style="margin-top:6px"><button class="btn btn-outline btn-sm" @click="uploadMateriFor=s.id;showUploadMateri=true">Upload Materi</button></div>
          <div v-if="s.materi?.length" style="margin-top:4px"><span v-for="m in s.materi" :key="m.id" class="badge badge-info" style="margin-right:4px">{{ m.nama_file }}</span></div>
        </div>
      </div>
    </div>

    <div v-if="tab==='tugas'" class="card">
      <div class="card-header"><h3>Daftar Tugas</h3><button class="btn btn-primary btn-sm" @click="showTugasForm=true">+ Buat Tugas</button></div>
      <div class="card-body">
        <div class="table-wrapper">
          <table><thead><tr><th>Judul</th><th>Jenis</th><th>Batas Upload</th><th>Aksi</th></tr></thead>
            <tbody><tr v-for="t in tugasList" :key="t.id"><td>{{ t.judul }}</td><td><span class="badge badge-info">{{ t.jenis }}</span></td><td>{{ t.batas_upload }}</td>
              <td><button class="btn btn-outline btn-sm" @click="viewSubmissions(t.id)">Lihat</button> <button class="btn btn-primary btn-sm" @click="openGrade(t)">Nilai</button></td></tr></tbody>
          </table>
        </div>
      </div>
    </div>

    <div v-if="tab==='forum'" class="card">
      <div class="card-header"><h3>Forum</h3></div>
      <div class="card-body">
        <div class="forum-compose" style="display:flex;align-items:center;gap:12px;margin-bottom:20px">
          <div class="forum-input-wrapper" style="position:relative;flex:1;display:flex;align-items:center;">
             <input class="form-input" style="padding-right:45px;width:100%" v-model="forumKonten" placeholder="Tulis pengumuman..." @keyup.enter="postForum" />
             <button class="btn-send-forum" @click="postForum" :disabled="!forumKonten.trim()">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                  <line x1="22" y1="2" x2="11" y2="13"></line>
                  <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                </svg>
             </button>
          </div>
        </div>
        <div v-for="p in forumPosts" :key="p.id" class="forum-post">
          <div class="forum-post-avatar">
             <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
          </div>
          <div class="forum-post-content">
            <div class="forum-post-time">{{ formatDateTime(p.created_at) }}</div>
            <strong>{{ p.author_nama }} <span v-if="p.user_type === 'dosen'" class="badge badge-info" style="font-size:10px;margin-left:4px;padding:2px 6px">Dosen</span></strong>
            <p>{{ p.konten }}</p>
          </div>
        </div>
      </div>
    </div>

    <div v-if="tab==='mahasiswa'" class="card">
      <div class="card-header"><h3>Daftar Mahasiswa</h3></div>
      <div class="card-body">
        <div class="table-wrapper">
          <table><thead><tr><th>NPM</th><th>Nama</th><th>Kontak</th></tr></thead>
            <tbody><tr v-for="m in mhsList" :key="m.npm"><td>{{ m.npm }}</td><td>{{ m.nama }}</td>
              <td><a v-if="m.no_telp" :href="'https://wa.me/'+m.no_telp.replace(/^0/,'62')" target="_blank" class="btn btn-success btn-sm">Hubungi</a></td></tr></tbody>
          </table>
        </div>
      </div>
    </div>

    <div v-if="showCreatePertemuan" class="modal-overlay" @click.self="showCreatePertemuan=false">
      <div class="modal-content">
        <div class="modal-header"><h3>Buka Sesi Presensi</h3><button @click="showCreatePertemuan=false" style="background:none;border:none;font-size:20px;cursor:pointer">✕</button></div>
        <div class="modal-body">
          <div class="form-group"><label>Minggu ke</label><input class="form-input" type="number" v-model="pertemuanForm.minggu_ke" min="1" max="16" /></div>
          <div class="form-group"><label>Tanggal</label><input class="form-input" type="date" v-model="pertemuanForm.tanggal" /></div>
          <div class="form-group"><label>Batas Presensi</label><input class="form-input" type="datetime-local" v-model="pertemuanForm.batas_presensi" /></div>
        </div>
        <div class="modal-footer"><button class="btn btn-outline" @click="showCreatePertemuan=false">Batal</button><button class="btn btn-primary" @click="createPertemuan">Buka Sesi</button></div>
      </div>
    </div>

    <div v-if="showSilabusForm" class="modal-overlay" @click.self="showSilabusForm=false">
      <div class="modal-content">
        <div class="modal-header"><h3>Tambah Silabus</h3><button @click="showSilabusForm=false" style="background:none;border:none;font-size:20px;cursor:pointer">✕</button></div>
        <div class="modal-body">
          <div class="form-group"><label>Minggu ke</label><input class="form-input" type="number" v-model="silabusForm.minggu_ke" min="1" max="16" /></div>
          <div class="form-group"><label>Capaian Pembelajaran</label><textarea class="form-textarea" v-model="silabusForm.capaian_pembelajaran"></textarea></div>
          <div class="form-group"><label>Rencana Pembelajaran</label><textarea class="form-textarea" v-model="silabusForm.rencana_pembelajaran"></textarea></div>
          <div class="form-group"><label>Mode</label><select class="form-select" v-model="silabusForm.mode"><option>Offline</option><option>Online</option><option>Hybrid</option></select></div>
          <div class="form-group"><label>File Materi (PDF/DOCX/PPT/Excel, opsional)</label><input class="form-input" type="file" accept=".pdf,.docx,.ppt,.pptx,.xls,.xlsx" @change="e=>silabusFile=e.target.files[0]" /></div>
        </div>
        <div class="modal-footer"><button class="btn btn-outline" @click="showSilabusForm=false">Batal</button><button class="btn btn-primary" @click="saveSilabus">Simpan</button></div>
      </div>
    </div>

    <div v-if="showTugasForm" class="modal-overlay" @click.self="showTugasForm=false">
      <div class="modal-content">
        <div class="modal-header"><h3>Buat Tugas</h3><button @click="showTugasForm=false" style="background:none;border:none;font-size:20px;cursor:pointer">✕</button></div>
        <div class="modal-body">
          <div class="form-group"><label>Judul</label><input class="form-input" v-model="tugasForm.judul" /></div>
          <div class="form-group"><label>Deskripsi</label><textarea class="form-textarea" v-model="tugasForm.deskripsi"></textarea></div>
          <div class="form-group"><label>Jenis</label><select class="form-select" v-model="tugasForm.jenis"><option>Tugas</option><option>Kuis</option><option>UTS</option><option>UAS</option></select></div>
          <div class="form-group"><label>Batas Upload</label><input class="form-input" type="datetime-local" v-model="tugasForm.batas_upload" /></div>
          <div class="form-group"><label>Batas Keterlambatan</label><input class="form-input" type="datetime-local" v-model="tugasForm.batas_keterlambatan" /></div>
          <div class="form-group"><label>File Pendukung (PDF/DOCX/Excel, maks 50MB)</label><input class="form-input" type="file" accept=".pdf,.docx,.xls,.xlsx" @change="e=>tugasFile=e.target.files[0]" /></div>
        </div>
        <div class="modal-footer"><button class="btn btn-outline" @click="showTugasForm=false">Batal</button><button class="btn btn-primary" @click="createTugas">Buat</button></div>
      </div>
    </div>

    <div v-if="showUploadMateri" class="modal-overlay" @click.self="showUploadMateri=false">
      <div class="modal-content">
        <div class="modal-header"><h3>Upload Materi</h3><button @click="showUploadMateri=false" style="background:none;border:none;font-size:20px;cursor:pointer">✕</button></div>
        <div class="modal-body"><div class="form-group"><label>File (PDF/DOCX/PPT/Excel, maks 50MB)</label><input class="form-input" type="file" accept=".pdf,.docx,.ppt,.pptx,.xls,.xlsx" @change="e=>materiFile=e.target.files[0]" /></div></div>
        <div class="modal-footer"><button class="btn btn-outline" @click="showUploadMateri=false">Batal</button><button class="btn btn-primary" @click="uploadMateri">Upload</button></div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted, computed } from 'vue'
import { useRoute } from 'vue-router'
import api from '../../api/axios.js'

const route = useRoute()
const kelasId = route.params.id
const tab = ref('presensi')
const kelasInfo = ref('')
const pertemuanList = ref([])
const silabusList = ref([])
const tugasList = ref([])
const forumPosts = ref([])
const forumKonten = ref('')
const mhsList = ref([])

const showCreatePertemuan = ref(false)
const showOpenModal = ref(false)
const showSilabusForm = ref(false)
const showTugasForm = ref(false)
const showUploadMateri = ref(false)
const uploadMateriFor = ref(null)
const materiFile = ref(null)
const tugasFile = ref(null)
const silabusFile = ref(null)

const pertemuanForm = reactive({ minggu_ke: 1, tanggal: '', batas_presensi: '' })
const openForm = reactive({ minggu_ke: 1, tanggal: '', batas_presensi: '' })
const silabusForm = reactive({ minggu_ke: 1, capaian_pembelajaran: '', rencana_pembelajaran: '', mode: 'Offline' })
const tugasForm = reactive({ judul: '', deskripsi: '', jenis: 'Tugas', batas_upload: '', batas_keterlambatan: '' })

function formatDate(d) {
  if (!d) return ''
  return new Date(d).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' })
}

function formatDateTime(d) {
  if (!d) return ''
  return new Date(d).toLocaleString('id-ID', { day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' })
}

function openSessionModal(mingguKe) {
  const now = new Date()
  const batas = new Date(now.getTime() + 2 * 60 * 60 * 1000)
  openForm.minggu_ke = mingguKe
  openForm.tanggal = now.toISOString().split('T')[0]
  openForm.batas_presensi = batas.toISOString().slice(0, 16)
  showOpenModal.value = true
}

async function submitOpenSession() {
  await api.post(`/dosen/kelas/${kelasId}/pertemuan`, {
    minggu_ke: openForm.minggu_ke,
    tanggal: openForm.tanggal,
    batas_presensi: openForm.batas_presensi || null,
  })
  showOpenModal.value = false
  loadPertemuan()
}

async function loadPertemuan() {
  try {
    const r = await api.get(`/dosen/kelas/${kelasId}/pertemuan`)
    pertemuanList.value = r.data.data || []
  } catch(e) { pertemuanList.value = [] }
}

async function createPertemuan() {
  await api.post(`/dosen/kelas/${kelasId}/pertemuan`, pertemuanForm)
  showCreatePertemuan.value = false
  loadPertemuan()
}

async function quickOpenSession(mingguKe) {
  const today = new Date().toISOString().split('T')[0]
  await api.post(`/dosen/kelas/${kelasId}/pertemuan`, { minggu_ke: mingguKe, tanggal: today })
  loadPertemuan()
}

async function closePertemuan(id) { await api.put(`/dosen/pertemuan/${id}/close`); loadPertemuan() }

function dosenRowClass(week) {
  if (week.has_session && week.is_open) return 'dosen-row-open'
  if (week.has_session && !week.is_open) return 'dosen-row-closed'
  return ''
}

function dosenIconColor(week) {
  if (week.has_session && week.is_open) return '#10b981'
  if (week.has_session && !week.is_open) return '#ef4444'
  return '#06b6d4'
}

async function loadSilabus() { const r = await api.get(`/dosen/kelas/${kelasId}/silabus`); silabusList.value = r.data.data || [] }
async function saveSilabus() {
  const fd = new FormData()
  fd.append('minggu_ke', silabusForm.minggu_ke)
  fd.append('capaian_pembelajaran', silabusForm.capaian_pembelajaran || '')
  fd.append('rencana_pembelajaran', silabusForm.rencana_pembelajaran || '')
  fd.append('mode', silabusForm.mode)
  if (silabusFile.value) fd.append('file', silabusFile.value)
  await api.post(`/dosen/kelas/${kelasId}/silabus`, fd, { headers: { 'Content-Type': 'multipart/form-data' } })
  showSilabusForm.value = false
  silabusFile.value = null
  loadSilabus()
}

async function uploadMateri() {
  if (!materiFile.value) return
  const fd = new FormData(); fd.append('file', materiFile.value)
  await api.post(`/dosen/silabus/${uploadMateriFor.value}/materi`, fd, { headers: { 'Content-Type': 'multipart/form-data' }})
  showUploadMateri.value = false; loadSilabus()
}

async function loadTugas() { const r = await api.get(`/dosen/kelas/${kelasId}/tugas`); tugasList.value = r.data.data || [] }
async function createTugas() {
  const fd = new FormData()
  fd.append('judul', tugasForm.judul)
  fd.append('deskripsi', tugasForm.deskripsi || '')
  fd.append('jenis', tugasForm.jenis)
  fd.append('batas_upload', tugasForm.batas_upload)
  if (tugasForm.batas_keterlambatan) fd.append('batas_keterlambatan', tugasForm.batas_keterlambatan)
  if (tugasFile.value) fd.append('file_pendukung', tugasFile.value)
  await api.post(`/dosen/kelas/${kelasId}/tugas`, fd, { headers: { 'Content-Type': 'multipart/form-data' } })
  showTugasForm.value = false
  tugasFile.value = null
  loadTugas()
}
async function viewSubmissions(id) { const r = await api.get(`/dosen/tugas/${id}/submissions`); alert(JSON.stringify(r.data.data?.map(s=>s.mahasiswa?.nama+': '+s.status), null, 2)) }
async function openGrade(t) { alert('Fitur grading untuk tugas: ' + t.judul) }

async function loadForum() { const r = await api.get(`/dosen/kelas/${kelasId}/forum`); forumPosts.value = r.data.data || [] }
async function postForum() { if (!forumKonten.value.trim()) return; await api.post(`/dosen/kelas/${kelasId}/forum`, { konten: forumKonten.value }); forumKonten.value = ''; loadForum() }

async function loadMhs() { const r = await api.get(`/dosen/kelas/${kelasId}/mahasiswa`); mhsList.value = r.data.mahasiswa || [] }

async function loadAll() {
  try {
    const [s, t, p] = await Promise.all([api.get(`/dosen/kelas/${kelasId}/silabus`), api.get(`/dosen/kelas/${kelasId}/tugas`), api.get(`/dosen/kelas/${kelasId}/pertemuan`)])
    silabusList.value = s.data.data || []; tugasList.value = t.data.data || []; pertemuanList.value = p.data.data || []
  } catch(e){}
}

onMounted(loadAll)
</script>

<style scoped>
.dosen-presensi-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 14px 20px;
  border: 1px solid #e5e7eb;
  border-radius: 10px;
  margin-bottom: 8px;
  transition: all 0.15s;
}
.dosen-presensi-row:hover { border-color: #c7d2fe; background: #fafaff; }
.dosen-row-open { border-color: #a7f3d0; background: #f0fdf4; }
.dosen-row-closed { border-color: #fecaca; background: #fef2f2; }

@media (max-width: 768px) {
  .dosen-presensi-row { flex-direction: column; align-items: flex-start; gap: 10px; }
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
.forum-post-content p { font-size: 14px; color: #4b5563; line-height: 1.5; white-space: pre-wrap; margin: 0; }
</style>

