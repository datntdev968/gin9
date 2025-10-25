<script setup>
import {
  ActionButtons,
  Breadcrumb,
  Card,
  TableActions,
  TableSwitch,
  Badge,
} from '@/components'
import useTable from '@/composables/useTable'
import { columns } from './columns'
import { ref } from 'vue'
import { useRouter } from 'vue-router'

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
  api: '/product-collections',
  pageSize: 10,
})

const router = useRouter()

const state = ref({
  modelName: 'Collection',
  routeCreate: 'product-collections.create',
  routeUpdate: 'product-collections.update',
})

document.title = 'Danh sách bộ sưu tập'

const edit = (record) =>
  router.push({ name: 'product-collections.update', params: { id: record.id } })

const items = ref([{ title: 'Bộ sưu tập' }])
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

          <template v-if="column.dataIndex === 'image'">
            <img
              :src="text || '/images/img_default.jpg'"
              alt="image"
              class="w-12 h-12 object-cover rounded"
            />
          </template>

          <template v-if="column.dataIndex === 'name'">
            <RouterLink :to="{ name: state.routeUpdate, params: { id: record.id } }">
              {{ text }}
            </RouterLink>
          </template>

          <template v-if="column.dataIndex === 'is_featured'">
            <Badge :color="record.badge" :text="text ? 'Có' : 'Không'" />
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
