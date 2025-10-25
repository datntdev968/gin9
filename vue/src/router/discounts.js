export default [
  {
    path: 'discounts',
    name: 'discounts.index',
    component: () => import('@/pages/discounts/IndexPage.vue'),
  },
  {
    path: 'discounts/create',
    name: 'discounts.create',
    component: () => import('@/pages/discounts/FormPage.vue'),
  },
  {
    path: 'discounts/update/:id',
    name: 'discounts.update',
    component: () => import('@/pages/discounts/FormPage.vue'),
  },
]
