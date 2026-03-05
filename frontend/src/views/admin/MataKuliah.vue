<template>
  <div>
    <div class="page-header"><h1>Kelola Mata Kuliah</h1></div>
    <div class="card">
      <div class="card-header"><input class="form-input" style="width:250px" v-model="search" placeholder="Cari..." @input="load" /><button class="btn btn-primary" @click="openForm()">+ Tambah</button></div>
      <div class="card-body">
        <div class="table-wrapper">
          <table><thead><tr><th>Kode</th><th>Nama</th><th>SKS</th><th>Aksi</th></tr></thead>
            <tbody><tr v-for="m in list" :key="m.id"><td>{{ m.kode }}</td><td>{{ m.nama }}</td><td>{{ m.sks }}</td>
              <td><button class="btn btn-outline btn-sm" @click="openForm(m)">Edit</button> <button class="btn btn-danger btn-sm" @click="del(m.id)">Hapus</button></td></tr></tbody>
          </table>
        </div>
      </div>
    </div>
    <div v-if="showModal" class="modal-overlay" @click.self="showModal=false">
      <div class="modal-content">
        <div class="modal-header"><h3>{{ editing?'Edit':'Tambah' }} Mata Kuliah</h3><button @click="showModal=false" style="background:none;border:none;font-size:20px;cursor:pointer">✕</button></div>
        <div class="modal-body">
          <div class="form-group"><label>Kode</label><input class="form-input" v-model="form.kode" /></div>
          <div class="form-group"><label>Nama</label><input class="form-input" v-model="form.nama" /></div>
          <div class="form-group"><label>SKS</label><input class="form-input" type="number" v-model="form.sks" min="1" max="8" /></div>
        </div>
        <div class="modal-footer"><button class="btn btn-outline" @click="showModal=false">Batal</button><button class="btn btn-primary" @click="save">Simpan</button></div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import api from '../../api/axios.js'
const list = ref([]); const search = ref(''); const showModal = ref(false); const editing = ref(false)
const form = reactive({ id:null, kode:'', nama:'', sks:3 })
async function load() { const r = await api.get('/admin/mata-kuliah', { params:{ search:search.value }}); list.value = r.data.data||[] }
function openForm(m) { editing.value = !!m; Object.assign(form, m||{id:null,kode:'',nama:'',sks:3}); showModal.value = true }
async function save() { if(editing.value){await api.put(`/admin/mata-kuliah/${form.id}`,form)}else{await api.post('/admin/mata-kuliah',form)}; showModal.value=false; load() }
async function del(id) { if(!confirm('Hapus?'))return; await api.delete(`/admin/mata-kuliah/${id}`); load() }
onMounted(load)
</script>
