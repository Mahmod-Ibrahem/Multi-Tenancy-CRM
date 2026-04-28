<template>
  <div class="space-y-6">
    <!-- Welcome banner -->
    <div class="rounded-[2rem] overflow-hidden shadow-sm"
      style="background: linear-gradient(135deg, #0891b2, #0d9488)">
      <div class="px-8 py-7 flex items-center justify-between">
        <div class="space-y-1">
          <p class="text-cyan-100 text-sm font-medium">Welcome back,</p>
          <h2 class="text-2xl font-extrabold text-white">{{ auth?.name }}</h2>
          <p class="text-cyan-200 text-xs font-mono">{{ auth?.roles?.[0] ?? 'Member' }}</p>
        </div>
        <div class="w-16 h-16 rounded-2xl bg-white/10 flex items-center justify-center">
          <i class="pi pi-home text-white text-2xl"></i>
        </div>
      </div>
    </div>

    <!-- Stats cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
      <div v-for="card in statCards" :key="card.label"
        class="bg-white rounded-[1.5rem] border border-slate-100 shadow-sm p-6 flex items-center gap-4">
        <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-white shrink-0"
          :style="`background: linear-gradient(135deg, ${card.from}, ${card.to})`">
          <i :class="['pi text-lg', card.icon]"></i>
        </div>
        <div>
          <p class="text-2xl font-extrabold text-slate-800">{{ card.value }}</p>
          <p class="text-xs text-slate-400 font-medium">{{ card.label }}</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'
import { usePage } from '@inertiajs/vue3'
import TenantLayout from './TenantLayout.vue'

defineOptions({
  layout: (h, page) => h(TenantLayout, { title: 'Dashboard' }, { default: () => page }),
})

const page = usePage()
const auth = computed(() => page.props.auth?.user)

const statCards = [
  { label: 'Total Users',  icon: 'pi-users',  value: '—', from: '#0891b2', to: '#0d9488' },
  { label: 'Active Roles', icon: 'pi-shield',  value: '—', from: '#8b5cf6', to: '#6366f1' },
  { label: 'Permissions',  icon: 'pi-lock',    value: '—', from: '#f59e0b', to: '#f97316' },
]
</script>

<style scoped></style>
