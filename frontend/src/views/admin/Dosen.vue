<template>
  <div>
    <div class="page-header"><h1>Kelola Dosen</h1></div>
    <div class="card">
      <div class="card-header"><input class="form-input" style="width:250px" v-model="search" placeholder="Cari NIP/Nama..." @input="load" /><button class="btn btn-primary" @click="openForm()">+ Tambah</button></div>
      <div class="card-body">
        <div class="table-wrapper">
          <table><thead><tr><th>NIP</th><th>Nama</th><th>Gelar</th><th>Email</th><th>Aksi</th></tr></thead>
            <tbody><tr v-for="d in list" :key="d.nip"><td>{{ d.nip }}</td><td>{{ d.nama }}</td><td>{{ d.gelar }}</td><td>{{ d.email }}</td>
              <td><button class="btn btn-outline btn-sm" @click="openForm(d)">Edit</button> <button class="btn btn-danger btn-sm" @click="del(d.nip)">Hapus</button></td></tr></tbody>
          </table>
        </div>
        <div class="pagination" v-if="totalPages>1"><button @click="page--;load()" :disabled="page<=1">←</button><span style="font-size:13px">{{ page }}/{{ totalPages }}</span><button @click="page++;load()" :disabled="page>=totalPages">→</button></div>
      </div>
    </div>
    <div v-if="showModal" class="modal-overlay" @click.self="showModal=false">
      <div class="modal-content">
        <div class="modal-header"><h3>{{ editing?'Edit':'Tambah' }} Dosen</h3><button @click="showModal=false" style="background:none;border:none;font-size:20px;cursor:pointer">✕</button></div>
        <div class="modal-body">
          <div class="form-group"><label>NIP</label><input class="form-input" v-model="form.nip" :disabled="editing" /></div>
          <div class="form-group"><label>Nama</label><input class="form-input" v-model="form.nama" /></div>
          <div class="form-group"><label>Gelar</label><input class="form-input" v-model="form.gelar" /></div>
          <div class="form-group"><label>Email</label><input class="form-input" v-model="form.email" type="email" /></div>
          <div class="form-group" v-if="!editing"><label>Password</label><input class="form-input" v-model="form.password" type="password" /></div>
          <div class="form-group"><label>No. Telp</label><input class="form-input" v-model="form.no_telp" /></div>
        </div>
        <div class="modal-footer"><button class="btn btn-outline" @click="showModal=false">Batal</button><button class="btn btn-primary" @click="save">Simpan</button></div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import api from '../../api/axios.js'
const list = ref([]); const search = ref(''); const page = ref(1); const totalPages = ref(1); const showModal = ref(false); const editing = ref(false)
const form = reactive({ nip:'', nama:'', gelar:'', email:'', password:'', no_telp:'' })
async function load() { const r = await api.get('/admin/dosen', { params:{ search:search.value, page:page.value }}); list.value = r.data.data||[]; totalPages.value = r.data.last_page||1 }
function openForm(d) { editing.value = !!d; Object.assign(form, d||{nip:'',nama:'',gelar:'',email:'',password:'',no_telp:''}); showModal.value = true }
async function save() { const data = {...form}; if(!data.password) delete data.password; if(editing.value){await api.put(`/admin/dosen/${form.nip}`,data)}else{await api.post('/admin/dosen',data)}; showModal.value=false; load() }
async function del(nip) { if(!confirm('Hapus dosen ini?'))return; await api.delete(`/admin/dosen/${nip}`); load() }
onMounted(load)
</script>
