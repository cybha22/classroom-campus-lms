<template>
  <div>
    <div class="page-header"><h1>Dashboard Dosen</h1><p>{{ auth.user?.gelar ? auth.user.nama + ', ' + auth.user.gelar : auth.user?.nama }}</p></div>
    <div class="card">
      <div class="card-header"><h3>Kelas yang Diampu</h3></div>
      <div class="card-body">
        <div class="kelas-grid">
          <div v-for="k in kelasList" :key="k.id" class="kelas-card" @click="$router.push(`/dosen/kelas/${k.id}`)">
            <div class="kelas-banner" :style="{ background: colors[k.id % colors.length] }">
              <h2 style="font-size:32px; font-weight:700; color:#fff; display:flex; align-items:center; justify-content:center; height:100%; margin:0;">
                {{ k.mata_kuliah?.nama?.split(' ').map(w => w[0]).join('').substring(0,2).toUpperCase() }}
              </h2>
            </div>
            <h4>{{ k.mata_kuliah?.nama }}</h4>
            <div class="kelas-info">
              Kelas {{ k.kode_kelas }}<br/>
              {{ k.ruangan?.kode }} · {{ k.hari }}, {{ k.jam_mulai?.slice(0,5) }}-{{ k.jam_selesai?.slice(0,5) }}<br/>
              {{ k.mahasiswa_count || 0 }} mahasiswa
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '../../api/axios.js'
import { useAuthStore } from '../../stores/auth.js'
const auth = useAuthStore()
const kelasList = ref([])
const colors = ['linear-gradient(135deg,#6366f1,#8b5cf6)','linear-gradient(135deg,#0ea5e9,#06b6d4)','linear-gradient(135deg,#10b981,#34d399)','linear-gradient(135deg,#f59e0b,#fbbf24)']
onMounted(async () => { const r = await api.get('/dosen/dashboard'); kelasList.value = r.data.kelas || [] })
</script>
