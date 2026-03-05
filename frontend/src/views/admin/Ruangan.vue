<template>
  <div>
    <div class="page-header"><h1>Kelola Ruangan</h1></div>
    <div class="card">
      <div class="card-header"><h3>Data Ruangan</h3><button class="btn btn-primary" @click="openForm()">+ Tambah</button></div>
      <div class="card-body">
        <div class="table-wrapper">
          <table><thead><tr><th>Kode</th><th>Gedung</th><th>Aksi</th></tr></thead>
            <tbody><tr v-for="r in list" :key="r.id"><td>{{ r.kode }}</td><td>{{ r.gedung }}</td>
              <td><button class="btn btn-outline btn-sm" @click="openForm(r)">Edit</button> <button class="btn btn-danger btn-sm" @click="del(r.id)">Hapus</button></td></tr></tbody>
          </table>
        </div>
      </div>
    </div>
    <div v-if="showModal" class="modal-overlay" @click.self="showModal=false">
      <div class="modal-content">
        <div class="modal-header"><h3>{{ editing?'Edit':'Tambah' }} Ruangan</h3><button @click="showModal=false" style="background:none;border:none;font-size:20px;cursor:pointer">✕</button></div>
        <div class="modal-body">
          <div class="form-group"><label>Kode</label><input class="form-input" v-model="form.kode" /></div>
          <div class="form-group"><label>Gedung</label><input class="form-input" v-model="form.gedung" /></div>
        </div>
        <div class="modal-footer"><button class="btn btn-outline" @click="showModal=false">Batal</button><button class="btn btn-primary" @click="save">Simpan</button></div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import api from '../../api/axios.js'
const list=ref([]);const showModal=ref(false);const editing=ref(false)
const form=reactive({id:null,kode:'',gedung:''})
async function load(){const r=await api.get('/admin/ruangan');list.value=r.data.data||[]}
function openForm(r){editing.value=!!r;Object.assign(form,r||{id:null,kode:'',gedung:''});showModal.value=true}
async function save(){if(editing.value){await api.put(`/admin/ruangan/${form.id}`,form)}else{await api.post('/admin/ruangan',form)};showModal.value=false;load()}
async function del(id){if(!confirm('Hapus?'))return;await api.delete(`/admin/ruangan/${id}`);load()}
onMounted(load)
</script>
