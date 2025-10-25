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
                @click="addRow"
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
                    <th scope="col" class="w-[15%] px-6 py-2">LÀ MẶC ĐỊNH?</th>
                    <th scope="col" class="w-[60%] px-6 py-2">TÊN GIÁ TRỊ</th>
                    <th scope="col" class="w-[10%] px-6 py-2">XÓA</th>
                  </tr>
                </thead>
                <draggable
                  v-model="valueRows"
                  item-key="id"
                  :tag="'tbody'"
                  handle=".drag-handle"
                  @end="updateSortOrder"
                >
                  <template #item="{ element, index }">
                    <tr class="bg-white dark:bg-gray-800 hover:bg-gray-50">
                      <td class="w-[5%] px-4 py-3 bg-gray-200 text-black cursor-move drag-handle">
                        <Move class="w-4 h-4" />
                        <Input
                          typeInput="hidden"
                          :name="`values.${index}.sort_order`"
                          :oldValue="element.sort_order"
                        />
                      </td>
                      <td class="w-[15%] px-6 py-3 text-center">
                        <Radio
                          :name="`values.${index}.is_default`"
                          mode="simple"
                          :oldValue="element.is_default"
                          @change="handleChange(element.id)"
                        />
                      </td>
                      <td class="w-[60%] px-6 py-3">
                        <Input
                          :name="`values.${index}.value`"
                          placeholder="Nhập tên giá trị"
                          :oldValue="element.value"
                        />
                      </td>
                      <td class="w-[10%] px-6 py-3">
                        <Trash2
                          class="w-4 h-4 text-red-500 cursor-pointer"
                          @click="removeRow(element.id)"
                        />
                      </td>
                    </tr>
                  </template>
                </draggable>
              </table>
            </div>
          </Card>
        </div>
        <div class="md:col-span-3">
          <Submit :loading="loading" @buttonSubmit="buttonSubmit" :id="id" />

          <Card title="Trạng thái">
            <Select name="published" :options="status" :defaultValue="1" />
          </Card>

          <Card title="Kiểu lọc">
            <Select name="filter_type" :options="filterType" defaultValue="checkbox" />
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
import {
  Breadcrumb,
  Card,
  FormSwitch,
  Input,
  Radio,
  Select,
  Submit,
} from '@/components'
import { computed, onMounted, reactive, ref } from 'vue'
import useCrud from '@/composables/useCrud.js'
import { useRoute, useRouter } from 'vue-router'
import { Trash2, Move } from 'lucide-vue-next'
import { useForm } from 'vee-validate'
import * as yup from 'yup'
import { message } from 'ant-design-vue'
import draggable from 'vuedraggable'

const route = useRoute()
const router = useRouter()

const { getOne, post, put, loading, error, data, meta } = useCrud()

const state = reactive({
  apiRoute: 'attributes',
  backRoute: 'attributes.index',
})

const button = ref('')
const filterType = ref([
  {
    label: 'Checkbox',
    value: 'checkbox',
  },
  {
    label: 'Select',
    value: 'select',
  },
  {
    label: 'Radio',
    value: 'radio',
  },
])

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

const valueRows = ref([{ id: 1, value: '', sort_order: 1, is_default: true }])
let autoIncrementId = ref(1)

const addRow = () => {
  const newId = ++autoIncrementId.value

  valueRows.value.push({
    id: newId,
    value: '',
    sort_order: valueRows.value.length + 1,
    is_default: valueRows.value.length === 0,
  })
}

const handleChange = function (id) {
  const changeIndex = valueRows.value.findIndex((item) => item.id === id)

  const item = valueRows.value[changeIndex]

  valueRows.value.forEach((item) => (item.is_default = false))

  item.is_default = true
}

const updateSortOrder = function () {
  valueRows.value.forEach((item, index) => {
    item.sort_order = index + 1
  })
}

const removeRow = (id) => {
  const removedIndex = valueRows.value.findIndex((item) => item.id === id)

  if (removedIndex === -1) return

  const removed = valueRows.value[removedIndex]
  const isRemovingDefault = removed?.is_default === true

  // Xoá dòng
  valueRows.value.splice(removedIndex, 1)

  // Nếu xoá mặc định => gán hàng đầu tiên là mặc định
  if (isRemovingDefault && valueRows.value.length > 0) {
    valueRows.value.forEach((item) => (item.is_default = false))
    valueRows.value[0].is_default = true
  }

  // Cập nhật lại sort_order
  valueRows.value.forEach((item, index) => {
    item.sort_order = index + 1
    item.id = index + 1
  })

}

const id = computed(() => route.params.id || null)

const buttonSubmit = (text) => (button.value = text)

const items = ref([
  { title: 'Thuộc tính', routeName: state.backRoute },
  { title: 'Tạo mới thuộc tính' },
])

const schema = yup.object({
  name: yup.string().required('Tên thuộc tính không được để trống'),
  values: yup.array().of(
    yup.object({
      value: yup.string().required('Tên giá trị không được để trống'),
      is_default: yup.boolean(),
    }),
  ),
})

const { handleSubmit, resetForm, setValues } = useForm({
  validationSchema: schema,
})

const onSubmit = handleSubmit(async (values) => {
  console.log(values)

  try {
    await (id.value ? put(`${state.apiRoute}/${id.value}`, values) : post(state.apiRoute, values))

    message.success(meta.value.message)

    if (button.value === 'save') {
      if (!id.value) {
        resetForm()
        valueRows.value = [{ id: 1, value: '', sort_order: 1 }]
        autoIncrementId.value = 1
      }
    } else {
      router.push('/admin/attributes')
    }
  } catch (err) {
    console.error(err)
    message.error(error.value)
  }
})

const fetchData = async () => {
  await getOne(`${state.apiRoute}/${id.value}`)
  data.value.published = data.value.published ? 1 : 0
  setValues(data.value)

  valueRows.value = data.value.values.map((v, index) => ({
    id: index + 1,
    value: v.value,
    is_default: v.is_default,
    sort_order: index + 1,
  }))

  autoIncrementId.value = Math.max(...data.value.values.map((v) => v.id))
}

onMounted(() => {
  if (id.value) {
    fetchData()
  }
})
</script>

<style lang="scss" scoped></style>
