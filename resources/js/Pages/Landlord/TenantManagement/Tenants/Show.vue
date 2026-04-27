<template>
  <landlord-layout>
    <template #header>
      <h1 class="text-base font-bold text-slate-800">Tenant Details</h1>
    </template>
    <div class="max-w-4xl mx-auto space-y-6 pb-24">

      <!-- Header -->
      <div class="flex items-center gap-5">
        <button @click="router.visit('/admin/tenants')"
          class="w-12 h-12 rounded-2xl border-2 border-slate-100 flex items-center justify-center text-slate-400 hover:bg-slate-50 hover:text-slate-600 hover:border-slate-200 transition-all shadow-sm">
          <i class="pi pi-chevron-left text-sm"></i>
        </button>
        <div class="flex-1">
          <div class="flex items-center gap-3">
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">{{ tenant.name }}</h1>
            <span :class="statusBadgeClass" class="px-2.5 py-1 rounded-full text-xs font-bold">
              {{ statusLabel }}
            </span>
          </div>
          <p class="text-slate-400 text-sm mt-1 font-mono">{{ tenant.email }}</p>
        </div>
        <button @click="router.visit(`/admin/tenants/${tenant.id}/edit`)"
          class="flex items-center gap-2 px-5 py-2.5 rounded-2xl text-white text-sm font-bold shadow-md transition-all"
          style="background: linear-gradient(135deg, #3b82f6, #6366f1)">
          <i class="pi pi-pencil text-xs"></i>
          Edit
        </button>
      </div>

      <!-- Super-admin credentials (shown once after creation) -->
      <div v-if="$page.props.flash?.super_admin_credentials"
        class="bg-amber-50 border-2 border-amber-200 rounded-3xl p-6 space-y-3">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-2xl bg-amber-400 flex items-center justify-center text-white">
            <i class="pi pi-key text-sm"></i>
          </div>
          <div>
            <p class="text-sm font-bold text-amber-800">Primary Admin Credentials — Save them now</p>
            <p class="text-xs text-amber-600">These credentials will not be shown again</p>
          </div>
        </div>
        <div class="bg-white rounded-2xl p-4 space-y-2 font-mono text-sm">
          <div class="flex justify-between items-center">
            <span class="text-slate-400 text-xs">Email</span>
            <span class="text-slate-800 font-semibold select-all">
              {{ $page.props.flash.super_admin_credentials.email }}
            </span>
          </div>
          <div class="flex justify-between items-center">
            <span class="text-slate-400 text-xs">Password</span>
            <span class="text-slate-800 font-semibold select-all tracking-widest">
              {{ $page.props.flash.super_admin_credentials.password }}
            </span>
          </div>
        </div>
      </div>

      <!-- Info Card -->
      <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-xl shadow-indigo-200/20 overflow-hidden">
        <div class="px-8 py-6 border-b border-slate-50 flex items-center gap-5"
          style="background: linear-gradient(135deg, #eef2ff 0%, #e0e7ff 100%)">
          <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-xl font-bold text-white shadow-lg"
            style="background: linear-gradient(135deg, #6366f1, #8b5cf6)">
            {{ tenant.name?.charAt(0)?.toUpperCase() ?? '?' }}
          </div>
          <div class="flex-1">
            <h2 class="text-lg font-bold text-slate-900">{{ tenant.name }}</h2>
            <p class="text-slate-500 text-sm font-mono">{{ tenant.email }}</p>
          </div>
          <div class="bg-white/80 px-3 py-1.5 rounded-xl border border-indigo-100 text-[10px] font-mono font-bold text-indigo-700">
            ID: {{ tenant.id }}
          </div>
        </div>

        <div class="p-8 grid grid-cols-1 md:grid-cols-3 gap-6">

          <!-- ID -->
          <div class="space-y-1">
            <p class="text-xs text-slate-400">ID</p>
            <p class="font-mono font-semibold text-slate-700 text-sm">{{ tenant.id }}</p>
          </div>

          <!-- Domain -->
          <div class="space-y-1">
            <p class="text-xs text-slate-400">Domain</p>
            <span v-if="tenant.domain"
              class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-100 text-xs font-mono">
              <i class="pi pi-globe text-[10px]"></i>{{ tenant.domain }}
            </span>
            <p v-else class="text-slate-300 text-sm">—</p>
          </div>

          <!-- DB -->
          <div class="space-y-1">
            <p class="text-xs text-slate-400">Database</p>
            <span v-if="tenant.tenancy_db_name"
              class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-sky-50 text-sky-700 border border-sky-100 text-xs font-mono">
              <i class="pi pi-database text-[10px]"></i>{{ tenant.tenancy_db_name }}
            </span>
            <p v-else class="text-slate-300 text-sm">—</p>
          </div>

          <!-- Status -->
          <div class="space-y-1">
            <p class="text-xs text-slate-400">Status</p>
            <span :class="statusBadgeClass" class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-xs font-bold">
              <i class="pi text-[10px]" :class="tenant.is_usable ? 'pi-check-circle' : 'pi-times-circle'"></i>
              {{ statusLabel }}
            </span>
          </div>

          <!-- Active until -->
          <div class="space-y-1">
            <p class="text-xs text-slate-400">Active Until</p>
            <p class="font-mono text-slate-700 text-sm" :class="tenant.is_expired ? 'text-red-500' : ''">
              {{ tenant.active_until ? formatDate(tenant.active_until) : '∞ Permanent' }}
            </p>
          </div>

          <!-- Created at -->
          <div class="space-y-1">
            <p class="text-xs text-slate-400">Created At</p>
            <p class="font-mono text-slate-700 text-sm">{{ formatDate(tenant.created_at) }}</p>
          </div>

        </div>
      </div>

    </div>
  </landlord-layout>
</template>

<script setup>
import { computed } from 'vue'
import { router } from '@inertiajs/vue3'
import LandlordLayout from '../../LandlordLayout.vue'

const props = defineProps({
  tenant: { type: Object, required: true },
})

const statusLabel = computed(() => {
  if (props.tenant.is_expired) return 'Expired'
  if (!props.tenant.is_active) return 'Suspended'
  return 'Active'
})

const statusBadgeClass = computed(() => {
  if (props.tenant.is_expired) return 'bg-orange-50 text-orange-600 border border-orange-100'
  if (!props.tenant.is_active) return 'bg-slate-100 text-slate-500 border border-slate-200'
  return 'bg-emerald-50 text-emerald-700 border border-emerald-100'
})

function formatDate(value) {
  if (!value) return '—'
  return new Date(value).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' })
}
</script>

<style scoped>
</style>
