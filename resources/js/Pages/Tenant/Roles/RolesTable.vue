<template>
  <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm overflow-hidden">
    <!-- Empty state -->
    <div v-if="!roles?.length" class="py-20 flex flex-col items-center gap-3 text-slate-400">
      <div class="w-14 h-14 rounded-2xl bg-slate-50 flex items-center justify-center">
        <i class="pi pi-shield text-2xl text-slate-300"></i>
      </div>
      <p class="text-sm font-medium">No roles yet</p>
      <p class="text-xs">Create the first role to control access.</p>
    </div>

    <!-- Table -->
    <table v-else class="w-full text-sm">
      <thead>
        <tr class="border-b border-slate-100 bg-slate-50/60">
          <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">ID</th>
          <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Role</th>
          <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Permissions</th>
          <th class="px-6 py-4 text-right text-xs font-bold text-slate-500 uppercase tracking-wider">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-50">
        <tr v-for="role in roles" :key="role.id" class="hover:bg-slate-50/50 transition-colors">
          <!-- ID -->
          <td class="px-6 py-4">
            <span class="text-[11px] font-mono font-bold text-violet-600 bg-violet-50 px-2 py-1 rounded-lg">
              #{{ role.id }}
            </span>
          </td>
          <!-- Name -->
          <td class="px-6 py-4 font-bold text-slate-800">{{ role.name }}</td>
          <!-- Permissions -->
          <td class="px-6 py-4">
            <div v-if="role.permissions?.length" class="flex flex-wrap gap-1.5">
              <span v-for="perm in role.permissions" :key="perm"
                class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-violet-50 text-violet-700 border border-violet-100">
                {{ perm }}
              </span>
            </div>
            <span v-else class="text-xs text-slate-300">No permissions</span>
          </td>
          <!-- Actions (hidden for Admin system role) -->
          <td class="px-6 py-4">
            <div v-if="role.name !== 'Admin'" class="flex items-center justify-end gap-2">
              <button @click="router.visit(`/dashboard/roles/${role.id}/edit`)"
                class="w-8 h-8 rounded-xl flex items-center justify-center text-slate-400 hover:text-sky-600 hover:bg-sky-50 transition-all"
                title="Edit">
                <i class="pi pi-pencil text-xs"></i>
              </button>
              <button @click="confirmDelete(role)"
                class="w-8 h-8 rounded-xl flex items-center justify-center text-slate-400 hover:text-red-500 hover:bg-red-50 transition-all"
                title="Delete">
                <i class="pi pi-trash text-xs"></i>
              </button>
            </div>
            <span v-else class="flex justify-end">
              <span class="text-[10px] font-mono text-slate-300 px-2 py-1 bg-slate-50 rounded-lg">system</span>
            </span>
          </td>
        </tr>
      </tbody>
    </table>
  </div>

  <!-- Delete confirmation modal -->
  <div v-if="deleteTarget" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40">
    <div class="bg-white rounded-[2rem] shadow-2xl p-8 max-w-sm w-full space-y-5">
      <div class="flex items-center gap-4">
        <div class="w-12 h-12 rounded-2xl bg-red-50 flex items-center justify-center shrink-0">
          <i class="pi pi-trash text-red-500 text-lg"></i>
        </div>
        <div>
          <h3 class="font-bold text-slate-900">Delete Role</h3>
          <p class="text-sm text-slate-500">This action cannot be undone.</p>
        </div>
      </div>
      <p class="text-sm text-slate-600">
        Are you sure you want to delete <strong>{{ deleteTarget.name }}</strong>?
      </p>
      <div class="flex gap-3 justify-end">
        <button @click="deleteTarget = null"
          class="px-6 py-2.5 rounded-2xl border-2 border-slate-100 text-slate-500 font-bold text-sm hover:bg-slate-50">
          Cancel
        </button>
        <button @click="performDelete"
          class="px-6 py-2.5 rounded-2xl bg-red-500 hover:bg-red-600 text-white font-bold text-sm transition-colors">
          Delete
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { router } from '@inertiajs/vue3'

defineProps({
  roles: { type: Array, required: true },
})

const deleteTarget = ref(null)

function confirmDelete(role) {
  deleteTarget.value = role
}

function performDelete() {
  router.delete(`/dashboard/roles/${deleteTarget.value.id}`, {
    onFinish: () => { deleteTarget.value = null },
  })
}
</script>

<style scoped></style>
