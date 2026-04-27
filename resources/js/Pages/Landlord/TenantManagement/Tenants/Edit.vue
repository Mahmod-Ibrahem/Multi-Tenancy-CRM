<template>
  <landlord-layout>
    <template #header>
      <h1 class="text-base font-bold text-slate-800">Edit Tenant</h1>
    </template>
    <div class="max-w-3xl mx-auto space-y-8 pb-24">

      <!-- Header -->
      <div class="flex items-center gap-5 mb-10">
        <button @click="router.visit(`/admin/tenants/${tenant.id}`)"
          class="w-12 h-12 rounded-2xl border-2 border-slate-100 flex items-center justify-center text-slate-400 hover:bg-slate-50 hover:text-slate-600 hover:border-slate-200 transition-all shadow-sm">
          <i class="pi pi-chevron-left text-sm"></i>
        </button>
        <div>
          <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Edit Tenant</h1>
          <p class="text-slate-400 text-sm mt-1">Update existing tenant details</p>
        </div>
      </div>

      <form @submit.prevent="handleSubmit" class="space-y-8">
        <TenantForm :form="form" :tenant="tenant" />
      </form>
    </div>
  </landlord-layout>
</template>

<script setup>
import { useForm, router } from '@inertiajs/vue3'
import LandlordLayout from '../../LandlordLayout.vue'
import TenantForm from './TenantForm.vue'

const props = defineProps({
  tenant: { type: Object, required: true }
})

const form = useForm({
  id: props.tenant.id ?? '',
  name: props.tenant.name ?? '',
  email: props.tenant.email ?? '',
  password: '',
  domain: props.tenant.domain ?? '',
  is_active: props.tenant.is_active ?? true,
  active_until: props.tenant.active_until ? props.tenant.active_until.split('T')[0] : '',
})

function handleSubmit() {
  form.put(`/admin/tenants/${props.tenant.id}`)
}
</script>

<style scoped>
</style>
