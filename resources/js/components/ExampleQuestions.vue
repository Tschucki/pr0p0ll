<script setup>
import Pr0Button from './Pr0Button.vue';

const aExamples = [
  {
    type: 'Einzelauswahl',
    question: 'Wie viele Stunden schläfst du pro Nacht?',
  },
  { type: 'Mehrfachauswahl', question: 'Welche Haustiere wohnen bei dir?' },
  { type: 'Ja oder Nein', question: 'Gehört Ananas auf die Pizza?' },
  { type: 'Freitext', question: 'Was war dein unnötigster Kauf?' },
];
</script>

<template>
  <section>
    <h2 class="text-3xl font-medium tracking-tight text-[#f2f5f4] sm:text-4xl">
      Was willst du wissen?
    </h2>
    <p class="mt-4 text-[#f2f5f4]/80">
      Vier Fragetypen, jeweils mit einem Beispiel:
    </p>
    <dl class="mt-8">
      <div
        v-for="example in aExamples"
        :key="example.type"
        class="grid gap-x-8 gap-y-1 border-t border-[#f2f5f4]/15 py-5 last:border-b sm:grid-cols-[12rem_1fr] sm:items-baseline">
        <dt class="text-sm text-[#f2f5f4]/70">{{ example.type }}</dt>
        <dd class="text-lg font-medium text-[#f2f5f4]">
          „{{ example.question }}“
        </dd>
      </div>
    </dl>
    <Pr0Button href="/pr0p0ll/my-polls/create" large class="mt-10">
      Umfrage erstellen
    </Pr0Button>
  </section>
</template>
