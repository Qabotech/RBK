<template>
  <div class="comments-section">
    <h2 class="comments-title text-[var(--accent-dark)] font-bold text-2xl mb-5">
      Bewertungen ({{ liste.length }})
    </h2>
    <div class="comments-list overflow-scroll max-h-[30vh] style-1">
      <p v-if="!liste.length" class="text-[var(--greyDark)]">Noch keine Bewertungen. Sei die erste Person!</p>
      <div v-for="b in liste" :key="b.id" class="comment mb-5">
        <div class="comment-header flex items-center gap-3 mb-2">
          <div class="avatar">{{ initialen(b.name) }}</div>
          <div class="comment-user-info">
            <p class="font-semibold text-[var(--primary-dark)]">{{ b.name }}</p>
            <p class="text-sm text-[var(--greyDark)]">{{ datum(b.datum) }}</p>
          </div>
          <div class="ml-auto flex flex-col items-end text-[var(--primary-dark)] text-sm">
            <RatingIcons :value="b.sterne" icon="star" :show-value="false" size="sm" />
            <RatingIcons :value="b.halal_sterne" icon="moon" :show-value="false" size="sm" />
          </div>
        </div>
        <div class="comment-body" v-if="b.kommentar">
          <p class="text-[var(--greyDark)]">{{ b.kommentar }}</p>
        </div>
      </div>
    </div>

    <!-- New review -->
    <form class="add-comment mt-8 flex flex-col gap-3" @submit.prevent="absenden">
      <h3 class="font-semibold text-[var(--primary-dark)]">Eigene Bewertung abgeben</h3>
      <input
        v-model.trim="form.name"
        type="text"
        maxlength="80"
        placeholder="Dein Name"
        class="w-full p-3 border border-[var(--greyLight-2)] rounded-lg focus:outline-none focus:border-[var(--primary)]"
      />
      <!-- Honeypot field, hidden from people -->
      <input v-model="form.website" type="text" name="website" tabindex="-1" autocomplete="off" class="hp" aria-hidden="true" />

      <div class="flex flex-wrap gap-6 text-[var(--primary-dark)]">
        <div>
          <p class="text-sm font-semibold">Allgemein</p>
          <div class="picker">
            <button v-for="n in 5" :key="n" type="button" :class="{ on: n <= form.sterne }"
              :aria-label="`${n} Sterne`" @click="form.sterne = n">
              <i class="fa fa-star"></i>
            </button>
          </div>
        </div>
        <div>
          <p class="text-sm font-semibold">Wie halal?</p>
          <div class="picker">
            <button v-for="n in 5" :key="n" type="button" :class="{ on: n <= form.halal_sterne }"
              :aria-label="`${n} Monde`" @click="form.halal_sterne = n">
              <i class="fa-solid fa-moon"></i>
            </button>
          </div>
        </div>
      </div>

      <textarea
        v-model="form.kommentar"
        maxlength="2000"
        placeholder="Was ist dir aufgefallen? (z. B. Zertifikat, Alkohol, Zubereitung)"
        class="w-full p-3 border border-[var(--greyLight-2)] rounded-lg focus:outline-none focus:border-[var(--primary)]"
        rows="4"
      ></textarea>

      <p v-if="fehler" class="text-red-700 text-sm">{{ fehler }}</p>
      <p v-if="erfolg" class="text-green-700 text-sm">Danke für deine Bewertung!</p>

      <button
        type="submit"
        :disabled="sendet"
        class="self-start px-6 py-2 bg-[var(--primary)] text-white rounded-lg hover:bg-[var(--primary-dark)] transition-colors disabled:opacity-50"
      >
        {{ sendet ? 'Wird gesendet…' : 'Bewertung senden' }}
      </button>
    </form>
  </div>
</template>

<script>
import { ref, reactive, watch } from 'vue'
import RatingIcons from '@/components/RatingIcons.vue'
import { api } from '@/api'

export default {
  components: { RatingIcons },
  props: {
    slug: { type: String, required: true },
    bewertungen: { type: Array, default: () => [] },
  },
  emits: ['neu'],
  setup(props, { emit }) {
    const liste = ref([...props.bewertungen])
    watch(() => props.bewertungen, (b) => (liste.value = [...b]))

    const leer = () => ({ name: '', sterne: 0, halal_sterne: 0, kommentar: '', website: '' })
    const form = reactive(leer())
    const sendet = ref(false)
    const fehler = ref('')
    const erfolg = ref(false)

    const absenden = async () => {
      fehler.value = ''
      erfolg.value = false
      if (form.name.length < 2) return (fehler.value = 'Bitte gib deinen Namen an.')
      if (!form.sterne || !form.halal_sterne) return (fehler.value = 'Bitte vergib Sterne und Monde.')

      sendet.value = true
      try {
        const payload = { ...form, kommentar: form.kommentar.trim() || null }
        if (!payload.website) delete payload.website
        const neu = await api.bewerten(props.slug, payload)
        liste.value.unshift(neu)
        Object.assign(form, leer())
        erfolg.value = true
        emit('neu', neu)
      } catch (e) {
        fehler.value =
          e.status === 429
            ? 'Zu viele Bewertungen in kurzer Zeit. Bitte später erneut versuchen.'
            : Object.values(e.errors).flat()[0] || e.message
      } finally {
        sendet.value = false
      }
    }

    const initialen = (name) =>
      name.split(/\s+/).map((t) => t[0]).join('').slice(0, 2).toUpperCase()
    const datum = (d) => (d ? new Date(d).toLocaleDateString('de-DE') : '')

    return { liste, form, sendet, fehler, erfolg, absenden, initialen, datum }
  },
}
</script>

<style scoped>
  .comments-section {
    margin-top: 2rem;
    padding: 1rem;
    background-color: var(--white);
    border-radius: 0.5rem;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
  }

  .comments-title {
    border-bottom: 2px solid var(--primary-light);
    padding-bottom: 0.5rem;
  }

  .comment {
    padding: 1rem;
    border-bottom: 1px solid var(--greyLight-2);
  }

  .comment:last-child {
    border-bottom: none;
  }

  .avatar {
    width: 2.5rem;
    height: 2.5rem;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    color: var(--white);
    background: var(--primary-dark);
    border: 2px solid var(--primary-light);
  }
  .picker button {
    font-size: 1.4rem;
    padding: 0 0.15rem;
    color: var(--greyLight-2);
    transition: color 0.15s;
  }
  .picker button.on {
    color: var(--accent-dark);
  }
  .hp {
    position: absolute;
    left: -9999px;
    width: 1px;
    height: 1px;
    opacity: 0;
  }

  .add-comment textarea {
    resize: none;
  }

  .add-comment button {
    transition: background-color 0.3s ease;
  }
  .style-1{
    overflow-x:hidden !important;
  }
  .style-1::-webkit-scrollbar-track
{
	-webkit-box-shadow: inset 0 0 6px rgba(0,0,0,0.3);
	border-radius: 10px;
	background-color: var(--primary-light);
}

.style-1::-webkit-scrollbar
{
	width: 5px;
	background-color: #F5F5F5;
  display:block;
}

.style-1::-webkit-scrollbar-thumb
{
	border-radius: 10px;
	-webkit-box-shadow: inset 0 0 6px rgba(0,0,0,.3);
	background-color: var(--greyDark);
}

  </style>
