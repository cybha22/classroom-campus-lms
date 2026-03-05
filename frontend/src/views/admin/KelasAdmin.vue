<template>
  <div>
    <div class="page-header"><h1>Kelola Kelas & Plotting</h1></div>
    <div class="card">
      <div class="card-header"><h3>Data Kelas</h3><button class="btn btn-primary" @click="openForm()">+ Buat Kelas</button></div>
      <div class="card-body">
        <div class="table-wrapper">
          <table><thead><tr><th>Kode</th><th>Mata Kuliah</th><th>Dosen</th><th>Hari</th><th>Jam</th><th>Mahasiswa</th><th>Aksi</th></tr></thead>
            <tbody><tr v-for="k in list" :key="k.id"><td>{{ k.kode_kelas }}</td><td>{{ k.mata_kuliah?.nama }}</td><td>{{ k.dosen?.nama }}</td>
              <td>{{ k.hari }}</td><td>{{ k.jam_mulai?.slice(0,5) }}-{{ k.jam_selesai?.slice(0,5) }}</td><td>{{ k.mahasiswa_count }}</td>
              <td><button class="btn btn-outline btn-sm" @click="openForm(k)">Edit</button> <button class="btn btn-danger btn-sm" @click="del(k.id)">Hapus</button></td></tr></tbody>
          </table>
        </div>
      </div>
    </div>
    <div v-if="showModal" class="modal-overlay" @click.self="showModal=false">
      <div class="modal-content">
        <div class="modal-header"><h3>{{ editing?'Edit':'Buat' }} Kelas</h3><button @click="showModal=false" style="background:none;border:none;font-size:20px;cursor:pointer">✕</button></div>
        <div class="modal-body">
          <div class="form-group"><label>Kode Kelas</label><input class="form-input" v-model="form.kode_kelas" placeholder="A/B/C" /></div>
          <div class="form-group"><label>Mata Kuliah</label><select class="form-select" v-model="form.mata_kuliah_id"><option v-for="m in mkList" :key="m.id" :value="m.id">{{ m.kode }} - {{ m.nama }}</option></select></div>
          <div class="form-group"><label>Dosen</label><select class="form-select" v-model="form.dosen_nip"><option v-for="d in dosenList" :key="d.nip" :value="d.nip">{{ d.nama }}</option></select></div>
          <div class="form-group"><label>Tahun Ajaran</label><select class="form-select" v-model="form.tahun_ajaran_id"><option v-for="t in taList" :key="t.id" :value="t.id">{{ t.nama }} {{ t.semester }}</option></select></div>
          <div class="form-group"><label>Ruangan</label><select class="form-select" v-model="form.ruangan_id"><option :value="null">-</option><option v-for="r in ruanganList" :key="r.id" :value="r.id">{{ r.kode }} ({{ r.gedung }})</option></select></div>
          <div class="form-group"><label>Hari</label><select class="form-select" v-model="form.hari"><option v-for="h in ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu']" :key="h">{{ h }}</option></select></div>
          <div class="form-group"><label>Jam Mulai</label><input class="form-input" type="time" v-model="form.jam_mulai" /></div>
          <div class="form-group"><label>Jam Selesai</label><input class="form-input" type="time" v-model="form.jam_selesai" /></div>
          <div class="form-group"><label>Kapasitas</label><input class="form-input" type="number" v-model="form.kapasitas" /></div>
          <div class="form-group"><label>Jumlah Minggu</label><input class="form-input" type="number" v-model="form.jumlah_minggu" min="1" max="32" /></div>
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
const mkList=ref([]);const dosenList=ref([]);const taList=ref([]);const ruanganList=ref([])
const form=reactive({id:null,kode_kelas:'',mata_kuliah_id:null,dosen_nip:'',tahun_ajaran_id:null,ruangan_id:null,hari:'Senin',jam_mulai:'08:00',jam_selesai:'10:30',kapasitas:40,jumlah_minggu:16})
async function load(){const r=await api.get('/admin/kelas');list.value=r.data.data||[]}
function openForm(k){editing.value=!!k;Object.assign(form,k||{id:null,kode_kelas:'',mata_kuliah_id:null,dosen_nip:'',tahun_ajaran_id:null,ruangan_id:null,hari:'Senin',jam_mulai:'08:00',jam_selesai:'10:30',kapasitas:40,jumlah_minggu:16});showModal.value=true}
async function save(){if(editing.value){await api.put(`/admin/kelas/${form.id}`,form)}else{await api.post('/admin/kelas',form)};showModal.value=false;load()}
async function del(id){if(!confirm('Hapus kelas?'))return;await api.delete(`/admin/kelas/${id}`);load()}
onMounted(async()=>{load();const[m,d,t,r]=await Promise.all([api.get('/admin/mata-kuliah'),api.get('/admin/dosen'),api.get('/admin/tahun-ajaran'),api.get('/admin/ruangan')]);mkList.value=m.data.data||[];dosenList.value=d.data.data||[];taList.value=t.data.data||[];ruanganList.value=r.data.data||[]})
</script>
