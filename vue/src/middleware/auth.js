export default function authGuard(to, from, next) {
  const isLoggedIn = !!localStorage.getItem('token')

  // Nếu đã login mà vào /admin/login thì redirect dashboard
  if (to.name === 'login' && isLoggedIn) {
    return next('/admin')
  }

  // Nếu route cần login mà chưa login thì redirect login
  if (to.meta.requiresAuth && !isLoggedIn) {
    return next('/admin/login')
  }

  next()
}
