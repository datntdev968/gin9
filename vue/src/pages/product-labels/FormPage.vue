<template>
  <div>
    <Breadcrumb :items="items" />

    <form @submit="onSubmit">
      <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
        <div class="md:col-span-9">
          <Card>
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
              <div class="md:col-span-12">
                <Input label="Tên nhãn" name="name" placeholder="Nhập tên nhãn" required />
              </div>
              <div class="md:col-span-12">
                <ColorPicker name="background_color" label="Màu nền" />
              </div>

              <div class="md:col-span-12">
                <ColorPicker name="text_color" label="Màu chữ" />
              </div>
            </div>
            <span class="text-sm text-gray-500 mt-3 block"
              >Màu này sẽ được sử dụng cho văn bản nhãn sản phẩm khi nhãn xuất hiện trong huy hiệu
              sản phẩm.</span
            >
          </Card>
        </div>
        <div class="md:col-span-3">
          <Submit :loading="loading" @buttonSubmit="buttonSubmit" :id="id" />

          <Card title="Trạng thái">
            <Select name="published" :options="status" :defaultValue="1" />
          </Card>

          <Card title="Biểu tượng">
            <Media name="icon" />
          </Card>
        </div>
      </div>
    </form>
  </div>
</template>

<script setup>
import { Breadcrumb, Card, Submit, Input, Media, Select, ColorPicker } from '@/components'
import { useForm } from 'vee-validate'
import * as yup from 'yup'
import useCrud from '@/composables/useCrud.js'
import { message } from 'ant-design-vue'
import { useRoute, useRouter } from 'vue-router'
import { computed, ref, watch, onMounted, reactive } from 'vue'

// State & route
const route = useRoute()
const router = useRouter()
const id = computed(() => route.params.id || null)
const state = reactive({
  apiRoute: 'product-labels',
})

const status = ref([
  {
    label: 'Hoạt động',
    value: 1,
  },
  {
    label: 'Ngưng hoạt động',
    value: 0,
  },
])

const title = ref('Tạo mới nhãn')
const items = ref([{ title: 'nhãn', routeName: 'product-labels.index' }, { title: title }])
const button = ref('')

// Crud methods
const { getOne, post, put, loading, error, data, meta } = useCrud()

// Form setup
const schema = yup.object({
  name: yup.string().required('Tên nhãn không được để trống!'),
})

const { handleSubmit, resetForm, setValues } = useForm({
  validationSchema: schema,
})

// Handlers
const buttonSubmit = (text) => (button.value = text)

const onSubmit = handleSubmit(async (values) => {
  try {
    await (id.value ? put(`${state.apiRoute}/${id.value}`, values) : post(state.apiRoute, values))

    message.success(meta.value.message)

    if (button.value === 'save') {
      !id.value && resetForm()
    } else {
      router.push('/admin/product-labels')
    }
  } catch (err) {
    console.error(err)
    message.error(error.value)
  }
})

watch(
  () => [id.value, data.value?.name || ''],
  ([idVal, name]) => {
    title.value = idVal ? `Chỉnh sửa nhãn - ${name}` : 'Tạo mới nhãn'
  },
  { immediate: true },
)

watch(
  title,
  (val) => {
    document.title = val
  },
  { immediate: true },
)

async function fetchData() {
  try {
    await getOne(`${state.apiRoute}/${id.value}`)
    data.value.published = data.value.published ? 1 : 0
    setValues(data.value)
  } catch (err) {
    console.error(err)
    message.error(error.value || 'Đã có lỗi xảy ra khi tải dữ liệu!')
  }
}

// Init
onMounted(() => {
  id.value && fetchData()
})
</script>

<style scoped></style>
