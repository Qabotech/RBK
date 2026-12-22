<template>
  <div class="swiper-container" ref="root">
    <div class="swiper-wrapper">
      <slot></slot>
    </div>
    <!-- Navigation buttons -->
    <div class="swiper-button-next"></div>
    <div class="swiper-button-prev"></div>
    <!-- Pagination -->
    <div class="swiper-pagination"></div>
  </div>
</template>

<script>
export default {
  name: 'ImageSlider',
  mounted() {
    // Scope Swiper to this instance (several sliders can be on one page)
    const el = this.$refs.root
    // eslint-disable-next-line no-undef
    this.swiper = new Swiper(el, {
      loop: el.querySelectorAll('.swiper-slide').length > 1,
      navigation: {
        nextEl: el.querySelector('.swiper-button-next'),
        prevEl: el.querySelector('.swiper-button-prev'),
      },
      pagination: {
        el: el.querySelector('.swiper-pagination'),
        clickable: true,
      },
    })
  },
  beforeUnmount() {
    this.swiper?.destroy(true, true)
  },
}
</script>
<style scoped>
::v-deep(.swiper-pagination-bullet-active) {
  background-color: var(--accent-dark) !important;
}
</style>
<style scoped>
/* Swiper container styling */
.swiper-container {
  width: 80%;
  height: calc(50vh - 6rem);
  border-radius: 1rem;
  margin-bottom: 2rem;
  overflow: hidden;
}

.swiper-slide {
  display: flex;
  align-items: center;
  justify-content: center;
  background-color: var(--greyLight-1);
  border: 1px solid var(--primary-dark);
  border-radius: 10px;
}

/* Navigation buttons */
.swiper-button-next,
.swiper-button-prev {
  color: var(--primary-dark);
}

.swiper-button-next:hover,
.swiper-button-prev:hover {
  color: var(--primary-light);
}

/* Pagination dots */
.swiper-pagination-bullet {
  background-color: var(--greyLight-2);
}

.swiper-pagination-bullet-active {
  background-color: var(--primary);
}
</style>
