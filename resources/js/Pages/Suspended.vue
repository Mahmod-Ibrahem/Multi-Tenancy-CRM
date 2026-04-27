<template>
  <div class="min-h-screen flex items-center justify-center bg-slate-50 px-6">
    <div class="max-w-lg w-full bg-white rounded-3xl border border-slate-100 shadow-xl p-10 text-center">
      <div class="w-20 h-20 mx-auto rounded-2xl flex items-center justify-center text-white text-3xl mb-6"
        :style="{ background: reason === 'expired' ? 'linear-gradient(135deg, #f97316, #ef4444)' : 'linear-gradient(135deg, #64748b, #475569)' }">
        <i :class="reason === 'expired' ? 'pi pi-clock' : 'pi pi-lock'"></i>
      </div>

      <h1 class="text-2xl font-extrabold text-slate-900 mb-2">
        {{ reason === 'expired' ? 'Subscription Expired' : 'Account Suspended' }}
      </h1>
      <p class="text-slate-500 text-sm leading-relaxed mb-6">
        {{ reason === 'expired'
          ? 'Your tenant subscription has expired. Please contact support to renew your plan.'
          : 'Access to this account has been suspended. Please contact support for more information.' }}
      </p>

      <div v-if="tenant" class="bg-slate-50 rounded-2xl p-5 text-left space-y-2 mb-6">
        <div class="flex justify-between text-xs">
          <span class="text-slate-400">Tenant</span>
          <span class="text-slate-700 font-mono">{{ tenant.name }}</span>
        </div>
        <div class="flex justify-between text-xs">
          <span class="text-slate-400">Email</span>
          <span class="text-slate-700 font-mono">{{ tenant.email }}</span>
        </div>
        <div v-if="tenant.active_until" class="flex justify-between text-xs">
          <span class="text-slate-400">Expiry Date</span>
          <span class="text-slate-700 font-mono">{{ formatDate(tenant.active_until) }}</span>
        </div>
      </div>

      <p class="text-xs text-slate-400">Status Code: 403</p>
    </div>
  </div>
</template>

<script setup>
defineProps({
  reason: { type: String, default: 'inactive' },
  tenant: { type: Object, default: null },
})

function formatDate(value) {
  if (!value) return '—'
  return new Date(value).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' })
}
</script>

<style scoped>
</style>
