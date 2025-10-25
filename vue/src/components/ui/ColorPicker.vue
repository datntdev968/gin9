<template>
  <div>
    <label v-if="label" class="mb-1 block text-sm font-medium text-gray-700">{{ label }}</label>
    <ColorPicker v-model:pureColor="value" :format="format" class="w-full" />
    <span v-if="errorMessage" class="text-red-500 text-sm">{{ errorMessage }}</span>
  </div>
</template>

<script setup>
import 'vue3-colorpicker/style.css'
import { ColorPicker } from 'vue3-colorpicker'
import { useField } from 'vee-validate'

const props = defineProps({
  name: { type: String, required: true },
  label: { type: String, default: '' },
  format: { type: String, default: 'rgba' },
})

const { value, errorMessage } = useField(props.name)
</script>
