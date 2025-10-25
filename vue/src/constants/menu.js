import {
  Home,
  Package,
  FolderTree,
  Factory, // cho Brand
  SlidersHorizontal,
  Images,
  Tag, // cho Label
  Percent,
} from 'lucide-vue-next'

export const menuItems = [
  {
    name: 'Tổng quan',
    routeName: 'dashboard',
    icon: Home,
  },
  {
    name: 'Quản lý sản phẩm',
    routeName: 'products.index',
    icon: Package, // hợp lý, tượng trưng cho sản phẩm
    active: ['products.index', 'products.create', 'products.update'],
  },
  {
    name: 'Quản lý danh mục',
    routeName: 'catalogues.index',
    icon: FolderTree, // ok, tree cho danh mục phân cấp
    active: ['catalogues.index', 'catalogues.create', 'catalogues.update'],
  },
  {
    name: 'Quản lý thương hiệu',
    routeName: 'brands.index',
    icon: Factory, // thay Tags bằng Factory để gợi ý “thương hiệu / nhà sản xuất”
    active: ['brands.index', 'brands.create', 'brands.update'],
  },
  {
    name: 'Quản lý thuộc tính',
    routeName: 'attributes.index',
    icon: SlidersHorizontal, // rất hợp với “thuộc tính / filter”
    active: ['attributes.index', 'attributes.create', 'attributes.update'],
  },
  {
    name: 'Bộ sưu tập',
    routeName: 'product-collections.index',
    icon: Images, // hình ảnh => bộ sưu tập
    active: [
      'product-collections.index',
      'product-collections.create',
      'product-collections.update',
    ],
  },
  {
    name: 'Nhãn sản phẩm',
    routeName: 'product-labels.index',
    icon: Tag, // dùng Tag thay cho TagIcon, trực quan hơn
    active: ['product-labels.index', 'product-labels.create', 'product-labels.update'],
  },
  {
    name: 'Quản lý giảm giá',
    routeName: 'discounts.index',
    icon: Percent, // rất hợp lý
    active: ['discounts.index', 'discounts.create', 'discounts.update'],
  },
]
