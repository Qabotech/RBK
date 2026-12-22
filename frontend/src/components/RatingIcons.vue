<script setup>
// Shows a 0–5 rating as stars (customers) or moons (halal), with partial fill.
import { computed } from 'vue'

const props = defineProps({
  value: { type: Number, default: null },
  icon: { type: String, default: 'star' }, // 'star' | 'moon'
  showValue: { type: Boolean, default: true },
  size: { type: String, default: 'md' }, // 'sm' | 'md' | 'lg'
})

const fontSize = computed(() => ({ sm: '0.95rem', md: '1.5rem', lg: '2rem' })[props.size] || '1.5rem')

const iconClass = computed(() => (props.icon === 'moon' ? 'fa-solid fa-moon' : 'fa fa-star'))
const width = computed(() => `${Math.max(0, Math.min(5, props.value ?? 0)) * 20}%`)
</script>

<template>
  <div class="star-rating rating-icons flex items-center gap-2" :style="{ fontSize }" :title="value === null ? 'Noch keine Bewertung' : `${value} von 5`">
    <div class="back-stars">
      <i v-for="n in 5" :key="n" :class="iconClass" aria-hidden="true"></i>
      <div class="front-stars" :style="{ width }">
        <i v-for="n in 5" :key="n" :class="iconClass" aria-hidden="true"></i>
      </div>
    </div>
    <span v-if="showValue" class="rating-value text-base font-semibold">
      {{ value === null ? '–' : value.toFixed(1) }}
    </span>
  </div>
</template>

<style scoped>
.rating-icons {
  margin-top: 0;
  justify-content: flex-start;
}
.rating-icons .back-stars {
  text-shadow: none;
}
.rating-value {
  font-size: 0.7em;
  color: inherit;
  min-width: 2.2rem;
}
</style>
