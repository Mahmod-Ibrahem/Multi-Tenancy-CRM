<template>
  <div class="min-h-screen flex" dir="ltr">

    <!-- ── Left: Login Form ─────────────────────────────────── -->
    <div class="flex-1 flex flex-col justify-center px-8 md:px-16 lg:px-24 bg-white">
      <div class="w-full max-w-md mx-auto space-y-8">

        <!-- Brand -->
        <div class="space-y-2">
          <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-white shadow-lg mb-6"
            style="background: linear-gradient(135deg, #6366f1, #8b5cf6)">
            <i class="pi pi-building text-xl"></i>
          </div>
          <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">
            CRM Portal
          </h1>
          <p class="text-sm text-slate-500">Sign in to manage your CRM platform</p>
        </div>

        <!-- General error -->
        <div v-if="form.errors.email || generalError"
          class="flex items-start gap-3 p-4 bg-red-50 border border-red-100 rounded-2xl">
          <div class="w-7 h-7 rounded-full bg-red-100 flex items-center justify-center shrink-0 mt-0.5">
            <i class="pi pi-exclamation-circle text-red-500 text-xs"></i>
          </div>
          <p class="text-sm text-red-700 font-medium">
            {{ form.errors.email || generalError }}
          </p>
        </div>

        <!-- Form -->
        <form @submit.prevent="handleSubmit" class="space-y-5">

          <!-- Email -->
          <div class="space-y-2">
            <label class="flex items-center gap-2 text-sm font-bold text-slate-700">
              <span class="w-1.5 h-1.5 rounded-full bg-indigo-400"></span>
              Email Address
            </label>
            <div class="relative group">
              <i
                class="pi pi-envelope absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-indigo-500 transition-colors"></i>
              <input v-model="form.email" type="email" placeholder="owner@platform.com" autocomplete="email"
                :disabled="form.processing"
                class="w-full pl-11 pr-4 py-3.5 rounded-2xl border-2 text-sm transition-all outline-none font-mono disabled:opacity-60 disabled:cursor-not-allowed"
                :class="form.errors.email
                  ? 'border-red-200 bg-red-50/30'
                  : 'border-slate-100 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50 bg-slate-50/30'" />
            </div>
          </div>

          <!-- Password -->
          <div class="space-y-2">
            <label class="flex items-center gap-2 text-sm font-bold text-slate-700">
              <span class="w-1.5 h-1.5 rounded-full bg-indigo-400"></span>
              Password
            </label>
            <div class="relative group">
              <i
                class="pi pi-lock absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-indigo-500 transition-colors"></i>
              <input v-model="form.password" :type="showPassword ? 'text' : 'password'" placeholder="••••••••"
                autocomplete="current-password" :disabled="form.processing"
                class="w-full pl-11 pr-12 py-3.5 rounded-2xl border-2 text-sm transition-all outline-none font-mono disabled:opacity-60 disabled:cursor-not-allowed"
                :class="form.errors.password
                  ? 'border-red-200 bg-red-50/30'
                  : 'border-slate-100 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50 bg-slate-50/30'" />
              <button type="button" @click="showPassword = !showPassword" :disabled="form.processing"
                class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-300 hover:text-slate-500 transition-colors disabled:pointer-events-none">
                <i :class="showPassword ? 'pi pi-eye-slash' : 'pi pi-eye'"></i>
              </button>
            </div>
          </div>

          <!-- Submit -->
          <button type="submit" :disabled="form.processing"
            class="w-full flex items-center justify-center gap-2.5 py-3.5 rounded-2xl text-white font-bold text-sm transition-all shadow-lg hover:shadow-indigo-200 disabled:opacity-70 disabled:cursor-not-allowed mt-2"
            style="background: linear-gradient(135deg, #6366f1, #8b5cf6)">
            <i class="pi text-sm" :class="form.processing ? 'pi-spinner animate-spin' : 'pi-sign-in'"></i>
            {{ form.processing ? 'Signing in...' : 'Sign In' }}
          </button>
        </form>

        <!-- Footer -->
        <p class="text-center text-xs text-slate-300 pt-4">
          CRM Platform &middot; Landlord Console
        </p>
      </div>
    </div>

    <!-- ── Right: Hero Panel ──────────────────────────────── -->
    <div class="hidden lg:block relative w-[48%] shrink-0 overflow-hidden"
      style="background: linear-gradient(145deg, #312e81 0%, #4338ca 50%, #6366f1 100%)">

      <!-- Subtle overlay pattern -->
      <div class="absolute inset-0 opacity-[0.04]"
        style="background-image: radial-gradient(circle, white 1px, transparent 1px); background-size: 28px 28px;">
      </div>

      <!-- Hero image -->
      <img src="/images/crm-login-hero.png" alt="Platform Dashboard"
        class="absolute inset-0 w-full h-full object-cover opacity-80 mix-blend-luminosity" />

      <!-- Gradient overlay for readability -->
      <div class="absolute inset-0"
        style="background: linear-gradient(to top, rgba(49,46,129,0.95) 0%, rgba(67,56,202,0.4) 40%, transparent 70%)">
      </div>

      <!-- Bottom content -->
      <div class="absolute bottom-0 left-0 right-0 p-12 z-10 space-y-4">
        <h2 class="text-3xl font-extrabold text-white leading-tight">
          Your CRM Platform,<br>Under Control.
        </h2>
        <p class="text-indigo-200 text-sm leading-relaxed max-w-sm">
          Provision tenants, manage subscriptions, monitor domains, and oversee your entire platform — all from one
          place.
        </p>

        <!-- Feature pills -->
        <div class="flex flex-wrap gap-2 pt-2">
          <div v-for="feat in features" :key="feat"
            class="flex items-center gap-2 bg-white/10 backdrop-blur-sm border border-white/10 px-3.5 py-1.5 rounded-full">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 shrink-0"></span>
            <span class="text-white/90 text-xs">{{ feat }}</span>
          </div>
        </div>
      </div>
    </div>

  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useForm } from '@inertiajs/vue3'

const showPassword = ref(false)
const generalError = ref('')

const features = [
  'Tenant Provisioning',
  'Subscription Management',
  'Domain Control',
  'Platform Analytics',
]

const form = useForm({
  email: '',
  password: '',
})

function handleSubmit() {
  generalError.value = ''
  form.post('/admin/login', {
    onError: (errors) => {
      if (!errors.email && !errors.password) {
        generalError.value = 'Invalid credentials, please try again'
      }
    },
  })
}
</script>

<style scoped></style>
