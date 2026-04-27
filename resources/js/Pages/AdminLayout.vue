<template>
    <div class="min-h-screen bg-slate-100 dark:bg-dark-900 text-right" dir="rtl">
        <Toast />

        <!-- Sidebar -->
        <Sidebar :is-open="sidebarOpen" :dark-mode="darkMode" @toggle-sidebar="toggleSidebar"
            @toggle-dark-mode="toggleDarkMode" @logout="handleLogout" />

        <!-- Main Content — shifts right on desktop to sit beside sidebar rail -->
        <main :class="[
            'flex flex-col min-h-screen transition-all duration-300',
            sidebarOpen ? 'md:mr-[280px]' : 'md:mr-16'
        ]">
            <!-- Top Header -->
            <header
                class="sticky top-0 z-30 bg-white/80 backdrop-blur border-b border-slate-200 dark:bg-dark-800/80 dark:border-dark-700">
                <div class="p-4">
                    <div class="flex items-center gap-4 mb-2">
                        <button @click="toggleSidebar"
                            class="p-2.5 rounded-xl hover:bg-slate-100 dark:hover:bg-dark-700 text-slate-700 dark:text-white transition-all active:scale-95 bg-white/50 dark:bg-dark-700/50 border border-slate-200 dark:border-dark-600"
                            aria-label="Toggle Sidebar">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                        <ModulePageHeader :title="page.props?.pageTitle || 'لوحة التحكم'"
                            :subtitle="page.props?.pageSubtitle" :add-label="page.props?.addLabel"
                            :show-add-button="!!page.props?.addLabel" @add="activePage?.openCreate?.()" />

                        <!-- Notification Bell -->
                        <div class="mr-auto">
                            <NotificationBell />
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <div class="p-4 md:p-8 flex-1">
                <slot />
            </div>
        </main>


        <!-- Sidebar overlay — mobile only so desktop content stays bright -->
        <div v-if="sidebarOpen" @click="toggleSidebar" class="fixed inset-0 bg-black/40 z-30 md:hidden"></div>
    </div>
</template>

<script setup>
import { ref } from 'vue'
import { usePage } from '@inertiajs/vue3'
import { useAuthStore } from '../stores/auth'
import Sidebar from '../components/core/Sidebar.vue'
import ModulePageHeader from '../components/shared/ModulePageHeader.vue'
import NotificationBell from '../components/shared/NotificationBell.vue'
import Toast from 'primevue/toast'

const authStore = useAuthStore()
const page = usePage()

const activePage = ref(null)
const sidebarOpen = ref(false)
const darkMode = ref(document.documentElement.classList.contains('dark'))

function toggleDarkMode() {
    darkMode.value = !darkMode.value
    document.documentElement.classList.toggle('dark')
    localStorage.setItem('darkMode', darkMode.value)
}

function toggleSidebar() {
    sidebarOpen.value = !sidebarOpen.value
}

async function handleLogout() {
    await authStore.logout()
    window.location.href = '/login'
}


</script>
