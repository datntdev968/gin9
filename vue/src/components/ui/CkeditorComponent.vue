<template>
  <div>
    <label v-if="label" class="block mb-2 text-sm font-medium text-gray-700">
      {{ label }}
      <span v-if="required" class="text-red-500">*</span>
    </label>
    <textarea ref="editor"></textarea>
    <!-- hiển thị lỗi nếu có -->
    <span v-if="errorMessage" class="text-red-500 text-sm">{{ errorMessage }}</span>
  </div>
</template>

<script setup>
import { ref, onMounted, onBeforeUnmount, watch } from 'vue'
import { useField } from 'vee-validate'

const props = defineProps({
  name: { type: String, required: true },
  label: { type: String, default: '' },
  required: { type: Boolean, default: false },
})

const editor = ref(null)
let ckeditorInstance = null

const { value, errorMessage, handleChange } = useField(props.name)

onMounted(() => {
  if (window.CKEDITOR) {
    ckeditorInstance = window.CKEDITOR.replace(editor.value, {
      height: 300,
    })

    // set giá trị ban đầu
    ckeditorInstance.setData(value.value || '')

    // cập nhật form khi user thay đổi editor
    ckeditorInstance.on('change', () => {
      handleChange(ckeditorInstance.getData())
    })
  }
})

// 🔥 thêm đoạn này để đồng bộ khi setValues hoặc resetForm
watch(
  () => value.value,
  (newVal) => {
    if (ckeditorInstance && newVal !== ckeditorInstance.getData()) {
      ckeditorInstance.setData(newVal || '')
    }
  },
)

onBeforeUnmount(() => {
  if (ckeditorInstance) {
    ckeditorInstance.destroy(true)
    ckeditorInstance = null
  }
})
</script>
