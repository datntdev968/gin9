import { ref, computed, watch } from 'vue'
import { message, Modal } from 'ant-design-vue'
import axiosInstance from '@/config/axios.js'

export default function useTable(options = {}) {
  const {
    api, // string
    defaultParams = {},
    pageSize = 10,
    manual = false,
    enableRowSelection = true,
    enableArchive = true,
    debounceDelay = 500,
  } = options

  if (!api || typeof api !== 'string') {
    throw new Error("useTable: 'api' bắt buộc là một string endpoint.")
  }

  const loading = ref(false)
  const dataSource = ref([])
  const total = ref(0)

  const pagination = ref({
    current: 1,
    pageSize,
    showSizeChanger: true,
    pageSizeOptions: ['10', '20', '50', '100'],
    showTotal: (total) =>  `Tổng ${total} mục`,
  })

  const filters = ref({ ...defaultParams })
  const sorter = ref({ field: null, order: null })
  const selectedRowKeys = ref([])
  const searchText = ref('')
  const status = ref('all')

  let debounceTimeout = null

  const fetchData = async (options = { resetPage: false }) => {
    if (options.resetPage) {
      pagination.value.current = 1
    }

    loading.value = true
    try {
      const params = {
        page: pagination.value.current,
        per_page: pagination.value.pageSize,
        ...filters.value,
      }

      if (searchText.value) {
        params['searchText'] = searchText.value
      }

      if (status.value && enableArchive) {
        params['status'] = status.value
      }

      if (sorter.value.field && sorter.value.order) {
        params.sort_field = sorter.value.field
        params.sort_order = sorter.value.order === 'ascend' ? 'asc' : 'desc'
      }

      const res = await axiosInstance.get(api, { params })

      const responseData = res.data.data

      dataSource.value = responseData.items || []
      total.value = responseData.total || 0
      pagination.value.total = total.value
    } catch (err) {
      message.error(err.message || 'Fetch data failed')
    } finally {
      loading.value = false
    }
  }

  const handleTableChange = (pag, filtersFromTable, sorterFromTable) => {
    pagination.value.current = pag.current
    pagination.value.pageSize = pag.pageSize

    if (sorterFromTable?.field) {
      sorter.value.field = sorterFromTable.field
      sorter.value.order = sorterFromTable.order
    } else {
      sorter.value = { field: null, order: null }
    }

    fetchData()
  }

  const onSearch = (val) => {
    clearTimeout(debounceTimeout)
    debounceTimeout = setTimeout(() => {
      pagination.value.current = 1
      searchText.value = val
      fetchData({ resetPage: true })
    }, debounceDelay)
  }

  const resetFilters = () => {
    filters.value = { ...defaultParams }
    searchText.value = ''
    status.value = 'all'
    pagination.value.current = 1
    fetchData({ resetPage: true })
  }

  const handleBulkAction = async (action, modelName) => {
    if (!selectedRowKeys.value.length) {
      message.warning('Vui lòng chọn ít nhất một mục.')
      return
    }

    try {
      loading.value = true

      const endpoint = `/bulk/${action}`

      const response = await axiosInstance.post(endpoint, {
        ids: selectedRowKeys.value,
        model: modelName,
      })

      selectedRowKeys.value = []

      // Nếu action là 'delete', reset page
      if (action === 'delete' || action === 'archived') {
        fetchData({ resetPage: true })
      } else {
        fetchData()
      }

      message.success(response.data.message)
    } catch (err) {
      message.error(err.response?.data?.message || err.message)
    } finally {
      loading.value = false
    }
  }

  const handleArchive = function (record, modelName) {
    Modal.confirm({
      title: 'Xác nhận lưu trữ',
      content: `Bạn có chắc chắn muốn lưu trữ thương hiệu "${record.name}" không?`,
      okText: 'Xác nhận',
      cancelText: 'Huỷ',
      okType: 'danger',
      centered: true,
      async onOk() {
        try {
          const response = await axiosInstance.post('/bulk/archived', {
            ids: [record.id],
            model: modelName,
          })

          message.success(response.data.message || 'Lưu trữ thành công')
          fetchData({ resetPage: true })
        } catch (error) {
          console.error(error)
          message.error(error.response?.data?.message || 'Lưu trữ thất bại, vui lòng thử lại.')
        }
      },
    })
  }

  const handleStatusFilter = (value) => {
    status.value = value
    pagination.value.current = 1
    fetchData()
  }

  watch(
    () => pagination.value.pageSize,
    () => {
      pagination.value.current = 1
      fetchData()
    },
  )

  if (!manual) {
    fetchData()
  }

  return {
    loading,
    dataSource,
    pagination,
    fetchData,
    handleTableChange,
    onSearch,
    resetFilters,
    filters,
    sorter,
    selectedRowKeys,
    searchText,
    status,
    handleBulkAction,
    handleStatusFilter,
    handleArchive,
    rowSelection: enableRowSelection
      ? computed(() => ({
          selectedRowKeys: selectedRowKeys.value,
          onChange: (keys) => {
            selectedRowKeys.value = keys
          },
        }))
      : null,
  }
}
