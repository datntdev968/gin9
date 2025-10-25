export default [
  {
    path: 'catalogues',
    name: 'catalogues.index',
    component: () => import('@/pages/catalogues/IndexPage.vue'),
  },
  {
    path: 'catalogues/create',
    name: 'catalogues.create',
    component: () => import('@/pages/catalogues/FormPage.vue'),
  },
  {
    path: 'catalogues/update/:id',
    name: 'catalogues.update',
    component: () => import('@/pages/catalogues/FormPage.vue'),
  },
]
