export default [
  {
    path: 'products',
    name: 'products.index',
    component: () => import('@/pages/products/IndexPage.vue'),
  },
  {
    path: 'products/create',
    name: 'products.create',
    component: () => import('@/pages/products/FormPage.vue'),
  },
  {
    path: 'products/:id/edit',
    name: 'products.edit',
    component: () => import('@/pages/products/FormPage.vue'),
  },
]
