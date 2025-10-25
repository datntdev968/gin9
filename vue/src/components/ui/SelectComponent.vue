<template>
  <div>
    <label v-if="label" :for="name" :class="labelClass">
      {{ label }}
      <span v-if="required" class="font-semibold text-red-500">(*)</span>
    </label>

    <a-select
      v-bind="selectBindings"
      :options="options"
      :mode="mode"
      :show-search="allowInput ? true : false"
      :filter-option="filterOption"
      :placeholder="placeholder"
      :status="errorMessage ? 'error' : ''"
      :size="size"
      :allow-clear="allowClear"
      :id="name"
      class="w-full"
      @change="handleChange"
      :get-popup-container="(triggerNode) => triggerNode.parentNode"
    />

    <span v-if="errorMessage" class="mt-[6px] block text-[12px] text-red-500">{{
      errorMessage
    }}</span>
  </div>
</template>

<script setup>
import { computed } from 'vue'
import { useField } from 'vee-validate'

const emits = defineEmits(['onChange'])

const props = defineProps({
  name: { type: String, required: true },
  label: { type: String, default: '' },
  labelClass: {
    type: String,
    default: 'mb-1 block text-sm font-medium text-gray-800',
  },
  required: { type: [Boolean, String], default: false },
  placeholder: { type: String, default: 'Chọn...' },
  size: { type: String, default: 'large' },
  allowClear: { type: Boolean, default: true },
  options: { type: Array, required: true }, // [{ label: '', value: '' }]
  multiple: { type: Boolean, default: false },
  allowInput: { type: Boolean, default: false }, // Cho phép nhập ngoài options
  showSearch: { type: Boolean, default: true },
  defaultValue: { type: [String, Number, Array], default: null },
})

// Mode của select
const mode = computed(() => {
  if (props.allowInput) return 'tags'
  if (props.multiple) return 'multiple'
  return undefined // single
})

const option = {
  validateOnValueUpdate: true,
}

if (props.defaultValue !== null) {
  option.initialValue = props.defaultValue
}

// Tạo field với vee-validate
const { value, errorMessage } = useField(props.name, undefined, option)

const handleChange = (value) => {
  emits('onChange', value)
}

// Logic filter option khi search:
const filterOption = computed(() => {
  return props.allowInput
    ? undefined // để mặc định
    : (input, option) => option.label.toLowerCase().includes(input.toLowerCase())
})

// Bindings
const selectBindings = computed(() => ({
  value: value.value,
  'onUpdate:value': (val) => (value.value = val),
}))
</script>
