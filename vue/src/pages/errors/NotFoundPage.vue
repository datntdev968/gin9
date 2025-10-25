<template>
  <div
    class="min-h-screen bg-gradient-to-br from-purple-50 via-white to-blue-50 flex items-center justify-center px-4"
  >
    <div class="max-w-lg mx-auto text-center">
      <!-- Floating Elements -->
      <div
        class="absolute top-20 left-10 w-20 h-20 bg-purple-300 rounded-full opacity-20 animate-bounce"
        style="animation-delay: 0s"
      ></div>
      <div
        class="absolute top-40 right-20 w-16 h-16 bg-blue-300 rounded-full opacity-20 animate-bounce"
        style="animation-delay: 1s"
      ></div>
      <div
        class="absolute bottom-40 left-20 w-12 h-12 bg-pink-300 rounded-full opacity-20 animate-bounce"
        style="animation-delay: 2s"
      ></div>

      <!-- Animated 404 Number -->
      <div class="relative mb-8">
        <h1
          class="text-8xl md:text-9xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-blue-600 animate-pulse"
        >
          404
        </h1>
        <div
          class="absolute inset-0 text-8xl md:text-9xl font-bold text-purple-200 -z-10 transform translate-x-2 translate-y-2"
        >
          404
        </div>
      </div>

      <!-- Main Content -->
      <div class="space-y-6 mb-8">
        <h2 class="text-2xl md:text-3xl font-bold text-gray-800">Oops! Trang không tồn tại</h2>
        <p class="text-lg text-gray-600 leading-relaxed">
          Trang bạn đang tìm kiếm có thể đã được di chuyển, xóa hoặc không bao giờ tồn tại.
        </p>
      </div>

      <!-- Action Buttons -->
      <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
        <button
          @click="goHome"
          class="px-8 py-4 bg-gradient-to-r from-purple-600 to-blue-600 text-white font-semibold rounded-full hover:from-purple-700 hover:to-blue-700 transform hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-xl"
        >
          <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"
            ></path>
          </svg>
          Về trang chủ
        </button>
      </div>

      <!-- Simple Contact Info -->
      <div class="mt-12 text-center">
        <p class="text-gray-500 text-sm">
          Cần hỗ trợ?
          <a
            href="mailto:support@example.com"
            class="text-purple-600 hover:text-purple-700 font-medium ml-1"
          >
            Liên hệ với chúng tôi
          </a>
        </p>
      </div>
    </div>
  </div>
</template>

<script setup>
const goHome = () => {
  window.location.href = '/admin'
}
</script>
