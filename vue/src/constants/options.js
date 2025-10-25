export const STOCK_STATUS_OPTIONS = [
  { label: 'Còn hàng', value: 'in_stock' },
  { label: 'Hết hàng', value: 'out_of_stock' },
  { label: 'Chờ hàng', value: 'pre_order' },
]

export const PRODUCT_TYPE_OPTIONS = [
  { label: 'Sản phẩm đơn giản', value: 'simple' },
  { label: 'Sản phẩm biến thể', value: 'variant' },
]

export const PRODUCT_RELATIONS = [
  { label: 'Bán chéo', value: 'cross_sell' },
  { label: 'Bán kèm', value: 'up_sell' },
  { label: 'Sản phẩm liên quan', value: 'related' },
]

export const PUBLISHED_STATUS_OPTIONS = [
  {
    label: 'Hoạt động',
    value: 1,
  },
  {
    label: 'Ngưng hoạt động',
    value: 0,
  },
]

export const FILTER_TYPES = [
  {
    label: 'Checkbox',
    value: 'checkbox',
  },
  {
    label: 'Select',
    value: 'select',
  },
  {
    label: 'Radio',
    value: 'radio',
  },
]
