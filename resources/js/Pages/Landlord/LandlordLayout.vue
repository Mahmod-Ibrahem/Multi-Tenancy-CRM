<template>
  <div class="min-h-screen bg-slate-100" dir="ltr">
    <Toast />

    <!-- Sidebar -->
    <AppSidebar
      :is-open="sidebarOpen"
      :nav-items="navItems"
      brand-name="Landlord Panel"
      brand-icon="pi-building"
      brand-from="#8b5cf6"
      brand-to="#ec4899"
      @logout="handleLogout"
    />

    <!-- Main content — shifts right to sit beside the sidebar rail -->
    <main :class="[
      'flex flex-col min-h-screen transition-all duration-300',
      sidebarOpen ? 'md:ml-[280px]' : 'md:ml-16'
    ]">

      <!-- Sticky header -->
      <header class="sticky top-0 z-30 bg-white/80 backdrop-blur border-b border-slate-200">
        <div class="px-4 h-[65px] flex items-center gap-4">
          <button @click="sidebarOpen = !sidebarOpen"
            class="p-2.5 rounded-xl hover:bg-slate-100 text-slate-700 transition-all active:scale-95 bg-white/50 border border-slate-200">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
          </button>

          <h1 class="text-base font-bold text-slate-800">{{ title }}</h1>
        </div>
      </header>

      <!-- Page content -->
      <div class="p-4 md:p-8 flex-1">
        <slot />
      </div>
    </main>

    <!-- Mobile sidebar backdrop -->
    <div v-if="sidebarOpen" @click="sidebarOpen = false"
      class="fixed inset-0 bg-black/40 z-30 md:hidden" />
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { router } from '@inertiajs/vue3'
import Toast from 'primevue/toast'
import AppSidebar from '../../components/Shared/AppSidebar.vue'

defineProps({
  title: { type: String, default: 'Landlord Panel' },
})

const sidebarOpen = ref(false)

const navItems = [
  { label: 'Dashboard', icon: 'pi-home',     href: '/admin' },
  { label: 'Tenants',   icon: 'pi-building',  href: '/admin/tenants' },
]

function handleLogout() {
  router.post('/admin/logout')
}
</script>

<style scoped>
</style>
