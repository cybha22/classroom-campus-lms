<template>
  <div>
    <div class="page-header"><h1>Kelola Tahun Ajaran</h1></div>
    <div class="card">
      <div class="card-header"><h3>Data Tahun Ajaran</h3><button class="btn btn-primary" @click="openForm()">+ Tambah</button></div>
      <div class="card-body">
        <div class="table-wrapper">
          <table><thead><tr><th>Nama</th><th>Semester</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody><tr v-for="t in list" :key="t.id"><td>{{ t.nama }}</td><td>{{ t.semester }}</td>
              <td><span :class="'badge '+(t.is_aktif?'badge-success':'badge-secondary')">{{ t.is_aktif?'Aktif':'Non-aktif' }}</span></td>
              <td><button class="btn btn-outline btn-sm" @click="openForm(t)">Edit</button> <button class="btn btn-danger btn-sm" @click="del(t.id)">Hapus</button></td></tr></tbody>
          </table>
        </div>
      </div>
    </div>
    <div v-if="showModal" class="modal-overlay" @click.self="showModal=false">
      <div class="modal-content">
        <div class="modal-header"><h3>{{ editing?'Edit':'Tambah' }} Tahun Ajaran</h3><button @click="showModal=false" style="background:none;border:none;font-size:20px;cursor:pointer">✕</button></div>
        <div class="modal-body">
          <div class="form-group"><label>Nama</label><input class="form-input" v-model="form.nama" placeholder="2025/2026" /></div>
          <div class="form-group"><label>Semester</label><select class="form-select" v-model="form.semester"><option>Gasal</option><option>Genap</option></select></div>
          <div class="form-group"><label><input type="checkbox" v-model="form.is_aktif" /> Aktif</label></div>
        </div>
        <div class="modal-footer"><button class="btn btn-outline" @click="showModal=false">Batal</button><button class="btn btn-primary" @click="save">Simpan</button></div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import api from '../../api/axios.js'
const list = ref([]); const showModal = ref(false); const editing = ref(false)
const form = reactive({ id:null, nama:'', semester:'Gasal', is_aktif:false })
async function load() { const r = await api.get('/admin/tahun-ajaran'); list.value = r.data.data||[] }
function openForm(t) { editing.value = !!t; Object.assign(form, t||{id:null,nama:'',semester:'Gasal',is_aktif:false}); showModal.value = true }
async function save() { if(editing.value){await api.put(`/admin/tahun-ajaran/${form.id}`,form)}else{await api.post('/admin/tahun-ajaran',form)}; showModal.value=false; load() }
async function del(id) { if(!confirm('Hapus?'))return; await api.delete(`/admin/tahun-ajaran/${id}`); load() }
onMounted(load)
</script>
