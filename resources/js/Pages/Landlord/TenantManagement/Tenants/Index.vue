<template>
  <landlord-layout>
    <template #header>
      <h1 class="text-base font-bold text-slate-800">Tenants</h1>
    </template>
    <div class="bg-white rounded-3xl overflow-hidden border border-slate-100 shadow-sm">

      <!-- Header -->
      <div class="p-6 border-b border-slate-50 flex items-center justify-between bg-slate-50/30">
        <div class="space-y-1">
          <h1 class="text-xl font-bold text-slate-800">Tenants</h1>
          <p class="text-slate-400 text-xs">Total of {{ tenants.meta?.total ?? 0 }} tenants in the system</p>
        </div>
        <button @click="router.visit('/admin/tenants/create')"
          class="px-5 py-2.5 rounded-xl text-white font-semibold text-sm transition-all flex items-center gap-2 shadow-md"
          style="background: linear-gradient(135deg, #8b5cf6, #ec4899)">
          <i class="pi pi-plus text-xs"></i>
          Add Tenant
        </button>
      </div>

      <!-- Table -->
      <div class="overflow-x-auto">
        <table class="w-full border-collapse">
          <thead>
            <tr class="border-b border-slate-100">
              <th class="px-6 py-4 text-left text-[11px] font-semibold text-slate-400 uppercase tracking-widest bg-slate-50/60">ID</th>
              <th class="px-6 py-4 text-left text-[11px] font-semibold text-slate-400 uppercase tracking-widest bg-slate-50/60">Name</th>
              <th class="px-6 py-4 text-left text-[11px] font-semibold text-slate-400 uppercase tracking-widest bg-slate-50/60 font-mono">Email</th>
              <th class="px-6 py-4 text-left text-[11px] font-semibold text-slate-400 uppercase tracking-widest bg-slate-50/60">Domain</th>
              <th class="px-6 py-4 text-left text-[11px] font-semibold text-slate-400 uppercase tracking-widest bg-slate-50/60">Status</th>
              <th class="px-6 py-4 text-left text-[11px] font-semibold text-slate-400 uppercase tracking-widest bg-slate-50/60">Active Until</th>
              <th class="px-6 py-4 text-center text-[11px] font-semibold text-slate-400 uppercase tracking-widest bg-slate-50/60">Actions</th>
            </tr>
          </thead>
          <tbody>

            <!-- Empty -->
            <tr v-if="!tenants.data?.length">
              <td colspan="7" class="py-20 text-center">
                <div class="flex flex-col items-center gap-3">
                  <div class="w-16 h-16 rounded-2xl bg-slate-100 flex items-center justify-center text-3xl text-slate-300">
                    <i class="pi pi-building"></i>
                  </div>
                  <p class="text-slate-500 font-medium">No tenants yet</p>
                </div>
              </td>
            </tr>

            <!-- Rows -->
            <tr v-for="tenant in tenants.data" :key="tenant.id"
              class="border-b border-slate-50 hover:bg-slate-50/70 transition-colors group">

              <!-- ID -->
              <td class="px-6 py-4">
                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-violet-50 text-violet-700 text-xs font-mono font-semibold border border-violet-100">
                  {{ tenant.id }}
                </span>
              </td>

              <!-- Name -->
              <td class="px-6 py-4">
                <div class="flex items-center gap-3">
                  <div class="w-9 h-9 rounded-xl flex items-center justify-center text-sm font-bold text-white shrink-0"
                    style="background: linear-gradient(135deg, #8b5cf6, #ec4899)">
                    {{ tenant.name?.charAt(0)?.toUpperCase() ?? '?' }}
                  </div>
                  <span class="font-semibold text-slate-800 text-sm">{{ tenant.name ?? '—' }}</span>
                </div>
              </td>

              <!-- Email -->
              <td class="px-6 py-4 text-sm text-slate-500 font-mono">{{ tenant.email ?? '—' }}</td>

              <!-- Domain -->
              <td class="px-6 py-4">
                <span v-if="tenant.domain"
                  class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-100 text-xs font-mono">
                  <i class="pi pi-globe text-[10px]"></i>
                  {{ tenant.domain }}
                </span>
                <span v-else class="text-slate-300 text-xs">—</span>
              </td>

              <!-- Status -->
              <td class="px-6 py-4">
                <span :class="statusBadgeClass(tenant)" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold">
                  <i class="pi text-[10px]" :class="tenant.is_usable ? 'pi-check-circle' : 'pi-times-circle'"></i>
                  {{ statusLabel(tenant) }}
                </span>
              </td>

              <!-- Active until -->
              <td class="px-6 py-4 text-xs font-mono"
                :class="tenant.is_expired ? 'text-red-400' : 'text-slate-400'">
                {{ tenant.active_until ? formatDate(tenant.active_until) : '∞' }}
              </td>

              <!-- Actions -->
              <td class="px-6 py-4">
                <div class="flex items-center justify-center gap-1">
                  <button @click="router.visit(`/admin/tenants/${tenant.id}`)"
                    v-tooltip.top="'View'"
                    class="w-8 h-8 rounded-xl flex items-center justify-center text-slate-400 hover:text-violet-600 hover:bg-violet-50 transition-all">
                    <i class="pi pi-eye text-xs"></i>
                  </button>
                  <button @click="router.visit(`/admin/tenants/${tenant.id}/edit`)"
                    v-tooltip.top="'Edit'"
                    class="w-8 h-8 rounded-xl flex items-center justify-center text-slate-400 hover:text-sky-600 hover:bg-sky-50 transition-all">
                    <i class="pi pi-pencil text-xs"></i>
                  </button>
                  <button @click="handleDelete(tenant)"
                    v-tooltip.top="'Delete'"
                    class="w-8 h-8 rounded-xl flex items-center justify-center text-slate-400 hover:text-red-600 hover:bg-red-50 transition-all">
                    <i class="pi pi-trash text-xs"></i>
                  </button>
                </div>
              </td>
            </tr>

          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div v-if="tenants.meta?.last_page > 1"
        class="flex items-center justify-between px-6 py-4 border-t border-slate-50 bg-slate-50/30">
        <p class="text-xs text-slate-400">
          Page {{ tenants.meta.current_page }} of {{ tenants.meta.last_page }}
          ({{ tenants.meta.total }} tenants)
        </p>
        <div class="flex items-center gap-1">
          <button v-for="link in tenants.meta.links" :key="link.label"
            @click="link.url && router.visit(link.url)"
            :disabled="!link.url"
            v-html="link.label"
            class="min-w-[32px] h-8 px-2 rounded-lg text-xs font-medium transition-all"
            :class="link.active
              ? 'bg-violet-600 text-white shadow-sm'
              : link.url
                ? 'text-slate-500 hover:bg-slate-100'
                : 'text-slate-300 cursor-not-allowed'" />
        </div>
      </div>

    </div>
  </landlord-layout>
</template>

<script setup>
import { router } from '@inertiajs/vue3'
import LandlordLayout from '../../LandlordLayout.vue'

defineProps({
  tenants: { type: Object, required: true },
})

function statusLabel(tenant) {
  if (tenant.is_expired) return 'Expired'
  if (!tenant.is_active) return 'Suspended'
  return 'Active'
}

function statusBadgeClass(tenant) {
  if (tenant.is_expired) return 'bg-orange-50 text-orange-600 border border-orange-100'
  if (!tenant.is_active) return 'bg-slate-100 text-slate-500 border border-slate-200'
  return 'bg-emerald-50 text-emerald-700 border border-emerald-100'
}

function formatDate(value) {
  if (!value) return '—'
  return new Date(value).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' })
}

function handleDelete(tenant) {
  if (!confirm(`Warning: Are you sure you want to permanently delete tenant "${tenant.name ?? tenant.id}"? All tenant data will be lost.`)) return

  router.delete(`/admin/tenants/${tenant.id}`, {
    onError: () => alert('Failed to delete tenant'),
  })
}
</script>

<style scoped>
</style>
