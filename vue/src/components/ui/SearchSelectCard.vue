<template>
  <div class="relative w-full">
    <label class="mb-2 block text-sm font-medium text-gray-800" v-if="props.label" for="search">
      {{ props.label }}
    </label>

    <!-- Input search -->
    <a-input
      id="search"
      v-model:value="search"
      :placeholder="placeholder"
      @input="debouncedSearch"
      allow-clear
    />

    <!-- Popup kết quả -->
    <div
      v-if="showPopup && results.length"
      class="absolute z-10 w-full mt-1 bg-white border border-gray-200 shadow-lg rounded-md max-h-64 overflow-auto"
    >
      <div
        v-for="item in results"
        :key="item.id"
        @click="selectItem(item)"
        class="flex items-center gap-3 px-4 py-2 hover:bg-gray-100 cursor-pointer"
      >
        <img :src="item.image" class="w-10 h-10 object-cover rounded-md" />
        <span>{{ item.name }}</span>
      </div>

      <!-- Pagination -->
      <div class="px-4 py-2 border-t flex justify-between items-center text-sm text-gray-600">
        <a-button type="text" :disabled="page === 1" @click="prevPage">⬅ Trước</a-button>
        <a-button type="text" :disabled="!hasNextPage" @click="nextPage">Tiếp ➡</a-button>
      </div>
    </div>

    <!-- Kết quả đã chọn -->
    <div
      v-if="selected"
      class="mt-4 p-3 border rounded-md flex items-center justify-between gap-3 bg-gray-50"
    >
      <div class="flex items-center gap-3">
        <img :src="selected.image" class="w-14 h-14 object-cover rounded-md" />
        <span class="font-medium text-gray-700">{{ selected.name }}</span>
      </div>
      <a-button type="text" danger @click="clearSelected">X</a-button>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue'
import debounce from 'lodash.debounce'

// Props
const props = defineProps({
  modelValue: { type: Object, default: null }, // v-model
  fetchFn: { type: Function, required: true }, // API function => must return { items, total }
  placeholder: { type: String, default: 'Nhập để tìm kiếm...' },
  pageSize: { type: Number, default: 5 },
  label: { type: String, default: '' },
})

// Emit v-model
const emit = defineEmits(['update:modelValue'])

const search = ref('')
const results = ref([])
const showPopup = ref(false)
const selected = ref(props.modelValue || null)

const page = ref(1)
const total = ref(0)

const hasNextPage = computed(() => page.value * props.pageSize < total.value)

// Gọi API
const fetchResults = async () => {
  if (!search.value) {
    results.value = []
    showPopup.value = false
    return
  }

  try {
    const res = await props.fetchFn(search.value, page.value, props.pageSize)
    results.value = res.items || []
    total.value = res.total || 0
    showPopup.value = true
  } catch (err) {
    console.error('Fetch error:', err)
    results.value = []
    showPopup.value = false
  }
}

// Debounce tìm kiếm
const debouncedSearch = debounce(() => {
  page.value = 1
  fetchResults()
}, 300)

const nextPage = () => {
  if (hasNextPage.value) {
    page.value++
    fetchResults()
  }
}

const prevPage = () => {
  if (page.value > 1) {
    page.value--
    fetchResults()
  }
}

const selectItem = (item) => {
  selected.value = item
  emit('update:modelValue', item)
  showPopup.value = false
}

const clearSelected = () => {
  selected.value = null
  emit('update:modelValue', null)
}

watch(
  () => props.modelValue,
  (val) => {
    selected.value = val
  },
)
</script>
