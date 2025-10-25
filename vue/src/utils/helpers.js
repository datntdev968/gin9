export function debounce(fn, delay = 300) {
  let timer = null
  return (...args) => {
    clearTimeout(timer)
    timer = setTimeout(() => {
      fn(...args)
    }, delay)
  }
}

export function stripHtml(html) {
  return html.replace(/<[^>]*>/g, '').trim()
}

export function generateSlug(str) {
  return str
    .toLowerCase()
    .normalize('NFD')
    .replace(/[\u0300-\u036f]/g, '') // Loại bỏ dấu tiếng Việt
    .replace(/đ/g, 'd')
    .replace(/Đ/g, 'D') // Chuyển `đ` -> `d`
    .replace(/[^a-z0-9 -]/g, '') // Xóa ký tự đặc biệt
    .replace(/\s+/g, '-') // Thay khoảng trắng bằng dấu `-`
    .replace(/-+/g, '-') // Xóa dấu `-` dư thừa
    .trim() // Xóa khoảng trắng đầu cuối
}

export function truncateWords(str, limit) {
  if (!str) return ''
  const words = str.trim().split(/\s+/)
  if (words.length <= limit) return str
  return words.slice(0, limit).join(' ') + '...'
}

// export function formatPrice(price) {
//   if (!price) return '0'

//   return Number(price).toLocaleString('vi-VN')
// }

export function normalizeUppercase(str) {
  return str
    .normalize('NFD') // tách dấu
    .replace(/[\u0300-\u036f]/g, '') // bỏ dấu
    .toUpperCase()
    .replace(/[^A-Z0-9]/g, '') // chỉ giữ chữ và số
}

export function toUpperNoAccent(str) {
  if (!str) return ''
  return str
    .normalize('NFD') // tách ký tự và dấu
    .replace(/[\u0300-\u036f]/g, '') // xóa dấu
    .replace(/đ/g, 'd') // thay đ -> d
    .replace(/Đ/g, 'D') // thay Đ -> D
    .toUpperCase() // in hoa
}

export function formatPrice(amount) {
  return new Intl.NumberFormat('vi-VN').format(amount || 0)
}
