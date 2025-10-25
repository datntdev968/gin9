<script setup>
import {
  TableActions,
  Card,
  TableSwitch,
  Breadcrumb,
  ActionButtons,
} from '@/components'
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
  api: '/brands',
  pageSize: 10,
})

import { ref, watch } from 'vue'
import router from '@/router'

const state = ref({
  title: 'Danh sách thương hiệu',
  modelName: 'Brand',
  routeCreate: 'brands.create',
})

const edit = (record) => router.push({ name: 'brands.update', params: { id: record.id } })

const items = ref([{ title: 'Thương hiệu' }])

watch(
  () => state.value.title,
  (val) => {
    document.title = val
  },
  { immediate: true },
)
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
              <RouterLink :to="{ name: 'brands.update', params: { id: text } }">
                {{ index + 1 }}
              </RouterLink>
              |
              {{ record.created_at }}
            </div>
          </template>

          <template v-if="column.dataIndex === 'logo'">
            <img
              v-if="column.dataIndex === 'logo'"
              :src="text || '/images/img_default.jpg'"
              alt="logo"
              class="w-12 h-12 object-cover rounded"
            />
          </template>

          <template v-if="column.dataIndex === 'name'">
            <span>{{ '&nbsp;&nbsp;&nbsp;'.repeat(record.level) + text }}</span>
          </template>

          <template v-if="column.dataIndex === 'website_url'">
            <a :href="text" target="_blank">{{ text }}</a>
          </template>

          <template v-if="column.dataIndex === 'is_featured'">
            <span
              v-if="text"
              class="bg-green-100 text-green-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded-sm dark:bg-gray-700 dark:text-green-400 border border-green-400"
              >có</span
            >
            <span
              v-else
              class="bg-red-100 text-red-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded-sm dark:bg-gray-700 dark:text-red-400 border border-red-400"
              >không</span
            >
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
