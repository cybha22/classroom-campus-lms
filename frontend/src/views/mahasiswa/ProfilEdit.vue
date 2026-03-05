<template>
  <div>
    <div class="edit-profil-header">
      <h1>Edit Profil</h1>
    </div>

    <div class="edit-profil-card">
      <div v-if="success" class="alert-success-custom">{{ success }}</div>
      <div v-if="error" class="alert-error-custom">{{ error }}</div>

      <div class="edit-form-row">
        <div class="form-group">
          <label>Email *</label>
          <input class="form-input" v-model="form.email" type="email" />
        </div>
        <div class="form-group">
          <label>Nomor Telepon *</label>
          <input class="form-input" v-model="form.no_telp" />
        </div>
      </div>

      <div class="form-group">
        <label>Foto</label>
        <p class="foto-hint">* Ukuran file maksimal 8mb dan file yang diizinkan hanya JPG, JPEG dan PNG</p>
        <input type="file" accept="image/jpeg,image/jpg,image/png" @change="onFileChange" />
      </div>

      <div class="edit-form-actions">
        <button class="btn-simpan" @click="simpan" :disabled="saving">
          {{ saving ? 'Menyimpan...' : 'Simpan' }}
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import api from '../../api/axios.js'

const form = reactive({ email: '', no_telp: '' })
const foto = ref(null)
const saving = ref(false)
const success = ref('')
const error = ref('')

function onFileChange(e) {
  foto.value = e.target.files[0]
}

async function loadProfil() {
  try {
    const r = await api.get('/mahasiswa/profil')
    const data = r.data.user || r.data
    form.email = data.email || ''
    form.no_telp = data.no_telp || ''
  } catch (e) {
    console.error(e)
  }
}

async function simpan() {
  saving.value = true
  success.value = ''
  error.value = ''
  try {
    const formData = new FormData()
    formData.append('_method', 'PUT')
    formData.append('email', form.email)
    formData.append('no_telp', form.no_telp)
    if (foto.value) formData.append('foto', foto.value)
    await api.post('/mahasiswa/profil', formData, {
      headers: { 'Content-Type': 'multipart/form-data' }
    })
    success.value = 'Profil berhasil disimpan!'
  } catch (e) {
    error.value = e.response?.data?.message || 'Gagal menyimpan profil'
  } finally {
    saving.value = false
  }
}

onMounted(loadProfil)
</script>

<style scoped>
.edit-profil-header {
  background: linear-gradient(135deg, #c7d2fe, #e0e7ff, #fef9c3);
  border-radius: 14px;
  padding: 40px 30px;
  text-align: center;
  margin-bottom: 24px;
}

.edit-profil-header h1 {
  font-size: 28px;
  font-weight: 900;
  color: #1e293b;
}

.edit-profil-card {
  background: #fff;
  border-radius: 14px;
  border: 1px solid #e5e7eb;
  padding: 36px;
}

.edit-form-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 20px;
  margin-bottom: 20px;
}

.form-group {
  margin-bottom: 18px;
}

.form-group label {
  display: block;
  font-size: 14px;
  font-weight: 700;
  color: #1e293b;
  margin-bottom: 8px;
}

.foto-hint {
  color: #ef4444;
  font-size: 12px;
  margin-bottom: 8px;
}

.edit-form-actions {
  display: flex;
  justify-content: flex-end;
  margin-top: 20px;
}

.btn-simpan {
  padding: 12px 32px;
  background: linear-gradient(135deg, #8b5cf6, #7c3aed);
  color: #fff;
  border: none;
  border-radius: 10px;
  font-size: 14px;
  font-weight: 700;
  cursor: pointer;
  font-family: inherit;
  transition: all 0.2s;
}

.btn-simpan:hover:not(:disabled) {
  transform: translateY(-2px);
  box-shadow: 0 6px 16px rgba(139,92,246,0.3);
}

.btn-simpan:disabled { opacity: 0.6; cursor: not-allowed; }

.alert-success-custom {
  background: #d1fae5;
  border: 1px solid #a7f3d0;
  color: #065f46;
  padding: 12px 18px;
  border-radius: 8px;
  font-size: 14px;
  font-weight: 500;
  margin-bottom: 16px;
}

.alert-error-custom {
  background: #fee2e2;
  border: 1px solid #fecaca;
  color: #991b1b;
  padding: 12px 18px;
  border-radius: 8px;
  font-size: 14px;
  font-weight: 500;
  margin-bottom: 16px;
}
</style>
