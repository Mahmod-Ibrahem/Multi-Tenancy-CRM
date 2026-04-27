<template>
  <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-xl overflow-hidden">
    <!-- Section Header -->
    <div class="px-8 py-6 border-b border-slate-50 flex items-center justify-between"
      :style="{ background: isEditing ? 'linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%)' : 'linear-gradient(135deg, #f5f3ff 0%, #ede9fe 100%)' }">
      <div class="flex items-center gap-5">
        <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-white shadow-lg"
          :class="isEditing ? 'bg-sky-600' : 'bg-violet-600'">
          <i class="pi text-lg" :class="isEditing ? 'pi-pencil' : 'pi-building'"></i>
        </div>
        <div>
          <h2 class="text-lg font-bold text-slate-900 m-0">{{ isEditing ? 'Edit Tenant Profile' : 'Tenant Profile' }}</h2>
          <p class="text-slate-500 text-xs m-0 font-mono uppercase tracking-widest">
            {{ isEditing ? 'Update Tenant Profile' : 'Tenant Identity & Access' }}
          </p>
        </div>
      </div>
      <div v-if="isEditing" v-tooltip.right="'Unique Tenant ID'"
        class="bg-white/80 px-3 py-1.5 rounded-xl border border-sky-100 text-[10px] font-mono font-bold text-sky-700">
        ID: {{ tenant.id }}
      </div>
    </div>

    <!-- Errors -->
    <div v-if="Object.keys(form.errors).length > 0"
      class="mx-8 mt-8 p-5 bg-red-50 border border-red-100 rounded-3xl">
      <div class="flex items-start gap-3">
        <div class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center shrink-0">
          <i class="pi pi-exclamation-circle text-red-500 text-sm"></i>
        </div>
        <div class="space-y-1">
          <p class="text-sm font-bold text-red-700">Please fix the following errors:</p>
          <ul class="text-xs text-red-600 list-disc list-inside opacity-80">
            <li v-for="(msg, field) in form.errors" :key="field">{{ msg }}</li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Fields -->
    <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-8">

      <!-- ID -->
      <div class="space-y-2">
        <label class="flex items-center gap-2 text-sm font-bold text-slate-700">
          <span class="w-1.5 h-1.5 rounded-full" :class="isEditing ? 'bg-sky-400' : 'bg-violet-400'"></span>
          ID  <span class="text-red-500 font-bold">*</span>
        </label>
        <div class="relative group">
          <i class="pi pi-tag absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
          <input v-model="form.id" type="text" placeholder="acme-corp"
            :disabled="isEditing"
            class="w-full pl-11 pr-4 py-3.5 rounded-2xl border-2 text-sm transition-all outline-none font-mono"
            :class="[
              form.errors.id ? 'border-red-200 bg-red-50/30' : 'border-slate-100 bg-slate-50/30',
              isEditing ? 'opacity-60 cursor-not-allowed' : 'focus:border-violet-500 focus:ring-4 focus:ring-violet-50'
            ]" />
        </div>
        <p v-if="!isEditing" class="text-[11px] text-slate-400">Lowercase, numbers, and dashes only</p>
      </div>

      <!-- Domain -->
      <div class="space-y-2">
        <label class="flex items-center gap-2 text-sm font-bold text-slate-700">
          <span class="w-1.5 h-1.5 rounded-full" :class="isEditing ? 'bg-sky-400' : 'bg-violet-400'"></span>
          Domain <span class="text-red-500 font-bold">*</span>
        </label>
        <div class="relative group">
          <i class="pi pi-globe absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
          <input v-model="form.domain" type="text" placeholder="acme.yourdomain.com"
            class="w-full pl-11 pr-4 py-3.5 rounded-2xl border-2 text-sm transition-all outline-none font-mono"
            :class="[
              form.errors.domain ? 'border-red-200 bg-red-50/30' : 'border-slate-100 bg-slate-50/30',
              isEditing ? 'focus:border-sky-500 focus:ring-4 focus:ring-sky-50' : 'focus:border-violet-500 focus:ring-4 focus:ring-violet-50'
            ]" />
        </div>
        <p v-if="form.errors.domain" class="text-xs text-red-500 font-medium flex items-center gap-1">
          <i class="pi pi-exclamation-circle text-[10px]"></i> {{ form.errors.domain }}
        </p>
      </div>

      <!-- Name -->
      <div class="space-y-2">
        <label class="flex items-center gap-2 text-sm font-bold text-slate-700">
          <span class="w-1.5 h-1.5 rounded-full" :class="isEditing ? 'bg-sky-400' : 'bg-violet-400'"></span>
          Name <span class="text-red-500 font-bold">*</span>
        </label>
        <div class="relative group">
          <i class="pi pi-id-card absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
          <input v-model="form.name" type="text" placeholder="ACME Corp"
            class="w-full pl-11 pr-4 py-3.5 rounded-2xl border-2 text-sm transition-all outline-none"
            :class="[
              form.errors.name ? 'border-red-200 bg-red-50/30' : 'border-slate-100 bg-slate-50/30',
              isEditing ? 'focus:border-sky-500 focus:ring-4 focus:ring-sky-50' : 'focus:border-violet-500 focus:ring-4 focus:ring-violet-50'
            ]" />
        </div>
        <p v-if="form.errors.name" class="text-xs text-red-500 font-medium flex items-center gap-1">
          <i class="pi pi-exclamation-circle text-[10px]"></i> {{ form.errors.name }}
        </p>
      </div>

      <!-- Email -->
      <div class="space-y-2">
        <label class="flex items-center gap-2 text-sm font-bold text-slate-700">
          <span class="w-1.5 h-1.5 rounded-full" :class="isEditing ? 'bg-sky-400' : 'bg-violet-400'"></span>
          Email <span class="text-red-500 font-bold">*</span>
        </label>
        <div class="relative group">
          <i class="pi pi-envelope absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
          <input v-model="form.email" type="email" placeholder="admin@acme.com"
            class="w-full pl-11 pr-4 py-3.5 rounded-2xl border-2 text-sm transition-all outline-none"
            :class="[
              form.errors.email ? 'border-red-200 bg-red-50/30' : 'border-slate-100 bg-slate-50/30',
              isEditing ? 'focus:border-sky-500 focus:ring-4 focus:ring-sky-50' : 'focus:border-violet-500 focus:ring-4 focus:ring-violet-50'
            ]" />
        </div>
        <p v-if="form.errors.email" class="text-xs text-red-500 font-medium flex items-center gap-1">
          <i class="pi pi-exclamation-circle text-[10px]"></i> {{ form.errors.email }}
        </p>
        <p v-if="!isEditing" class="text-[11px] text-slate-400">Used to create the primary tenant admin account</p>
      </div>

      <!-- Password -->
      <div class="space-y-2">
        <label class="flex items-center gap-2 text-sm font-bold text-slate-700">
          <span class="w-1.5 h-1.5 rounded-full" :class="isEditing ? 'bg-sky-400' : 'bg-violet-400'"></span>
          Password <span v-if="!isEditing" class="text-red-500 font-bold">*</span>
        </label>
        <div class="relative group">
          <i class="pi pi-lock absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
          <input
            v-model="form.password"
            :type="showPassword ? 'text' : 'password'"
            :placeholder="isEditing ? 'Leave blank to keep current password' : '••••••••'"
            autocomplete="new-password"
            class="w-full pl-11 pr-12 py-3.5 rounded-2xl border-2 text-sm transition-all outline-none font-mono"
            :class="[
              form.errors.password ? 'border-red-200 bg-red-50/30' : 'border-slate-100 bg-slate-50/30',
              isEditing ? 'focus:border-sky-500 focus:ring-4 focus:ring-sky-50' : 'focus:border-violet-500 focus:ring-4 focus:ring-violet-50'
            ]"
          />
          <button type="button" @click="showPassword = !showPassword"
            class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-300 hover:text-slate-500 transition-colors">
            <i :class="showPassword ? 'pi pi-eye-slash' : 'pi pi-eye'"></i>
          </button>
        </div>
        <p v-if="form.errors.password" class="text-xs text-red-500 font-medium flex items-center gap-1">
          <i class="pi pi-exclamation-circle text-[10px]"></i> {{ form.errors.password }}
        </p>
        <p v-if="isEditing" class="text-[11px] text-slate-400">Leave blank to keep the current password unchanged</p>
      </div>

      <!-- Active until -->
      <div class="space-y-2">
        <label class="flex items-center gap-2 text-sm font-bold text-slate-700">
          <span class="w-1.5 h-1.5 rounded-full" :class="isEditing ? 'bg-sky-400' : 'bg-violet-400'"></span>
          Active Until
        </label>
        <div class="relative group">
          <i class="pi pi-calendar absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
          <input v-model="form.active_until" type="date"
            class="w-full pl-11 pr-4 py-3.5 rounded-2xl border-2 text-sm transition-all outline-none font-mono"
            :class="[
              form.errors.active_until ? 'border-red-200 bg-red-50/30' : 'border-slate-100 bg-slate-50/30',
              isEditing ? 'focus:border-sky-500 focus:ring-4 focus:ring-sky-50' : 'focus:border-violet-500 focus:ring-4 focus:ring-violet-50'
            ]" />
        </div>
        <p v-if="form.errors.active_until" class="text-xs text-red-500 font-medium flex items-center gap-1">
          <i class="pi pi-exclamation-circle text-[10px]"></i> {{ form.errors.active_until }}
        </p>
        <p class="text-[11px] text-slate-400">Leave blank for a permanent subscription</p>
      </div>

      <!-- Is active toggle -->
      <div class="space-y-2">
        <label class="flex items-center gap-2 text-sm font-bold text-slate-700">
          <span class="w-1.5 h-1.5 rounded-full" :class="isEditing ? 'bg-sky-400' : 'bg-violet-400'"></span>
          Status
        </label>
        <label
          class="flex items-center justify-between gap-4 px-4 py-3.5 rounded-2xl border-2 border-slate-100 bg-slate-50/30 cursor-pointer hover:bg-slate-50 transition-all">
          <span class="text-sm font-medium" :class="form.is_active ? 'text-emerald-700' : 'text-slate-500'">
            {{ form.is_active ? 'Active' : 'Suspended' }}
          </span>
          <input v-model="form.is_active" type="checkbox" class="sr-only peer" />
          <span class="relative w-12 h-6 bg-slate-200 rounded-full peer-checked:bg-emerald-500 transition-all">
            <span class="absolute top-0.5 left-0.5 w-5 h-5 bg-white rounded-full shadow-sm transition-all"
              :class="form.is_active ? 'translate-x-6' : ''"></span>
          </span>
        </label>
      </div>

    </div>

    <!-- Footer -->
    <div class="px-8 py-6 bg-slate-50/50 border-t border-slate-50 flex justify-end gap-3">
      <button type="button" @click="cancel"
        class="px-8 py-3 rounded-2xl border-2 border-slate-100 text-slate-500 font-bold text-sm hover:bg-slate-100 transition-all">
        Cancel
      </button>
      <button type="submit" :disabled="form.processing"
        class="flex items-center gap-2 px-10 py-3 rounded-2xl text-white font-bold text-sm transition-all shadow-lg disabled:opacity-70"
        :class="isEditing ? 'hover:shadow-sky-200' : 'hover:shadow-violet-200'"
        :style="{ background: isEditing ? 'linear-gradient(135deg, #3b82f6, #6366f1)' : 'linear-gradient(135deg, #8b5cf6, #ec4899)' }">
        <i class="pi" :class="form.processing ? 'pi-spinner animate-spin' : (isEditing ? 'pi-check-circle' : 'pi-building')"></i>
        {{ form.processing ? 'Saving...' : (isEditing ? 'Update Data' : 'Create Tenant') }}
      </button>
    </div>
  </div>
</template>

<script setup>
import { computed, ref } from 'vue';
import { router } from '@inertiajs/vue3';

const props = defineProps({
  form: { type: Object, required: true },
  tenant: { type: Object, default: null },
});

const isEditing = computed(() => !!props.tenant);
const showPassword = ref(false);

function cancel() {
  if (isEditing.value) {
    router.visit(`/admin/tenants/${props.tenant.id}`);
  } else {
    router.visit('/admin/tenants');
  }
}
</script>

<style scoped>
</style>
