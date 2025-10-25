<script setup>
import { useField } from 'vee-validate'
import { computed, watch } from 'vue'

const emits = defineEmits(['onChange'])

const props = defineProps({
  name: { type: String, required: true },
  label: { type: String, default: '' },
  options: { type: Array, default: () => [] },
  mode: { type: String, default: 'single' }, // 'single' | 'group'
  direction: { type: String, default: 'horizontal' }, // 'horizontal' | 'vertical'
  oldValue: { type: [String, Number, Object, Array, Boolean], default: false },
})

const { value, errorMessage } = useField(props.name)

const isGroup = computed(() => props.mode === 'group')

watch(
  () => props.oldValue,
  (newVal) => {
    if (newVal && newVal !== undefined && newVal !== value.value) {
      value.value = props.mode === 'single' ? Boolean(newVal) : newVal
    }
  },
  { immediate: true },
)

const handleChange = (val) => {
  emits('onChange', val)
}
</script>

<template>
  <div>
    <a-checkbox-group
      v-if="isGroup"
      v-model:value="value"
      :options="options"
      :class="['checkbox-group', direction]"
      @change="handleChange"
    />

    <a-checkbox v-else v-model:checked="value" :id="name" @change="handleChange">
      {{ label }}
    </a-checkbox>

    <span v-if="errorMessage" class="mt-1 block text-[12px] text-red-500">
      {{ errorMessage }}
    </span>
  </div>
</template>

<style scoped>
.checkbox-group.horizontal {
  display: flex;
  flex-wrap: wrap;
  gap: 8px 16px;
}

.checkbox-group.vertical {
  display: flex;
  flex-direction: column;
  gap: 8px;
}
</style>
