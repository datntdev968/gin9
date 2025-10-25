<template>
  <div class="bg-white">
    <!-- Header -->
    <div class="p-3 flex justify-center items-center gap-1">
      <img src="/images/folder.png" alt="Folder" class="w-10 h-10 inline-block" />
      <h1 class="font-semibold text-2xl">Media gallery</h1>
    </div>

    <!-- Toolbar -->
    <div class="border-gray-200 border-b border-t p-3 flex justify-between items-center">
      <div class="flex gap-3">
        <a-button type="primary" size="large">
          <div class="flex items-center gap-1">
            <Upload class="w-5 h-5" />
            Upload
          </div>
        </a-button>
        <a-button type="primary" size="large">
          <template #icon>
            <div class="flex items-center justify-center">
              <FolderPlus />
            </div>
          </template>
        </a-button>
        <a-button type="primary" size="large">
          <template #icon>
            <div class="flex items-center justify-center">
              <RefreshCcw />
            </div>
          </template>
        </a-button>
      </div>

      <a-input
        v-model:value="search"
        placeholder="Search in current folder"
        style="width: 300px"
        size="large"
      >
        <template #prefix>
          <Search class="text-gray-500 w-4 h-4" />
        </template>
      </a-input>
    </div>

    <!-- Breadcrumb & Actions -->
    <div class="flex justify-between p-3 border-b border-gray-200">
      <div class="text-sm text-gray-600 flex items-center gap-1">
        <span class="cursor-pointer hover:underline flex items-center gap-1">
          <Image class="w-5 h-5" /> All media
        </span>
        <span>/</span>
        <span class="text-gray-800 font-medium flex items-center gap-1 ms-2">
          <Folder class="w-5 h-5" /> folder
        </span>
      </div>

      <div class="flex gap-3">
        <!-- Sort Menu -->
        <a-dropdown>
          <!-- <a-button> Sort <ChevronDown /> </a-button> -->
          <a-button type="primary" size="large">
            <div class="flex items-center gap-1">
              <small>A-Z</small> Sort
              <ChevronDown class="w-4 h-4" />
            </div>
          </a-button>
          <template #overlay>
            <a-menu>
              <a-menu-item>
                <div class="flex items-center gap-1"><ArrowDownAZ class="w-4 h-4" />Sort A-Z</div>
              </a-menu-item>
              <a-menu-item>
                <div class="flex items-center gap-1"><ArrowUpAZ class="w-4 h-4" />Sort Z-A</div>
              </a-menu-item>
            </a-menu>
          </template>
        </a-dropdown>

        <!-- Actions Menu -->
        <a-dropdown>
          <a-button size="large">
            <div class="flex items-center gap-1"><Hand class="w-4 h-4" /> Actions</div>
          </a-button>
          <template #overlay>
            <a-menu>
              <a-menu-item>
                <div class="flex items-center gap-1"><Eye class="w-4 h-4" /> Preview</div>
              </a-menu-item>
            </a-menu>
          </template>
        </a-dropdown>

        <!-- View toggle -->
        <div class="inline-flex">
          <button
            @click="active = 'grid'"
            :class="[
              'px-3 py-2 flex items-center gap-1 border rounded-tl rounded-bl cursor-pointer',
              active === 'grid'
                ? 'bg-blue-50 text-blue-600 border-blue-600'
                : 'bg-white text-gray-700 border-gray-300',
            ]"
          >
            <LayoutPanelLeft />
          </button>
          <button
            @click="active = 'list'"
            :class="[
              'px-3 py-2 flex items-center gap-1 border rounded-tr rounded-br cursor-pointer',
              active === 'list'
                ? 'bg-blue-50 text-blue-600 border-blue-600'
                : 'bg-white text-gray-700 border-gray-300',
            ]"
          >
            <Rows2 />
          </button>
        </div>

        <a-button size="large">
          <template #icon>
            <div class="flex items-center justify-center">
              <ArrowRightFromLine />
            </div>
          </template>
        </a-button>
      </div>
    </div>

    <!-- Main content -->
    <div class="grid grid-cols-12 border-b border-gray-200" style="height: calc(100vh - 265px)">
      <!-- Left grid -->
      <div class="col-span-9 overflow-y-auto">
        <div
          v-if="active === 'grid'"
          class="grid gap-4 p-3 grid-cols-[repeat(auto-fill,minmax(150px,150px))] justify-start"
        >
          <div
            v-for="item in items"
            :key="item.id"
            @click="selectItem(item)"
            :class="[
              'flex flex-col items-center max-w-[150px] cursor-pointer border relative',
              activeId === item.id ? 'border-blue-600 ring-2 ring-blue-300' : 'border-transparent',
            ]"
          >
            <div
              class="bg-gray-50 rounded w-full aspect-square flex items-center justify-center hover:bg-gray-100"
            >
              <Folder v-if="item.type === 'folder'" class="w-15 h-15" />
              <img v-else :src="item.fullUrl" :alt="item.name" class="max-w-full max-h-full" />
            </div>

            <CircleCheckBig
              v-if="activeId === item.id"
              class="w-5 h-5 text-white bg-[#206bc4] rounded-full absolute top-1 right-1"
            />
            <span
              :class="[
                'py-1 text-sm truncate w-full text-center',
                activeId === item.id ? 'bg-blue-600 text-white' : 'bg-gray-50 text-gray-700',
              ]"
            >
              {{ item.name }}
            </span>
          </div>
        </div>

        <div v-else class="divide-y">
          <div
            v-for="item in items"
            :key="item.id"
            @click="selectItem(item)"
            :class="[
              'flex items-center justify-between p-3 cursor-pointer',
              activeId === item.id ? 'bg-blue-600 text-white' : '',
            ]"
          >
            <div class="flex items-center gap-3">
              <div
                class="w-12 h-12 flex items-center justify-center bg-gray-50 border border-gray-300 rounded"
              >
                <Folder v-if="item.type === 'folder'" class="w-10 h-10" />
                <img v-else :src="item.fullUrl" :alt="item.name" class="max-w-full max-h-full" />
              </div>
              <div>
                <p class="font-medium">{{ item.name }}</p>
                <p v-if="item.size" class="text-sm">{{ item.size }}</p>
              </div>
            </div>
            <p class="text-sm">{{ item.modifiedAt }}</p>
          </div>
        </div>
      </div>

      <!-- Right panel -->
      <div class="col-span-3 border-s border-gray-300 overflow-y-auto bg-white shadow">
        <div v-if="selectedItem">
          <div v-if="selectedItem.type === 'folder'">
            <div
              class="w-full aspect-square mx-auto flex items-center justify-center border-b border-gray-300"
            >
              <Folder class="w-35 h-35" />
            </div>
            <div class="p-3 space-y-3">
              <p>
                <span class="font-medium block">Name</span>
                <span class="text-gray-600">{{ selectedItem.name }}</span>
              </p>
              <p>
                <span class="font-medium block">Uploaded at</span>
                <span class="text-gray-600">{{ selectedItem.uploadedAt }}</span>
              </p>
              <p>
                <span class="font-medium block">Modified at</span>
                <span class="text-gray-600">{{ selectedItem.modifiedAt }}</span>
              </p>
            </div>
          </div>

          <div v-else>
            <div
              class="w-full aspect-square mx-auto mb-3 flex items-center justify-center border-b border-gray-300"
            >
              <img
                :src="selectedItem.fullUrl"
                :alt="selectedItem.alt"
                class="w-full h-auto object-contain px-3"
              />
            </div>
            <div class="p-3 space-y-2">
              <p><span class="font-medium block">Name:</span> {{ selectedItem.name }}</p>
              <p>
                <span class="font-medium block">Full URL:</span>
                <a
                  :href="selectedItem.fullUrl"
                  target="_blank"
                  class="text-blue-600 hover:underline break-all"
                >
                  {{ selectedItem.fullUrl }}
                </a>
              </p>
              <p><span class="font-medium block">Size:</span> {{ selectedItem.size }}</p>
              <p>
                <span class="font-medium block">Uploaded at:</span> {{ selectedItem.uploadedAt }}
              </p>
              <p>
                <span class="font-medium block">Modified at:</span> {{ selectedItem.modifiedAt }}
              </p>
              <p><span class="font-medium block">Alt text:</span> {{ selectedItem.alt }}</p>
              <p><span class="font-medium block">Width:</span> {{ selectedItem.width }}px</p>
              <p><span class="font-medium block">Height:</span> {{ selectedItem.height }}px</p>
            </div>
          </div>
        </div>
        <div
          v-else
          class="flex items-center justify-center border-b border-gray-300 w-full aspect-square"
        >
          <Image class="w-35 h-35" />
        </div>
      </div>
    </div>

    <!-- Footer -->
    <div class="p-3 border-b border-gray-200 flex justify-end">
      <a-button type="primary" size="large" @click="insertImageToCkeditor">
        <div class="flex items-center gap-1"><ImageDown class="w-4 h-4" /> Insert</div>
      </a-button>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import {
  FolderPlus,
  Folder,
  RefreshCcw,
  Search,
  Upload,
  Image,
  ChevronDown,
  ArrowDownAZ,
  ArrowUpAZ,
  ArrowRightFromLine,
  Hand,
  Eye,
  LayoutPanelLeft,
  Rows2,
  ImageDown,
  CircleCheckBig,
} from 'lucide-vue-next'

// dữ liệu mẫu
const items = [
  {
    id: 1,
    type: 'folder',
    name: 'Products',
    uploadedAt: '2025-08-10',
    modifiedAt: '2025-08-14',
  },
  {
    id: 2,
    type: 'image',
    name: 'banner.jpg',
    fullUrl: 'https://xuonginhanoi.vn/files/banner-quang-cao-du-khach-hang-hieu-qua-3.jpg',
    size: '1.2 MB',
    uploadedAt: '2025-08-13',
    modifiedAt: '2025-08-15',
    alt: 'Sample banner',
    width: 300,
    height: 200,
  },
  {
    id: 3,
    type: 'folder',
    name: 'Sliders',
    uploadedAt: '2025-08-12',
    modifiedAt: '2025-08-15',
  },
  {
    id: 4,
    type: 'image',
    name: 'logo.png',
    fullUrl: 'https://placehold.co/150x150',
    size: '250 KB',
    uploadedAt: '2025-08-11',
    modifiedAt: '2025-08-14',
    alt: 'Website logo',
    width: 150,
    height: 150,
  },
]

const active = ref('grid')
const activeId = ref(null)
const selectedItem = ref(null)
const search = ref('')

// chọn item
const selectItem = (item) => {
  selectedItem.value = item
  activeId.value = item.id
}

// insert vào CKEditor
const insertImageToCkeditor = () => {
  if (!selectedItem.value) return
  if (selectedItem.value.type === 'folder') {
    alert('Vui lòng chọn một file ảnh, không phải thư mục.')
    return
  }
  const funcNum = new URLSearchParams(window.location.search).get('CKEditorFuncNum')
  if (!funcNum) {
    alert('Không tìm thấy CKEditorFuncNum trong URL')
    return
  }
  window.opener.CKEDITOR.tools.callFunction(funcNum, selectedItem.value.fullUrl)
  window.close()
}
</script>
