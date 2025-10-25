<script setup>
import { ref, watch } from 'vue'
import { Checkbox, Date, Input, Media, Radio } from '@/components'
import { CircleAlert } from 'lucide-vue-next'

const emits = defineEmits(['remove'])

const props = defineProps({
  variants: { type: Array, default: () => [] },
  isPageUpdate: { type: Boolean, default: false },
})

// collapse đang mở
const accordionKey = ref([])
const showSchedule = ref([])
const checkedIndex = ref(0)

// trạng thái quản lý kho theo biến thể
const manageStock = ref([])

const handleRadioChange = (index) => {
  checkedIndex.value = index
}

// watch props.variants
watch(
  () => props.variants,
  (newVal) => {
    accordionKey.value = newVal.length ? ['1'] : []
    showSchedule.value = newVal.map((v) => Boolean(v.sale_start_date || v.sale_end_date))
    manageStock.value = newVal.map((v) => Boolean(v.manage_stock))
  },
  { immediate: true },
)

const toggleSchedule = (index) => {
  showSchedule.value[index] = !showSchedule.value[index]
}

const toggleManageStock = (index) => {
  manageStock.value[index] = !manageStock.value[index]
}

const handleRemove = (index) => {
  emits('remove', index) // truyền index lên cha
}
</script>

<template>
  <div>
    <a-collapse v-if="props.variants.length" v-model:activeKey="accordionKey">
      <a-collapse-panel v-for="(variant, index) in props.variants" :key="index + 1" force-render>
        <template #header>
          <div class="flex justify-between items-center w-full">
            <p>
              <span class="me-1">#{{ index + 1 }}</span> |
              <span class="font-bold">
                {{ variant.attributes.map((a) => a.valueName).join(' - ') }}
              </span>
            </p>
            <button
              type="button"
              class="text-danger cursor-pointer font-medium hover:underline"
              v-if="!isPageUpdate"
              @click.stop="handleRemove(index)"
            >
              Xóa
            </button>
          </div>
        </template>

        <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
          <div class="md:col-span-10">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
              <div class="md:col-span-6">
                <Input
                  :name="`variants.${index}.name`"
                  typeInput="hidden"
                  :oldValue="variant.attributes.map((a) => a.valueName).join(' - ')"
                />
                <Input
                  :name="`variants.${index}.values`"
                  typeInput="hidden"
                  :oldValue="variant.attributes.map((a) => a.valueName)"
                />
                <Input
                  :name="`variants.${index}.sku`"
                  label="Mã biến thể"
                  placeholder="Nhập SKU"
                  tooltip="Nếu để trống, hệ thống sẽ tự động sinh mã sản phẩm duy nhất."
                />
              </div>
              <div class="md:col-span-6">
                <Input
                  :name="`variants.${index}.gtin`"
                  label="GTIN, UPC, EAN, hoặc ISBN"
                  :maxlength="20"
                  tooltip="Nhập mã vạch hoặc bất kỳ định danh nào khác duy nhất cho sản phẩm này. Điều này có thể giúp bạn liệt kê sản phẩm này trên các kênh hoặc thị trường khác."
                />
              </div>
              <div class="md:col-span-12">
                <Input
                  typeInput="textarea"
                  :name="`variants.${index}.description`"
                  :autoSize="{ minRows: 2, maxRows: 3 }"
                  label="Mô tả"
                />
              </div>
            </div>
          </div>
          <div class="md:col-span-2">
            <Media :name="`variants.${index}.thumbnail`" label="Hình ảnh" />
          </div>
        </div>

        <hr class="border-t border-gray-200 mt-5 mb-3" />

        <div class="flex gap-8">
          <div class="flex items-center gap-2">
            <Checkbox :name="`variants.${index}.published`" />

            <a-tooltip placement="top">
              <template #title>
                <span class="text-sm">
                  Bật: Biến thể sẽ hiển thị<br />
                  Tắt: Biến thể sẽ bị ẩn trên giao diện
                </span>
              </template>
              <div class="flex items-center gap-1">
                <label :for="`variants.${index}.published`">Trạng thái</label>
                <CircleAlert class="w-4 h-4" />
              </div>
            </a-tooltip>
          </div>

          <div class="flex items-center gap-2">
            <Checkbox :name="`variants.${index}.manage_stock`" @change="toggleManageStock(index)" />
            <label :for="`variants.${index}.manage_stock`">Quản lý kho hàng</label>
          </div>
        </div>

        <hr class="border-t border-gray-200 mb-5 mt-3" />

        <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
          <div class="md:col-span-6">
            <Input
              typeInput="number"
              :name="`variants.${index}.price`"
              label="Giá bán"
              placeholder="0"
              required
            />
          </div>

          <div class="md:col-span-6">
            <div class="flex justify-between items-center">
              <label
                :for="`variants.${index}.sale_price`"
                class="mb-1 block text-sm font-medium text-gray-700"
                >Giá khuyến mãi</label
              >
              <span class="text-primary underline cursor-pointer" @click="toggleSchedule(index)">
                {{ showSchedule[index] ? 'Huỷ bỏ' : 'Lên lịch' }}
              </span>
            </div>
            <Input typeInput="number" :name="`variants.${index}.sale_price`" placeholder="0" />
          </div>

          <template v-if="variant.sale_start_date || variant.sale_end_date || showSchedule[index]">
            <div class="md:col-span-6">
              <Date
                label="Ngày bắt đầu"
                :name="`variants.${index}.sale_start_date`"
                type="datetime"
                format="DD-MM-YYYY HH:mm"
              />
            </div>

            <div class="md:col-span-6">
              <Date
                label="Ngày kết thúc"
                :name="`variants.${index}.sale_end_date`"
                type="datetime"
                format="DD-MM-YYYY HH:mm"
              />
            </div>
          </template>

          <template v-if="manageStock[index]">
            <div class="col-span-6">
              <Input
                typeInput="number"
                :name="`variants.${index}.stock_quantity`"
                label="Số lượng trong kho"
                placeholder="0"
                :formatPrice="false"
              />
            </div>

            <div class="col-span-6">
              <Input
                typeInput="number"
                :formatPrice="false"
                :name="`variants.${index}.low_stock_threshold`"
                label="Ngưỡng sắp hết hàng"
                placeholder="0"
              />
            </div>
          </template>

          <div class="col-span-6">
            <Input :name="`variants.${index}.weight`" label="Cân nặng (kg)" :showCount="false" />
          </div>

          <div class="col-span-2">
            <Input :name="`variants.${index}.length`" label="Chiều dài (cm)" :showCount="false" />
          </div>

          <div class="col-span-2">
            <Input :name="`variants.${index}.width`" label="Chiều rộng (cm)" :showCount="false" />
          </div>

          <div class="col-span-2">
            <Input :name="`variants.${index}.height`" label="Chiều cao (cm)" :showCount="false" />
          </div>

          <div class="col-span-6">
            <div class="flex items-center gap-3">
              <Radio
                :name="`variants.${index}.is_default`"
                mode="simple"
                label="Đặt làm biến thể mặc định"
                @onChange="handleRadioChange(index)"
                :oldValue="checkedIndex === index"
              />
            </div>
          </div>
        </div>
      </a-collapse-panel>
    </a-collapse>

    <div
      v-else
      class="flex flex-col items-center justify-center h-48 border-2 border-dashed border-gray-300 rounded-lg bg-gray-50"
    >
      <CircleAlert class="w-10 h-10 text-gray-400 mb-2" />
      <p class="text-gray-600 text-sm font-medium">Chưa có biến thể nào được tạo</p>
      <p class="text-gray-500 text-xs mt-1">
        Vui lòng quay lại tab <b>Thuộc tính</b> và bật checkbox
        <i>"Dùng làm biến thể"</i>
      </p>
    </div>
  </div>
</template>
