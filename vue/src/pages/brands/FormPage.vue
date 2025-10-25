<template>
  <div>
    <Breadcrumb :items="items" />

    <form @submit="onSubmit">
      <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
        <div class="md:col-span-9">
          <Card>
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
              <div class="md:col-span-12">
                <Input label="Tên danh mục" name="name" placeholder="Nhập tên danh mục" required />
              </div>

              <div class="md:col-span-12">
                <Input
                  label="Slug (URL)"
                  placeholder="Nhập slug, VD: thuong-hieu-abc"
                  name="slug"
                  tooltip="Nếu để trống, slug sẽ tự động được tạo dựa trên tên thương hiệu"
                />
              </div>

              <div class="md:col-span-12">
                <Input label="URL website" placeholder="Nhập URL website" name="website_url" />
              </div>

              <div class="md:col-span-12">
                <Input
                  typeInput="textarea"
                  label="Mô tả ngắn"
                  name="description"
                  placeholder="Nhập mô tả ngắn"
                  :maxlength="500"
                />
              </div>
            </div>
          </Card>

          <Card title="Tối ưu hóa công cụ tìm kiếm">
            <div class="space-y-1 pb-4">
              <div v-if="data && data.seo_title && data.slug">
                <p class="text-primary text-2xl leading-tight truncate">
                  {{ data.seo_title }}
                </p>
                <p class="text-green-700 text-sm truncate">{{ apiUrl }}/{{ data.slug }}</p>
                <p class="text-gray-600 text-sm">
                  {{ today }} - {{ truncateWords(data.seo_description, 40) }}
                </p>
              </div>

              <p v-else>
                Thiết lập tiêu đề và mô tả meta để giúp trang web của bạn dễ dàng được phát hiện
                trên các công cụ tìm kiếm như Google
              </p>
            </div>

            <div class="border-t border-gray-300 pt-4 grid grid-cols-1 md:grid-cols-12 gap-4">
              <div class="md:col-span-12">
                <Input label="Tiêu đề SEO" placeholder="Nhập tiêu đề SEO" name="seo_title" />
              </div>

              <div class="md:col-span-12">
                <Input
                  typeInput="textarea"
                  label="Mô tả SEO"
                  name="seo_description"
                  placeholder="Nhập mô tả SEO"
                />
              </div>
            </div>
          </Card>
        </div>
        <div class="md:col-span-3">
          <Submit :loading="loading" @buttonSubmit="buttonSubmit" :id="id" />

          <Card title="Trạng thái">
            <FormSwitch name="published" />
          </Card>

          <Card title="Logo">
            <Media name="logo" />
          </Card>

          <Card title="Là nổi bật?">
            <FormSwitch name="is_featured" :defaultValue="false" />
          </Card>
        </div>
      </div>
    </form>
  </div>
</template>

<script setup>
import { Breadcrumb, Card, FormSwitch, Submit, Input, Media } from '@/components'
import { useForm } from 'vee-validate'
import * as yup from 'yup'
import useCrud from '@/composables/useCrud.js'
import { message } from 'ant-design-vue'
import { generateSlug, truncateWords } from '@/utils/helpers'
import { useRoute, useRouter } from 'vue-router'
import { computed, ref, watch, onMounted, reactive } from 'vue'
import dayjs from 'dayjs'
import 'dayjs/locale/vi'
dayjs.locale('vi')

const today = dayjs().format('DD [Tháng] MM, YYYY')

// State & route
const route = useRoute()
const router = useRouter()
const id = computed(() => route.params.id || null)
const apiUrl = import.meta.env.VITE_APP_CLIENT_URL

const state = reactive({
  apiRoute: 'brands',
})

const title = ref('Tạo mới thương hiệu')
const items = ref([{ title: 'thương hiệu', routeName: 'brands.index' }, { title: title }])
const button = ref('')

// Crud methods
const { getOne, post, put, loading, error, data, meta } = useCrud()

// Form setup
const schema = yup.object({
  name: yup.string().required('Tên thương hiệu không được để trống!'),
})

const { values, setFieldValue, handleSubmit, resetForm, setValues } = useForm({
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

// Auto-generate slug
watch(
  () => values.name,
  (newName) => {
    setFieldValue('slug', generateSlug(newName || ''))
  },
)

watch(
  () => [id.value, data.value?.name || ''],
  ([idVal, name]) => {
    title.value = idVal ? `Chỉnh sửa thương hiệu - ${name}` : 'Tạo mới thương hiệu'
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

async function getData() {
  try {
    await getOne(`${state.apiRoute}/${id.value}`)
    setValues(data.value)
  } catch (err) {
    console.error(err)
    // message.error(error.value || 'Đã có lỗi xảy ra khi tải dữ liệu!')
  }
}

// Init
onMounted(() => {
  if (id.value) {
    getData()
  }
})
</script>

<style scoped></style>
