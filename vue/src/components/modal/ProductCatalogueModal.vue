<template>
  <a-modal :open="open" title="Thêm danh mục" :footer="null" @cancel="handleCancel">
    <form @submit="handleOk">
      <div class="grid grid-cols-1 gap-4 border-t border-gray-300 pt-2">
        <div class="col-span-12">
          <Input  placeholder="Nhập tên danh mục" name="name" />
        </div>

        <div class="col-span-12">
          <TreeSelect name="parent_id" :treeData="treeData" placeholder="Chọn danh mục cha" />
        </div>

        <div class="col-span-12">
          <div class="flex justify-end gap-2 pt-4">
            <a-button @click="handleCancel"> Huỷ </a-button>
            <a-button type="primary" :loading="loading" html-type="submit">Lưu</a-button>
          </div>
        </div>
      </div>
    </form>
  </a-modal>
</template>

<script setup>
import { Input, TreeSelect } from '@/components'
import useCrud from '@/composables/useCrud'
import { message } from 'ant-design-vue'
import { useForm } from 'vee-validate'
import { ref, watch } from 'vue'
import * as yup from 'yup'

const emits = defineEmits(['success', 'update:openModalCatalogue'])

const props = defineProps({
  openModalCatalogue: { type: Boolean, default: false },
  treeData: { type: Array, default: () => [] },
})

const schema = yup.object({
  name: yup.string().required('Tên danh mục là bắt buộc').min(3, 'Ít nhất 3 ký tự'),
  parent_id: yup.number().nullable(), // cho phép null nếu không chọn
})

const { handleSubmit, resetForm } = useForm({
  validationSchema: schema,
})

const { post, data, loading, meta } = useCrud()

const open = ref(false)

// đóng modal
const handleCancel = () => {
  open.value = false
  emits('update:openModalCatalogue', false)
}

// submit form
const handleOk = handleSubmit(async (values) => {
  // console.log(values)

  try {
    await post('/catalogues', values)
    open.value = false
    emits('update:openModalCatalogue', false)
    emits('success', data.value)
    message.success(meta.value.message)
    console.log(data.value)
    resetForm()
  } catch (error) {
    console.log(error)
  }
})

watch(
  () => props.openModalCatalogue,
  (newVal) => {
    open.value = newVal
  },
)
</script>
