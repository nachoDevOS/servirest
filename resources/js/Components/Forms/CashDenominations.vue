<template>
  <div class="denominations-wrapper">
    <h4 class="denominations-title">Denominaciones</h4>
    <div class="denominations-grid">
      <div
        v-for="denom in localDenominations"
        :key="denom.value"
        class="denomination-row"
      >
        <label class="denomination-label">Bs. {{ denom.value }}</label>
        <input
          type="number"
          min="0"
          class="denomination-input"
          :value="denom.quantity"
          @input="updateQuantity(denom.value, $event.target.value)"
          placeholder="0"
        />
        <span class="denomination-subtotal">
          = Bs. {{ (denom.value * (denom.quantity || 0)).toFixed(2) }}
        </span>
      </div>
    </div>
    <div class="denominations-total">
      <span class="denominations-total-label">Total:</span>
      <span class="denominations-total-amount">Bs. {{ total.toFixed(2) }}</span>
    </div>
  </div>
</template>

<script setup>
import { computed, ref, watch } from 'vue'

const DENOMINATION_VALUES = [200, 100, 50, 20, 10, 5, 2, 1, 0.5]

const props = defineProps({
  modelValue: {
    type: Array,
    default: () => [],
  },
})

const emit = defineEmits(['update:modelValue'])

const localDenominations = ref(initDenominations())

function initDenominations() {
  return DENOMINATION_VALUES.map((val) => {
    const existing = props.modelValue.find((d) => d.value === val)
    return { value: val, quantity: existing ? existing.quantity : 0 }
  })
}

watch(
  () => props.modelValue,
  () => {
    localDenominations.value = initDenominations()
  },
  { deep: true }
)

const total = computed(() =>
  localDenominations.value.reduce(
    (sum, d) => sum + d.value * (Number(d.quantity) || 0),
    0
  )
)

function updateQuantity(value, qty) {
  const denom = localDenominations.value.find((d) => d.value === value)
  if (denom) {
    denom.quantity = Number(qty) || 0
  }
  emit('update:modelValue', [...localDenominations.value])
}
</script>

<style scoped>
.denominations-wrapper {
  border: 1px solid #e5e7eb;
  border-radius: 8px;
  padding: 1rem;
  background: #f9fafb;
}

.denominations-title {
  margin: 0 0 0.75rem;
  font-size: 0.95rem;
  font-weight: 600;
  color: #374151;
}

.denominations-grid {
  display: flex;
  flex-direction: column;
  gap: 0.4rem;
}

.denomination-row {
  display: grid;
  grid-template-columns: 80px 90px 1fr;
  align-items: center;
  gap: 0.5rem;
}

.denomination-label {
  font-size: 0.875rem;
  font-weight: 500;
  color: #374151;
  text-align: right;
}

.denomination-input {
  padding: 0.3rem 0.5rem;
  border: 1px solid #d1d5db;
  border-radius: 4px;
  font-size: 0.875rem;
  width: 100%;
  text-align: center;
}

.denomination-input:focus {
  outline: none;
  border-color: #2563eb;
  box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.15);
}

.denomination-subtotal {
  font-size: 0.8rem;
  color: #6b7280;
}

.denominations-total {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-top: 0.75rem;
  padding-top: 0.75rem;
  border-top: 2px solid #e5e7eb;
}

.denominations-total-label {
  font-weight: 600;
  color: #374151;
}

.denominations-total-amount {
  font-weight: 700;
  font-size: 1.1rem;
  color: #1d4ed8;
}
</style>
