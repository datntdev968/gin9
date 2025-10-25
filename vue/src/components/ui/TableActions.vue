<template>
  <div
    class="flex items-center shadow rounded justify-between gap-4 p-4 bg-white border-b border-gray-200 mb-3"
  >
    <!-- Left: Bulk Actions + Search -->
    <div class="flex items-center gap-3 flex-1">
      <!-- Bulk Actions Dropdown -->
      <button
        @click="goBack"
        class="flex items-center gap-1 text-gray-600 hover:text-blue-600 hover:bg-gray-100 px-2 py-1 cursor-pointer rounded text-sm transition"
      >
        <ArrowLeft class="w-4 h-4" />
        <span>Quay lại</span>
      </button>

      <a-dropdown placement="bottom" arrow trigger="click">
        <a-button class="toolbox items-center gap-2">
          <ToolCase class="w-4 h-4" />
          <span>Công cụ</span>
        </a-button>
        <template #overlay>
          <a-menu @click="handleBulkAction">
            <a-menu-item key="delete" v-if="authStore.user?.role === 'admin'"
              >Xoá đã chọn</a-menu-item
            >
            <a-menu-item key="archived">Lưu trữ đã chọn</a-menu-item>
            <a-menu-item key="published">Thay đổi trạng thái</a-menu-item>
          </a-menu>
        </template>
      </a-dropdown>

      <!-- Search -->
      <div class="relative flex-1 max-w-sm">
        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
          <SearchIcon class="h-4 w-4 text-gray-400" />
        </div>
        <input
          type="search"
          placeholder="Tìm kiếm..."
          class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm"
          v-model="localSearchText"
          @input="onSearchInput"
        />
      </div>
    </div>

    <!-- Right: Create + Reload -->
    <div class="flex items-center gap-3">
      <router-link
        v-if="modelName"
        :to="{ name: routeCreate }"
        @click="emits('create')"
        class="flex items-center gap-2 px-4 py-2 text-sm font-medium btn-primary border border-transparent rounded focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
      >
        <PlusIcon class="w-4 h-4" />
        Tạo mới
      </router-link>

      <button
        @click="reloadApi"
        class="flex items-center gap-2 px-3 py-2 cursor-pointer text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
      >
        <RotateCcwIcon class="w-4 h-4" />
        Tải lại
      </button>
    </div>
  </div>
</template>

<script setup>
import { ref, watchEffect } from 'vue'
import { SearchIcon, PlusIcon, RotateCcwIcon, ArrowLeft, ToolCase } from 'lucide-vue-next'
import { useRouter } from 'vue-router'
import { Modal } from 'ant-design-vue'
import { useAuthStore } from '@/stores/authStore'

const authStore = useAuthStore()
const router = useRouter()

// Props
const props = defineProps({
  searchText: { type: String, default: '' },
  status: { type: [Number, String], default: 1 },
  modelName: { type: String },
  routeCreate: { type: String },
})

// Emits
const emits = defineEmits(['search', 'create', 'reload', 'bulk-action', 'filter-archive'])

const selectedAction = ref(null)
const localSearchText = ref(props.searchText)
const localStatus = ref(props.archive)

// const statusFilter = ref(null)

const reloadApi = () => {
  emits('reload')
}

const handleBulkAction = ({ key }) => {
  const actionText =
    key === 'delete'
      ? 'xoá'
      : key === 'archived'
        ? 'lưu trữ'
        : key === 'published'
          ? 'thay đổi trạng thái'
          : ''

  Modal.confirm({
    title: 'Xác nhận hành động',
    content: `Bạn có chắc chắn muốn ${actionText} các mục đã chọn không?`,
    okText: 'Xác nhận',
    cancelText: 'Huỷ',
    okType: key === 'delete' ? 'danger' : 'primary',
    centered: true,
    onOk() {
      emits('bulk-action', key, props.modelName)
      selectedAction.value = null
    },
    onCancel() {
      selectedAction.value = null
    },
  })
}

// const onChangeStatusFilter = (value) => {
//   statusFilter.value = value
//   emits('filter-status', value) // emit lên component cha
// }

const onSearchInput = () => {
  emits('search', localSearchText.value)
} // Theo dõi khi props thay đổi (ví dụ khi reset từ cha)

watchEffect(() => {
  localSearchText.value = props.searchText
  localStatus.value = props.status
})

const goBack = () => {
  router.back() // ← sẽ quay lại history trước đó
}
</script>
