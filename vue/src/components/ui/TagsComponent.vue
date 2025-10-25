<template>
  <div>
    <!-- Label -->
    <label v-if="label" :for="name" :class="labelClass">
      {{ label }}
      <span v-if="required" class="font-semibold text-red-500">(*)</span>
    </label>

    <!-- Select -->
    <a-select
      v-bind="selectBindings"
      :options="options"
      :mode="mode"
      :show-search="showSearch"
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

    <!-- Error -->
    <span v-if="errorMessage" class="mt-[6px] block text-[12px] text-red-500">
      {{ errorMessage }}
    </span>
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
  multiple: { type: Boolean, default: false }, // chọn nhiều
  allowInput: { type: Boolean, default: false }, // cho nhập thêm ngoài options
  showSearch: { type: Boolean, default: true },
  defaultValue: { type: [String, Number, Array], default: null },
})

// Config cho vee-validate
const option = { validateOnValueUpdate: true }
if (props.defaultValue !== null) {
  option.initialValue = props.defaultValue
}
const { value, errorMessage } = useField(props.name, undefined, option)

// Mode của select
const mode = computed(() => {
  if (props.allowInput) return 'tags' // nhập ngoài options
  if (props.multiple) return 'multiple' // chọn nhiều
  return undefined // single
})

// Filter option
const filterOption = computed(() => {
  if (props.allowInput) return undefined // để mặc định, tags tự xử lý
  return (input, option) => option.label.toLowerCase().includes(input.toLowerCase())
})

// Bindings cho vee-validate
const selectBindings = computed(() => ({
  value: value.value,
  'onUpdate:value': (val) => (value.value = val),
}))

// Emit khi change
const handleChange = (val) => {
  emits('onChange', val)
}
</script>
