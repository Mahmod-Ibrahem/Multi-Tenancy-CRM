<template>
  <aside
    :class="[
      'fixed top-0 left-0 h-full z-40 bg-white border-r border-slate-200 flex flex-col shadow-xl transition-all duration-300 overflow-hidden',
      isOpen ? 'w-[280px]' : 'w-16'
    ]">

    <!-- Brand -->
    <div class="flex items-center gap-3 px-3.5 border-b border-slate-100 shrink-0 min-h-[65px]">
      <div class="w-9 h-9 rounded-xl flex items-center justify-center text-white shrink-0 shadow-md"
        :style="`background: linear-gradient(135deg, ${brandFrom}, ${brandTo})`">
        <i :class="['pi text-sm', brandIcon]"></i>
      </div>
      <span v-if="isOpen"
        class="font-bold text-slate-800 text-sm whitespace-nowrap overflow-hidden transition-opacity duration-200"
        :class="isOpen ? 'opacity-100' : 'opacity-0'">
        {{ brandName }}
      </span>
    </div>

    <!-- Nav -->
    <nav class="flex-1 py-3 space-y-0.5 px-2 overflow-y-auto overflow-x-hidden">
      <button v-for="item in navItems" :key="item.href"
        @click="router.visit(item.href)"
        :class="[
          'w-full flex items-center gap-3 px-2.5 py-2.5 rounded-xl cursor-pointer transition-all text-left',
          isActive(item.href)
            ? 'bg-violet-50 text-violet-700 font-semibold shadow-sm'
            : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800'
        ]">
        <i :class="['pi text-base shrink-0', item.icon,
          isActive(item.href) ? 'text-violet-600' : 'text-slate-400']"></i>
        <span v-if="isOpen"
          class="text-sm whitespace-nowrap overflow-hidden transition-opacity duration-200"
          :class="isOpen ? 'opacity-100' : 'opacity-0'">
          {{ item.label }}
        </span>
        <span v-if="isOpen && isActive(item.href)"
          class="ml-auto w-1.5 h-5 rounded-full bg-violet-500 shrink-0"></span>
      </button>
    </nav>

    <!-- User / Logout -->
    <div class="px-2 py-3 border-t border-slate-100 space-y-1 shrink-0">
      <!-- User info -->
      <div v-if="isOpen && user" class="flex items-center gap-2.5 px-2.5 py-2 mb-1">
        <div class="w-8 h-8 rounded-lg flex items-center justify-center text-xs font-bold text-white shrink-0"
          :style="`background: linear-gradient(135deg, ${brandFrom}, ${brandTo})`">
          {{ user.name?.charAt(0)?.toUpperCase() ?? '?' }}
        </div>
        <div class="overflow-hidden">
          <p class="text-xs font-semibold text-slate-700 truncate">{{ user.name }}</p>
          <p class="text-[10px] text-slate-400 truncate font-mono">{{ user.email }}</p>
        </div>
      </div>

      <!-- Logout -->
      <button @click="$emit('logout')"
        class="w-full flex items-center gap-3 px-2.5 py-2.5 rounded-xl text-red-500 hover:bg-red-50 transition-all">
        <i class="pi pi-sign-out text-base shrink-0"></i>
        <span v-if="isOpen"
          class="text-sm whitespace-nowrap transition-opacity duration-200"
          :class="isOpen ? 'opacity-100' : 'opacity-0'">
          Sign Out
        </span>
      </button>
    </div>
  </aside>
</template>

<script setup>
import { computed } from 'vue'
import { router, usePage } from '@inertiajs/vue3'

const props = defineProps({
  isOpen:    { type: Boolean, default: false },
  navItems:  { type: Array,   default: () => [] },
  brandName: { type: String,  default: 'System' },
  brandIcon: { type: String,  default: 'pi-home' },
  brandFrom: { type: String,  default: '#8b5cf6' },
  brandTo:   { type: String,  default: '#ec4899' },
})

defineEmits(['logout'])

const page = usePage()
const user = computed(() => page.props.auth?.admin ?? page.props.auth?.user ?? null)

function isActive(href) {
  if (href === '/admin') return page.url === '/admin' || page.url === '/admin/'
  return page.url.startsWith(href)
}
</script>

<style scoped>
</style>
