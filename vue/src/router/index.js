import { createRouter, createWebHistory } from 'vue-router'
import authGuard from '@/middleware/auth.js'
import productRoutes from './products.js'
import brandRoutes from './brands.js'
import catalogueRoutes from './catalogues.js'
import attributeRoutes from './attributes.js'
import productCollectionRoutes from './product-collections.js'
import productLabelRoutes from './product-labels.js'
import discountRoutes from './discounts.js'
import NProgress from 'nprogress'
import 'nprogress/nprogress.css'

// Config NProgress
NProgress.configure({
  showSpinner: false,
  speed: 400,
  trickleSpeed: 200,
  minimum: 0.1,
})

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/admin',
      component: () => import('@/layouts/MasterLayout.vue'),
      meta: { requiresAuth: true },
      children: [
        {
          path: '',
          name: 'dashboard',
          component: () => import('@/pages/DashboardView.vue'),
        },
        ...catalogueRoutes,
        ...brandRoutes,
        ...attributeRoutes,
        ...productRoutes,
        ...productCollectionRoutes,
        ...productLabelRoutes,
        ...discountRoutes,
      ],
    },
    {
      path: '/media-manage',
      name: 'media-manage',
      component: () => import('@/components/partials/MediaManageComponent.vue'),
      meta: { requiresAuth: true },
    },
    {
      path: '/admin/login',
      name: 'login',
      component: () => import('@/pages/LoginView.vue'),
    },
    {
      path: '/admin/not-found',
      name: 'NotFound',
      component: () => import('@/pages/errors/NotFoundPage.vue'),
    },
    {
      path: '/:catchAll(.*)',
      redirect: '/admin/not-found',
    },
  ],
})

// Middleware auth
router.beforeEach(authGuard)

// Loading bar khi đổi route
router.beforeEach((to, from, next) => {
  NProgress.start()
  next()
})

router.afterEach(() => {
  NProgress.done()
})

export default router
