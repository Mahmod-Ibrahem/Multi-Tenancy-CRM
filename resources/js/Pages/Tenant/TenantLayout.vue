<template>
  <div class="min-h-screen bg-slate-100" dir="ltr">
    <Toast />

    <!-- Sidebar -->
    <AppSidebar
      :is-open="sidebarOpen"
      :nav-items="navItems"
      brand-name="Tenant Panel"
      brand-icon="pi-users"
      brand-from="#0891b2"
      brand-to="#0d9488"
      @logout="handleLogout"
    />

    <!-- Main content -->
    <main :class="[
      'flex flex-col min-h-screen transition-all duration-300',
      sidebarOpen ? 'md:ml-[280px]' : 'md:ml-16'
    ]">

      <!-- Sticky header -->
      <header class="sticky top-0 z-30 bg-white/80 backdrop-blur border-b border-slate-200">
        <div class="px-4 h-[65px] flex items-center gap-4">
          <button @click="sidebarOpen = !sidebarOpen"
            class="p-2.5 rounded-xl hover:bg-slate-100 text-slate-700 transition-all active:scale-95 bg-white/50 border border-slate-200">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
              stroke="currentColor">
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
import { computed, ref } from 'vue'
import { router, usePage } from '@inertiajs/vue3'
import Toast from 'primevue/toast'
import AppSidebar from '../../components/Shared/AppSidebar.vue'

defineProps({
  title: { type: String, default: 'Tenant Panel' },
})

const sidebarOpen = ref(false)
const page = usePage()

const auth = computed(() => page.props.auth?.user)

const navItems = computed(() => {
  const items = [
    { label: 'Dashboard', icon: 'pi-home', href: '/dashboard' },
  ]

  if (auth.value?.permissions?.includes('view users')) {
    items.push({ label: 'Users', icon: 'pi-users', href: '/dashboard/users' })
  }

  if (auth.value?.roles?.includes('Super Admin')) {
    items.push({ label: 'Roles', icon: 'pi-shield', href: '/dashboard/roles' })
  }

  return items
})

function handleLogout() {
  router.post('/logout')
}
</script>

<style scoped></style>
