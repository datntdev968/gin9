export const columns = [
  { title: '# | ngày tạo', dataIndex: 'id', width: '12%' },
  { title: 'ẢNH', dataIndex: 'thumbnail', width: '8%' },
  { title: 'TÊN SẢN PHẨM', dataIndex: 'name', width: '15%' },
  { title: 'SKU', dataIndex: 'sku', width: '10%' },
  {
    title: 'GIÁ',
    dataIndex: 'price',
    width: '10%',
  },
  {
    title: 'KHO',
    dataIndex: 'stock',
    width: '10%',
  },
  { title: 'THƯƠNG HIỆU', dataIndex: 'brand_name', width: '12%' },
  { title: 'NỔI BẬT', dataIndex: 'is_featured', width: '8%' },
  { title: 'TRẠNG THÁI', dataIndex: 'published', width: '14%' },
  { title: 'HÀNH ĐỘNG', dataIndex: 'actions', width: '10%', className: 'text-center' },
]
