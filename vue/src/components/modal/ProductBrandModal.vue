<template>
  <a-modal :open="open" title="Thêm thương hiệu" :footer="null" @cancel="handleCancel">
    <form @submit="handleOk">
      <div class="grid grid-cols-1 gap-4 border-t border-gray-300 pt-2">
        <div class="col-span-12">
          <Input  placeholder="Nhập tên thương hiệu" name="name" />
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
import { Input } from '@/components'
import useCrud from '@/composables/useCrud'
import { message } from 'ant-design-vue'
import { useForm } from 'vee-validate'
import * as yup from 'yup'

defineProps({
  open: { type: Boolean, default: false },
})

const { loading, post, data, meta } = useCrud()

const emits = defineEmits(['update:open', 'handleSubmitBrand'])

const schema = yup.object({
  name: yup.string().required('Tên thương hiệu là bắt buộc'),
})

const { handleSubmit, resetForm } = useForm({
  validationSchema: schema,
})

const handleCancel = () => {
  emits('update:open', false)
  resetForm()
}

const handleOk = handleSubmit(async (values) => {
  try {
    await post('/brands', values)
    message.success(meta.value.message)
    emits('handleSubmitBrand', data.value)
    emits('update:open', false)
  } catch (error) {
    console.log(error)
  }
})
</script>

<style lang="scss" scoped></style>
