<template>
  <div class="app-wrapper">
    <!-- Mobile overlay -->
    <div
      class="mobile-overlay"
      :class="{ visible: mobileOpen }"
      @click="mobileOpen = false"
    ></div>

    <!-- Sidebar -->
    <aside class="sidebar" :class="{ collapsed: sidebarCollapsed, 'mobile-open': mobileOpen }">
      <div class="sidebar-logo">
        <div class="logo-icon">S</div>
        <span class="logo-text">ServiRest</span>
      </div>

      <nav class="sidebar-nav">
        <!-- Inicio -->
        <a href="/dashboard" class="nav-item" :class="{ active: isActive('/dashboard') }">
          <span class="nav-icon">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
          </span>
          <span class="nav-label">Inicio</span>
        </a>

        <!-- Cajeros -->
        <a href="/cashiers" class="nav-item" :class="{ active: isActive('/cashiers') }">
          <span class="nav-icon">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
          </span>
          <span class="nav-label">Cajeros</span>
        </a>

        <!-- Ventas -->
        <a href="/sales" class="nav-item" :class="{ active: isActive('/sales') }">
          <span class="nav-icon">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
          </span>
          <span class="nav-label">Ventas (POS)</span>
        </a>

        <!-- Administración -->
        <div class="nav-group-label">Administración</div>

        <a href="/people" class="nav-item" :class="{ active: isActive('/people') }">
          <span class="nav-icon">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          </span>
          <span class="nav-label">Personas</span>
        </a>

        <a href="/tables" class="nav-item" :class="{ active: isActive('/tables') }">
          <span class="nav-icon">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3h18v18H3z"/><path d="M3 9h18M3 15h18M9 3v18M15 3v18"/></svg>
          </span>
          <span class="nav-label">Mesas</span>
        </a>

        <!-- Parámetros -->
        <div class="nav-group-label">Parámetros</div>

        <a href="/items" class="nav-item" :class="{ active: isActive('/items') }">
          <span class="nav-icon">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
          </span>
          <span class="nav-label">Productos</span>
        </a>

        <a href="/daily-menus" class="nav-item" :class="{ active: isActive('/daily-menus') }">
          <span class="nav-icon">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11V6a3 3 0 0 1 6 0v5"/><path d="M3 11h18l-2 11H5L3 11z"/></svg>
          </span>
          <span class="nav-label">Menú del Día</span>
        </a>

        <!-- TV Display -->
        <div class="nav-group-label">Display</div>

        <a href="/menu-display" target="_blank" class="nav-item">
          <span class="nav-icon">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
          </span>
          <span class="nav-label">TV Display</span>
        </a>

        <a href="/boards/kitchen" target="_blank" class="nav-item">
          <span class="nav-icon">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
          </span>
          <span class="nav-label">Cocina</span>
        </a>

        <!-- Reportes -->
        <div class="nav-group-label">Reportes</div>

        <div class="nav-item has-submenu" @click="reportsOpen = !reportsOpen">
          <span class="nav-icon">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
          </span>
          <span class="nav-label">Reportes</span>
          <span class="nav-icon" style="margin-left:auto;transition:transform 0.2s" :style="{ transform: reportsOpen ? 'rotate(180deg)' : '' }">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
          </span>
        </div>
        <div class="submenu" :class="{ open: reportsOpen, closed: !reportsOpen }">
          <a href="/reports/sales"           class="nav-item" :class="{ active: isActive('/reports/sales') }"><span class="nav-icon"></span><span class="nav-label">Ventas</span></a>
          <a href="/reports/income"          class="nav-item" :class="{ active: isActive('/reports/income') }"><span class="nav-icon"></span><span class="nav-label">Ingresos</span></a>
          <a href="/reports/expenses"        class="nav-item" :class="{ active: isActive('/reports/expenses') }"><span class="nav-icon"></span><span class="nav-label">Gastos</span></a>
          <a href="/reports/stock"           class="nav-item" :class="{ active: isActive('/reports/stock') }"><span class="nav-icon"></span><span class="nav-label">Stock</span></a>
          <a href="/reports/top-products"    class="nav-item" :class="{ active: isActive('/reports/top-products') }"><span class="nav-icon"></span><span class="nav-label">Top Productos</span></a>
          <a href="/reports/cashier-closings" class="nav-item" :class="{ active: isActive('/reports/cashier-closings') }"><span class="nav-icon"></span><span class="nav-label">Cierres de Caja</span></a>
          <a href="/reports/sales-by-category" class="nav-item" :class="{ active: isActive('/reports/sales-by-category') }"><span class="nav-icon"></span><span class="nav-label">Por Categoría</span></a>
          <a href="/reports/payment-methods" class="nav-item" :class="{ active: isActive('/reports/payment-methods') }"><span class="nav-icon"></span><span class="nav-label">Métodos de Pago</span></a>
        </div>

        <!-- Seguridad -->
        <div class="nav-group-label">Seguridad</div>

        <a href="/users" class="nav-item" :class="{ active: isActive('/users') }">
          <span class="nav-icon">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
          </span>
          <span class="nav-label">Usuarios</span>
        </a>

        <!-- Limpiar caché -->
        <div class="nav-group-label">Sistema</div>
        <a href="/artisan/cache-clear" class="nav-item" @click.prevent="clearCache">
          <span class="nav-icon">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-3"/></svg>
          </span>
          <span class="nav-label">Limpiar caché</span>
        </a>
      </nav>
    </aside>

    <!-- Main content -->
    <div class="main-content" :class="{ 'sidebar-collapsed': sidebarCollapsed }">
      <!-- Topbar -->
      <header class="topbar">
        <button class="topbar-toggle" @click="toggleSidebar">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="3" y1="12" x2="21" y2="12"/>
            <line x1="3" y1="6"  x2="21" y2="6"/>
            <line x1="3" y1="18" x2="21" y2="18"/>
          </svg>
        </button>

        <h1 class="topbar-title">{{ title }}</h1>

        <div class="topbar-right">
          <div class="topbar-user">
            <div class="avatar">{{ userInitial }}</div>
            <span>{{ $page.props.auth.user?.name }}</span>
          </div>

          <form method="POST" action="/logout" @submit.prevent="logout">
            <button type="submit" class="btn btn-light btn-sm">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
              Salir
            </button>
          </form>
        </div>
      </header>

      <!-- Page content slot -->
      <main class="page-content">
        <slot />
      </main>
    </div>

    <!-- Cashier Widget -->
    <div v-if="openCashier" class="cashier-widget">
      <div class="cw-title">Caja activa</div>
      <div class="cw-name">
        <span class="cw-dot"></span>
        {{ openCashier.title }}
      </div>
      <div style="font-size:12px;color:#aabbcc;margin-top:4px;">
        Bs. {{ Number(openCashier.amountOpening).toFixed(2) }}
      </div>
    </div>

    <!-- Toast notifications -->
    <div class="toast-container">
      <div
        v-for="toast in toasts"
        :key="toast.id"
        class="toast"
        :class="`toast-${toast.type}`"
      >
        <span>{{ toast.message }}</span>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch, onMounted } from 'vue'
import { usePage, router } from '@inertiajs/vue3'

const props = defineProps({
  title: {
    type: String,
    default: 'ServiRest',
  },
})

const page = usePage()
const sidebarCollapsed = ref(false)
const mobileOpen = ref(false)
const reportsOpen = ref(false)
const toasts = ref([])

const openCashier = computed(() => page.props.openCashier)

const userInitial = computed(() => {
  const name = page.props.auth?.user?.name || '?'
  return name.charAt(0).toUpperCase()
})

function isActive(path) {
  const url = page.url
  if (path === '/dashboard') return url === '/dashboard' || url === '/'
  return url.startsWith(path)
}

function toggleSidebar() {
  if (window.innerWidth <= 768) {
    mobileOpen.value = !mobileOpen.value
  } else {
    sidebarCollapsed.value = !sidebarCollapsed.value
  }
}

function logout() {
  router.post('/logout')
}

function clearCache() {
  router.post('/clear-cache', {}, {
    onSuccess: () => showToast('Caché limpiado.', 'success'),
    onError: () => showToast('Error al limpiar caché.', 'error'),
  })
}

function showToast(message, type = 'success') {
  const id = Date.now()
  toasts.value.push({ id, message, type })
  setTimeout(() => {
    toasts.value = toasts.value.filter(t => t.id !== id)
  }, 4000)
}

// Watch flash messages
watch(
  () => page.props.flash,
  (flash) => {
    if (flash?.success) showToast(flash.success, 'success')
    if (flash?.error)   showToast(flash.error,   'error')
    if (flash?.warning) showToast(flash.warning,  'warning')
  },
  { deep: true, immediate: true }
)

// Open reports submenu if on reports path
onMounted(() => {
  if (page.url.startsWith('/reports')) {
    reportsOpen.value = true
  }
})
</script>
