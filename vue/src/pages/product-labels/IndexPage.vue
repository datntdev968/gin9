<script setup>
import { ActionButtons, Badge, Breadcrumb, Card, TableActions } from '@/components'
import useTable from '@/composables/useTable'
import { columns } from './columns'
import { ref } from 'vue'
import { useRouter } from 'vue-router'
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
  api: '/product-labels',
  pageSize: 10,
})

const router = useRouter()

const state = ref({
  modelName: 'Label',
  routeCreate: 'product-labels.create',
  routeUpdate: 'product-labels.update',
})

document.title = 'Danh sách nhãn'

const edit = (record) => router.push({ name: 'product-labels.update', params: { id: record.id } })

const items = ref([{ title: 'Nhãn' }])

const copyColor = async (color) => {
  try {
    await navigator.clipboard.writeText(color)
    message.success(`Đã sao chép mã màu: ${color}`, 2)
    console.log(`Copied: ${color}`)
  } catch (err) {
    console.error('Copy failed', err)
  }
}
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

          <template v-if="column.dataIndex === 'icon'">
            <img
              :src="text || '/images/img_default.jpg'"
              alt="icon"
              class="w-12 h-12 object-cover rounded"
            />
          </template>

          <template v-if="column.dataIndex === 'name'">
            <RouterLink :to="{ name: state.routeUpdate, params: { id: record.id } }">
              {{ text }}
            </RouterLink>
          </template>

          <template v-if="column.dataIndex === 'background_color'">
            <div
              class="w-8 h-8 rounded cursor-pointer hover:opacity-80"
              :style="`background-color: ${text}; border: 1px solid #ccc`"
              @click="copyColor(text)"
              title="Click để copy"
            ></div>
          </template>

          <template v-if="column.dataIndex === 'text_color'">
            <div
              class="w-8 h-8 rounded cursor-pointer hover:opacity-80"
              :style="`background-color: ${text}; border: 1px solid #ccc`"
              @click="copyColor(text)"
              title="Click để copy"
            ></div>
          </template>

          <template v-if="column.dataIndex === 'published'">
            <Badge
              :color="record.published === 1 ? 'green' : 'red'"
              :text="record.published === 1 ? 'Xuất bản' : 'Chưa xuất bản'"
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
