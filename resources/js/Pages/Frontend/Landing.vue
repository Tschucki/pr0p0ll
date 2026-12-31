<script>
import Layout from '../../Layouts/Layout.vue';
import FAQ from '../../components/FAQ.vue';
import ExampleQuestions from '../../components/ExampleQuestions.vue';
import PollResult from '../../components/PollResult.vue';
import Pr0Button from '../../components/Pr0Button.vue';

export default {
  name: 'Landing',
  components: { ExampleQuestions, FAQ, PollResult, Pr0Button },
  layout: (h, page) =>
    h(
      Layout,
      {
        title: 'pr0p0ll - Umfragen für pr0gramm Nutzer',
        description:
          'Erstelle Umfragen für die pr0gramm-Community, mach bei anderen mit und sieh dir die Ergebnisse an. Kostenlos und Open Source.',
      },
      () => page
    ),
  props: {
    userCount: String,
    pollCount: String,
    answerCount: String,
    openPollCount: { type: Number, default: 0 },
  },
  computed: {
    openPollsLabel() {
      return this.openPollCount === 1
        ? '1 offene Umfrage ansehen'
        : `${this.openPollCount} offene Umfragen ansehen`;
    },
    aStats() {
      return [
        { label: 'Umfragen', value: this.pollCount },
        { label: 'Antworten', value: this.answerCount },
        { label: 'Nutzer', value: this.userCount },
      ];
    },
  },
  created() {
    this.aExampleOptions = [
      { label: 'Schwarz', percentage: 46 },
      { label: 'Mit Milch', percentage: 31 },
      { label: 'Gar nicht', percentage: 14 },
      { label: 'Mit Milch und Zucker', percentage: 9 },
    ];
    this.aSteps = [
      {
        title: 'Fragen zusammenstellen',
        text: 'Einzel- und Mehrfachauswahl, Ja/Nein oder Freitext. In der Vorschau siehst du alles so, wie es die Teilnehmer sehen.',
      },
      {
        title: 'Zielgruppe wählen',
        text: 'Alle oder nur ein Teil: Alter, Geschlecht, Nationalität und Region. Du siehst sofort, wie viele Nutzer infrage kommen.',
      },
      {
        title: 'Ergebnisse posten',
        text: 'Nach dem Ende wird aus den Antworten eine fertige Auswertung, die du direkt auf pr0gramm teilen kannst.',
      },
    ];
  },
};
</script>

<template>
  <div
    class="mx-auto flex max-w-7xl flex-col gap-24 px-6 pt-24 pb-16 sm:gap-32 sm:pt-32 lg:px-8">
    <section
      class="grid items-center gap-x-20 gap-y-16 lg:grid-cols-[1.1fr_1fr]">
      <div>
        <h1
          class="text-5xl font-semibold tracking-tight text-balance text-[#f2f5f4] [font-stretch:115%] sm:text-7xl">
          Frag das pr0gramm.
        </h1>
        <p class="mt-6 max-w-xl text-xl text-pretty text-[#f2f5f4]/80">
          Erstelle Umfragen für die Community, mach bei anderen mit und sieh dir
          an, was wirklich gedacht wird. Kostenlos und
          <a
            href="https://github.com/Tschucki/pr0p0ll"
            target="_blank"
            rel="noopener"
            class="text-[#f2f5f4] underline decoration-pr0gramm-500 underline-offset-4 transition hover:text-pr0gramm-400"
            >Open Source</a
          >.
        </p>
        <div class="mt-10 flex flex-wrap items-center gap-x-8 gap-y-4">
          <Pr0Button href="/pr0p0ll/my-polls/create" large>
            Umfrage erstellen
          </Pr0Button>
          <a
            v-if="openPollCount > 0"
            href="/pr0p0ll/umfragen"
            class="font-semibold text-[#f2f5f4] underline decoration-pr0gramm-500 underline-offset-4 transition hover:text-pr0gramm-400"
            >{{ openPollsLabel }}</a
          >
        </div>
        <dl class="mt-14 flex flex-wrap gap-x-12 gap-y-6">
          <div
            v-for="stat in aStats"
            :key="stat.label"
            class="flex flex-col-reverse">
            <dt class="text-[#f2f5f4]/70">{{ stat.label }}</dt>
            <dd class="text-3xl font-semibold text-[#f2f5f4] sm:text-4xl">
              {{ stat.value }}
            </dd>
          </div>
        </dl>
      </div>
      <PollResult
        question="Wie trinkst du deinen Kaffee?"
        :options="aExampleOptions" />
    </section>

    <ExampleQuestions />

    <section>
      <h2
        class="text-3xl font-medium tracking-tight text-[#f2f5f4] sm:text-4xl">
        So kommst du zu Antworten
      </h2>
      <ol class="mt-10 grid gap-x-12 gap-y-10 lg:grid-cols-3">
        <li v-for="(step, index) in aSteps" :key="step.title">
          <h3
            class="flex items-center gap-4 text-xl font-medium text-[#f2f5f4]">
            <span
              class="flex h-9 w-8 shrink-0 -skew-x-[11.3deg] items-center justify-center rounded-md bg-pr0gramm-500 text-base font-semibold text-white">
              <span class="skew-x-[11.3deg]">{{ index + 1 }}</span>
            </span>
            {{ step.title }}
          </h3>
          <p class="mt-4 max-w-prose text-[#f2f5f4]/80">{{ step.text }}</p>
        </li>
      </ol>
    </section>

    <FAQ />
  </div>
</template>
