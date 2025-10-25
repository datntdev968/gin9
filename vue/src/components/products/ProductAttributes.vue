<script setup>
import useCrud from '@/composables/useCrud'
import { computed, onMounted, ref, watch } from 'vue'
import { Select } from '@/components'
import { useForm } from 'vee-validate'
import { message } from 'ant-design-vue'

const emits = defineEmits(['combinations'])

const { setFieldValue } = useForm()

const props = defineProps({
  isVariant: { type: Boolean, default: false },
  attributeData: { type: Array, default: () => [] },
})

const { getList, data } = useCrud()

const panels = ref([])
const accordionKey = ref([])
const selectedAttrIds = ref([])

// attributes chứa luôn cả options + values
const attributes = ref([])

watch(
  () => props.attributeData,
  (val) => {
    const filtered = val.filter((item) => typeof item.id === 'number')

    selectedAttrIds.value = filtered.map((item) => item.id)
    setFieldValue('selectedAttrIds', selectedAttrIds.value)

    panels.value = val
  },
  { immediate: true },
)

const findPanel = (id) => panels.value.find((p) => p.id === id)

const addNewAttribute = () => {
  const id = crypto.randomUUID()
  panels.value.push({
    id,
    isNew: true,
    name: '',
    isVariant: false,
    valuesText: '',
  })
  accordionKey.value = [...accordionKey.value, id]
}

const addExistingAttributes = (selected) => {
  selectedAttrIds.value = selected

  // Giữ lại panel mới hoặc panel có id nằm trong selected
  panels.value = panels.value.filter((p) => p.isNew || selected.includes(p.id))

  // Lưu lại trạng thái mở cũ
  const oldOpen = new Set(accordionKey.value)

  // Thêm panel mới cho các id chưa có
  selected.forEach((id) => {
    if (!findPanel(id)) {
      const attr = attributes.value.find((a) => a.value === id)
      if (attr) {
        panels.value.push({
          id,
          isNew: false,
          name: attr.label,
          isVariant: false,
          selectedValues: [],
        })
        // auto mở panel mới
        oldOpen.add(id)
      }
    }
  })

  // Giữ nguyên trạng thái cũ + mở panel mới
  accordionKey.value = [...oldOpen]
}

const handleDelete = (id) => {
  panels.value = panels.value.filter((p) => p.id !== id)
  selectedAttrIds.value = selectedAttrIds.value.filter((i) => i !== id)
  setFieldValue('selectedAttrIds', selectedAttrIds.value)
}

const getValues = (id) => attributes.value.find((a) => a.value === id)?.values || []

const selectAll = (id) => {
  const found = findPanel(id)
  if (found) {
    found.selectedValues = getValues(id).map((v) => v.value)
  }
}

const clearAll = (id) => {
  const found = findPanel(id)
  if (found) {
    found.selectedValues = []
  }
}

const createValue = (id) => {
  console.log('Tạo giá trị mới cho attr id:', id)
}

const getAttrTitle = (attr) => (attr.isNew ? attr.name.trim() || 'Thuộc tính mới' : attr.name)

const isValid = computed(
  () =>
    panels.value.length &&
    panels.value.every((attr) =>
      attr.isNew ? attr.name.trim() && attr.valuesText.trim() : attr.selectedValues?.length > 0,
    ),
)

const extractValues = (attr) => {
  if (attr.isNew) {
    return attr.valuesText
      .split('|')
      .map((v) => v.trim())
      .filter(Boolean)
      .map((v, idx) => ({ id: `${attr.id}-${idx}`, name: v }))
  }
  return attr.selectedValues.map((vId) => {
    const option = getValues(attr.id)?.find((o) => o.value === vId)
    return { id: vId, name: option?.label ?? String(vId) }
  })
}

// formatAttrs để tạo key số thứ tự + giữ id/name + values
const formatAttrs = (attrs) =>
  attrs.map((attr) => ({
    id: attr.id,
    name: attr.name,
    is_variant: attr.isVariant ?? false,
    values: extractValues(attr),
  }))

const cartesian = (arr) =>
  arr.reduce(
    (acc, curr) => acc.flatMap((a) => curr.values.map((v) => [...a, { attr: curr, value: v }])),
    [[]],
  )

const handleSave = () => {
  // format tất cả attributes
  const allAttrs = formatAttrs(panels.value)

  // lọc ra attributes dùng để sinh biến thể
  const variantAttrs = allAttrs.filter((a) => a.is_variant)

  // sinh tổ hợp từ variantAttrs
  const combinations =
    variantAttrs.length === 0 || variantAttrs.some((a) => a.values.length === 0)
      ? []
      : cartesian(variantAttrs).map((combo) => ({
          attributes: combo.map(({ attr, value }) => ({
            id: attr.id,
            name: attr.name,
            valueId: value.id,
            valueName: value.name,
          })),
        }))

  accordionKey.value = []

  emits('combinations', {
    combinations,
    allAttrs, // gộp chung, backend có thể filter theo is_variant
  })

  message.success('Lưu thuộc tính thành công.')
}

const fetchAttributes = async () => {
  await getList('attributes/?mode=all')

  attributes.value = data.value.map((attr) => ({
    label: attr.name,
    value: attr.id,
    values: attr.values.map((v) => ({
      label: v.value,
      value: v.id,
    })),
  }))
}

onMounted(fetchAttributes)
</script>

<template>
  <div class="space-y-4">
    <!-- Action row -->
    <div :class="['flex items-center gap-2 pb-4', panels.length ? 'border-b border-gray-300' : '']">
      <button type="button" class="btn-outline-primary" @click="addNewAttribute">Thêm mới</button>

      <Select
        class="flex-1"
        name="selectedAttrIds"
        :options="attributes"
        placeholder="Chọn thuộc tính hiện có"
        :multiple="true"
        @onChange="addExistingAttributes"
      />
    </div>

    <!-- Accordion -->
    <div v-if="panels.length">
      <a-collapse v-model:activeKey="accordionKey">
        <a-collapse-panel v-for="attr in panels" :key="attr.id">
          <template #header>
            <div class="flex justify-between items-center w-full">
              <span class="font-bold">
                {{ getAttrTitle(attr) }}
              </span>
              <button
                type="button"
                class="text-danger cursor-pointer font-medium hover:underline"
                @click.stop="handleDelete(attr.id)"
              >
                Xóa
              </button>
            </div>
          </template>

          <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
            <!-- Bên trái -->
            <div class="md:col-span-3">
              <div class="space-y-3">
                <div>
                  <label class="block text-gray-800 mb-1"> Tên: </label>
                  <template v-if="attr.isNew">
                    <a-input
                      v-model:value="attr.name"
                      size="large"
                      type="text"
                      class="w-full border border-gray-300 rounded px-2 py-1"
                      placeholder="Nhập tên thuộc tính"
                    />
                  </template>
                  <template v-else>
                    <p class="font-medium text-gray-800">
                      {{ attr.name }}
                    </p>
                  </template>
                </div>

                <a-checkbox v-if="isVariant" v-model:checked="attr.isVariant">
                  Dùng làm biến thể
                </a-checkbox>
              </div>
            </div>

            <!-- Bên phải -->
            <div class="md:col-span-9">
              <label class="block mb-1 font-medium text-gray-700"> Giá trị: </label>

              <!-- Nếu là mới thì textarea -->
              <template v-if="attr.isNew">
                <a-textarea
                  v-model:value="attr.valuesText"
                  :auto-size="{ minRows: isVariant ? 3 : 2, maxRows: 3 }"
                  placeholder='Nhập các tùy chọn, ví dụ: "Xanh lam" hoặc "Lớn". Dùng "|" để phân tách.'
                  class="w-full border border-gray-300 rounded px-2 py-1"
                />
              </template>

              <!-- Nếu là thuộc tính có sẵn thì select multiple -->
              <template v-else>
                <a-select
                  v-model:value="attr.selectedValues"
                  :options="getValues(attr.id)"
                  mode="multiple"
                  size="large"
                  placeholder="Chọn giá trị"
                  class="w-full"
                />
                <div class="flex items-center gap-2 mt-3">
                  <button
                    type="button"
                    class="btn-outline-primary btn-sm"
                    @click="selectAll(attr.id)"
                  >
                    Chọn tất cả
                  </button>
                  <button
                    type="button"
                    class="btn-outline-primary btn-sm"
                    @click="clearAll(attr.id)"
                  >
                    Bỏ chọn
                  </button>
                  <button type="button" class="btn-primary btn-sm" @click="createValue(attr.id)">
                    Tạo giá trị
                  </button>
                </div>
              </template>
            </div>
          </div>
        </a-collapse-panel>
      </a-collapse>
    </div>

    <!-- Footer -->
    <div class="flex justify-end border-t border-gray-300 pt-4">
      <button
        type="button"
        class="btn-primary"
        :style="{
          cursor: !isValid ? 'not-allowed' : 'pointer',
          opacity: !isValid ? '0.5' : '1',
        }"
        :disabled="!isValid"
        @click="handleSave"
      >
        Lưu thuộc tính
      </button>
    </div>
  </div>
</template>

<style lang="scss" scoped></style>
