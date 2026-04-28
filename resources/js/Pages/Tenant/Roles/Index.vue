<template>
  <div class="space-y-6">
    <!-- Page header -->
    <div class="flex items-center justify-between">
      <div>
        <h2 class="text-xl font-extrabold text-slate-900">Roles</h2>
        <p class="text-sm text-slate-400 mt-0.5">{{ roles.length }} role{{ roles.length !== 1 ? 's' : '' }}</p>
      </div>
      <button @click="router.visit('/dashboard/roles/create')"
        class="flex items-center gap-2 px-5 py-2.5 rounded-2xl text-white font-bold text-sm shadow-lg hover:shadow-violet-200 transition-all"
        style="background: linear-gradient(135deg, #8b5cf6, #6366f1)">
        <i class="pi pi-plus text-xs"></i>
        Add Role
      </button>
    </div>

    <!-- Flash messages -->
    <div v-if="$page.props.flash?.success"
      class="flex items-center gap-3 p-4 bg-emerald-50 border border-emerald-100 rounded-2xl">
      <i class="pi pi-check-circle text-emerald-500"></i>
      <p class="text-sm text-emerald-700 font-medium">{{ $page.props.flash.success }}</p>
    </div>
    <div v-if="$page.props.flash?.error"
      class="flex items-center gap-3 p-4 bg-red-50 border border-red-100 rounded-2xl">
      <i class="pi pi-exclamation-circle text-red-500"></i>
      <p class="text-sm text-red-700 font-medium">{{ $page.props.flash.error }}</p>
    </div>

    <RolesTable :roles="roles" />
  </div>
</template>

<script setup>
import { router } from '@inertiajs/vue3'
import TenantLayout from '../TenantLayout.vue'
import RolesTable from './RolesTable.vue'

defineOptions({
  layout: (h, page) => h(TenantLayout, { title: 'Roles' }, { default: () => page }),
})

defineProps({
  roles: { type: Array, required: true },
})
</script>

<style scoped></style>
