<template>
  <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-xl overflow-hidden">

    <!-- Section Header -->
    <div class="px-8 py-6 border-b border-slate-50 flex items-center gap-5"
      :style="isEditing
        ? 'background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%)'
        : 'background: linear-gradient(135deg, #f5f3ff 0%, #ede9fe 100%)'">
      <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-white shadow-lg"
        :style="isEditing
          ? 'background: linear-gradient(135deg, #3b82f6, #6366f1)'
          : 'background: linear-gradient(135deg, #8b5cf6, #6366f1)'">
        <i class="pi text-lg" :class="isEditing ? 'pi-shield' : 'pi-shield'"></i>
      </div>
      <div>
        <h2 class="text-lg font-bold text-slate-900 m-0">{{ isEditing ? 'Edit Role' : 'New Role' }}</h2>
        <p class="text-slate-500 text-xs m-0 font-mono uppercase tracking-widest">
          {{ isEditing ? 'Update role & permissions' : 'Define a new role' }}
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

    <div class="p-8 space-y-8">
      <!-- Role Name -->
      <div class="space-y-2">
        <label class="flex items-center gap-2 text-sm font-bold text-slate-700">
          <span class="w-1.5 h-1.5 rounded-full" :class="isEditing ? 'bg-sky-400' : 'bg-violet-400'"></span>
          Role Name <span class="text-red-500">*</span>
        </label>
        <div class="relative max-w-md">
          <i class="pi pi-tag absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
          <input v-model="form.name" type="text" placeholder="e.g. Editor, Manager"
            class="w-full pl-11 pr-4 py-3.5 rounded-2xl border-2 text-sm transition-all outline-none"
            :class="[
              form.errors.name ? 'border-red-200 bg-red-50/30' : 'border-slate-100 bg-slate-50/30',
              isEditing ? 'focus:border-sky-500 focus:ring-4 focus:ring-sky-50' : 'focus:border-violet-500 focus:ring-4 focus:ring-violet-50'
            ]" />
        </div>
        <p v-if="form.errors.name" class="text-xs text-red-500 flex items-center gap-1">
          <i class="pi pi-exclamation-circle text-[10px]"></i> {{ form.errors.name }}
        </p>
      </div>

      <!-- Permissions -->
      <div class="space-y-3">
        <div class="flex items-center justify-between">
          <label class="flex items-center gap-2 text-sm font-bold text-slate-700">
            <span class="w-1.5 h-1.5 rounded-full" :class="isEditing ? 'bg-sky-400' : 'bg-violet-400'"></span>
            Permissions
          </label>
          <button type="button" @click="toggleAll"
            class="text-xs font-semibold text-violet-600 hover:text-violet-800 transition-colors">
            {{ allSelected ? 'Deselect All' : 'Select All' }}
          </button>
        </div>

        <div class="flex flex-wrap gap-2">
          <button v-for="perm in permissions" :key="perm" type="button"
            @click="togglePermission(perm)"
            class="flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold border-2 transition-all"
            :class="isSelected(perm)
              ? 'bg-violet-600 border-violet-600 text-white shadow-sm'
              : 'bg-white border-slate-200 text-slate-500 hover:border-violet-300 hover:text-violet-600'">
            <i class="pi pi-check text-[9px]" v-if="isSelected(perm)"></i>
            {{ perm }}
          </button>
        </div>
        <p v-if="form.errors.permissions" class="text-xs text-red-500 flex items-center gap-1">
          <i class="pi pi-exclamation-circle text-[10px]"></i> {{ form.errors.permissions }}
        </p>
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
          : 'background: linear-gradient(135deg, #8b5cf6, #6366f1)'">
        <i class="pi" :class="form.processing ? 'pi-spinner animate-spin' : 'pi-check-circle'"></i>
        {{ form.processing ? 'Saving...' : (isEditing ? 'Update Role' : 'Create Role') }}
      </button>
    </div>
  </div>
</template>

<script setup>
import { computed, ref } from 'vue'
import { router } from '@inertiajs/vue3'

const props = defineProps({
  form:        { type: Object, required: true },
  permissions: { type: Array, default: () => [] },
  role:        { type: Object, default: null },
})

const isEditing = computed(() => !!props.role)

const allSelected = computed(() =>
  props.permissions.every(p => props.form.permissions?.includes(p))
)

function isSelected(perm) {
  return props.form.permissions?.includes(perm)
}

function togglePermission(perm) {
  const perms = [...(props.form.permissions ?? [])]
  const idx = perms.indexOf(perm)
  if (idx === -1) {
    perms.push(perm)
  } else {
    perms.splice(idx, 1)
  }
  props.form.permissions = perms
}

function toggleAll() {
  props.form.permissions = allSelected.value ? [] : [...props.permissions]
}

function cancel() {
  router.visit('/dashboard/roles')
}
</script>

<style scoped></style>
