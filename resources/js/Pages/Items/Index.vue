<template>
  <AppLayout title="Productos">
    <!-- Toolbar -->
    <div class="page-toolbar">
      <div class="page-filters">
        <input
          v-model="filters.search"
          type="text"
          class="form-input"
          placeholder="Buscar producto..."
          @input="applyFilters"
        />
        <select v-model="filters.category_id" class="form-select" @change="applyFilters">
          <option value="">Todas las categorías</option>
          <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
        </select>
        <select v-model="filters.status" class="form-select" @change="applyFilters">
          <option value="">Todos los estados</option>
          <option value="1">Activo</option>
          <option value="0">Inactivo</option>
        </select>
      </div>
      <button class="btn btn-primary" @click="openCreateModal">+ Nuevo Producto</button>
    </div>

    <!-- Table -->
    <DataTable :loading="false">
      <template #thead>
        <tr>
          <th>Imagen</th>
          <th>Nombre</th>
          <th>Categoría</th>
          <th>Precio (Bs.)</th>
          <th>Tipo Venta</th>
          <th>Stock Total</th>
          <th>Estado</th>
          <th>Acciones</th>
        </tr>
      </template>
      <template #tbody>
        <tr v-if="items.data.length === 0">
          <td colspan="8" class="text-center text-muted">No hay productos registrados.</td>
        </tr>
        <tr v-for="item in items.data" :key="item.id">
          <td>
            <img
              v-if="item.image"
              :src="`/storage/${item.image}`"
              :alt="item.name"
              class="item-thumbnail"
            />
            <span v-else class="item-no-image">Sin imagen</span>
          </td>
          <td>{{ item.name }}</td>
          <td>{{ item.category?.name ?? '—' }}</td>
          <td>Bs. {{ Number(item.price).toFixed(2) }}</td>
          <td>
            <span :class="item.typeSale === 'stock' ? 'badge badge-info' : 'badge badge-secondary'">
              {{ item.typeSale === 'stock' ? 'Venta Con Stock' : 'Venta Directa' }}
            </span>
          </td>
          <td>{{ totalStock(item) }}</td>
          <td>
            <span :class="item.status ? 'badge badge-success' : 'badge badge-danger'">
              {{ item.status ? 'Activo' : 'Inactivo' }}
            </span>
          </td>
          <td class="actions-cell">
            <button class="btn btn-sm btn-info" @click="openStockModal(item)">Ver Stock</button>
            <button class="btn btn-sm btn-warning" @click="openEditModal(item)">Editar</button>
          </td>
        </tr>
      </template>
    </DataTable>

    <Pagination :links="items.links" />

    <!-- Create/Edit Modal -->
    <Modal :show="showItemModal" :title="editingItem ? 'Editar Producto' : 'Nuevo Producto'" @close="closeItemModal">
      <form @submit.prevent="submitItem">
        <div class="form-grid">
          <div class="form-group">
            <label class="form-label">Nombre *</label>
            <input v-model="itemForm.name" type="text" class="form-input" :class="{ 'is-invalid': itemForm.errors.name }" required />
            <span v-if="itemForm.errors.name" class="form-error">{{ itemForm.errors.name }}</span>
          </div>

          <div class="form-group">
            <label class="form-label">Categoría *</label>
            <select v-model="itemForm.category_id" class="form-select" :class="{ 'is-invalid': itemForm.errors.category_id }" required>
              <option value="">Seleccionar categoría</option>
              <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
            </select>
            <span v-if="itemForm.errors.category_id" class="form-error">{{ itemForm.errors.category_id }}</span>
          </div>

          <div class="form-group">
            <label class="form-label">Precio (Bs.) *</label>
            <input v-model="itemForm.price" type="number" step="0.01" min="0" class="form-input" :class="{ 'is-invalid': itemForm.errors.price }" required />
            <span v-if="itemForm.errors.price" class="form-error">{{ itemForm.errors.price }}</span>
          </div>

          <div class="form-group">
            <label class="form-label">Tipo de Venta *</label>
            <select v-model="itemForm.typeSale" class="form-select" :class="{ 'is-invalid': itemForm.errors.typeSale }">
              <option value="direct">Venta Directa</option>
              <option value="stock">Venta Con Stock</option>
            </select>
            <span v-if="itemForm.errors.typeSale" class="form-error">{{ itemForm.errors.typeSale }}</span>
          </div>

          <div class="form-group">
            <label class="form-label">Estado</label>
            <select v-model="itemForm.status" class="form-select">
              <option :value="1">Activo</option>
              <option :value="0">Inactivo</option>
            </select>
          </div>

          <div class="form-group form-group--checkbox">
            <label class="form-checkbox-label">
              <input v-model="itemForm.show_in_display" type="checkbox" class="form-checkbox" />
              Mostrar en pantalla de menú
            </label>
          </div>

          <div class="form-group form-group--full">
            <label class="form-label">Detalles</label>
            <textarea v-model="itemForm.details" class="form-textarea" rows="2" placeholder="Descripción del producto..."></textarea>
          </div>

          <div class="form-group form-group--full">
            <label class="form-label">Observación</label>
            <textarea v-model="itemForm.observation" class="form-textarea" rows="2" placeholder="Observaciones adicionales..."></textarea>
          </div>

          <div class="form-group form-group--full">
            <label class="form-label">Imagen</label>
            <input type="file" accept="image/*" class="form-input" @change="handleImageUpload" />
            <div v-if="imagePreview" class="image-preview-wrapper">
              <img :src="imagePreview" alt="Preview" class="image-preview" />
            </div>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" @click="closeItemModal">Cancelar</button>
          <button type="submit" class="btn btn-primary" :disabled="itemForm.processing">
            {{ itemForm.processing ? 'Guardando...' : (editingItem ? 'Actualizar' : 'Crear Producto') }}
          </button>
        </div>
      </form>
    </Modal>

    <!-- Stock Modal -->
    <Modal :show="showStockModal" :title="`Stock: ${selectedItem?.name ?? ''}`" @close="closeStockModal">
      <div v-if="selectedItem">
        <!-- Stock lots table -->
        <h4 class="section-subtitle">Lotes de Stock</h4>
        <div class="table-responsive">
          <table class="datatable">
            <thead>
              <tr>
                <th>Lote</th>
                <th>Vencimiento</th>
                <th>Cant. Original</th>
                <th>Disponible</th>
                <th>Precio Compra</th>
                <th>Tipo</th>
                <th>Observación</th>
                <th>Acciones</th>
              </tr>
            </thead>
            <tbody>
              <tr v-if="!selectedItem.stocks || selectedItem.stocks.length === 0">
                <td colspan="8" class="text-center text-muted">Sin lotes registrados.</td>
              </tr>
              <tr v-for="stock in selectedItem.stocks" :key="stock.id">
                <td>{{ stock.lote ?? '—' }}</td>
                <td>{{ stock.expirationDate ? new Date(stock.expirationDate).toLocaleDateString('es-ES') : '—' }}</td>
                <td>{{ stock.quantity_original ?? stock.quantity }}</td>
                <td>{{ stock.quantity }}</td>
                <td>Bs. {{ Number(stock.pricePurchase ?? 0).toFixed(2) }}</td>
                <td>{{ stock.type ?? '—' }}</td>
                <td>{{ stock.observation ?? '—' }}</td>
                <td>
                  <button class="btn btn-sm btn-danger" @click="deleteStock(selectedItem.id, stock.id)">Eliminar</button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Add stock form -->
        <h4 class="section-subtitle" style="margin-top:1.5rem;">Agregar Stock</h4>
        <form @submit.prevent="submitStock">
          <div class="form-grid">
            <div class="form-group">
              <label class="form-label">Lote</label>
              <input v-model="stockForm.lote" type="text" class="form-input" placeholder="Ej: L-001" />
            </div>
            <div class="form-group">
              <label class="form-label">Fecha de Vencimiento</label>
              <input v-model="stockForm.expirationDate" type="date" class="form-input" />
            </div>
            <div class="form-group">
              <label class="form-label">Cantidad *</label>
              <input v-model="stockForm.quantity" type="number" min="1" class="form-input" required />
            </div>
            <div class="form-group">
              <label class="form-label">Precio de Compra (Bs.)</label>
              <input v-model="stockForm.pricePurchase" type="number" step="0.01" min="0" class="form-input" />
            </div>
            <div class="form-group form-group--full">
              <label class="form-label">Observación</label>
              <textarea v-model="stockForm.observation" class="form-textarea" rows="2"></textarea>
            </div>
          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-primary" :disabled="stockForm.processing">
              {{ stockForm.processing ? 'Agregando...' : 'Agregar Stock' }}
            </button>
          </div>
        </form>
      </div>
    </Modal>
  </AppLayout>
</template>

<script setup>
import { ref, reactive } from 'vue'
import { useForm, router } from '@inertiajs/vue3'
import AppLayout from '@/Components/Layout/AppLayout.vue'
import Modal from '@/Components/UI/Modal.vue'
import Pagination from '@/Components/UI/Pagination.vue'
import DataTable from '@/Components/UI/DataTable.vue'

const props = defineProps({
  items: {
    type: Object,
    required: true,
  },
  categories: {
    type: Array,
    default: () => [],
  },
})

// Filters
const filters = reactive({
  search: '',
  category_id: '',
  status: '',
})

function applyFilters() {
  router.get(
    route('items.index'),
    { search: filters.search, category_id: filters.category_id, status: filters.status },
    { preserveState: true, replace: true }
  )
}

// Item Modal
const showItemModal = ref(false)
const editingItem = ref(null)
const imagePreview = ref(null)

const itemForm = useForm({
  name: '',
  category_id: '',
  price: '',
  typeSale: 'direct',
  status: 1,
  show_in_display: false,
  details: '',
  observation: '',
  image: null,
})

function openCreateModal() {
  editingItem.value = null
  itemForm.reset()
  imagePreview.value = null
  showItemModal.value = true
}

function openEditModal(item) {
  editingItem.value = item
  itemForm.name = item.name
  itemForm.category_id = item.category_id
  itemForm.price = item.price
  itemForm.typeSale = item.typeSale
  itemForm.status = item.status ? 1 : 0
  itemForm.show_in_display = !!item.show_in_display
  itemForm.details = item.details ?? ''
  itemForm.observation = item.observation ?? ''
  itemForm.image = null
  imagePreview.value = item.image ? `/storage/${item.image}` : null
  showItemModal.value = true
}

function closeItemModal() {
  showItemModal.value = false
  editingItem.value = null
  itemForm.reset()
  imagePreview.value = null
}

function handleImageUpload(e) {
  const file = e.target.files[0]
  if (file) {
    itemForm.image = file
    const reader = new FileReader()
    reader.onload = (ev) => { imagePreview.value = ev.target.result }
    reader.readAsDataURL(file)
  }
}

function submitItem() {
  if (editingItem.value) {
    itemForm.post(route('items.update', editingItem.value.id), {
      method: 'put',
      forceFormData: true,
      onSuccess: () => closeItemModal(),
    })
  } else {
    itemForm.post(route('items.store'), {
      forceFormData: true,
      onSuccess: () => closeItemModal(),
    })
  }
}

// Stock Modal
const showStockModal = ref(false)
const selectedItem = ref(null)

const stockForm = useForm({
  lote: '',
  expirationDate: '',
  quantity: '',
  pricePurchase: '',
  observation: '',
})

function openStockModal(item) {
  selectedItem.value = item
  stockForm.reset()
  showStockModal.value = true
}

function closeStockModal() {
  showStockModal.value = false
  selectedItem.value = null
  stockForm.reset()
}

function submitStock() {
  stockForm.post(route('items.stock.store', selectedItem.value.id), {
    onSuccess: () => {
      stockForm.reset()
      router.reload({ only: ['items'] })
    },
  })
}

function deleteStock(itemId, stockId) {
  if (!confirm('¿Eliminar este lote de stock?')) return
  router.delete(route('items.stock.destroy', { item: itemId, stock: stockId }), {
    onSuccess: () => router.reload({ only: ['items'] }),
  })
}

function totalStock(item) {
  if (!item.stocks || item.stocks.length === 0) return 0
  return item.stocks.reduce((sum, s) => sum + (Number(s.quantity) || 0), 0)
}
</script>

<style scoped>
.page-toolbar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 1rem;
  margin-bottom: 1.25rem;
  flex-wrap: wrap;
}

.page-filters {
  display: flex;
  gap: 0.75rem;
  flex-wrap: wrap;
  flex: 1;
}

.item-thumbnail {
  width: 48px;
  height: 48px;
  object-fit: cover;
  border-radius: 6px;
  border: 1px solid #e5e7eb;
}

.item-no-image {
  font-size: 0.75rem;
  color: #9ca3af;
  font-style: italic;
}

.actions-cell {
  display: flex;
  gap: 0.5rem;
  flex-wrap: nowrap;
}

.form-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1rem;
}

.form-group--full {
  grid-column: 1 / -1;
}

.form-group--checkbox {
  display: flex;
  align-items: center;
}

.form-checkbox-label {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  cursor: pointer;
  font-size: 0.9rem;
}

.form-checkbox {
  width: 1rem;
  height: 1rem;
  cursor: pointer;
}

.image-preview-wrapper {
  margin-top: 0.5rem;
}

.image-preview {
  width: 100px;
  height: 100px;
  object-fit: cover;
  border-radius: 6px;
  border: 1px solid #e5e7eb;
}

.modal-footer {
  display: flex;
  justify-content: flex-end;
  gap: 0.75rem;
  margin-top: 1.25rem;
  padding-top: 1rem;
  border-top: 1px solid #e5e7eb;
}

.section-subtitle {
  font-size: 0.95rem;
  font-weight: 600;
  color: #374151;
  margin: 0 0 0.75rem;
}

.table-responsive {
  overflow-x: auto;
}

.datatable {
  width: 100%;
  border-collapse: collapse;
  font-size: 0.85rem;
}

.datatable th {
  background: #f9fafb;
  padding: 0.5rem 0.75rem;
  text-align: left;
  font-weight: 600;
  border-bottom: 2px solid #e5e7eb;
  white-space: nowrap;
}

.datatable td {
  padding: 0.5rem 0.75rem;
  border-bottom: 1px solid #f3f4f6;
  vertical-align: middle;
}

.text-center { text-align: center; }
.text-muted { color: #9ca3af; }
</style>
