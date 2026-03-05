<template>
  <div>
    <div class="page-header"><h1>Profil Admin</h1></div>
    <div class="card">
      <div class="card-header"><h3>Informasi Akun</h3></div>
      <div class="card-body">
        <div v-if="msg" class="alert alert-success">{{ msg }}</div>
        <form @submit.prevent="update">
          <div class="form-group"><label>Nama</label><input class="form-input" v-model="form.nama" /></div>
          <div class="form-group"><label>Email</label><input class="form-input" v-model="form.email" type="email" /></div>
          <div class="form-group"><label>Password Baru (opsional)</label><input class="form-input" v-model="form.password" type="password" placeholder="Kosongkan jika tidak diubah" /></div>
          <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import api from '../../api/axios.js'
const msg=ref('');const form=reactive({nama:'',email:'',password:''})
async function load(){const r=await api.get('/admin/profil');form.nama=r.data.user.nama;form.email=r.data.user.email}
async function update(){const data={nama:form.nama,email:form.email};if(form.password)data.password=form.password;await api.put('/admin/profil',data);msg.value='Berhasil!';setTimeout(()=>msg.value='',3000)}
onMounted(load)
</script>
