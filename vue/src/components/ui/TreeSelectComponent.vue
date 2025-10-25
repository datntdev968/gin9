<template>
  <div>
    <label v-if="label" :for="name" :class="labelClass">
      {{ label }}
      <span v-if="required" class="font-semibold text-red-500">(*)</span>
    </label>

    <a-tree-select
      v-bind="treeSelectBindings"
      :tree-data="treeData"
      :placeholder="placeholder"
      :status="errorMessage ? 'error' : ''"
      :size="size"
      :allow-clear="allowClear"
      :tree-checkable="multiple"
      :show-checked-strategy="SHOW_ALL"
      tree-default-expand-all
      tree-node-filter-prop="label"
      class="w-full"
      :getPopupContainer="(triggerNode) => triggerNode.parentNode"
    />

    <span v-if="errorMessage" class="mt-[6px] block text-[12px] text-red-500">
      {{ errorMessage }}
    </span>
  </div>
</template>

<script setup>
import { computed } from 'vue'
import { useField } from 'vee-validate'
import { TreeSelect } from 'ant-design-vue'
const { SHOW_ALL } = TreeSelect

// Constants
// const SHOW_PARENT = TreeSelect.SHOW_PARENT

// Props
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
  treeData: { type: Array, required: true }, // [{ label, value, children }]
  multiple: { type: Boolean, default: false },
})

// Tạo field với vee-validate
const { value, errorMessage } = useField(props.name, undefined, {
  validateOnValueUpdate: true,
})

// Bindings
const treeSelectBindings = computed(() => ({
  value: value.value,
  'onUpdate:value': (val) => (value.value = val),
}))
</script>
      <!-- :tree-check-strictly="multiple" -->
