<template>
  <div>
    <div class="page-header"><h1>Profil Dosen</h1></div>
    <div class="card">
      <div class="card-header"><h3>Informasi Pribadi</h3></div>
      <div class="card-body">
        <div v-if="msg" class="alert alert-success">{{ msg }}</div>
        <form @submit.prevent="update">
          <div class="form-group"><label>NIP</label><input class="form-input" :value="user?.nip" disabled /></div>
          <div class="form-group"><label>Nama</label><input class="form-input" :value="user?.nama" disabled /></div>
          <div class="form-group"><label>Email</label><input class="form-input" v-model="form.email" type="email" /></div>
          <div class="form-group"><label>No. Telepon</label><input class="form-input" v-model="form.no_telp" /></div>
          <div class="form-group"><label>Foto</label><input class="form-input" type="file" @change="e=>form.foto=e.target.files[0]" accept="image/*" /></div>
          <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import api from '../../api/axios.js'
const user = ref(null); const msg = ref(''); const form = reactive({ email:'', no_telp:'', foto:null })
async function load() { const r = await api.get('/dosen/profil'); user.value = r.data.user; form.email = user.value.email; form.no_telp = user.value.no_telp||'' }
async function update() { const fd = new FormData(); fd.append('email',form.email); fd.append('no_telp',form.no_telp); if(form.foto)fd.append('foto',form.foto); fd.append('_method','PUT'); await api.post('/dosen/profil',fd,{headers:{'Content-Type':'multipart/form-data'}}); msg.value='Berhasil!'; setTimeout(()=>msg.value='',3000); load() }
onMounted(load)
</script>
