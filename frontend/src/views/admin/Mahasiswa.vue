<template>
  <div>
    <div class="page-header"><h1>Kelola Mahasiswa</h1></div>
    <div class="card">
      <div class="card-header">
        <input class="form-input" style="width:250px" v-model="search" placeholder="Cari NPM/Nama..." @input="load" />
        <button class="btn btn-primary" @click="openForm()">+ Tambah</button>
      </div>
      <div class="card-body">
        <div class="table-wrapper">
          <table><thead><tr><th>NPM</th><th>Nama</th><th>Email</th><th>Prodi</th><th>Aksi</th></tr></thead>
            <tbody><tr v-for="m in list" :key="m.npm"><td>{{ m.npm }}</td><td>{{ m.nama }}</td><td>{{ m.email }}</td><td>{{ m.program_studi?.nama }}</td>
              <td><button class="btn btn-outline btn-sm" @click="openForm(m)">Edit</button> <button class="btn btn-danger btn-sm" @click="del(m.npm)">Hapus</button></td></tr></tbody>
          </table>
        </div>
        <div class="pagination" v-if="totalPages>1"><button @click="page--;load()" :disabled="page<=1">←</button><span style="font-size:13px">{{ page }}/{{ totalPages }}</span><button @click="page++;load()" :disabled="page>=totalPages">→</button></div>
      </div>
    </div>
    <div v-if="showModal" class="modal-overlay" @click.self="showModal=false">
      <div class="modal-content">
        <div class="modal-header"><h3>{{ editing?'Edit':'Tambah' }} Mahasiswa</h3><button @click="showModal=false" style="background:none;border:none;font-size:20px;cursor:pointer">✕</button></div>
        <div class="modal-body">
          <div class="form-group"><label>NPM</label><input class="form-input" v-model="form.npm" :disabled="editing" /></div>
          <div class="form-group"><label>Nama</label><input class="form-input" v-model="form.nama" /></div>
          <div class="form-group"><label>Email</label><input class="form-input" v-model="form.email" type="email" /></div>
          <div class="form-group" v-if="!editing"><label>Password</label><input class="form-input" v-model="form.password" type="password" /></div>
          <div class="form-group"><label>No. Telp</label><input class="form-input" v-model="form.no_telp" /></div>
          <div class="form-group"><label>Program Studi</label>
            <select class="form-select" v-model="form.prodi_id"><option :value="null">-</option><option v-for="p in prodiList" :key="p.id" :value="p.id">{{ p.nama }}</option></select>
          </div>
        </div>
        <div class="modal-footer"><button class="btn btn-outline" @click="showModal=false">Batal</button><button class="btn btn-primary" @click="save">Simpan</button></div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import api from '../../api/axios.js'
const list = ref([]); const search = ref(''); const page = ref(1); const totalPages = ref(1); const showModal = ref(false); const editing = ref(false); const prodiList = ref([])
const form = reactive({ npm:'', nama:'', email:'', password:'', no_telp:'', prodi_id:null })
async function load() { const r = await api.get('/admin/mahasiswa', { params:{ search:search.value, page:page.value }}); list.value = r.data.data||[]; totalPages.value = r.data.last_page||1 }
function openForm(m) { editing.value = !!m; Object.assign(form, m||{npm:'',nama:'',email:'',password:'',no_telp:'',prodi_id:null}); showModal.value = true }
async function save() { const data = {...form}; if(!data.password) delete data.password; if(editing.value){await api.put(`/admin/mahasiswa/${form.npm}`,data)}else{await api.post('/admin/mahasiswa',data)}; showModal.value=false; load() }
async function del(npm) { if(!confirm('Hapus mahasiswa ini?'))return; await api.delete(`/admin/mahasiswa/${npm}`); load() }
onMounted(async()=>{ load(); const r=await api.get('/admin/program-studi'); prodiList.value=r.data.data||[] })
</script>
