<template>
  <div class="max-w-3xl mx-auto space-y-4">
    <button @click="router.visit('/dashboard/users')"
      class="flex items-center gap-2 text-sm text-slate-500 hover:text-slate-800 transition-colors font-medium">
      <i class="pi pi-arrow-left text-xs"></i> Back to Users
    </button>

    <form @submit.prevent="submit">
      <UserForm :form="form" :roles="roles" :user="user" />
    </form>
  </div>
</template>

<script setup>
import { router, useForm } from '@inertiajs/vue3'
import TenantLayout from '../TenantLayout.vue'
import UserForm from './UserForm.vue'

defineOptions({
  layout: (h, page) => h(TenantLayout, { title: 'Edit User' }, { default: () => page }),
})

const props = defineProps({
  user:  { type: Object, required: true },
  roles: { type: Array, default: () => [] },
})

const form = useForm({
  name:     props.user.name,
  email:    props.user.email,
  password: '',
  role:     props.user.role ?? '',
})

function submit() {
  form.put(`/dashboard/users/${props.user.id}`)
}
</script>

<style scoped></style>
