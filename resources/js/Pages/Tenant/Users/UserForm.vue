<template>
  <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-xl overflow-hidden">

    <!-- Section Header -->
    <div class="px-8 py-6 border-b border-slate-50 flex items-center gap-5"
      :style="isEditing
        ? 'background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%)'
        : 'background: linear-gradient(135deg, #ecfeff 0%, #cffafe 100%)'">
      <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-white shadow-lg"
        :style="isEditing
          ? 'background: linear-gradient(135deg, #3b82f6, #6366f1)'
          : 'background: linear-gradient(135deg, #0891b2, #0d9488)'">
        <i class="pi text-lg" :class="isEditing ? 'pi-user-edit' : 'pi-user-plus'"></i>
      </div>
      <div>
        <h2 class="text-lg font-bold text-slate-900 m-0">{{ isEditing ? 'Edit User' : 'New User' }}</h2>
        <p class="text-slate-500 text-xs m-0 font-mono uppercase tracking-widest">
          {{ isEditing ? 'Update user details' : 'Create a new team member' }}
        </p>
      </div>
    </div>

    <!-- Errors -->
    <div v-if="Object.keys(form.errors).length > 0" class="mx-8 mt-8 p-5 bg-red-50 border border-red-100 rounded-3xl">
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

      <!-- Name -->
      <div class="space-y-2">
        <label class="flex items-center gap-2 text-sm font-bold text-slate-700">
          <span class="w-1.5 h-1.5 rounded-full" :class="isEditing ? 'bg-sky-400' : 'bg-cyan-400'"></span>
          Name <span class="text-red-500">*</span>
        </label>
        <div class="relative">
          <i class="pi pi-user absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
          <input v-model="form.name" type="text" placeholder="Full name"
            class="w-full pl-11 pr-4 py-3.5 rounded-2xl border-2 text-sm transition-all outline-none"
            :class="[
              form.errors.name ? 'border-red-200 bg-red-50/30' : 'border-slate-100 bg-slate-50/30',
              isEditing ? 'focus:border-sky-500 focus:ring-4 focus:ring-sky-50' : 'focus:border-cyan-500 focus:ring-4 focus:ring-cyan-50'
            ]" />
        </div>
        <p v-if="form.errors.name" class="text-xs text-red-500 flex items-center gap-1">
          <i class="pi pi-exclamation-circle text-[10px]"></i> {{ form.errors.name }}
        </p>
      </div>

      <!-- Email -->
      <div class="space-y-2">
        <label class="flex items-center gap-2 text-sm font-bold text-slate-700">
          <span class="w-1.5 h-1.5 rounded-full" :class="isEditing ? 'bg-sky-400' : 'bg-cyan-400'"></span>
          Email <span class="text-red-500">*</span>
        </label>
        <div class="relative">
          <i class="pi pi-envelope absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
          <input v-model="form.email" type="email" placeholder="user@example.com"
            class="w-full pl-11 pr-4 py-3.5 rounded-2xl border-2 text-sm transition-all outline-none font-mono"
            :class="[
              form.errors.email ? 'border-red-200 bg-red-50/30' : 'border-slate-100 bg-slate-50/30',
              isEditing ? 'focus:border-sky-500 focus:ring-4 focus:ring-sky-50' : 'focus:border-cyan-500 focus:ring-4 focus:ring-cyan-50'
            ]" />
        </div>
        <p v-if="form.errors.email" class="text-xs text-red-500 flex items-center gap-1">
          <i class="pi pi-exclamation-circle text-[10px]"></i> {{ form.errors.email }}
        </p>
      </div>

      <!-- Role -->
      <div class="space-y-2">
        <label class="flex items-center gap-2 text-sm font-bold text-slate-700">
          <span class="w-1.5 h-1.5 rounded-full" :class="isEditing ? 'bg-sky-400' : 'bg-cyan-400'"></span>
          Role <span class="text-red-500">*</span>
        </label>
        <div class="relative">
          <i class="pi pi-shield absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
          <select v-model="form.role"
            class="w-full pl-11 pr-4 py-3.5 rounded-2xl border-2 text-sm transition-all outline-none appearance-none"
            :class="[
              form.errors.role ? 'border-red-200 bg-red-50/30' : 'border-slate-100 bg-slate-50/30',
              isEditing ? 'focus:border-sky-500 focus:ring-4 focus:ring-sky-50' : 'focus:border-cyan-500 focus:ring-4 focus:ring-cyan-50'
            ]">
            <option value="" disabled>Select a role</option>
            <option v-for="role in roles" :key="role" :value="role">{{ role }}</option>
          </select>
          <i class="pi pi-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none"></i>
        </div>
        <p v-if="form.errors.role" class="text-xs text-red-500 flex items-center gap-1">
          <i class="pi pi-exclamation-circle text-[10px]"></i> {{ form.errors.role }}
        </p>
      </div>

      <!-- Password -->
      <div class="space-y-2">
        <label class="flex items-center gap-2 text-sm font-bold text-slate-700">
          <span class="w-1.5 h-1.5 rounded-full" :class="isEditing ? 'bg-sky-400' : 'bg-cyan-400'"></span>
          Password <span v-if="!isEditing" class="text-red-500">*</span>
        </label>
        <div class="relative">
          <i class="pi pi-lock absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
          <input v-model="form.password" :type="showPassword ? 'text' : 'password'"
            :placeholder="isEditing ? 'Leave blank to keep current password' : '••••••••'"
            autocomplete="new-password"
            class="w-full pl-11 pr-12 py-3.5 rounded-2xl border-2 text-sm transition-all outline-none font-mono"
            :class="[
              form.errors.password ? 'border-red-200 bg-red-50/30' : 'border-slate-100 bg-slate-50/30',
              isEditing ? 'focus:border-sky-500 focus:ring-4 focus:ring-sky-50' : 'focus:border-cyan-500 focus:ring-4 focus:ring-cyan-50'
            ]" />
          <button type="button" @click="showPassword = !showPassword"
            class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-300 hover:text-slate-500 transition-colors">
            <i :class="showPassword ? 'pi pi-eye-slash' : 'pi pi-eye'"></i>
          </button>
        </div>
        <p v-if="form.errors.password" class="text-xs text-red-500 flex items-center gap-1">
          <i class="pi pi-exclamation-circle text-[10px]"></i> {{ form.errors.password }}
        </p>
        <p v-if="isEditing" class="text-[11px] text-slate-400">Leave blank to keep the current password unchanged</p>
      </div>

    </div>

    <!-- Footer -->
    <div class="px-8 py-6 bg-slate-50/50 border-t border-slate-100 flex justify-end gap-3">
      <button type="button" @click="cancel"
        class="px-8 py-3 rounded-2xl border-2 border-slate-100 text-slate-500 font-bold text-sm hover:bg-slate-100 transition-all">
        Cancel
      </button>
      <button type="submit" :disabled="form.processing"
        class="flex items-center gap-2 px-10 py-3 rounded-2xl text-white font-bold text-sm transition-all shadow-lg disabled:opacity-70"
        :style="isEditing
          ? 'background: linear-gradient(135deg, #3b82f6, #6366f1)'
          : 'background: linear-gradient(135deg, #0891b2, #0d9488)'">
        <i class="pi" :class="form.processing ? 'pi-spinner animate-spin' : (isEditing ? 'pi-check-circle' : 'pi-user-plus')"></i>
        {{ form.processing ? 'Saving...' : (isEditing ? 'Update User' : 'Create User') }}
      </button>
    </div>
  </div>
</template>

<script setup>
import { computed, ref } from 'vue'
import { router } from '@inertiajs/vue3'

const props = defineProps({
  form:  { type: Object, required: true },
  roles: { type: Array, default: () => [] },
  user:  { type: Object, default: null },
})

const isEditing   = computed(() => !!props.user)
const showPassword = ref(false)

function cancel() {
  router.visit('/dashboard/users')
}
</script>

<style scoped></style>
