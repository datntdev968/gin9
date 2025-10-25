export default [
  {
    path: 'product-collections',
    name: 'product-collections.index',
    component: () => import('@/pages/product-collections/IndexPage.vue'),
  },
  {
    path: 'product-collections/create',
    name: 'product-collections.create',
    component: () => import('@/pages/product-collections/FormPage.vue'),
  },
  {
    path: 'product-collections/update/:id',
    name: 'product-collections.update',
    component: () => import('@/pages/product-collections/FormPage.vue'),
  },
]
