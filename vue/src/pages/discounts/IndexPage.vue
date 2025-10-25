<script setup>
import {
  ActionButtons,
  Breadcrumb,
  Card,
  TableActions,
  TableSwitch,
} from '@/components'
import useTable from '@/composables/useTable'
import { columns } from './columns'
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { formatPrice } from '@/utils/helpers'
import { Copy } from 'lucide-vue-next'
import { message } from 'ant-design-vue'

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
  api: '/discounts',
  pageSize: 10,
})

const router = useRouter()

const handleCopy = (text) => {
  if (!text) return

  navigator.clipboard
    .writeText(text)
    .then(() => message.success(`Đã sao chép: ${text}`))
    .catch((err) => message.error(`Lỗi: ${err}`))
}

const state = ref({
  modelName: 'Discount',
  routeCreate: 'discounts.create',
  routeUpdate: 'discounts.update',
})

document.title = 'Danh mã giảm giá'

const edit = (record) => router.push({ name: 'discounts.update', params: { id: record.id } })

const items = ref([{ title: 'Giảm giá' }])
</script>

<template>
  <div>
    <Breadcrumb :items="items" />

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
        :scroll="{ x: 1500 }"
      >
        <template #bodyCell="{ column, text, record, index }">
          <template v-if="column.dataIndex === 'id'">
            <div class="flex items-center gap-2">
              <RouterLink :to="{ name: state.routeUpdate, params: { id: text } }">
                {{ index + 1 }}
              </RouterLink>
              |
              {{ record.created_at }}
            </div>
          </template>

          <template v-if="column.dataIndex === 'code'">
            <div
              :class="['relative rounded p-1', record.is_expired ? 'bg-[#e0e0e0]' : 'bg-[#206bc4]']"
            >
              <span
                v-if="record.is_expired"
                class="absolute top-0 right-0 bg-transparent text-red-400 text-xs font-bold italic px-2 py-1 pointer-events-none rotate-[3deg]"
              >
                Hết hạn
              </span>

              <div
                :class="[
                  'border border-dashed border-blue-300 p-1 space-y-1',
                  { 'text-white': !record.is_expired, 'text-gray-400': record.is_expired },
                ]"
              >
                <p :class="{ 'line-through': record.is_expired }">
                  MÃ PHIẾU GIẢM GIÁ: <span class="font-medium">{{ text }}</span>
                  <Copy class="ms-1 w-4 h-4 inline cursor-pointer" @click="handleCopy(text)" />
                </p>
                <p :class="{ 'line-through': record.is_expired }">
                  {{ record.description_display }}
                </p>
              </div>
            </div>
          </template>

          <template v-if="column.dataIndex === 'name'">
            <RouterLink :to="{ name: state.routeUpdate, params: { id: record.id } }">
              {{ text }}
            </RouterLink>
          </template>

          <template v-if="column.dataIndex === 'applies_to'">
            {{ text === 'order' ? 'Đơn hàng' : 'Sản phẩm' }}
          </template>

          <template v-if="column.dataIndex === 'min_order_value'">
            {{ formatPrice(text) }}đ
          </template>

          <template v-if="column.dataIndex === 'published'">
            <TableSwitch
              :record="record"
              :field="column.dataIndex"
              :modelName="state.modelName"
            />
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

<style lang="scss" scoped></style>
