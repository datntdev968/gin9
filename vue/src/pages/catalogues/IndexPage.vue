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
import { useRouter } from 'vue-router'

const router = useRouter()

const {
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
  api: '/catalogues',
  pageSize: 10,
})

import { ref } from 'vue'

const state = ref({
  modelName: 'Catalogue',
  routeCreate: 'catalogues.create',
})

const edit = (record) => router.push({ name: 'catalogues.update', params: { id: record.id } })

const items = ref([{ title: 'Danh mục' }])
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
        :pagination="false"
        @change="handleTableChange"
        :columns="columns"
        rowKey="id"
        :rowSelection="rowSelection"
      >
        <template #bodyCell="{ column, text, record, index }">
          <template v-if="column.dataIndex === 'id'">
            <div class="flex items-center gap-2">
              <RouterLink :to="{ name: 'catalogues.update', params: { id: text } }">
                {{ index + 1 }}
              </RouterLink>
              |
              {{ record.created_at }}
            </div>
          </template>

          <template v-if="column.dataIndex === 'name'">
            <span>{{ '&nbsp;&nbsp;&nbsp;'.repeat(record.level) + text }}</span>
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
