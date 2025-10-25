<template>
  <div ref="menuRef" class="relative inline-block text-left rounded bg-gray-200">
    <!-- Always Visible User Summary -->
    <div
      @click="handleClick"
      class="flex items-center gap-3 px-3 py-2 rounded hover:bg-gray-100 cursor-pointer transition"
    >
      <img
        :src="authStore.user?.avatar || 'https://placehold.co/400'"
        alt="Avatar"
        class="w-10 h-10 rounded-full object-cover border border-gray-300 shadow-sm"
      />
      <div class="flex-col hidden sm:flex">
        <span class="text-sm font-medium text-gray-800 truncate">
          {{ authStore.user?.name || 'Đang tải...' }}
        </span>
        <span class="text-xs text-gray-500 truncate">
          {{ authStore.user?.email || '' }}
        </span>
      </div>
    </div>

    <!-- Dropdown Menu -->
    <transition
      enter-active-class="transition ease-out duration-200"
      enter-from-class="opacity-0 translate-y-2"
      enter-to-class="opacity-100 translate-y-0"
      leave-active-class="transition ease-in duration-150"
      leave-from-class="opacity-100 translate-y-0"
      leave-to-class="opacity-0 translate-y-2"
    >
      <div
        v-if="props.isOpen"
        class="absolute right-0 mt-2 w-45 bg-white rounded shadow-xl shadow-gray-200 border border-gray-200 z-50"
      >
        <div class="divide-y divide-gray-100">
          <div class="px-4 pb-2 block sm:hidden">
            <p class="text-md font-medium text-gray-800 truncate">
              {{ authStore.user?.name || 'Đang tải...' }}
            </p>
            <p class="text-xs text-gray-500 truncate">
              {{ authStore.user?.email || '' }}
            </p>
          </div>

          <ul class="divide-y divide-gray-100">
            <li>
              <RouterLink
                to="/admin/profile"
                class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition w-full text-left focus-visible:outline-none"
              >
                <SquareUser class="w-5 h-5 text-gray-500" />
                Hồ sơ cá nhân
              </RouterLink>
            </li>
            <li>
              <button
                @click="handleLogout"
                class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition w-full text-left focus-visible:outline-none"
              >
                <LogOut class="w-5 h-5 text-gray-500" />
                Đăng xuất
              </button>
            </li>
          </ul>
        </div>
      </div>
    </transition>
  </div>
</template>

<script setup>
import { SquareUser, LogOut } from 'lucide-vue-next'
import { ref } from 'vue'
import { useRouter, RouterLink } from 'vue-router'
import { useAuthStore } from '@/stores/authStore'

const emit = defineEmits(['toggleMenu'])
const props = defineProps({ isOpen: { type: Boolean, required: true } })
const menuRef = ref(null)
defineExpose({ menuRef })

const authStore = useAuthStore()
const router = useRouter()

const handleClick = () => {
  emit('toggleMenu')
}

const handleLogout = () => {
  authStore.logout()
  router.push('/admin/login')
}
</script>
