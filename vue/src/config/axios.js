import axios from 'axios'
import { useAuthStore } from '@/stores/authStore'

const axiosInstance = axios.create({
  baseURL: import.meta.env.VITE_APP_API_URL + '/api',
  headers: { 'Content-Type': 'application/json' },
})

// 🔄 Tự refresh token định kỳ
const startAutoRefreshToken = () => {
  setInterval(
    async () => {
      const auth = useAuthStore()
      if (!auth.token || !auth.tokenExpiry) return

      const now = Date.now()
      const refreshThreshold = auth.tokenExpiry - 15 * 60 * 1000 // trước 10 phút

      if (now > refreshThreshold) {
        console.log('🔄 RefreshToken...')
        await auth.refreshToken()
      } else {
        const timeLeft = Math.floor((refreshThreshold - now) / 1000)
        console.log(`⏳ Còn ${timeLeft}s trước khi refresh`)
      }
    },
    3 * 60 * 1000,
  ) // check 3 phút/lần
}
startAutoRefreshToken()

// 🎯 Interceptor
axiosInstance.interceptors.request.use(
  async (config) => {
    const auth = useAuthStore()
    if (auth.token) {
      config.headers['Authorization'] = `Bearer ${auth.token}`
    }
    return config
  },
  (error) => Promise.reject(error),
)

axiosInstance.interceptors.response.use(
  (res) => res,
  (err) => Promise.reject(err),
)

// 🔧 Hàm test nhanh (debug)
window.setTokenExpiry12mBeforeRefresh = () => {
  const auth = useAuthStore()
  // Cho expiry còn 11 phút để ép refresh
  auth.tokenExpiry = Date.now() + 11 * 60 * 1000
  localStorage.setItem('tokenExpiry', auth.tokenExpiry)
  console.log('✅ tokenExpiry mới:', new Date(auth.tokenExpiry).toLocaleString())
}

export default axiosInstance
