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
                  label="Tên thuộc tính"
                  name="name"
                  placeholder="Nhập tên thuộc tính"
                  required
                />
              </div>
            </div>
          </Card>

          <Card title="Danh sách giá trị thuộc tính">
            <template #actions>
              <button
                @click="handleAdd"
                type="button"
                class="border border-gray-300 rounded px-4 py-2 text-sm font-semibold cursor-pointer hover:border-gray-400"
              >
                Thêm giá trị mới
              </button>
            </template>

            <div class="relative overflow-x-auto shadow-md sm:rounded">
              <table
                class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400"
              >
                <thead
                  class="text-xs text-gray-700 uppercase bg-gray-100 dark:bg-gray-700 dark:text-gray-400"
                >
                  <tr>
                    <th scope="col" class="w-[5%] px-4">#</th>
                    <th scope="col" class="px-6 py-2">TÊN GIÁ TRỊ</th>
                    <th scope="col" class="w-[10%] px-6 py-2">XÓA</th>
                  </tr>
                </thead>
                <tbody>
                  <tr
                    v-for="(field, i) in fields"
                    :key="field.key"
                    class="bg-white dark:bg-gray-800 hover:bg-gray-50"
                  >
                    <td class="w-[5%] px-4">{{ i + 1 }}</td>
                    <td class="px-6 py-3">
                      <Input :name="`values.${i}.value`" placeholder="Nhập tên giá trị" />
                    </td>
                    <td class="w-[10%] px-6 py-3">
                      <Trash2 class="w-4 h-4 text-red-500 cursor-pointer" @click="remove(i)" />
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </Card>
        </div>

        <div class="md:col-span-3">
          <Submit :loading="loading" @buttonSubmit="buttonSubmit" :id="id" />

          <Card title="Trạng thái">
            <Select name="published" :options="PUBLISHED_STATUS_OPTIONS" :defaultValue="1" />
          </Card>

          <Card title="Kiểu lọc">
            <Select name="filter_type" :options="FILTER_TYPES" defaultValue="checkbox" />
          </Card>

          <Card title="Có thể lọc?">
            <FormSwitch name="is_filterable" :defaultValue="false" />
          </Card>

          <Card title="Thứ tự">
            <Input name="sort_order" typeInput="number" placeholder="Nhập thứ tự" />
          </Card>
        </div>
      </div>
    </form>
  </div>
</template>

<script setup>
import { Breadcrumb, Card, FormSwitch, Input, Select, Submit } from '@/components'
import { computed, onMounted, reactive, ref } from 'vue'
import useCrud from '@/composables/useCrud.js'
import { useRoute, useRouter } from 'vue-router'
import { Trash2 } from 'lucide-vue-next'
import { useFieldArray, useForm } from 'vee-validate'
import * as yup from 'yup'
import { message } from 'ant-design-vue'
import { PUBLISHED_STATUS_OPTIONS, FILTER_TYPES } from '@/constants/options'

const route = useRoute()
const router = useRouter()

const { getOne, post, put, loading, error, data, meta } = useCrud()

const state = reactive({
  apiRoute: 'attributes',
  backRoute: 'attributes.index',
})

const button = ref('')
const id = computed(() => route.params.id || null)

const buttonSubmit = (text) => (button.value = text)

const items = ref([
  { title: 'Thuộc tính', routeName: state.backRoute },
  { title: 'Tạo mới thuộc tính' },
])

// Validation schema
const schema = yup.object({
  name: yup.string().required('Tên thuộc tính không được để trống'),
  values: yup.array().of(
    yup.object({
      value: yup.string().required('Tên giá trị không được để trống'),
    }),
  ),
})

// useForm
const { handleSubmit, resetForm, } = useForm({
  validationSchema: schema,
  initialValues: {
    values: [{ value: '' }],
  },
})

// useFieldArray
const { fields, push, remove } = useFieldArray('values')

// Add row
const handleAdd = () => {
  push({ value: '' })
}

// Submit
const onSubmit = handleSubmit(async (values) => {
  try {
    await (id.value ? put(`${state.apiRoute}/${id.value}`, values) : post(state.apiRoute, values))

    message.success(meta.value.message)

    if (button.value === 'save') {
      if (!id.value) {
        resetForm()
      }
    } else {
      router.push('/admin/attributes')
    }
  } catch (err) {
    console.error(err)
    message.error(error.value)
  }
})

// Fetch data (edit case)
const fetchData = async () => {
  await getOne(`${state.apiRoute}/${id.value}`)
  data.value.published = data.value.published ? 1 : 0

  if (data.value.values?.length) {
    resetForm({ values: data.value })
  } else {
    resetForm({ values: { ...data.value, values: [{ value: '' }] } })
  }
}

onMounted(() => {
  if (id.value) {
    fetchData()
  }
})
</script>
