<template>
  <div class="datatable-wrapper">
    <div v-if="loading" class="datatable-loading">
      <span class="datatable-spinner"></span>
      <span>Cargando...</span>
    </div>
    <div v-else class="datatable-scroll">
      <table class="datatable">
        <thead class="datatable-thead">
          <slot name="thead" />
        </thead>
        <tbody class="datatable-tbody">
          <slot name="tbody" />
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup>
defineProps({
  loading: {
    type: Boolean,
    default: false,
  },
})
</script>

<style scoped>
.datatable-wrapper {
  width: 100%;
  position: relative;
}

.datatable-loading {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 0.75rem;
  padding: 3rem 1rem;
  color: #6b7280;
  font-size: 0.95rem;
}

.datatable-spinner {
  display: inline-block;
  width: 1.25rem;
  height: 1.25rem;
  border: 2px solid #e5e7eb;
  border-top-color: #2563eb;
  border-radius: 50%;
  animation: spin 0.7s linear infinite;
}

@keyframes spin {
  to { transform: rotate(360deg); }
}

.datatable-scroll {
  overflow-x: auto;
}

.datatable {
  width: 100%;
  border-collapse: collapse;
  font-size: 0.9rem;
}

.datatable-thead th {
  padding: 0.75rem 1rem;
  text-align: left;
  font-weight: 600;
  color: #374151;
  background: #f9fafb;
  border-bottom: 2px solid #e5e7eb;
  white-space: nowrap;
}

.datatable-tbody :deep(td) {
  padding: 0.75rem 1rem;
  color: #111827;
  border-bottom: 1px solid #f3f4f6;
  vertical-align: middle;
}

.datatable-tbody :deep(tr:hover) {
  background: #f9fafb;
}

.datatable-tbody :deep(tr:last-child td) {
  border-bottom: none;
}
</style>
