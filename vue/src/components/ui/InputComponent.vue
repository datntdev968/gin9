<template>
  <div>
    <label
      v-if="props.label && props.typeInput !== 'checkbox' && props.typeInput !== 'radio'"
      :for="props.name"
      :class="[props.labelClass, props.tooltip ? 'flex items-center gap-1' : '']"
    >
      {{ props.label }}
      <a-tooltip v-if="props.tooltip" placement="top">
        <template #title>{{ props.tooltip }}</template>
        <AlertCircle class="w-4 h-4 text-blue-500 cursor-pointer" />
      </a-tooltip>
      <span v-if="props.required" class="font-semibold text-red-500">(*)</span>
    </label>

    <a-input-number v-if="props.typeInput === 'number'" v-bind="numberBindings" />

    <!-- a-input -->
    <a-input
      v-if="props.typeInput === 'text' && props.type !== 'password'"
      v-bind="inputBindings"
    />

    <!-- a-input-password -->
    <a-input-password
      v-if="props.typeInput === 'text' && props.type === 'password'"
      v-bind="inputBindings"
    />

    <input v-if="props.typeInput === 'hidden'" type="hidden" :name="props.name" :value="oldValue" />

    <!-- a-textarea -->
    <a-textarea v-if="props.typeInput === 'textarea'" v-bind="textareaBindings" />

    <span v-if="errorMessage" class="mt-1 block text-[12px] text-red-500">
      {{ errorMessage }}
    </span>
  </div>
</template>

<script setup>
import { computed, watch, useAttrs } from 'vue'
import { useField } from 'vee-validate'
import { AlertCircle } from 'lucide-vue-next'

defineOptions({ inheritAttrs: false })

const props = defineProps({
  typeInput: { type: String, default: 'text' }, // text, textarea, checkbox, radio
  required: { type: [Boolean, String], default: false },
  label: { type: String, default: '' },
  labelClass: {
    type: String,
    default: 'mb-1 block text-sm font-medium text-gray-800',
  },
  name: { type: String, required: true },
  className: { type: String, default: '' },
  type: { type: String, default: 'text' }, // for text input/password
  placeholder: { type: String, default: '' },
  size: { type: String, default: 'large' },
  maxlength: { type: [Number], default: 200 },
  options: { type: Array, default: () => [] }, // for radio
  showCount: { type: Boolean, default: true },
  tooltip: { type: String, default: '' },
  oldValue: { type: [String, Number, Array], default: '' },
  suffix: { type: String, default: '' },
  formatPrice: { type: Boolean, default: true },
  autoSize: { type: Object, default: () => {} },
})

// VeeValidate useField
const { value, errorMessage } = useField(props.name, undefined, {
  // initialValue: props.typeInput === 'number' ? 0 : '',
})

const attrs = useAttrs()

// Bindings for a-input and a-input-password
const inputBindings = computed(() => {
  const bindings = {
    value: value.value,
    'onUpdate:value': (val) => (value.value = val),
    id: props.name,
    type: props.type,
    placeholder: props.placeholder,
    status: errorMessage.value ? 'error' : '',
    size: props.size,
    allowClear: true,
    class: props.className,
    showCount: props.showCount,
    suffix: props.suffix,
    ...attrs,
  }

  if (props.showCount) {
    bindings.maxlength = props.maxlength
  }

  return bindings
})

const numberBindings = computed(() => ({
  value: value.value,
  'onUpdate:value': (val) => (value.value = val),
  id: props.name,
  placeholder: props.placeholder,
  status: errorMessage.value ? 'error' : '',
  min: 0,
  size: props.size,
  class: props.className,
  style: 'width: 100%',
  ...(props.formatPrice
    ? {
        formatter: (val) => {
          if (val === null || val === undefined || val === '') return ''
          return val.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')
        },
        parser: (val) => {
          if (!val) return ''
          return val
            .toString()
            .replace(/\./g, '')
            .replace(/[^0-9]/g, '')
        },
      }
    : {}),
}))

// Bindings for a-textarea
const textareaBindings = computed(() => ({
  ...inputBindings.value,
  showCount: true,
  maxlength: props.maxlength > 0 ? props.maxlength : undefined,
  autoSize: props.autoSize,
}))

watch(
  () => props.oldValue,
  (newOldValue) => {
    if (newOldValue && newOldValue !== undefined && newOldValue !== value.value) {
      value.value = newOldValue
    }
  },
  { immediate: true },
)
</script>
