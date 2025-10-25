export default [
  {
    path: 'product-labels',
    name: 'product-labels.index',
    component: () => import('@/pages/product-labels/IndexPage.vue'),
  },
  {
    path: 'product-labels/create',
    name: 'product-labels.create',
    component: () => import('@/pages/product-labels/FormPage.vue'),
  },
  {
    path: 'product-labels/update/:id',
    name: 'product-labels.update',
    component: () => import('@/pages/product-labels/FormPage.vue'),
  },
]
