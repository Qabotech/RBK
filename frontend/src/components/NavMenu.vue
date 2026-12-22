<script setup>
import { ref, onMounted } from 'vue'
import { api } from '@/api'

defineEmits(['navigate'])

const kategorien = ref([])
const top = ref([])

onMounted(async () => {
  const [k, t] = await Promise.all([
    api.kategorien().catch(() => []),
    api.laeden({ sort: 'halal', per_page: 6 }).then((r) => r.data).catch(() => []),
  ])
  kategorien.value = k
  top.value = t
})
</script>

<template>
  <main class="w-screen h-screen flex justify-center items-start">
    <div class="components swing-in-top-fwd w-[90vw]">
      <div class="wrap flex flex-col align-center justify-between h-full">
        <div class="cat py-5 relative">
          <h1 class="text-[var(--accent)] text-4xl uppercase w-[fit-content] glowtext p-2">Kategorien</h1>
          <div class="items flex gap-10 flex-wrap">
            <RouterLink
              v-for="k in kategorien"
              :key="k.slug"
              class="text-[var(--greyLight-1)] text-3xl"
              :to="{ path: '/Category', query: { kategorie: k.slug } }"
              @click="$emit('navigate')"
              >{{ k.name }}</RouterLink
            >
          </div>
        </div>
        <div class="line"></div>
        <div class="cat py-5">
          <h1 class="text-[var(--accent)] text-4xl uppercase w-[fit-content] glowtext p-2">Top Halal</h1>
          <div class="items flex gap-10 flex-wrap">
            <RouterLink
              v-for="l in top"
              :key="l.slug"
              class="text-[var(--greyLight-1)] text-3xl"
              :to="{ path: '/Category', query: { kategorie: l.kategorie?.slug, laden: l.slug } }"
              @click="$emit('navigate')"
              >{{ l.name }} <i class="fa-solid fa-moon text-xl"></i> {{ l.halal.bewertung?.toFixed(1) }}</RouterLink
            >
          </div>
        </div>
        <div class="line"></div>
        <div class="cat py-5">
          <h1 class="text-[var(--accent)] text-4xl uppercase w-[fit-content] glowtext p-2">Zertifiziert</h1>
          <div class="items flex gap-10 flex-wrap">
            <RouterLink
              class="text-[var(--greyLight-1)] text-3xl"
              :to="{ path: '/Category', query: { zertifiziert: '1' } }"
              @click="$emit('navigate')"
              >Nur zertifizierte Läden anzeigen</RouterLink
            >
          </div>
        </div>
        <div class="line"></div>
      </div>
    </div>
  </main>
</template>
<style scoped>
.glowtext {
  color: white; /* Use the rich royal gold color for the text */
  text-shadow:
    0 0 5px var(--primary-light),
    /* Soft gold light for the inner glow */ 0 0 10px var(--primary),
    /* Rich royal gold for the mid glow */ 0 0 15px var(--primary-dark),
    /* Deep golden bronze for the outer glow */ 0 0 20px var(--primary),
    /* Balanced emerald green for an accent glow */ 0 0 30px var(--primary-light),
    /* Deep forest green for a deeper accent */ 0 0 40px var(--primary-dark); /* Light jade green for a subtle highlight */
}
.cat {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 3rem;
}
.line {
  height: 1px;
  width: 80%;
  background-color: white;
  margin: 0 auto;
}
.components {
  border-radius: 0rem 0rem 3rem 3rem;
  background: var(--primary);
  margin-top: -1em;
  overflow: scroll;
  height: 80vh;
}
.swing-in-top-fwd {
  -webkit-animation: swing-in-top-fwd 1s cubic-bezier(0.175, 0.885, 0.32, 1.275) both;
  animation: swing-in-top-fwd 1s cubic-bezier(0.175, 0.885, 0.32, 1.275) both;
}

@-webkit-keyframes swing-in-top-fwd {
  0% {
    -webkit-transform: rotateX(-100deg);
    transform: rotateX(-100deg);
    -webkit-transform-origin: top;
    transform-origin: top;
    opacity: 0;
  }
  100% {
    -webkit-transform: rotateX(0deg);
    transform: rotateX(0deg);
    -webkit-transform-origin: top;
    transform-origin: top;
    opacity: 1;
  }
}
@keyframes swing-in-top-fwd {
  0% {
    -webkit-transform: rotateX(-100deg);
    transform: rotateX(-100deg);
    -webkit-transform-origin: top;
    transform-origin: top;
    opacity: 0;
  }
  100% {
    -webkit-transform: rotateX(0deg);
    transform: rotateX(0deg);
    -webkit-transform-origin: top;
    transform-origin: top;
    opacity: 1;
  }
}
@media screen and (max-width: 600px) {
  .line {
    display: none;
  }
  .cat {
    border-bottom: solid 1px white;
  }
}
</style>
