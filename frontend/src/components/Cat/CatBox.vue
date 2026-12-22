<script setup>
import { computed } from 'vue'
import Slider from '@/components/Cat/CatBoxSlider.vue'
import RatingIcons from '@/components/RatingIcons.vue'
import { FALLBACK_BILD } from '@/api'

const props = defineProps({
  laden: { type: Object, required: true },
})
defineEmits(['showDetails'])

const bilder = computed(() => {
  const list = props.laden.bilder?.length ? props.laden.bilder.map((b) => b.url) : [props.laden.titelbild]
  return list.filter(Boolean).length ? list.filter(Boolean) : [FALLBACK_BILD]
})
</script>
<template>
  <section class="flex justify-center align-center">
    <div class="components mt-[10vh] bg-[var(--greyLight-3)] flex">
      <div class="wrap text flex flex-col justify-around gap-10">
        <div class="wrapper">
          <div class="flex flex-wrap items-center gap-2 mb-2">
            <span v-if="laden.kategorie" class="badge">
              <i :class="['fa-solid', laden.kategorie.icon]"></i> {{ laden.kategorie.name }}
            </span>
            <span v-if="laden.halal.zertifiziert" class="badge badge-ok">
              <i class="fa-solid fa-certificate"></i> Halal-zertifiziert
            </span>
            <span v-if="laden.ist_demo" class="badge badge-demo">Demo</span>
          </div>
          <h1 class="text-[var(--greyLight-1)] font-bold text-4xl">{{ laden.name }}</h1>
          <p class="text-2xl flex gap-2 align-center font-semibold text-[var(--greyLight-1)]">
            <i class="fa-solid fa-map-pin text-[var(--primary-light)]"></i>
            <span>{{ laden.adresse }}</span>
          </p>
        </div>
        <div class="ratings flex flex-col gap-5">
          <div class="stars text-[var(--greyLight-1)]">
            <p class="font-semibold text-xl">
              Kunden bewertung <span class="text-sm font-normal">({{ laden.bewertungen_anzahl }})</span>:
            </p>
            <RatingIcons :value="laden.kunden_sterne" icon="star" />
          </div>
          <div class="hilal text-[var(--greyLight-1)]">
            <p class="font-semibold text-xl">Unser Halal-Bewertung:</p>
            <RatingIcons :value="laden.halal.bewertung" icon="moon" />
          </div>
        </div>
        <p
          class="font-semibold text-[var(--greyLight-1)] text-l underline cursor-pointer"
          @click="$emit('showDetails', laden.slug)"
        >
          mehr details
        </p>
      </div>
      <div class="wrap img overflow-hidden relative flex justify-center">
        <Slider>
          <div class="swiper-slide" v-for="(src, i) in bilder" :key="i">
            <img :src="src" :alt="laden.name" loading="lazy" />
          </div>
        </Slider>
      </div>
    </div>
  </section>
</template>
<style scoped>
.components {
  min-height: 50vh;
  height: auto;
  width: 80vw;
  padding: 1rem;
}
.components .wrap {
  height: calc(50vh- 1rem);
  width: 60%;
  padding: 1rem;
}
.wrap.text {
  width: 40%;
}
.badge {
  display: inline-flex;
  align-items: center;
  gap: 0.35rem;
  padding: 0.15rem 0.6rem;
  border-radius: 999px;
  font-size: 0.85rem;
  font-weight: 600;
  background: var(--greyLight-1);
  color: var(--greyDark);
}
.badge-ok {
  background: var(--accent);
  color: var(--white);
}
.badge-demo {
  background: var(--primary-dark);
  color: var(--white);
}
.star-rating {
  justify-content: start;
  font-size: 1.5rem;
  margin-top: 0;
}
.swiper-slide img {
  display: block;
  max-width: 100%;
  max-height: 100%;
  min-width: 100%;
  min-height: 100%;
  object-fit: cover;
  user-select: none;
}
@media screen and (max-width: 1024px) {
  .components {
    flex-direction: column-reverse;
  }
  .components > * {
    width: 100% !important;
  }
  .wrap.text {
    display: flex;
    flex-direction: row;
    text-align: center;
  }
  .components .wrapper {
    display: flex;
    justify-content: space-around;
    flex-direction: column;
  }
}
@media screen and (max-width: 820px) {
  .wrap.text {
    display: flex;
    flex-direction: column;
    text-align: center;
  }
  .wrap.text > * {
    display: flex;
    flex-direction: row;
    justify-content: space-between;
    align-items: center;
  }
}
@media screen and (max-width: 440px) {
  .wrap.text .wrapper {
    flex-direction: column;
  }
}
@media screen and (max-width: 340px) {
  .wrap.text .ratings {
    flex-direction: column;
  }
}
</style>
