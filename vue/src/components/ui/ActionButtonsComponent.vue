<template>
  <div class="flex items-center justify-center space-x-2">
    <!-- Sửa -->

    <button
      title="Sửa"
      v-if="editView"
      class="bg-primary text-white font-bold p-2 border rounded cursor-pointer"
      @click="handleEdit"
      type="button"
    >
      <SquarePen class="w-4 h-4" />
    </button>

    <button
      v-if="archiveView"
      title="Lưu trữ"
      class="bg-amber-500 hover:bg-amber-600 text-white font-bold p-2 border rounded cursor-pointer"
      @click="handleArchive"
      type="button"
    >
      <Archive class="w-4 h-4" />
    </button>

    <!-- Xem -->
    <button
      title="Xem"
      v-if="showView"
      @click="handleView"
      type="button"
      class="text-gray-600 hover:text-gray-800"
    >
      <Eye class="w-4 h-4" />
    </button>
  </div>
</template>

<script setup>
import { defineProps, defineEmits } from 'vue'
import { SquarePen, Archive, Eye } from 'lucide-vue-next'

const props = defineProps({
  record: { type: Object, required: true },
  editView: { type: Boolean, default: true },
  archiveView: { type: Boolean, default: true },
  showView: { type: Boolean, default: false },
  modelName: { type: String },
})

const emit = defineEmits(['edit', 'archive', 'view'])

const handleEdit = () => {
  emit('edit', props.record)
}

const handleArchive = () => {
  emit('archive', props.record, props.modelName)
}

const handleView = () => {
  emit('view', props.record)
}
</script>
