<template>
  <div>
    <Breadcrumb :items="[{ title: 'Sản phẩm' }]" />

    <TableActions
      @search="onSearch"
      @reload="resetFilters"
      @bulk-action="handleBulkAction"
      @filter-status="handleStatusFilter"
      :searchText="searchText"
      :status="status"
      :modelName="state.modelName"
      :routeCreate="state.routeCreate"
    />

    <Card>
      <a-table
        :loading="loading"
        :dataSource="dataSource"
        :pagination="pagination"
        @change="handleTableChange"
        :columns="columns"
        rowKey="id"
        :rowSelection="rowSelection"
      >
        <template #bodyCell="{ column, text, record, index }">
          <template v-if="column.dataIndex === 'id'">
            <div class="flex items-center gap-2">
              {{ (pagination.current - 1) * pagination.pageSize + index + 1 }}
              |
              {{ record.created_at }}
            </div>
          </template>

          <template v-if="column.dataIndex === 'thumbnail'">
            <div class="flex items-center justify-center">
              <img
                :src="text || '/images/img_default.jpg'"
                alt="thumbnail"
                class="w-12 h-12 rounded object-cover shadow-sm ring-1 ring-gray-200 hover:shadow-md hover:scale-105 transition-transform duration-200"
              />
            </div>
          </template>

          <template v-if="column.dataIndex === 'name'">
            <RouterLink
              :to="{ name: 'products.edit', params: { id: record.id } }"
              class="line-clamp-2 max-w-xs cursor-help"
              :title="text"
            >
              {{ text }}
            </RouterLink>
          </template>

          <template v-if="column.dataIndex === 'stock'">
            <span
              v-if="record.manage_stock"
              class="px-2 py-1 text-xs rounded bg-blue-100 text-blue-800"
            >
              Còn: {{ record.stock_quantity }}
            </span>
            <span
              v-else-if="record.stock_status === 'in_stock'"
              class="px-2 py-1 text-xs rounded bg-green-100 text-green-800"
            >
              Còn hàng
            </span>
            <span
              v-else-if="record.stock_status === 'out_of_stock'"
              class="px-2 py-1 text-xs rounded bg-red-100 text-red-800"
            >
              Hết hàng
            </span>
            <span v-else class="px-2 py-1 text-xs rounded bg-yellow-100 text-yellow-800">
              Đặt trước
            </span>
          </template>

          <template v-if="column.dataIndex === 'is_featured'">
            <Star v-if="text" class="w-5 h-5 text-yellow-400" fill="currentColor" />
            <Star v-else class="w-5 h-5 text-gray-400" />
          </template>

          <template v-if="column.dataIndex === 'price'">
            <div class="flex flex-col" v-if="record.sale_price">
              <span>₫{{ formatPrice(record.sale_price) }}</span>
              <del class="text-sm text-danger">₫{{ formatPrice(text) }}</del>
            </div>
            <span v-else>₫{{ formatPrice(text) }}</span>
          </template>

          <template v-if="column.dataIndex === 'published'">
            <Badge :color="text ? 'green' : 'red'" :text="text ? 'Không xuất bản' : ''" />
          </template>

          <template v-if="column.dataIndex === 'actions'">
            <ActionButtons
              :record="record"
              :modelName="state.modelName"
              @edit="edit"
              @archive="handleArchive"
            />
          </template>
        </template>
      </a-table>
    </Card>
  </div>
</template>

<script setup>
import { TableActions, Card, Breadcrumb, ActionButtons, Badge } from '@/components'
import useTable from '@/composables/useTable.js'
import { columns } from './columns'

const {
  pagination,
  searchText,
  loading,
  dataSource,
  handleTableChange,
  onSearch,
  resetFilters,
  rowSelection,
  handleBulkAction,
  handleStatusFilter,
  handleArchive,
  status,
} = useTable({
  api: '/products',
})

import { ref, watch } from 'vue'
import router from '@/router'
import { Star } from 'lucide-vue-next'
import { formatPrice } from '@/utils/helpers'

const state = ref({
  title: 'Danh sách sản phẩm',
  modelName: 'Product',
  routeCreate: 'products.create',
})

const edit = (record) => router.push({ name: 'products.edit', params: { id: record.id } })

watch(
  () => state.value.title,
  (val) => {
    document.title = val
  },
  { immediate: true },
)
</script>

<style lang="scss" scoped></style>
