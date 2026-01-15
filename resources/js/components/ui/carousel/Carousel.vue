<script setup>
import { onMounted, ref } from 'vue'
import EmblaCarousel from 'embla-carousel'

const viewportRef = ref(null)
const embla = ref(null)

onMounted(() => {
  embla.value = EmblaCarousel(viewportRef.value, {
    loop: true,
    align: 'start',
  })
})

function prev() {
  embla.value?.scrollPrev()
}

function next() {
  embla.value?.scrollNext()
}
</script>

<template>
  <div class="relative w-full">
    <div class="overflow-hidden" ref="viewportRef">
      <div class="flex">
        <slot />
      </div>
    </div>

    <!-- Prev -->
    <button
      @click="prev"
      class="absolute left-2 top-1/2 -translate-y-1/2 bg-gray-900 text-white px-3 py-2 rounded-lg"
    >
      Prev
    </button>

    <!-- Next -->
    <button
      @click="next"
      class="absolute right-2 top-1/2 -translate-y-1/2 bg-gray-900 text-white px-3 py-2 rounded-lg"
    >
      Next
    </button>
  </div>
</template>
