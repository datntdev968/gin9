<template>
  <div class="w-full">
    <div
      :class="[
        'relative inline-block cursor-pointer transition-colors rounded-md',
        isChecked ? 'bg-[#1e8c32]' : 'bg-gray-300',
        loading ? 'opacity-50 cursor-wait' : '',
      ]"
      class="w-13 h-7"
      @click="toggle"
    >
      <span
        :class="['absolute top-[4px] bg-white transition-transform rounded-sm shadow']"
        :style="{
          width: '20px',
          height: '20px',
          transform: isChecked ? 'translateX(28px)' : 'translateX(4px)',
        }"
      ></span>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'
import useCrud from '@/composables/useCrud.js'
import { message } from 'ant-design-vue'

const { post, meta, error, loading } = useCrud()

const props = defineProps({
  record: { type: Object, required: true },
  field: { type: String, required: true },
  modelName: { type: String, required: true },
})

// Xác định trạng thái check: record[field] == 1 là bật
const isChecked = computed(() => props.record[props.field] == 1)

// Toggle và call API
async function toggle() {
  // Lưu giá trị hiện tại
  const oldValue = props.record[props.field]
  const newValue = oldValue == 1 ? 2 : 1

  try {
    await post(`/bulk/published`, {
      ids: [props.record.id],
      model: props.modelName,
    })
    // eslint-disable-next-line vue/no-mutating-props
    props.record[props.field] = newValue
    message.success(meta.value.message)
  } catch (err) {
    console.error(err)
    // eslint-disable-next-line vue/no-mutating-props
    props.record[props.field] = oldValue
    message.error(error.value || 'Có lỗi xảy ra')
  }
}
</script>

<style lang="scss" scoped></style>
