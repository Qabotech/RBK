<script setup>
import { ref, reactive, computed, watch, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'

import CatHeader from '@/components/Cat/CatHeader.vue'
import CatBox from '@/components/Cat/CatBox.vue'
import CatPage from '@/components/Cat/CatPage.vue'
import { api } from '@/api'

const route = useRoute()
const router = useRouter()

const kategorien = ref([])
const laeden = ref([])
const meta = ref(null)
const laedt = ref(false)
const fehler = ref('')

// Filters live in the URL: /Category?kategorie=restaurant&sort=halal&laden=<slug>
const filter = reactive({ kategorie: '', q: '', zertifiziert: false, sort: 'halal' })
const offenerLaden = computed(() => route.query.laden || null)

const titel = computed(
  () => kategorien.value.find((k) => k.slug === filter.kategorie)?.name || 'Alle Läden',
)

const ausUrl = () => {
  filter.kategorie = route.query.kategorie || ''
  filter.q = route.query.q || ''
  filter.zertifiziert = route.query.zertifiziert === '1'
  filter.sort = route.query.sort || 'halal'
}

const inUrl = (extra = {}) => {
  const query = {
    kategorie: filter.kategorie || undefined,
    q: filter.q || undefined,
    zertifiziert: filter.zertifiziert ? '1' : undefined,
    sort: filter.sort !== 'halal' ? filter.sort : undefined,
    laden: route.query.laden,
    ...extra,
  }
  router.replace({ query })
}

const laden = async (page = 1) => {
  laedt.value = true
  fehler.value = ''
  try {
    const res = await api.laeden({ ...filter, zertifiziert: filter.zertifiziert ? 1 : '', page, per_page: 10 })
    laeden.value = page === 1 ? res.data : [...laeden.value, ...res.data]
    meta.value = res.meta
  } catch {
    fehler.value = 'Läden konnten nicht geladen werden.'
  } finally {
    laedt.value = false
  }
}

let suchTimer
const sucheGeaendert = () => {
  clearTimeout(suchTimer)
  suchTimer = setTimeout(() => inUrl(), 300)
}

const openCatPage = (slug) => inUrl({ laden: slug })
const closeCatPage = () => inUrl({ laden: undefined })

watch(
  () => [route.query.kategorie, route.query.q, route.query.zertifiziert, route.query.sort],
  () => {
    ausUrl()
    laden(1)
  },
)

onMounted(async () => {
  ausUrl()
  laden(1)
  kategorien.value = await api.kategorien().catch(() => [])
})
</script>

<template>
  <main>
    <CatHeader>{{ titel }}</CatHeader>

    <section class="filters flex flex-wrap justify-center gap-3 mt-8 px-4">
      <button class="filter-chip" :class="{ active: !filter.kategorie }" @click="filter.kategorie = ''; inUrl()">
        Alle
      </button>
      <button
        v-for="k in kategorien"
        :key="k.slug"
        class="filter-chip"
        :class="{ active: filter.kategorie === k.slug }"
        @click="filter.kategorie = k.slug; inUrl()"
      >
        <i :class="['fa-solid', k.icon]"></i> {{ k.name }}
        <span class="count">{{ k.laeden_anzahl }}</span>
      </button>
    </section>

    <section class="filters flex flex-wrap justify-center items-center gap-4 mt-4 px-4">
      <input v-model="filter.q" @input="sucheGeaendert" type="search" placeholder="Laden suchen…" class="filter-input" />
      <label class="flex items-center gap-2 text-[var(--primary-dark)] font-semibold">
        <input type="checkbox" v-model="filter.zertifiziert" @change="inUrl()" /> nur zertifiziert
      </label>
      <select v-model="filter.sort" @change="inUrl()" class="filter-input">
        <option value="halal">Sortieren: Halal-Bewertung</option>
        <option value="kunden">Sortieren: Kundenbewertung</option>
        <option value="name">Sortieren: Name</option>
        <option value="neu">Sortieren: Neueste</option>
      </select>
    </section>

    <p class="demo-hint text-center mt-4 px-4">
      <i class="fa-solid fa-circle-info"></i>
      Alle Einträge sind derzeit <strong>Demo-Daten</strong>: Namen, Adressen und Bewertungen sind frei erfunden.
    </p>

    <p v-if="fehler" class="text-center mt-10 text-[var(--accent-dark)]">{{ fehler }}</p>
    <p v-else-if="!laedt && !laeden.length" class="text-center mt-10 text-[var(--primary-dark)]">
      Keine Läden gefunden.
    </p>

    <CatBox v-for="l in laeden" :key="l.slug" :laden="l" @showDetails="openCatPage" />

    <div class="flex justify-center mt-10">
      <button
        v-if="meta && meta.current_page < meta.last_page"
        class="filter-chip active"
        :disabled="laedt"
        @click="laden(meta.current_page + 1)"
      >
        Mehr laden
      </button>
      <span v-else-if="laedt" class="text-[var(--primary-dark)]"><i class="fa-solid fa-spinner fa-spin"></i></span>
    </div>

    <CatPage v-if="offenerLaden" :slug="offenerLaden" @close="closeCatPage" />
  </main>
</template>

<style scoped>
.filter-chip {
  display: inline-flex;
  align-items: center;
  gap: 0.4rem;
  padding: 0.45rem 1rem;
  border-radius: 999px;
  font-weight: 600;
  color: var(--primary-dark);
  background: var(--greyLight-1);
  box-shadow:
    0.2rem 0.2rem 0.4rem var(--greyLight-2),
    -0.15rem -0.15rem 0.35rem var(--white);
  transition: all 0.2s;
}
.filter-chip.active {
  background: var(--primary-dark);
  color: var(--white);
}
.filter-chip .count {
  font-size: 0.75rem;
  opacity: 0.7;
}
.filter-input {
  padding: 0.5rem 1rem;
  border-radius: 0.75rem;
  border: 1px solid var(--greyLight-2);
  background: var(--white);
  color: var(--primary-dark);
  min-width: 14rem;
}
.demo-hint {
  color: var(--greyDark);
  font-size: 0.9rem;
}
</style>
