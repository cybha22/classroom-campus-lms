<template>
  <div>
    <div class="page-header"><h1>Admin Dashboard</h1><p>Ringkasan sistem Classroom Campus</p></div>
    <div class="stats-grid">
      <div class="stat-card"><div class="stat-icon" style="background:#eef2ff;color:#6366f1"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div><div class="stat-value">{{ stats.mahasiswa }}</div><div class="stat-label">Mahasiswa</div></div>
      <div class="stat-card"><div class="stat-icon" style="background:#d1fae5;color:#10b981"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></div><div class="stat-value">{{ stats.dosen }}</div><div class="stat-label">Dosen</div></div>
      <div class="stat-card"><div class="stat-icon" style="background:#dbeafe;color:#3b82f6"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg></div><div class="stat-value">{{ stats.mk }}</div><div class="stat-label">Mata Kuliah</div></div>
      <div class="stat-card"><div class="stat-icon" style="background:#fef3c7;color:#f59e0b"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg></div><div class="stat-value">{{ stats.kelas }}</div><div class="stat-label">Kelas</div></div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import api from '../../api/axios.js'
const stats = reactive({ mahasiswa:0, dosen:0, mk:0, kelas:0 })
onMounted(async () => {
  const [m, d, mk, k] = await Promise.all([api.get('/admin/mahasiswa'), api.get('/admin/dosen'), api.get('/admin/mata-kuliah'), api.get('/admin/kelas')])
  stats.mahasiswa = m.data.total || m.data.data?.length || 0
  stats.dosen = d.data.total || d.data.data?.length || 0
  stats.mk = mk.data.total || mk.data.data?.length || 0
  stats.kelas = k.data.total || k.data.data?.length || 0
})
</script>
