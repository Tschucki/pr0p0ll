<script setup>
import Pr0Button from './Pr0Button.vue';

defineProps({
  polls: { type: Array, required: true },
});
</script>

<template>
  <section id="umfragen" class="scroll-mt-10">
    <h2 class="text-3xl font-medium tracking-tight text-[#f2f5f4] sm:text-4xl">
      Jetzt mitmachen
    </h2>

    <ul v-if="polls.length" class="mt-8">
      <li
        v-for="poll in polls"
        :key="poll.id"
        class="border-t border-[#f2f5f4]/15 last:border-b">
        <a
          :href="poll.url"
          class="group flex items-center justify-between gap-6 py-5 focus-visible:outline-2 focus-visible:outline-pr0gramm-400">
          <span class="min-w-0">
            <span
              class="block text-lg font-medium break-words text-[#f2f5f4] transition group-hover:text-pr0gramm-400"
              >{{ poll.title }}</span
            >
            <span
              class="mt-1 flex flex-wrap gap-x-4 gap-y-1 text-sm text-[#f2f5f4]/70">
              <span>{{ poll.category }}</span>
              <span>{{ poll.questionCount }}</span>
              <span>{{ poll.participantCount }}</span>
              <span>{{ poll.endsIn }}</span>
              <span v-if="poll.hasTargetGroup">nur für eine Zielgruppe</span>
            </span>
          </span>
          <svg
            aria-hidden="true"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="1.5"
            class="h-6 w-6 shrink-0 text-[#f2f5f4]/70 transition group-hover:translate-x-1 group-hover:text-pr0gramm-400">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              d="M4.5 12h15m0 0-6-6m6 6-6 6" />
          </svg>
        </a>
      </li>
    </ul>

    <div v-else class="mt-8 border-y border-[#f2f5f4]/15 py-10">
      <p class="text-lg text-[#f2f5f4]">
        Gerade läuft keine Umfrage. Zeit für deine.
      </p>
      <Pr0Button href="/pr0p0ll/my-polls/create" class="mt-6">
        Umfrage erstellen
      </Pr0Button>
    </div>
  </section>
</template>
