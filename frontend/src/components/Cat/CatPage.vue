<template>
  <main class="page-wrapper" @click.self="$emit('close')">
    <section class="product-wrapper">
      <div class="hide absolute right-5 top-5 btn" @click="$emit('close')">
        <i class="fa-solid fa-x"></i>
      </div>

      <p v-if="fehler" class="m-auto text-xl text-[var(--accent-dark)]">{{ fehler }}</p>
      <p v-else-if="!laden" class="m-auto text-xl text-[var(--primary-dark)]">
        <i class="fa-solid fa-spinner fa-spin"></i> Lädt…
      </p>

      <template v-else>
        <aside class="product-img-wrapper w-[45vw]">
          <img :src="mainImage" :alt="laden.name" class="product-img mb-5 w-[45vw] h-[77vh]" />
          <div ref="thumbs" class="swiper-thumbnails thumbnails flex overflow-x-hidden relative">
            <div class="swiper-wrapper">
              <div
                class="swiper-slide"
                v-for="(image, index) in thumbnails"
                :key="index"
                @click="mainImage = image.src"
              >
                <img
                  :src="image.src"
                  :alt="image.alt"
                  :class="{ thumbnail: true, active: image.src === mainImage }"
                  class="h-[80px] w-[80px] min-w-[80px] object-cover"
                />
              </div>
            </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
          </div>
        </aside>
        <article class="product-info flex flex-col gap-5 w-[45vw]">
          <div class="wrapper flex flex-col gap-3">
            <div class="flex flex-wrap gap-2">
              <span v-if="laden.kategorie" class="chip">
                <i :class="['fa-solid', laden.kategorie.icon]"></i> {{ laden.kategorie.name }}
              </span>
              <span v-if="laden.halal.zertifiziert" class="chip chip-ok">
                <i class="fa-solid fa-certificate"></i> Zertifiziert: {{ laden.halal.zertifizierer }}
              </span>
              <span v-if="laden.ist_demo" class="chip chip-demo">Demo-Eintrag (fiktiv)</span>
            </div>
            <h1 class="text-[var(--accent-dark)] font-bold text-4xl">{{ laden.name }}</h1>
            <a
              :href="mapsLink"
              target="_blank"
              rel="noopener"
              class="text-xl flex gap-2 align-center font-semibold text-[var(--primary-dark)]"
              ><i class="fa-solid fa-map-pin text-[var(--primary-dark)]"></i>
              <span>{{ laden.adresse }}</span></a
            >
            <p v-if="laden.telefon" class="text-[var(--primary-dark)]">
              <i class="fa-solid fa-phone"></i> {{ laden.telefon }}
            </p>
          </div>
          <div class="text">{{ laden.beschreibung }}</div>

          <div class="ratings flex flex-wrap gap-5 justify-between mt-5 text-[var(--primary-dark)]">
            <div>
              <p class="font-semibold text-l">Kunden bewertung ({{ laden.bewertungen_anzahl }}):</p>
              <RatingIcons :value="laden.kunden_sterne" icon="star" />
            </div>
            <div>
              <p class="font-semibold text-l">Unser Halal-Bewertung:</p>
              <RatingIcons :value="laden.halal.bewertung" icon="moon" />
            </div>
            <div>
              <p class="font-semibold text-l">Halal laut Kunden:</p>
              <RatingIcons :value="laden.halal.community" icon="moon" />
            </div>
          </div>

          <div class="kriterien">
            <p class="font-semibold text-[var(--primary-dark)] mb-2">
              Halal-Kriterien
              <span v-if="laden.halal.geprueft_am" class="text-sm font-normal">
                (geprüft am {{ new Date(laden.halal.geprueft_am).toLocaleDateString('de-DE') }})
              </span>
            </p>
            <ul class="grid grid-cols-2 gap-2">
              <li v-for="k in laden.halal.kriterien" :key="k.key" :class="k.erfuellt ? 'ok' : 'nok'">
                <i :class="k.erfuellt ? 'fa-solid fa-circle-check' : 'fa-solid fa-circle-xmark'"></i>
                {{ k.label }}
              </li>
            </ul>
          </div>

          <CatPageComments :slug="laden.slug" :bewertungen="laden.bewertungen" @neu="onNeueBewertung" />
        </article>
      </template>
    </section>
  </main>
</template>

<script>
import { ref, computed, watch, nextTick, onBeforeUnmount } from 'vue'
import CatPageComments from './CatPageComments.vue'
import RatingIcons from '@/components/RatingIcons.vue'
import { api, FALLBACK_BILD } from '@/api'

export default {
  components: { CatPageComments, RatingIcons },
  props: { slug: { type: String, required: true } },
  emits: ['close'],
  setup(props) {
    const laden = ref(null)
    const fehler = ref('')
    const mainImage = ref('')
    const thumbs = ref(null)
    let swiper = null

    const thumbnails = computed(() => {
      const bilder = laden.value?.bilder?.length ? laden.value.bilder : [{ url: laden.value?.titelbild || FALLBACK_BILD }]
      return bilder.map((b) => ({ src: b.url, alt: b.alt || laden.value?.name }))
    })

    const mapsLink = computed(
      () => `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(laden.value?.adresse || '')}`,
    )

    const laden_laden = async () => {
      laden.value = null
      fehler.value = ''
      try {
        laden.value = await api.laden(props.slug)
        mainImage.value = thumbnails.value[0]?.src
        await nextTick()
        initSwiper()
      } catch (e) {
        fehler.value = e.status === 404 ? 'Dieser Laden wurde nicht gefunden.' : 'Laden konnte nicht geladen werden.'
      }
    }

    const initSwiper = () => {
      swiper?.destroy(true, true)
      const el = thumbs.value
      if (!el) return
      // eslint-disable-next-line no-undef
      swiper = new Swiper(el, {
        navigation: {
          nextEl: el.querySelector('.swiper-button-next'),
          prevEl: el.querySelector('.swiper-button-prev'),
        },
        slidesPerView: 5,
        grabCursor: true,
        breakpoints: {
          0: { slidesPerView: 3, slidesPerGroup: 3 },
          520: { slidesPerView: 4, slidesPerGroup: 4 },
          820: { slidesPerView: 5, slidesPerGroup: 5 },
        },
      })
    }

    // Reload averages after a new review
    const onNeueBewertung = async () => {
      const frisch = await api.laden(props.slug)
      laden.value = { ...laden.value, ...frisch }
    }

    watch(() => props.slug, laden_laden, { immediate: true })
    onBeforeUnmount(() => swiper?.destroy(true, true))

    return { laden, fehler, mainImage, thumbnails, thumbs, mapsLink, onNeueBewertung }
  },
}
</script>
<style scoped>
.chip {
  display: inline-flex;
  align-items: center;
  gap: 0.35rem;
  padding: 0.2rem 0.7rem;
  border-radius: 999px;
  font-size: 0.85rem;
  font-weight: 600;
  background: var(--greyLight-2);
  color: var(--primary-dark);
}
.chip-ok {
  background: var(--accent);
  color: var(--white);
}
.chip-demo {
  background: var(--primary-dark);
  color: var(--white);
}
.kriterien li {
  display: flex;
  align-items: center;
  gap: 0.5rem;
}
.kriterien li.ok i {
  color: var(--accent);
}
.kriterien li.nok {
  color: var(--greyDark);
  opacity: 0.7;
}

/* Existing styles remain unchanged */

/* Swiper navigation arrows */
.swiper-button-next,
.swiper-button-prev {
  position: absolute;
    top: 75%;
    transform: translate(0,-50%);
    width: 30px;
    height: 30px;
    background-color: var(--primary);
    color: var(--white);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    z-index: 10;
    opacity: 0.7;
    transition: opacity 0.3s ease;
}

.swiper-button-next:hover,
.swiper-button-prev:hover {
  opacity: 1;
}

.swiper-button-next::after,
.swiper-button-prev::after {
  font-family: 'Font Awesome 5 Free'; /* Ensure Font Awesome is loaded */
  font-weight: 900;
  font-size: 16px;
}

.swiper-button-next::after {
  content: '\f054'; /* Font Awesome chevron-right icon */
}

.swiper-button-prev::after {
  content: '\f053'; /* Font Awesome chevron-left icon */
}

.swiper-button-next {
  right: 10px;
}

.swiper-button-prev {
  left: 10px;
}
</style>
<style>
.thumbnail {
  cursor: pointer;
}

.thumbnail.active {
  border: 2px solid #007bff;
}
</style>

<style scoped>
.hide {
  width: 2rem;
  height: 2rem;
  color: var(--greyLight-1);
  background: var(--primary-dark);
}
.page-wrapper {
  background-color: var(--greyLight-1);
  color: var(--greyDark);
  padding: 20px;
  font-family: Arial, sans-serif;
  position: fixed;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  z-index: 99;
  width: 100vw;
}

.product-wrapper {
  position: relative;
  max-width: 95vw;
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  grid-gap: 50px;
  margin: 50px auto;
  background: var(--white);
  border: 1px solid var(--greyLight-2);
  border-radius: 10px;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
  padding: 20px;
  max-height:100vh;
  overflow:hidden;
}

.product-img-wrapper img.main-image {
  max-width: 100%;
  border: 5px solid var(--primary-light);
  border-radius: 8px;
  margin-bottom: 10px;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}
.thumbnails img,
.product-img {
  border-radius: 1rem;
  object-fit: cover;
  object-position: center;
}

.thumbnail {
  border: 2px solid var(--primary-light);
  border-radius: 5px;
  cursor: pointer;
  transition:
    transform 0.3s ease,
    border-color 0.3s ease;
}

.thumbnail:hover {
  transform: scale(1.1);
  border-color: var(--primary-dark);
}

.thumbnail.active {
  border-color: var(--accent);
  border-radius: 1rem;
}

.product-info {
  padding: 20px;
  overflow:scroll;
  height:calc(95vh - 20px);
}

.tags {
  font-size: 14px;
  background-color: var(--accent-light);
  color: var(--white);
  padding: 5px 10px;
  border-radius: 5px;
  display: inline-block;
  margin-bottom: 10px;
}
.star-rating {
  margin-top: 0;
  justify-content: start;
  font-size: 1em;
}
.swiper-slide {
  display: flex;
  justify-content: center;
}
@media screen and (max-width: 1024px) {
  .product-wrapper {
    max-width: 100vw;
  }
  .product-img {
    height: 50vh;
  }

}
@media screen and (max-width: 960px) {
  .product-wrapper {
    display: flex;
    flex-direction: column;
    overflow: scroll !important;
    max-height: 90vh;
  }
  .product-img,
  .product-info,
  .product-img-wrapper {
    width: 100%;
  }
  .product-info{
    overflow:unset;
  }
}
</style>
