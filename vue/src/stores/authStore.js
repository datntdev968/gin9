import { defineStore } from 'pinia'
import { ref } from 'vue'
import router from '@/router'
import axiosRaw from 'axios'
import useCrud from '@/composables/useCrud.js'
import { message } from 'ant-design-vue'

// 👉 helper decode JWT (an toàn hơn với base64url)
function parseJwt(token) {
  try {
    const base64 = token.split('.')[1].replace(/-/g, '+').replace(/_/g, '/')
    const payload = JSON.parse(atob(base64))
    return payload
  } catch (e) {
    console.error('JWT decode failed', e)
    return null
  }
}

export const useAuthStore = defineStore('auth', () => {
  const user = ref(null)
  const token = ref(localStorage.getItem('token') || null)
  const tokenExpiry = ref(parseInt(localStorage.getItem('tokenExpiry') || '0'))
  const loading = ref(false)
  const error = ref(null)

  const { getOne, data } = useCrud()

  async function login(payload) {
    loading.value = true
    error.value = null
    try {
      const response = await axiosRaw.post(
        `${import.meta.env.VITE_APP_API_URL}/api/auth/login`,
        payload,
      )

      const { access_token, expires_in } = response.data.data

      token.value = access_token
      const decoded = parseJwt(access_token)
      tokenExpiry.value = decoded?.exp ? decoded.exp * 1000 : Date.now() + expires_in * 1000

      localStorage.setItem('token', token.value)
      localStorage.setItem('tokenExpiry', tokenExpiry.value.toString())

      console.log(new Date(decoded.exp * 1000).toLocaleString())

      await getUser()
      router.push('/admin')
    } catch (err) {
      error.value = err.response?.data?.message || 'Đăng nhập thất bại'
      message.error(error.value)
      throw err
    } finally {
      loading.value = false
    }
  }

  async function getUser() {
    try {
      await getOne('/auth/me')
      user.value = data.value
    } catch (err) {
      console.error(err)
      message.error('Không lấy được thông tin người dùng')
    }
  }

  async function refreshToken() {
    try {
      const response = await axiosRaw.post(
        `${import.meta.env.VITE_APP_API_URL}/api/auth/refresh-token`,
        {},
        {
          headers: {
            Authorization: `Bearer ${token.value}`,
          },
        },
      )

      const { access_token, expires_in } = response.data.data

      token.value = access_token
      const decoded = parseJwt(access_token)
      tokenExpiry.value = decoded?.exp ? decoded.exp * 1000 : Date.now() + expires_in * 1000

      localStorage.setItem('token', token.value)
      localStorage.setItem('tokenExpiry', tokenExpiry.value.toString())

      console.log('✅ Token đã được làm mới thành công')
    } catch (err) {
      console.error('❌ Làm mới token thất bại', err)
      if (err.response?.status === 401) {
        logout()
      }
    }
  }

  function logout() {
    token.value = null
    tokenExpiry.value = null
    user.value = null
    error.value = null

    localStorage.removeItem('token')
    localStorage.removeItem('tokenExpiry')

    router.push('/admin/login')
  }

  return {
    user,
    token,
    tokenExpiry,
    error,
    loading,
    login,
    getUser,
    refreshToken,
    logout,
  }
})
