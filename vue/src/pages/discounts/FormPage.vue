<template>
  <div>
    <Breadcrumb :items="items" />

    <form @submit="onSubmit">
      <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
        <!-- ======== BÊN TRÁI (9/12) ======== -->
        <div class="md:col-span-9 space-y-4">
          <!-- Thông tin cơ bản -->
          <Card>
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
              <div class="md:col-span-6">
                <Input
                  label="Mã giảm giá"
                  name="code"
                  :maxlength="50"
                  placeholder="Nhập mã"
                  required
                  @input="convertUppercase"
                />
              </div>
              <div class="md:col-span-6">
                <Input label="Tên chương trình" name="name" placeholder="Nhập tên" required />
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

          <!-- Điều kiện áp dụng -->
          <Card>
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
              <div class="md:col-span-4">
                <Select
                  label="Loại khuyến mãi"
                  name="type"
                  :options="[
                    { label: 'Phần trăm', value: 'percentage' },
                    { label: 'Giá cố định', value: 'fixed' },
                    { label: 'Miễn phí vận chuyển', value: 'free_shipping' },
                  ]"
                  required
                />
              </div>

              <div class="md:col-span-4">
                <Input
                  label="Giá trị giảm"
                  name="discount_value"
                  placeholder="0"
                  typeInput="number"
                  required
                />
              </div>

              <div class="md:col-span-4">
                <Select
                  label="Áp dụng cho"
                  name="applies_to"
                  :options="[
                    { label: 'Toàn bộ đơn hàng', value: 'all_order' },
                    { label: 'Đơn hàng từ giá trị', value: 'order_amount_from' },
                    { label: 'Bộ sưu tập sản phẩm', value: 'product_collection' },
                    { label: 'Danh mục sản phẩm', value: 'product_catalogue' },
                    { label: 'Sản phẩm cụ thể', value: 'product' },
                    { label: 'Khách hàng cụ thể', value: 'customer' },
                    { label: 'Biến thể sản phẩm', value: 'variant' },
                    { label: 'Chỉ một lần cho mỗi khách hàng', value: 'once_per_customer' },
                  ]"
                  :defaultValue="selectedApplyTo"
                  required
                  @onChange="handleChange"
                />
              </div>

              <div class="md:col-span-4">
                <Input
                  label="Giá trị giảm tối đa"
                  name="max_discount_value"
                  placeholder="0"
                  typeInput="number"
                />
              </div>

              <div class="md:col-span-4">
                <Input
                  label="Giới hạn số lượt sử dụng"
                  name="usage_limit"
                  typeInput="number"
                  placeholder="0"
                />
              </div>

              <div class="md:col-span-4">
                <Input
                  label="Giới hạn mỗi người"
                  name="usage_limit_per_user"
                  typeInput="number"
                  placeholder="0"
                />
              </div>

              <div class="md:col-span-4" v-if="selectedApplyTo === 'order_amount_from'">
                <Input
                  label="Giá trị đơn hàng tối thiểu"
                  name="min_order_value"
                  placeholder="0"
                  typeInput="number"
                />
              </div>

              <div class="md:col-span-4" v-if="selectedApplyTo === 'product_catalogue'">
                <TreeSelect label="Chọn danh mục" name="parent_id" :treeData="treeData" />
              </div>

              <div class="md:col-span-4" v-if="selectedApplyTo === 'product_collection'">
                <Select label="Chọn bộ sưu tập" name="collection_id" :options="collectionOptions" />
              </div>
            </div>
          </Card>

          <Card v-if="selectedApplyTo === 'product'">
            <SearchSelectCard
              v-model="selectedProduct"
              label="Tìm kiếm sản phẩm"
              placeholder="Tìm sản phẩm..."
            />
          </Card>
        </div>

        <!-- ======== BÊN PHẢI (3/12) ======== -->
        <div class="md:col-span-3 space-y-4 sticky top-4">
          <Submit :loading="loading" @buttonSubmit="buttonSubmit" :id="id" />

          <Card title="Trạng thái">
            <Select name="published" :options="status" :defaultValue="1" />
          </Card>

          <Card title="Ngày bắt đầu">
            <Date name="start_date" type="datetime" format="DD-MM-YYYY HH:mm" />
          </Card>

          <Card title="Ngày kết thúc">
            <Date name="end_date" type="datetime" format="DD-MM-YYYY HH:mm" />
          </Card>
        </div>
      </div>
    </form>
  </div>
</template>

<script setup>
import { Breadcrumb, Card, Submit, Input, Select, Date, TreeSelect, SearchSelectCard } from '@/components'
import { useForm } from 'vee-validate'
import * as yup from 'yup'
import useCrud from '@/composables/useCrud.js'
import { message } from 'ant-design-vue'
import { useRoute, useRouter } from 'vue-router'
import { computed, ref, watch, onMounted, reactive } from 'vue'
import { normalizeUppercase } from '@/utils/helpers'

// State & route
const route = useRoute()
const router = useRouter()
const id = computed(() => route.params.id || null)
const state = reactive({
  apiRoute: 'product-labels',
})

// Crud methods
const { getList, getOne, post, put, loading, error, data, meta } = useCrud()

const selectedApplyTo = ref('all_order')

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

const title = ref('Tạo mới mã giảm giá')
const items = ref([{ title: 'mã giảm giá', routeName: 'product-labels.index' }, { title: title }])
const button = ref('')
const treeData = ref([])
const collectionOptions = ref([])

const handleChange = (val) => {
  selectedApplyTo.value = val

  loadApplyToOptions()
}

const loadApplyToOptions = async () => {
  let api = ''

  switch (selectedApplyTo.value) {
    case 'product_catalogue':
      api = 'catalogues/list'
      break
    case 'product_collection':
      api = 'product-collections/list'
      break
    default:
      return []
  }

  try {
    await getList(api)
    treeData.value = data.value
    collectionOptions.value = data.value
  } catch (xhr) {
    console.log(xhr)
  }
}

// Form setup
const schema = yup.object({
  name: yup.string().required('Tên mã giảm giá không được để trống!'),
})

const { handleSubmit, resetForm, setValues, setFieldValue } = useForm({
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
      router.push('/admin/brands')
    }
  } catch (err) {
    console.error(err)
    message.error(error.value)
  }
})

const convertUppercase = (e) => {
  setFieldValue('code', normalizeUppercase(e.target.value))
}

watch(
  () => [id.value, data.value?.name || ''],
  ([idVal, name]) => {
    title.value = idVal ? `Chỉnh sửa mã giảm giá - ${name}` : 'Tạo mới mã giảm giá'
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
    // message.error(error.value || 'Đã có lỗi xảy ra khi tải dữ liệu!')
  }
}

// Init
onMounted(() => {
  id.value && fetchData()
})
</script>

<style scoped></style>
