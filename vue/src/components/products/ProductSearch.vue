<script setup>
import useCrud from '@/composables/useCrud'
import { debounce } from '@/utils/helpers'
import { ref } from 'vue'
import { Input } from '@/components'

const { getList, data } = useCrud()

const searchText = ref('')
const showResults = ref(false)
const searchResults = ref([])

defineProps({
  selectedProducts: { type: Array, default: () => [] },
})

const emits = defineEmits(['select', 'change'])

const onFocusInput = () => {
  if (searchResults.value.length > 0) {
    showResults.value = true
  }
}

const selectProduct = (item) => {
  emits('select', item)
}

const fetchProducts = async (value) => {
  await getList('/products/search', { s: value })
  searchResults.value = data.value
  showResults.value = true
}

const debouncedFetch = debounce(fetchProducts, 500)

const handleChange = () => {
  if (searchText.value.trim().length >= 3) {
    debouncedFetch(searchText.value)
  }
}
</script>

<template>
  <div class="relative w-full" v-click-outside="() => (showResults = false)">
    <!-- Input -->
    <label for="product-search" class="block mb-1 text-sm font-medium text-gray-700">
      Tìm sản phẩm
    </label>

    <a-input
      v-model:value="searchText"
      size="large"
      placeholder="Nhập 3 từ khóa để tìm kiếm sản phẩm"
      @focus="onFocusInput"
      @input="handleChange"
    />

    <!-- Dropdown kết quả -->
    <transition
      enter-active-class="transition ease-out duration-200"
      enter-from-class="opacity-0 translate-y-1"
      enter-to-class="opacity-100 translate-y-0"
      leave-active-class="transition ease-in duration-150"
      leave-from-class="opacity-100 translate-y-0"
      leave-to-class="opacity-0 translate-y-1"
    >
      <div
        v-if="showResults"
        class="absolute z-50 mt-1 w-full bg-white border border-blue-300 rounded shadow max-h-64 overflow-y-auto"
      >
        <h3 class="p-2">Kết quả tìm kiếm: {{ searchResults.length }}</h3>
        <div
          v-for="item in searchResults"
          :key="item.id"
          class="flex items-center gap-3 p-2 cursor-pointer border-t border-gray-200"
          :class="[
            selectedProducts.some((p) => p.id === item.id)
              ? 'bg-blue-100 hover:bg-blue-200'
              : 'hover:bg-gray-100',
          ]"
          @click="selectProduct(item)"
        >
          <img :src="item.thumbnail" class="w-10 h-10 object-cover rounded" />
          <span class="truncate">{{ item.name }}</span>
          <Input typeInput="hidden" name="linked_products." :oldValue="item.id" />
        </div>
      </div>
    </transition>
  </div>
</template>

<style lang="scss" scoped></style>
