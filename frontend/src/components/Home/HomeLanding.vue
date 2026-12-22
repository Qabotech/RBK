<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { useRouter } from 'vue-router'
import { api, FALLBACK_BILD } from '@/api'

const router = useRouter()
const showResults = ref(false)
const suche = ref('')
const kategorien = ref([])
const treffer = ref([])
let timer

const passendeKategorien = computed(() => {
  const q = suche.value.trim().toLowerCase()
  return q ? kategorien.value.filter((k) => k.name.toLowerCase().includes(q)) : kategorien.value
})

const onInput = () => {
  showResults.value = true
  clearTimeout(timer)
  const q = suche.value.trim()
  if (q.length < 2) {
    treffer.value = []
    return
  }
  timer = setTimeout(async () => {
    treffer.value = (await api.laeden({ q, per_page: 5 }).catch(() => ({ data: [] }))).data
  }, 250)
}

const hideResults = (event) => {
  const el = document.querySelector('.search')
  if (el && !el.contains(event.target)) showResults.value = false
}

onMounted(async () => {
  document.addEventListener('click', hideResults)
  kategorien.value = await api.kategorien().catch(() => [])
})
onUnmounted(() => document.removeEventListener('click', hideResults))

const zuKategorie = (k) => router.push({ path: '/Category', query: { kategorie: k.slug } })
const zuLaden = (l) => router.push({ path: '/Category', query: { kategorie: l.kategorie?.slug, laden: l.slug } })
const alleTreffer = () => router.push({ path: '/Category', query: { q: suche.value.trim() || undefined } })
</script>

<template>
  <section>
    <div class="imageWrap relative">
      <div class="Overlay"></div>
      <img src="@/assets/media/wü.jpg" alt="würzburg Panorama" class="object-cover" />
      <div class="search" :class="{ show: showResults }">
        <input
          v-model="suche"
          type="text"
          class="search__input"
          placeholder="Wo nach Suchen sie?"
          @click="showResults = true"
          @input="onInput"
          @keydown.enter="alleTreffer"
        />
        <div class="results" :class="{ show: showResults }">
          <div class="catResult flex flex-col w-full" v-if="passendeKategorien.length">
            <h2 class="ml-4 text-lg font-semibold uppercase text-[var(--accent-dark)]">Kategorie</h2>
            <div v-for="k in passendeKategorien" :key="k.slug" class="search_result" @click="zuKategorie(k)">
              <div class="img flex justify-center items-center text-2xl text-[var(--primary-dark)]">
                <i :class="['fa-solid', k.icon]"></i>
              </div>
              <h3 class="ml-4 text-lg font-semibold uppercase text-[var(--primary-dark)]">
                {{ k.name }} <span class="text-sm font-normal">({{ k.laeden_anzahl }})</span>
              </h3>
            </div>
          </div>
          <div class="catResult flex flex-col w-full" v-if="treffer.length">
            <h2 class="ml-4 text-lg font-semibold uppercase text-[var(--accent-dark)]">Läden</h2>
            <div v-for="l in treffer" :key="l.slug" class="search_result" @click="zuLaden(l)">
              <div class="img flex justify-center items-center">
                <img :src="l.titelbild || FALLBACK_BILD" :alt="l.name" />
              </div>
              <h3 class="ml-4 text-lg font-semibold uppercase text-[var(--primary-dark)]">
                {{ l.name }}
                <span class="text-sm font-normal normal-case">
                  · {{ l.ort?.name }} · <i class="fa-solid fa-moon"></i> {{ l.halal.bewertung?.toFixed(1) ?? '–' }}
                </span>
              </h3>
            </div>
          </div>
        </div>
        <div class="search__icon" @click="alleTreffer">
          <i class="fa-solid fa-magnifying-glass"></i>
        </div>
      </div>
    </div>
  </section>
</template>

<style scoped>
.imageWrap {
  width: 60vw;
  height: 40vh;
}
section {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 2rem;
  height: 60vh;
  width: 100vw;
}
.imageWrap > img {
  border-radius: 1rem;
  height: 100%;
  width: 100%;
}
.search {
  position: absolute;
  background-color: white;
  border-radius: 1rem;
  width: 50vw;
  left: 50%;
  top: 50%;
  transform: translate(-50%, -50%);
  z-index: 10;
}
.search__input {
  width: 100%;
}s
.search.show > .search__input {
  box-shadow: none;
}
.search.show {
  border-radius: 1rem 1rem 0 0 !important;
  box-shadow: 0.3rem 0.3rem 0.6rem var(--greyLight-2), -0.2rem -0.2rem 0.5rem var(--white);
}

.results {
  display: none;
  overflow: hidden;
  height: 0;
  transition: height 5s ease-in-out;
}
.results.show {
  display: flex;
  flex-direction: column;
  position: absolute;
  background-color: white;
  border-radius: 0 0 1rem 1rem;
  width: 100%;
  left: 50%;
  top: 3.99rem;
  transform: translate(-50%, 0);
  z-index: 11;
  box-shadow: 0.3rem 0.3rem 0.6rem var(--greyLight-2), -0.2rem -0.2rem 0.5rem var(--white);
  overflow: scroll;
  height: 40vh;
  transition: height 5s ease-in-out;
}
.results.show .search_result {
  display: flex;
  margin: 1rem;
  padding: 1rem 0;
  align-items: center;
  gap: 1rem;
  cursor: pointer;

}
.results.show .search_result img {
  width: 5rem;
  height: 5rem;
  border-radius: 50%;
}
.img {
  width: 5.5rem;
  height: 5.5rem;
  border-radius: 50%;
  box-shadow: 0.3rem 0.3rem 0.6rem var(--greyLight-2), -0.2rem -0.2rem 0.5rem var(--white);
}
.search svg {
  width: 1.5rem;
}
@media screen and (max-width: 1024px) {
  .imageWrap {
    width: 80vw;
    height: 50vh;
  }
}
@media screen and (max-width: 820px) {
  .search {
    width: 90%;
  }
  .imageWrap {
    width: 95vw;
    height: 50vh;
  }
}
</style>
