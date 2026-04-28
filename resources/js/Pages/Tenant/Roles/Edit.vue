<template>
  <div class="max-w-2xl mx-auto space-y-4">
    <button @click="router.visit('/dashboard/roles')"
      class="flex items-center gap-2 text-sm text-slate-500 hover:text-slate-800 transition-colors font-medium">
      <i class="pi pi-arrow-left text-xs"></i> Back to Roles
    </button>

    <form @submit.prevent="submit">
      <RoleForm :form="form" :permissions="permissions" :role="role" />
    </form>
  </div>
</template>

<script setup>
import { router, useForm } from '@inertiajs/vue3'
import TenantLayout from '../TenantLayout.vue'
import RoleForm from './RoleForm.vue'

defineOptions({
  layout: (h, page) => h(TenantLayout, { title: 'Edit Role' }, { default: () => page }),
})

const props = defineProps({
  role:        { type: Object, required: true },
  permissions: { type: Array, default: () => [] },
})

const form = useForm({
  name:        props.role.name,
  permissions: [...(props.role.permissions ?? [])],
})

function submit() {
  form.put(`/dashboard/roles/${props.role.id}`)
}
</script>

<style scoped></style>
