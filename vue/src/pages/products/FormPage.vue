<template>
  <div>
    <Breadcrumb :items="items" />

    <form @submit="onSubmit">
      <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
        <div class="md:col-span-9">
          <Card>
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
              <div class="md:col-span-12">
                <Input label="Tên sản phẩm" name="name" placeholder="Nhập tên sản phẩm" required />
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
                <Ckedior name="description" label="Mô tả sản phẩm" />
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
            </div>
          </Card>

          <Card title="Album hình ảnh sản phẩm">
            <Media name="images" multiple />
          </Card>

          <Card title="Dữ liệu sản phẩm">
            <template #actions>
              <Select
                :options="PRODUCT_TYPE_OPTIONS"
                name="type"
                defaultValue="simple"
                :allowInput="false"
                :allowClear="false"
                @onChange="handleChange"
              />
            </template>

            <a-tabs v-model:activeKey="activeKey">
              <a-tab-pane key="1" v-if="!isVariant">
                <template #tab>
                  <span class="flex items-center gap-2">
                    <LayoutDashboard class="w-4 h-4" />
                    Tổng quan
                  </span>
                </template>

                <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                  <div class="md:col-span-6">
                    <Input name="price" label="Giá bán" typeInput="number" placeholder="0" />
                  </div>

                  <div class="md:col-span-6">
                    <div class="flex justify-between items-center">
                      <label for="sale_price" class="mb-1 block text-sm font-medium text-gray-700"
                        >Giá khuyến mãi</label
                      >
                      <span
                        class="italic underline decoration-blue-500 text-blue-700 cursor-pointer"
                        @click="showSchedule = !showSchedule"
                      >
                        {{ showSchedule ? 'Huỷ bỏ' : 'Lên lịch' }}
                      </span>
                    </div>
                    <Input name="sale_price" typeInput="number" placeholder="0" />
                  </div>

                  <template v-if="showSchedule">
                    <div class="md:col-span-6">
                      <Date
                        label="Ngày bắt đầu"
                        name="sale_start_date"
                        type="datetime"
                        format="DD-MM-YYYY HH:mm"
                      />
                    </div>
                    <div class="md:col-span-6">
                      <Date
                        label="Ngày kết thúc"
                        name="sale_end_date"
                        type="datetime"
                        format="DD-MM-YYYY HH:mm"
                      />
                    </div>
                  </template>
                </div>
              </a-tab-pane>

              <a-tab-pane key="2" force-render>
                <template #tab>
                  <span class="flex items-center gap-2">
                    <Warehouse class="w-4 h-4" />
                    Kiểm kê kho hàng
                  </span>
                </template>

                <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                  <div class="md:col-span-6">
                    <Input
                      name="sku"
                      label="Mã sản phẩm"
                      placeholder="Nhập mã sản phẩm"
                      tooltip="Nếu để trống, hệ thống sẽ tự động sinh mã sản phẩm duy nhất."
                    />
                  </div>

                  <div class="md:col-span-6">
                    <Input
                      name="gtin"
                      label="GTIN, UPC, EAN, hoặc ISBN"
                      :maxlength="20"
                      tooltip="Nhập mã vạch hoặc bất kỳ định danh nào khác duy nhất cho sản phẩm này. Điều này có thể giúp bạn liệt kê sản phẩm này trên các kênh hoặc thị trường khác."
                    />
                  </div>

                  <template v-if="manageStock">
                    <div class="md:col-span-6">
                      <Input
                        typeInput="number"
                        :formatPrice="false"
                        name="stock_quantity"
                        label="Số lượng trong kho"
                        placeholder="0"
                        tooltip="Số lượng trong kho. Nếu nó là một sản phẩm có biến thể thì giá trị này dùng để kiểm soát số lượng của tất cả biến thể trong kho."
                      />
                    </div>

                    <div class="md:col-span-6">
                      <Input
                        typeInput="number"
                        :formatPrice="false"
                        name="low_stock_threshold"
                        label="Ngưỡng sắp hết hàng"
                        placeholder="0"
                        tooltip="Khi số lượng tồn kho nhỏ hơn hoặc bằng giá trị này, sản phẩm sẽ được báo là sắp hết hàng."
                      />
                    </div>
                  </template>

                  <div class="md:col-span-12" v-else-if="!isVariant">
                    <div class="flex gap-3">
                      <label for="stock_status" class="mb-1 text-sm font-medium text-gray-800">
                        Trạng thái kho hàng:
                      </label>
                      <Radio
                        :options="STOCK_STATUS_OPTIONS"
                        name="stock_status"
                        oldValue="in_stock"
                      />
                    </div>
                  </div>

                  <div class="md:col-span-12">
                    <Checkbox
                      name="manage_stock"
                      label="Theo dõi số lượng hàng tồn kho cho sản phẩm này"
                      @onChange="(val) => (manageStock = val.target.checked)"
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
                  <div class="md:col-span-6">
                    <Input name="weight" label="Cân nặng (kg)" placeholder="0" :showCount="false" />
                  </div>
                  <div class="md:col-span-2">
                    <Input
                      name="length"
                      label="Chiều dài (cm)"
                      placeholder="0"
                      :showCount="false"
                    />
                  </div>

                  <div class="md:col-span-2">
                    <Input
                      name="width"
                      label="Chiều rộng (cm)"
                      placeholder="0"
                      :showCount="false"
                    />
                  </div>

                  <div class="md:col-span-2">
                    <Input
                      name="height"
                      label="Chiều cao (cm)"
                      placeholder="0"
                      :showCount="false"
                    />
                  </div>
                </div>
              </a-tab-pane>

              <a-tab-pane key="4" force-render>
                <template #tab>
                  <span class="flex items-center gap-2">
                    <Link class="w-4 h-4" />
                    Sản phẩm liên kết
                  </span>
                </template>

                <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                  <div class="col-span-12">
                    <ProductSearch :selected-products="selectedProducts" @select="selectProduct" />
                  </div>
                </div>

                <div v-if="selectedProducts.length" class="mt-4 space-y-2">
                  <h3
                    class="text-lg text-gray-500 font-semibold mb-2 flex items-center text-center before:flex-1 before:border-t before:border-gray-300 before:mr-3 after:flex-1 after:border-t after:border-gray-300 after:ml-3"
                  >
                    Sản phẩm đã chọn
                  </h3>

                  <template v-for="(item, index) in selectedProducts" :key="item.id">
                    <div class="flex items-center gap-3">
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
                      {{ item.id }}
                      <Input
                        typeInput="hidden"
                        :name="`linked_products.${index}`"
                        :oldValue="item.id"
                      />
                    </div>

                    <hr v-if="index < selectedProducts.length - 1" class="my-2 border-gray-200" />
                  </template>
                </div>
              </a-tab-pane>

              <a-tab-pane key="5" force-render>
                <template #tab>
                  <span class="flex items-center gap-2">
                    <ListChecks class="w-4 h-4" />
                    Thuộc tính
                  </span>
                </template>

                <ProductAttributes
                  @combinations="combinations"
                  :isVariant="isVariant"
                  :attributeData="attributes"
                />
              </a-tab-pane>

              <a-tab-pane key="6" v-if="isVariant" force-render>
                <template #tab>
                  <span class="flex items-center gap-2">
                    <Layers class="w-4 h-4" />
                    Các biến thể
                  </span>
                </template>
                <ProductVariant
                  :variants="variants"
                  @remove="(index) => variants.splice(index, 1)"
                />
              </a-tab-pane>
            </a-tabs>
          </Card>

          <Card title="Tối ưu hóa công cụ tìm kiếm">
            <div class="space-y-1 pb-4">
              <div v-if="product && product.meta_title && product.slug">
                <p class="text-primary text-xl leading-tight truncate">
                  {{ product.meta_title }}
                </p>
                <p class="text-green-700 text-sm truncate">
                  {{ APP_CLIENT_URL }}/{{ product.slug }}
                </p>
                <p class="text-gray-600 text-sm">
                  {{ today }} - {{ truncateWords(product.meta_description, 40) }}
                </p>
              </div>

              <p v-else class="text-sm text-gray-500">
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
          <Submit :loading="loading" @buttonSubmit="buttonSubmit" />

          <Card title="Trạng thái">
            <Select name="published" :options="PUBLISHED_STATUS_OPTIONS" :defaultValue="1" />
          </Card>

          <Card title="Ảnh đại diện">
            <Media name="thumbnail" />
          </Card>

          <Card title="Sản phẩm nổi bật">
            <FormSwitch name="is_featured" :defaultValue="false" />
          </Card>

          <Card title="Danh mục">
            <TreeSelect
              name="catalogue_ids"
              :treeData="treeData"
              :multiple="true"
              placeholder="Chọn danh mục"
            />
            <p
              @click="openModalCatalogue = true"
              class="text-primary underline text-sm mt-2 cursor-pointer"
            >
              + Thêm mới danh mục
            </p>
          </Card>

          <Card title="Thương hiệu">
            <Select name="brand_id" :options="brands" placeholder="Chọn thương hiệu" />
            <p
              @click="openModalBrand = true"
              class="text-primary underline text-sm mt-2 cursor-pointer"
            >
              + Thêm mới thương hiệu
            </p>
          </Card>

          <Card title="Số lượng đặt hàng tối đa">
            <Input name="max_per_order" typeInput="number" :formatPrice="false" placeholder="0" />
          </Card>

          <Card title="Bộ sưu tập sản phẩm">
            <Checkbox
              mode="group"
              name="collections_ids"
              :options="collections"
              direction="vertical"
            />
          </Card>

          <Card title="Nhãn sản phẩm">
            <Checkbox mode="group" name="label_ids" :options="labels" direction="vertical" />
          </Card>

          <Card title="Tags">
            <Tags
              name="tag_ids"
              :options="tags"
              :multiple="true"
              :allowInput="true"
              placeholder="Chọn hoặc nhập tags..."
            />
          </Card>
        </div>
      </div>
    </form>

    <ProductCatalogueModal
      v-model:openModalCatalogue="openModalCatalogue"
      :treeData="treeData"
      @success="handleSuccess"
    />

    <ProductBrandModal v-model:open="openModalBrand" @handleSubmitBrand="handleSubmitBrand" />
  </div>
</template>

<script setup>
import {
  Breadcrumb,
  Card,
  Checkbox,
  Ckedior,
  Date,
  FormSwitch,
  Input,
  Media,
  Radio,
  Select,
  Submit,
  Tags,
  TreeSelect,
} from '@/components'
import ProductAttributes from '@/components/products/ProductAttributes.vue'
import ProductSearch from '@/components/products/ProductSearch.vue'
import ProductVariant from '@/components/products/ProductVariant.vue'
import useCrud from '@/composables/useCrud'
import { generateSlug, toUpperNoAccent, truncateWords } from '@/utils/helpers'
import { message } from 'ant-design-vue'
import {
  STOCK_STATUS_OPTIONS,
  PRODUCT_TYPE_OPTIONS,
  PUBLISHED_STATUS_OPTIONS,
} from '@/constants/options.js'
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
import { computed, inject, onMounted, reactive, ref, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import ProductCatalogueModal from '@/components/modal/ProductCatalogueModal.vue'
import ProductBrandModal from '@/components/modal/ProductBrandModal.vue'
import * as yup from 'yup'
import dayjs from 'dayjs'
import 'dayjs/locale/vi'
dayjs.locale('vi')

const today = dayjs().format('DD [Tháng] MM, YYYY')

const { loading, data, post, getList, getOne, error, put, meta } = useCrud()

const schema = yup.object({
  // name: yup.string().required('Tên sản phẩm không được để trống!'),
  // catalogue_ids: yup
  //   .array()
  //   .of(yup.number().integer('ID danh mục không hợp lệ'))
  //   .min(1, 'Vui lòng chọn ít nhất 1 danh mục!')
  //   .required('Danh mục không được để trống!'),
  // brand_id: yup
  //   .number()
  //   .typeError('Thương hiệu không hợp lệ')
  //   .required('Vui lòng chọn thương hiệu!'),
})

const { values, setFieldValue, handleSubmit, resetForm, setValues } = useForm({
  validationSchema: schema,
})

const route = useRoute()
const router = useRouter()

const state = reactive({
  title: 'Tạo mới sản phẩm',
  routeBack: 'products.index',
  apiRoute: '/products',
})

const APP_CLIENT_URL = inject('APP_CLIENT_URL')

const openModalCatalogue = ref(false)
const openModalBrand = ref(false)

const activeKey = ref('1')
const manageStock = ref(false)
const button = ref('')
const isVariant = ref(false)
const showSchedule = ref(false)
const selectedProducts = ref([])
const variants = ref([])
const treeData = ref([])
const brands = ref([])
const tags = ref([])
const collections = ref([])
const labels = ref([])
const allAttrs = ref([])
const attributes = ref([])
const product = ref(null)

const items = ref([{ title: 'Sản phẩm', routeName: state.routeBack }, { title: state.title }])

const id = computed(() => route.params.id || null)
const buttonSubmit = (text) => (button.value = text)

const handleChange = (val) => {
  isVariant.value = val === 'variant'
  activeKey.value = isVariant.value ? '2' : '1'
}

const combinations = ({ combinations, allAttrs: payloadAttrs }) => {
  variants.value = combinations

  allAttrs.value = payloadAttrs

  // console.log(payloadAttrs)

  // console.log(variants.value)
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

const removeProduct = (id) => {
  selectedProducts.value = selectedProducts.value.filter((p) => p.id !== id)
}

const onSubmit = handleSubmit(async (values) => {
  try {
    const payload = {
      ...values,
      allAttrs: allAttrs.value,
    }

    await (id.value ? put(`${state.apiRoute}/${id.value}`, payload) : post(state.apiRoute, payload))

    message.success(meta.value.message)

    if (button.value === 'save') {
      !id.value && resetForm()
    } else {
      router.push('/admin/products')
    }
  } catch (err) {
    console.log(err)
    message.error(error.value)
  }
})

const getTreeData = async () => {
  await getList('/catalogues/get-tree-data')
  treeData.value = data.value
}

const fetchBrands = async () => {
  await getList('/brands/?mode=all')
  brands.value = data.value.map((item) => ({
    label: item.name,
    value: item.id,
  }))
}

const fetchTags = async () => {
  await getList('/tags/?mode=all')
  tags.value = data.value.map((item) => ({
    label: item.name,
    value: item.id,
  }))
}

const fetchCollections = async () => {
  await getList('product-collections/?mode=all')
  collections.value = data.value.map((item) => ({
    label: item.name,
    value: item.id,
  }))
}

const fetchLabels = async () => {
  await getList('/product-labels/?mode=all')

  labels.value = data.value.map((item) => ({
    label: item.name,
    value: item.id,
  }))
}

function insertToTree(tree, newItem) {
  // tìm node cha theo parent_id
  function findAndInsert(nodes) {
    for (const node of nodes) {
      if (node.value === newItem.parent_id) {
        if (!node.children) node.children = []
        node.children.unshift({
          label: newItem.name,
          value: newItem.id,
          key: newItem.id,
          parent_id: newItem.parent_id,
        })
        return true // đã thêm xong
      }
      if (node.children) {
        const inserted = findAndInsert(node.children)
        if (inserted) return true
      }
    }
    return false
  }

  const inserted = findAndInsert(tree)
  if (!inserted) {
    // không tìm thấy cha -> thêm vào root
    tree.unshift({
      label: newItem.name,
      value: newItem.id,
      key: newItem.id,
      parent_id: newItem.parent_id,
    })
  }
}

const handleSuccess = (newItem) => {
  insertToTree(treeData.value, newItem)
}

const handleSubmitBrand = (brand) => {
  // Thêm vào đầu danh sách
  brands.value.unshift({
    label: brand.name,
    value: brand.id,
  })
}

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

const fetchProduct = async () => {
  await getOne(state.apiRoute + '/' + id.value)

  const res = data.value

  handleChange(res.type)

  variants.value = res.variants

  allAttrs.value = res.allAttrs

  // Xử lý riêng các field đặc biệt
  manageStock.value = res.manage_stock
  showSchedule.value = !!(res.sale_start_date || res.sale_end_date)
  attributes.value = res.attributes

  selectedProducts.value = res.linked_products.map((item) => ({
    id: item.id,
    name: item.name,
    thumbnail: item.thumbnail,
  }))

  // Map sang dạng _ids cho form
  const extra = {
    catalogue_ids: res.catalogues.map((c) => c.id),
    collections_ids: res.collections.map((c) => c.id),
    label_ids: res.labels.map((c) => c.id),
    tag_ids: res.tags.map((c) => c.id),
    published: res.published ? 1 : 0,
  }

  delete res.linked_products
  delete res.attributes
  delete res.brand
  delete res.collections
  delete res.tags
  delete res.labels
  delete res.catalogues
  delete res.allAttrs

  // Gán form values
  setValues({
    ...res,
    ...extra,
  })
}

onMounted(() => {
  getTreeData()
  fetchBrands()
  fetchTags()
  fetchLabels()
  fetchCollections()
  id.value && fetchProduct()
})
</script>

<style lang="scss" scoped></style>
