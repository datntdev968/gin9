<template>
  <div>
    <Breadcrumb :items="items" />

    <form @submit="onSubmit">
      <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
        <div class="md:col-span-9">
          <Card>
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
              <div class="md:col-span-12">
                <Input
                  label="Tên bộ sưu tập"
                  name="name"
                  placeholder="Nhập tên bộ sưu tập"
                  required
                />
              </div>

              <div class="md:col-span-12">
                <Input
                  typeInput="textarea"
                  label="Mô tả"
                  name="description"
                  placeholder="Nhập mô tả"
                  :maxlength="400"
                />
              </div>
            </div>
          </Card>
        </div>
        <div class="md:col-span-3">
          <Submit :loading="loading" @buttonSubmit="buttonSubmit" :id="id" />

          <Card title="Trạng thái">
            <Select name="published" :options="status" :defaultValue="1" />
          </Card>

          <Card title="Là nổi bật?">
            <FormSwitch name="is_featured" :defaultValue="false" />
          </Card>

          <Card title="Thứ tự">
            <Input name="sort_order" typeInput="number" placeholder="Nhập thứ tự" />
          </Card>

          <Card title="Hình ảnh">
            <Media name="image" />
          </Card>
        </div>
      </div>
    </form>
  </div>
</template>

<script setup>
import { Breadcrumb, Card, FormSwitch, Submit, Input, Media, Select } from '@/components'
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
  apiRoute: 'product-collections',
  title: 'Tạo mới bộ sưu tập',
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

const items = ref([
  { title: 'Bộ sưu tập', routeName: 'product-collections.index' },
  { title: state.title },
])
const button = ref('')

// Crud methods
const { getOne, post, put, loading, error, data, meta } = useCrud()

// Form setup
const schema = yup.object({
  name: yup.string().required('Tên không được để trống!'),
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
      router.push('/admin/product-collections')
    }
  } catch (err) {
    console.error(err)
    message.error(error.value)
  }
})

watch(
  () => [id.value, data.value?.name || ''],
  ([idVal, name]) => {
    state.title = idVal ? `Chỉnh sửa bộ sựu tập - ${name}` : 'Tạo mới bộ sựu tập'
  },
  { immediate: true },
)

watch(
  () => state.title,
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
    // message.error(error.value || 'Đã có lỗi xảy ra khi tải dữ liệu!')
  }
}

// Init
onMounted(() => {
  if (id.value) {
    fetchData()
  }
})
</script>

<style scoped></style>
