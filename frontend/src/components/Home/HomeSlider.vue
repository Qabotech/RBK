<script setup>
import { ref, onMounted, nextTick, onBeforeUnmount } from 'vue'
import { useRouter } from 'vue-router'
import RatingIcons from '@/components/RatingIcons.vue'
import { api, FALLBACK_BILD } from '@/api'

const router = useRouter()
// [{ kategorie, laeden: [...] }] – one slider per category with its best halal-rated shops
const gruppen = ref([])
const swipers = []

onMounted(async () => {
  const kategorien = await api.kategorien().catch(() => [])
  const ergebnisse = await Promise.all(
    kategorien
      .filter((k) => k.laeden_anzahl > 0)
      .map((k) =>
        api
          .laeden({ kategorie: k.slug, sort: 'halal', per_page: 12 })
          .then((r) => ({ kategorie: k, laeden: r.data }))
          .catch(() => null),
      ),
  )
  gruppen.value = ergebnisse.filter(Boolean)
  await nextTick()

  gruppen.value.forEach(({ kategorie }) => {
    const id = kategorie.slug
    // eslint-disable-next-line no-undef
    swipers.push(new Swiper(`.mySwiper-${id}`, {
      slidesPerView: 4,
      spaceBetween: 30,
      slidesPerGroup: 4,
      pagination: { el: `.swiper-pagination-${id}`, clickable: true },
      navigation: { nextEl: `.swiper-button-next-${id}`, prevEl: `.swiper-button-prev-${id}` },
      breakpoints: {
        0: { slidesPerView: 1, slidesPerGroup: 1 },
        520: { slidesPerView: 2, slidesPerGroup: 2 },
        820: { slidesPerView: 3, slidesPerGroup: 3 },
        1024: { slidesPerView: 4, slidesPerGroup: 4 },
      },
    }))
  })
})

onBeforeUnmount(() => swipers.forEach((s) => s.destroy(true, true)))

const oeffnen = (kategorie, laden) =>
  router.push({ path: '/Category', query: { kategorie: kategorie.slug, laden: laden.slug } })
</script>

<template>
  <section>
    <div
      v-for="{ kategorie, laeden } in gruppen"
      :key="kategorie.slug"
      class="wrapper flex justify-center flex-col"
    >
      <RouterLink :to="{ path: '/Category', query: { kategorie: kategorie.slug } }">
        <h1 class="text-5xl text-center text-[var(--accent-dark)] font-bold mb-[5vh] uppercase">
          <i :class="['fa-solid', kategorie.icon, 'text-4xl']"></i> {{ kategorie.name }}
        </h1>
      </RouterLink>
      <div :class="`swiper-button-prev swiper-button-prev-${kategorie.slug} icon__btn left`"></div>
      <div :class="`mySwiper-${kategorie.slug} Slider flex justify-start relative overflow-hidden`">
        <div class="swiper-wrapper">
          <div
            class="swiper-slide item"
            v-for="laden in laeden"
            :key="laden.slug"
            @click="oeffnen(kategorie, laden)"
          >
            <div class="icon card">
              <img :src="laden.titelbild || FALLBACK_BILD" :alt="laden.name" loading="lazy" />
            </div>
            <div class="text-[var(--primary-dark)] text-center">
              <h1 class="w-full text-3xl">{{ laden.name }}</h1>
              <p class="text-sm">{{ laden.ort?.name }}</p>
              <div class="flex justify-center"><RatingIcons :value="laden.halal.bewertung" icon="moon" /></div>
            </div>
          </div>
        </div>
        <div :class="`swiper-pagination swiper-pagination-${kategorie.slug}`"></div>
      </div>
      <div :class="`swiper-button-next swiper-button-next-${kategorie.slug} icon__btn right`"></div>
    </div>
  </section>
</template>

<style scoped>
::v-deep(.swiper-pagination-bullet-active) {
  background-color: var(--accent-dark) !important;
}

.wrapper {
  min-height: 40vh;
  height: auto;
  width: 100%;
  position: relative;
  padding: 2rem 3vh;
  margin-bottom: 5vh;
}

.Slider {
  box-shadow:
    0.3rem 0.3rem 0.6rem var(--greyLight-2),
    -0.2rem -0.2rem 0.5rem var(--white);
  border-radius: 1rem;
  overflow: hidden;
  width: 100%;
  padding: 2rem 0;
  position: relative;
}

.item {
  cursor: pointer;
  flex-shrink: 0;
  margin-right: 1rem;
  display: flex;
  justify-content: center;
  flex-direction: column;
  align-items: center;
  width: 300px;
}
.swiper-wrapper {
  margin-bottom: 3vh;
}
.card {
  border-radius: 50%;
  box-shadow:
    0.3rem 0.3rem 0.6rem var(--greyLight-2),
    -0.2rem -0.2rem 0.5rem var(--white);
  display: flex;
  justify-content: center;
  align-items: center;
  font-size: 2rem;
  cursor: pointer;
  color: var(--greyDark);
  transition: all 0.5s ease;
  overflow: hidden;
  margin-bottom: 1em;
  width: 16vw;
  height: 16vw;
}

.card img {
  width: 15vw;
  height: 15vw;
  border-radius: 50%;
  object-fit: cover;
  user-select: none;
}

.chip {
  width: 90%;
  height: 4rem;
  border-radius: 1rem;
  box-shadow:
    inset 0.3rem 0.3rem 0.6rem var(--greyLight-2),
    inset -0.2rem -0.2rem 0.5rem var(--white);
  color: var(--greyDark);
  text-align: center;
}

.icon__btn {
  bottom: 0;
  background-color: var(--greyLight-1);
  z-index: 10;
  cursor: pointer;
}
.icon__btn.right {
  right: 1%;
}
.icon__btn.left {
  left: 1%;
}
.swiper-button-prev:after,
.swiper-button-next:after {
  font-size: 1em;
}
.swiper-pagination-bullet-active {
  background-color: var(--accent-dark) !important;
}
@media screen and (max-width: 1024px) {
}
@media screen and (max-width: 820px) {
  .icon__btn.right,
  .icon__btn.left {
    display: none;
  }
  .card img {
    width: 24vw;
    height: 24vw;
  }
  .card {
    width: 25vw;
    height: 25vw;
  }
}
@media screen and (max-width: 520px) {
  .card img {
    width: 37vw;
    height: 37vw;
  }
  .card {
    width: 38vw;
    height: 38vw;
  }
}
@media screen and (max-width: 420px) {
  .card img {
    width: 44vw;
    height: 44vw;
  }
  .card {
    width: 45vw;
    height: 45vw;
  }
}
</style>
