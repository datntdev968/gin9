<template>
  <span :class="badgeClass(props.color)">{{ props.text }}</span>
</template>

<script setup>
const props = defineProps({
  color: {
    type: String,
    default: 'blue',
  },
  text: {
    type: String,
    required: true,
  },
  class: {
    type: String,
    default: '',
  },
})

const badgeClass = (badge) => [
  `bg-${badge}-100`,
  `text-${badge}-800`,
  'text-xs font-medium px-2.5 py-0.5 rounded-sm',
  `dark:bg-gray-700 dark:text-${badge}-400 border border-${badge}-400`,
  props.class,
]
</script>

<style lang="scss" scoped></style>
