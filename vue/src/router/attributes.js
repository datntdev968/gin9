export default [
  {
    path: 'attributes',
    name: 'attributes.index',
    component: () => import('@/pages/attributes/IndexPage.vue'),
  },
  {
    path: 'attributes/create',
    name: 'attributes.create',
    component: () => import('@/pages/attributes/FormPage.vue'),
  },
  {
    path: 'attributes/update/:id',
    name: 'attributes.update',
    component: () => import('@/pages/attributes/FormPage.vue'),
  },
]
