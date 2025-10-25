<template>
  <div>
    <!-- Group mode: nhiều lựa chọn -->
    <a-radio-group v-if="isGroup" v-model:value="value" :options="options" />

    <!-- Simple mode: chỉ 1 lựa chọn cụ thể -->
    <a-radio v-else v-model:checked="value" @change="handleSimpleChange">
      {{ label }}
    </a-radio>

    <span v-if="errorMessage" class="mt-1 block text-[12px] text-red-500">
      {{ errorMessage }}
    </span>
  </div>
</template>

<script setup>
import { useField } from 'vee-validate'
import { computed, watch } from 'vue'

const emits = defineEmits(['onChange'])

const props = defineProps({
  name: { type: String, required: true },
  label: { type: String, default: '' },
  mode: { type: String, default: 'group' }, // 'group' | 'simple'
  valueOption: { type: [String, Number, Boolean], default: true }, // dùng cho simple
  options: { type: Array, default: () => [] }, // dùng cho group
  oldValue: { type: [String, Number, Boolean], default: false },
})

const { value, errorMessage } = useField(props.name)

const isGroup = computed(() => props.mode === 'group')

function handleSimpleChange(e) {
  if (!e.target.checked) {
    value.value = null
  }

  emits('onChange', value.value)
}

// Gán oldValue nếu khác hiện tại
watch(
  () => props.oldValue,
  (newVal) => {
    if (newVal !== undefined && newVal !== value.value) {
      value.value = newVal
    }
  },
  { immediate: true },
)
</script>

<style scoped lang="scss"></style>
