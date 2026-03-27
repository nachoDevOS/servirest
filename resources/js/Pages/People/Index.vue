<template>
  <AppLayout title="Personas">
    <!-- Toolbar -->
    <div class="page-toolbar">
      <div class="page-filters">
        <input
          v-model="filters.search"
          type="text"
          class="form-input"
          placeholder="Buscar por CI, nombre, email..."
          @input="applyFilters"
        />
      </div>
      <button class="btn btn-primary" @click="openCreateModal">+ Nueva Persona</button>
    </div>

    <!-- Table -->
    <DataTable>
      <template #thead>
        <tr>
          <th>CI</th>
          <th>Nombre Completo</th>
          <th>Teléfono</th>
          <th>Email</th>
          <th>Género</th>
          <th>Estado</th>
          <th>Acciones</th>
        </tr>
      </template>
      <template #tbody>
        <tr v-if="people.data.length === 0">
          <td colspan="7" class="text-center text-muted">No hay personas registradas.</td>
        </tr>
        <tr v-for="person in people.data" :key="person.id">
          <td>{{ person.ci }}</td>
          <td>{{ fullName(person) }}</td>
          <td>{{ person.country_code ? `${person.country_code} ${person.phone}` : (person.phone ?? '—') }}</td>
          <td>{{ person.email ?? '—' }}</td>
          <td>{{ genderLabel(person.gender) }}</td>
          <td>
            <span :class="person.status ? 'badge badge-success' : 'badge badge-danger'">
              {{ person.status ? 'Activo' : 'Inactivo' }}
            </span>
          </td>
          <td class="actions-cell">
            <button class="btn btn-sm btn-warning" @click="openEditModal(person)">Editar</button>
          </td>
        </tr>
      </template>
    </DataTable>

    <Pagination :links="people.links" />

    <!-- Create/Edit Modal -->
    <Modal
      :show="showModal"
      :title="editingPerson ? 'Editar Persona' : 'Nueva Persona'"
      @close="closeModal"
    >
      <form @submit.prevent="submitForm">
        <div class="form-grid">
          <div class="form-group">
            <label class="form-label">CI *</label>
            <input v-model="form.ci" type="text" class="form-input" :class="{ 'is-invalid': form.errors.ci }" required />
            <span v-if="form.errors.ci" class="form-error">{{ form.errors.ci }}</span>
          </div>

          <div class="form-group">
            <label class="form-label">Primer Nombre *</label>
            <input v-model="form.first_name" type="text" class="form-input" :class="{ 'is-invalid': form.errors.first_name }" required />
            <span v-if="form.errors.first_name" class="form-error">{{ form.errors.first_name }}</span>
          </div>

          <div class="form-group">
            <label class="form-label">Segundo Nombre</label>
            <input v-model="form.middle_name" type="text" class="form-input" />
          </div>

          <div class="form-group">
            <label class="form-label">Apellido Paterno *</label>
            <input v-model="form.paternal_surname" type="text" class="form-input" :class="{ 'is-invalid': form.errors.paternal_surname }" required />
            <span v-if="form.errors.paternal_surname" class="form-error">{{ form.errors.paternal_surname }}</span>
          </div>

          <div class="form-group">
            <label class="form-label">Apellido Materno</label>
            <input v-model="form.maternal_surname" type="text" class="form-input" />
          </div>

          <div class="form-group">
            <label class="form-label">Fecha de Nacimiento</label>
            <input v-model="form.birth_date" type="date" class="form-input" />
          </div>

          <div class="form-group">
            <label class="form-label">Género</label>
            <select v-model="form.gender" class="form-select">
              <option value="">Seleccionar</option>
              <option value="M">Masculino</option>
              <option value="F">Femenino</option>
              <option value="O">Otro</option>
            </select>
          </div>

          <div class="form-group">
            <label class="form-label">Email</label>
            <input v-model="form.email" type="email" class="form-input" :class="{ 'is-invalid': form.errors.email }" />
            <span v-if="form.errors.email" class="form-error">{{ form.errors.email }}</span>
          </div>

          <div class="form-group phone-group">
            <label class="form-label">Teléfono</label>
            <div class="phone-input-wrapper">
              <select v-model="form.country_code" class="form-select phone-code">
                <option value="+591">+591</option>
                <option value="+54">+54</option>
                <option value="+56">+56</option>
                <option value="+55">+55</option>
                <option value="+51">+51</option>
              </select>
              <input v-model="form.phone" type="tel" class="form-input phone-number" placeholder="Número" />
            </div>
          </div>

          <div class="form-group form-group--full">
            <label class="form-label">Dirección</label>
            <textarea v-model="form.address" class="form-textarea" rows="2" placeholder="Dirección completa..."></textarea>
          </div>

          <div class="form-group">
            <label class="form-label">Estado</label>
            <select v-model="form.status" class="form-select">
              <option :value="1">Activo</option>
              <option :value="0">Inactivo</option>
            </select>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" @click="closeModal">Cancelar</button>
          <button type="submit" class="btn btn-primary" :disabled="form.processing">
            {{ form.processing ? 'Guardando...' : (editingPerson ? 'Actualizar' : 'Crear Persona') }}
          </button>
        </div>
      </form>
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

defineProps({
  people: {
    type: Object,
    required: true,
  },
})

const filters = reactive({ search: '' })

function applyFilters() {
  router.get(route('people.index'), { search: filters.search }, { preserveState: true, replace: true })
}

const showModal = ref(false)
const editingPerson = ref(null)

const form = useForm({
  ci: '',
  first_name: '',
  middle_name: '',
  paternal_surname: '',
  maternal_surname: '',
  birth_date: '',
  gender: '',
  email: '',
  country_code: '+591',
  phone: '',
  address: '',
  status: 1,
})

function openCreateModal() {
  editingPerson.value = null
  form.reset()
  form.country_code = '+591'
  form.status = 1
  showModal.value = true
}

function openEditModal(person) {
  editingPerson.value = person
  form.ci = person.ci ?? ''
  form.first_name = person.first_name ?? ''
  form.middle_name = person.middle_name ?? ''
  form.paternal_surname = person.paternal_surname ?? ''
  form.maternal_surname = person.maternal_surname ?? ''
  form.birth_date = person.birth_date ? person.birth_date.substring(0, 10) : ''
  form.gender = person.gender ?? ''
  form.email = person.email ?? ''
  form.country_code = person.country_code ?? '+591'
  form.phone = person.phone ?? ''
  form.address = person.address ?? ''
  form.status = person.status ? 1 : 0
  showModal.value = true
}

function closeModal() {
  showModal.value = false
  editingPerson.value = null
  form.reset()
}

function submitForm() {
  if (editingPerson.value) {
    form.put(route('people.update', editingPerson.value.id), {
      onSuccess: () => closeModal(),
    })
  } else {
    form.post(route('people.store'), {
      onSuccess: () => closeModal(),
    })
  }
}

function fullName(person) {
  return [person.first_name, person.middle_name, person.paternal_surname, person.maternal_surname]
    .filter(Boolean)
    .join(' ')
}

function genderLabel(gender) {
  const map = { M: 'Masculino', F: 'Femenino', O: 'Otro' }
  return map[gender] ?? '—'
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
  flex: 1;
}

.actions-cell {
  display: flex;
  gap: 0.5rem;
}

.form-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1rem;
}

.form-group--full {
  grid-column: 1 / -1;
}

.phone-group { grid-column: span 1; }

.phone-input-wrapper {
  display: flex;
  gap: 0.5rem;
}

.phone-code {
  width: 90px;
  flex-shrink: 0;
}

.phone-number {
  flex: 1;
}

.modal-footer {
  display: flex;
  justify-content: flex-end;
  gap: 0.75rem;
  margin-top: 1.25rem;
  padding-top: 1rem;
  border-top: 1px solid #e5e7eb;
}

.text-center { text-align: center; }
.text-muted { color: #9ca3af; }
</style>
