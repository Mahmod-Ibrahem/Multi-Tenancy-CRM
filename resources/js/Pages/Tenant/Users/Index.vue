<template>
  <div class="space-y-6">
    <!-- Page header -->
    <div class="flex items-center justify-between">
      <div>
        <h2 class="text-xl font-extrabold text-slate-900">Team Members</h2>
        <p class="text-sm text-slate-400 mt-0.5">{{ users.total }} user{{ users.total !== 1 ? 's' : '' }}</p>
      </div>
      <button @click="router.visit('/dashboard/users/create')"
        class="flex items-center gap-2 px-5 py-2.5 rounded-2xl text-white font-bold text-sm shadow-lg hover:shadow-cyan-200 transition-all"
        style="background: linear-gradient(135deg, #0891b2, #0d9488)">
        <i class="pi pi-plus text-xs"></i>
        Add User
      </button>
    </div>

    <!-- Flash messages -->
    <div v-if="$page.props.flash?.success"
      class="flex items-center gap-3 p-4 bg-emerald-50 border border-emerald-100 rounded-2xl">
      <i class="pi pi-check-circle text-emerald-500"></i>
      <p class="text-sm text-emerald-700 font-medium">{{ $page.props.flash.success }}</p>
    </div>

    <UsersTable :users="users" />
  </div>
</template>

<script setup>
import { router } from '@inertiajs/vue3'
import TenantLayout from '../TenantLayout.vue'
import UsersTable from './UsersTable.vue'

defineOptions({
  layout: (h, page) => h(TenantLayout, { title: 'Users' }, { default: () => page }),
})

defineProps({
  users: { type: Object, required: true },
})
</script>

<style scoped></style>
