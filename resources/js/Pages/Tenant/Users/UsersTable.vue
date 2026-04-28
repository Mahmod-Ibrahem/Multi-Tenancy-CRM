<template>
  <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm overflow-hidden">
    <!-- Empty state -->
    <div v-if="!users.data?.length" class="py-20 flex flex-col items-center gap-3 text-slate-400">
      <div class="w-14 h-14 rounded-2xl bg-slate-50 flex items-center justify-center">
        <i class="pi pi-users text-2xl text-slate-300"></i>
      </div>
      <p class="text-sm font-medium">No users yet</p>
      <p class="text-xs">Create the first team member to get started.</p>
    </div>

    <!-- Table -->
    <table v-else class="w-full text-sm">
      <thead>
        <tr class="border-b border-slate-100 bg-slate-50/60">
          <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">ID</th>
          <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">User</th>
          <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Email</th>
          <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Role</th>
          <th class="px-6 py-4 text-right text-xs font-bold text-slate-500 uppercase tracking-wider">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-50">
        <tr v-for="user in users.data" :key="user.id" class="hover:bg-slate-50/50 transition-colors">
          <!-- ID -->
          <td class="px-6 py-4">
            <span class="text-[11px] font-mono font-bold text-violet-600 bg-violet-50 px-2 py-1 rounded-lg">
              #{{ user.id }}
            </span>
          </td>
          <!-- Name -->
          <td class="px-6 py-4">
            <div class="flex items-center gap-3">
              <div class="w-8 h-8 rounded-xl flex items-center justify-center text-xs font-bold text-white shrink-0"
                style="background: linear-gradient(135deg, #0891b2, #0d9488)">
                {{ user.name?.charAt(0)?.toUpperCase() }}
              </div>
              <span class="font-semibold text-slate-800">{{ user.name }}</span>
            </div>
          </td>
          <!-- Email -->
          <td class="px-6 py-4 font-mono text-slate-500 text-xs">{{ user.email }}</td>
          <!-- Role -->
          <td class="px-6 py-4">
            <span v-if="user.role" class="text-xs font-bold px-2.5 py-1 rounded-full"
              :class="roleBadgeClass(user.role)">
              {{ user.role }}
            </span>
            <span v-else class="text-xs text-slate-300">—</span>
          </td>
          <!-- Actions -->
          <td class="px-6 py-4">
            <div class="flex items-center justify-end gap-2">
              <button @click="router.visit(`/dashboard/users/${user.id}/edit`)"
                class="w-8 h-8 rounded-xl flex items-center justify-center text-slate-400 hover:text-sky-600 hover:bg-sky-50 transition-all"
                title="Edit">
                <i class="pi pi-pencil text-xs"></i>
              </button>
              <button @click="confirmDelete(user)"
                class="w-8 h-8 rounded-xl flex items-center justify-center text-slate-400 hover:text-red-500 hover:bg-red-50 transition-all"
                title="Delete">
                <i class="pi pi-trash text-xs"></i>
              </button>
            </div>
          </td>
        </tr>
      </tbody>
    </table>

    <!-- Pagination -->
    <div v-if="users.links?.length > 3"
      class="px-6 py-4 border-t border-slate-100 flex items-center justify-end gap-1">
      <template v-for="link in users.links" :key="link.label">
        <button
          v-if="link.url"
          @click="router.visit(link.url)"
          class="px-3 py-1.5 rounded-xl text-xs font-semibold transition-all"
          :class="link.active
            ? 'bg-cyan-500 text-white shadow-sm'
            : 'text-slate-500 hover:bg-slate-100'"
          v-html="link.label" />
        <span v-else class="px-3 py-1.5 text-xs text-slate-300" v-html="link.label" />
      </template>
    </div>
  </div>

  <!-- Delete confirmation modal -->
  <div v-if="deleteTarget" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40">
    <div class="bg-white rounded-[2rem] shadow-2xl p-8 max-w-sm w-full space-y-5">
      <div class="flex items-center gap-4">
        <div class="w-12 h-12 rounded-2xl bg-red-50 flex items-center justify-center shrink-0">
          <i class="pi pi-trash text-red-500 text-lg"></i>
        </div>
        <div>
          <h3 class="font-bold text-slate-900">Delete User</h3>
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
  users: { type: Object, required: true },
})

const deleteTarget = ref(null)

function confirmDelete(user) {
  deleteTarget.value = user
}

function performDelete() {
  router.delete(`/dashboard/users/${deleteTarget.value.id}`, {
    onFinish: () => { deleteTarget.value = null },
  })
}

function roleBadgeClass(role) {
  const map = {
    'Admin':  'bg-emerald-50 text-emerald-700',
    'Editor': 'bg-amber-50 text-amber-700',
  }
  return map[role] ?? 'bg-slate-100 text-slate-600'
}
</script>

<style scoped></style>
