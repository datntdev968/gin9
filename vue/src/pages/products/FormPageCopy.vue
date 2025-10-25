<template>
  <div>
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
                <Input
                  typeInput="textarea"
                  label="Mô tả ngắn"
                  name="excerpt"
                  placeholder="Nhập mô tả ngắn"
                  :maxlength="500"
                />
              </div>

              <div class="md:col-span-12">
                <Ckedior name="description" label="Mô tả sản phẩm" />
              </div>
            </div>
          </Card>

          <Card title="Dữ liệu sản phẩm">
            <template #actions>
              <Select :options="type" name="type" defaultValue="simple" @onChange="handleChange" />
            </template>

            <a-tabs v-model:activeKey="activeKey">
              <a-tab-pane key="1">
                <template #tab>
                  <span class="flex items-center gap-2">
                    <LayoutDashboard class="w-4 h-4" />
                    Tổng quan
                  </span>
                </template>

                <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                  <div class="md:col-span-4">
                    <Input name="variants[0][cost_price]" label="Giá nhập" typeInput="number" />
                  </div>

                  <div class="md:col-span-4">
                    <Input name="variants[0][price]" label="Giá bán" typeInput="number" />
                  </div>

                  <div class="md:col-span-4">
                    <div class="flex justify-between items-center">
                      <label
                        for="variants[0][sale_price]"
                        class="mb-1 block text-sm font-medium text-gray-700"
                        >Giá khuyến mãi</label
                      >
                      <span
                        class="italic hover:underline decoration-blue-500 text-blue-500 cursor-pointer"
                        @click="showSchedule = !showSchedule"
                      >
                        {{ showSchedule ? 'Huỷ bỏ' : 'Lên lịch' }}
                      </span>
                    </div>
                    <Input name="variants[0][sale_price]" typeInput="number" />
                  </div>

                  <template v-if="showSchedule">
                    <div class="md:col-span-6">
                      <Date
                        label="Ngày bắt đầu"
                        name="variants[0][sale_start_date]"
                        type="datetime"
                        format="DD-MM-YYYY HH:mm"
                      />
                    </div>
                    <div class="md:col-span-6">
                      <Date
                        label="Ngày kết thúc"
                        name="variants[0][sale_end_date]"
                        type="datetime"
                        format="DD-MM-YYYY HH:mm"
                      />
                    </div>
                  </template>
                </div>
              </a-tab-pane>

              <a-tab-pane key="2">
                <template #tab>
                  <span class="flex items-center gap-2">
                    <Warehouse class="w-4 h-4" />
                    Kiểm kê kho hàng
                  </span>
                </template>

                <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                  <div class="md:col-span-6">
                    <Input required name="sku" label="Mã sản phẩm" placeholder="Nhập mã sản phẩm" />
                  </div>
                  <div class="md:col-span-6">
                    <Select
                      label="Trạng thái kho hàng"
                      :options="statusWarehouse"
                      name="variants[0][stock_status]"
                      defaultValue="in_stock"
                    />
                  </div>
                </div>
              </a-tab-pane>

              <a-tab-pane key="3">
                <template #tab>
                  <span class="flex items-center gap-2">
                    <Truck class="w-4 h-4" />
                    Giao hàng
                  </span>
                </template>
                <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                  <div class="md:col-span-12" v-if="!isVariant">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                      <Input
                        name="weight"
                        label="Cân nặng (kg)"
                        placeholder="0.5"
                        :showCount="false"
                      />
                      <Input
                        name="length"
                        label="Chiều dài (cm)"
                        placeholder="20"
                        :showCount="false"
                      />
                      <Input
                        name="width"
                        label="Chiều rộng (cm)"
                        placeholder="10"
                        :showCount="false"
                      />
                      <Input
                        name="height"
                        label="Chiều cao (cm)"
                        placeholder="5"
                        :showCount="false"
                      />
                    </div>
                  </div>
                </div>
              </a-tab-pane>

              <a-tab-pane key="4">
                <template #tab>
                  <span class="flex items-center gap-2">
                    <Link class="w-4 h-4" />
                    Sản phẩm liên kết
                  </span>
                </template>

                <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                  <div class="col-span-9 relative" v-click-outside="() => (showResults = false)">
                    <Input
                      name="linked_product"
                      placeholder="Nhập 3 từ khóa để tìm kiếm sản phẩm"
                      @focus="onFocusInput"
                    />

                    <div
                      v-if="showResults"
                      class="absolute z-50 mt-1 w-full bg-white border border-gray-300 rounded shadow max-h-64 overflow-y-auto"
                    >
                      <h3 class="p-2 border-b border-gray-300">
                        Kết quả tìm kiếm: {{ searchResults.length }}
                      </h3>
                      <div
                        v-for="item in searchResults"
                        :key="item.id"
                        class="flex items-center gap-3 p-2 cursor-pointer"
                        :class="[
                          selectedProducts.some((p) => p.id === item.id)
                            ? 'bg-blue-100 hover:bg-blue-200'
                            : 'hover:bg-gray-100',
                        ]"
                        @click="selectProduct(item)"
                      >
                        <img :src="item.thumbnail" class="w-10 h-10 object-cover rounded" />
                        <span class="truncate">{{ item.name }}</span>
                      </div>
                    </div>
                  </div>
                  <div class="col-span-3">
                    <Select
                      :options="[
                        { label: 'Bán chéo', value: 'cross_sell' },
                        { label: 'Bán kèm', value: 'up_sell' },
                        { label: 'Sản phẩm liên quan', value: 'related' },
                      ]"
                      defaultValue="cross_sell"
                      name="linked_product_relation"
                    />
                  </div>
                </div>

                <div v-if="selectedProducts.length" class="mt-4 space-y-2">
                  <h3
                    class="text-lg text-gray-500 font-semibold mb-2 flex items-center text-center before:flex-1 before:border-t before:border-gray-300 before:mr-3 after:flex-1 after:border-t after:border-gray-300 after:ml-3"
                  >
                    Sản phẩm đã chọn
                  </h3>

                  <div
                    v-for="(item, index) in selectedProducts"
                    :key="item.id"
                    :class="[
                      'flex items-center gap-3',
                      index < selectedProducts.length - 1 ? 'mb-2' : '',
                    ]"
                  >
                    <span class="font-medium w-6">#{{ index + 1 }}</span>
                    <img :src="item.thumbnail" class="w-12 h-12 object-cover rounded" />
                    <div class="flex-1 min-w-0">
                      <div class="truncate">{{ item.name }}</div>
                    </div>
                    <button
                      class="text-red-500 hover:bg-red-500 hover:text-white cursor-pointer border border-red-500 rounded p-1"
                      @click="removeProduct(item.id)"
                    >
                      <Trash2 class="w-5 h-5" />
                    </button>
                  </div>
                </div>
              </a-tab-pane>

              <a-tab-pane key="5">
                <template #tab>
                  <span class="flex items-center gap-2">
                    <ListChecks class="w-4 h-4" />
                    Các thuộc tính
                  </span>
                </template>

                <div class="space-y-4">
                  <!-- Select thuộc tính -->
                  <Select
                    name="selectedAttribute"
                    placeholder="Chọn thuộc tính"
                    :options="attributeOptions"
                    @onChange="onSelectAttribute"
                    :multiple="true"
                  />

                  <!-- Danh sách giá trị thuộc tính -->
                  <template v-if="Object.keys(attributeValues).length > 0">
                    <h3
                      class="text-lg text-gray-500 font-semibold mb-5 mt-5 flex items-center text-center before:flex-1 before:border-t before:border-gray-300 before:mr-3 after:flex-1 after:border-t after:border-gray-300 after:ml-3"
                    >
                      Chọn giá trị thuộc tính
                    </h3>

                    <div
                      v-for="(values, attrId) in attributeValues"
                      :key="attrId"
                      class="border border-gray-400 rounded p-3"
                    >
                      <div class="flex items-center justify-between mb-2">
                        <h4 class="font-semibold">
                          {{ getAttributeName(attrId) }}
                        </h4>
                        <button
                          type="button"
                          class="text-sm text-blue-600 hover:underline cursor-pointer"
                          @click="toggleSelectAll(attrId, values)"
                        >
                          {{ isAllSelected(attrId, values) ? 'Bỏ chọn' : 'Chọn tất cả' }}
                        </button>
                      </div>

                      <div class="flex flex-wrap gap-2">
                        <label
                          v-for="val in values"
                          :key="val.id"
                          class="flex items-center gap-1 border border-gray-400 px-2 py-1 rounded cursor-pointer hover:bg-gray-50"
                        >
                          <input
                            type="checkbox"
                            :value="val.id"
                            v-model="selectedAttributeValues[attrId]"
                          />
                          <span>{{ val.value }}</span>
                        </label>
                      </div>
                    </div>
                  </template>

                  <div class="flex justify-end">
                    <button
                      type="button"
                      @click="saveAttributes"
                      :class="[
                        !hasAnySelected ? 'opacity-50 cursor-not-allowed' : ' cursor-pointer',
                        'bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded',
                      ]"
                      :disabled="!hasAnySelected"
                    >
                      Lưu thuộc tính
                    </button>
                  </div>
                </div>
              </a-tab-pane>

              <a-tab-pane key="6" v-if="isVariant">
                <template #tab>
                  <span class="flex items-center gap-2">
                    <Layers class="w-4 h-4" />
                    Các biến thể
                  </span>
                </template>
                4
              </a-tab-pane>
            </a-tabs>
          </Card>

          <Card title="Tối ưu hóa công cụ tìm kiếm">
            <div class="space-y-1 pb-4">
              <div v-if="data && data.meta_title && data.slug">
                <p class="text-primary text-2xl leading-tight truncate">
                  {{ data.meta_title }}
                </p>
                <p class="text-green-700 text-sm truncate">{{ apiUrl }}/{{ data.slug }}</p>
                <p class="text-gray-600 text-sm">
                  {{ today }} - {{ truncateWords(data.meta_description, 40) }}
                </p>
              </div>

              <p v-else>
                Thiết lập tiêu đề và mô tả meta để giúp trang web của bạn dễ dàng được phát hiện
                trên các công cụ tìm kiếm như Google
              </p>
            </div>

            <div class="border-t border-gray-300 pt-4 grid grid-cols-1 md:grid-cols-12 gap-4">
              <div class="md:col-span-12">
                <Input label="Tiêu đề SEO" placeholder="Nhập tiêu đề SEO" name="meta_title" />
              </div>

              <div class="md:col-span-12">
                <Input
                  typeInput="textarea"
                  label="Mô tả SEO"
                  name="meta_description"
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
import { Card, Ckedior, Date, FormSwitch, Input, Media, Select, Submit } from '@/components'
import useCrud from '@/composables/useCrud'
import { generateSlug, toUpperNoAccent, debounce } from '@/utils/helpers'
import { message } from 'ant-design-vue'
import {
  Layers,
  LayoutDashboard,
  Link,
  ListChecks,
  Trash2,
  Truck,
  Warehouse,
} from 'lucide-vue-next'
import { useForm } from 'vee-validate'
import { computed, onMounted, ref, watch } from 'vue'
import { useRoute } from 'vue-router'

const { loading, data, getList } = useCrud()

const { values, setFieldValue } = useForm()

const route = useRoute()

const type = ref([
  {
    label: 'Sản phẩm đơn giản',
    value: 'simple',
  },
  {
    label: 'Sản phẩm biến thể',
    value: 'variant',
  },
])

const attributeOptions = ref([])

const statusWarehouse = ref([
  {
    label: 'Còn hàng',
    value: 'in_stock',
  },
  {
    label: 'Hết hàng',
    value: 'out_of_stock',
  },
  {
    label: 'Đặt hàng trước',
    value: 'pre_order',
  },
])

const activeKey = ref('1')
const button = ref('')
const isVariant = ref(false)
const showSchedule = ref(false)
const showResults = ref(false)
const searchResults = ref([])
const selectedProducts = ref([])
const attributeValues = ref({})
const selectedAttributeValues = ref({})

const id = computed(() => route.params.id || null)
const buttonSubmit = (text) => (button.value = text)

const handleChange = (val) => {
  isVariant.value = val === 'variant'
  activeKey.value = '1'
}

const fetchProducts = async (value) => {
  await getList('/products/search', { s: value })
  searchResults.value = data.value
  showResults.value = true
}

const selectProduct = (item) => {
  const exists = selectedProducts.value.find((p) => p.id === item.id)
  if (exists) {
    // Nếu có rồi thì bỏ ra
    selectedProducts.value = selectedProducts.value.filter((p) => p.id !== item.id)
  } else {
    // Nếu chưa có thì thêm vào
    selectedProducts.value.push(item)
  }
}

const onFocusInput = () => {
  if (searchResults.value.length > 0) {
    showResults.value = true
  }
}

const removeProduct = (id) => {
  selectedProducts.value = selectedProducts.value.filter((p) => p.id !== id)
}

const debouncedFetch = debounce(fetchProducts, 500)

// Giả lập dữ liệu thuộc tính trả về từ API
// const attributes = [
//   {
//     id: 1,
//     name: 'Màu sắc',
//     values: [
//       { id: 101, name: 'Đỏ' },
//       { id: 102, name: 'Xanh' },
//       { id: 103, name: 'Vàng' },
//     ],
//   },
//   {
//     id: 2,
//     name: 'Kích thước',
//     values: [
//       { id: 201, name: 'S' },
//       { id: 202, name: 'M' },
//       { id: 203, name: 'L' },
//     ],
//   },
//   {
//     id: 3,
//     name: 'Chất liệu',
//     values: [
//       { id: 301, name: 'Cotton' },
//       { id: 302, name: 'Polyester' },
//     ],
//   },
// ]

const allAttributes = ref([])

// Khi chọn thuộc tính
const onSelectAttribute = (attrIds) => {
  // 1. Xóa những attr không còn trong danh sách chọn
  Object.keys(attributeValues.value).forEach((id) => {
    if (!attrIds.includes(Number(id))) {
      delete attributeValues.value[id]
      delete selectedAttributeValues.value[id]
    }
  })

  // 2. Thêm mới những attr vừa được chọn
  attrIds.forEach((id) => {
    if (!attributeValues.value[id]) {
      const attr = allAttributes.value.find((a) => a.id === id)
      if (attr) {
        attributeValues.value[id] = attr.values
      }
    }

    if (!selectedAttributeValues.value[id]) {
      selectedAttributeValues.value[id] = []
    }
  })
}

// Kiểm tra đã chọn hết chưa
const isAllSelected = (attrId, values) => {
  return selectedAttributeValues.value[attrId]?.length === values.length
}

// Toggle chọn tất cả / bỏ chọn
const toggleSelectAll = (attrId, values) => {
  if (isAllSelected(attrId, values)) {
    // Bỏ chọn
    selectedAttributeValues.value[attrId] = []
  } else {
    // Chọn tất cả
    selectedAttributeValues.value[attrId] = values.map((v) => v.id)
  }
}

// Kiểm tra: tất cả các thuộc tính đã chọn đều có ít nhất 1 giá trị
const hasAnySelected = computed(() => {
  // Lấy danh sách attrId hiện tại
  const attrIds = Object.keys(attributeValues.value)

  if (attrIds.length === 0) {
    return false // chưa chọn thuộc tính nào
  }

  // Với mỗi attrId, phải có ít nhất 1 value được chọn
  return attrIds.every((id) => selectedAttributeValues.value[id]?.length > 0)
})

// Helper lấy tên thuộc tính
const getAttributeName = (attrId) => {
  const attr = attributeOptions.value.find((a) => a.value === Number(attrId))
  return attr ? attr.label : ''
}

const fetchAttributes = async () => {
  await getList('attributes/?mode=all')
  allAttributes.value = data.value
  attributeOptions.value = allAttributes.value.map((attr) => ({
    label: attr.name,
    value: attr.id,
  }))
}

const saveAttributes = () => {
  const result = Object.entries(selectedAttributeValues.value)
    .filter(([_, values]) => values.length > 0) // chỉ lấy attr có giá trị được chọn
    .map(([attrId, values]) => {
      const attr = allAttributes.value.find((a) => a.id === Number(attrId))
      return {
        attribute_id: Number(attrId),
        attribute_name: attr?.name || '',
        selected_values: attr?.values.filter((v) => values.includes(v.id)) || [],
      }
    })

  console.log('Kết quả chọn:', result)
  message.success('Lưu thuộc tính thành công')
}

watch(
  () => values.linked_product,
  (newVal) => {
    if (newVal?.trim().length >= 3) {
      debouncedFetch(newVal)
    }
  },
)

watch(
  () => values.name,
  (newName) => {
    setFieldValue('slug', generateSlug(newName || ''))
  },
)

watch(
  () => values.sku,
  (newSku) => {
    setFieldValue('sku', toUpperNoAccent(newSku || ''))
  },
)

onMounted(() => {
  fetchAttributes()
})
</script>

<style lang="scss" scoped></style>
