export const columns = [
  { title: '# | NGÀY TẠO', dataIndex: 'created_at', width: '8%', fixed: 'left' },
  { title: 'CHI TIẾT', dataIndex: 'code', width: '30%', fixed: 'left' },
  { title: 'TÊN CHƯƠNG TRÌNH', dataIndex: 'name', width: '18%' },
  // { title: 'GIÁ TRỊ GIẢM', dataIndex: 'discount_value_display', width: '9%' },
  // { title: 'ÁP DỤNG CHO', dataIndex: 'applies_to', width: '9%' },
  // { title: 'ĐƠN HÀNG TỐI THIỂU', dataIndex: 'min_order_value', width: '12%' },
  { title: 'GIỚI HẠN SỬ DỤNG', dataIndex: 'usage_limit_display', width: '12%' },
  { title: 'HIỆU LỰC', dataIndex: 'valid_range_display', width: '14%' },
  { title: 'TRẠNG THÁI', dataIndex: 'published', width: '8%' },
  {
    title: 'HÀNH ĐỘNG',
    dataIndex: 'actions',
    width: '8%',
    className: 'text-center',
    fixed: 'right',
  },
]
