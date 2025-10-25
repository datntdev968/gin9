export default [
  {
    path: 'brands',
    name: 'brands.index',
    component: () => import('@/pages/brands/IndexPage.vue'),
  },
  {
    path: 'brands/create',
    name: 'brands.create',
    component: () => import('@/pages/brands/FormPage.vue'),
  },
  {
    path: 'brands/update/:id',
    name: 'brands.update',
    component: () => import('@/pages/brands/FormPage.vue'),
  },
]
