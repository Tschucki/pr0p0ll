<script setup>
defineProps({
  result: { type: Object, required: true },
});
</script>

<template>
  <figure class="flex flex-col gap-6 rounded-2xl bg-[#1d1d20] p-6 sm:p-8">
    <figcaption>
      <p class="text-sm text-[#f2f5f4]/70">
        Zuletzt ausgewertet: {{ result.poll }}
      </p>
      <p class="mt-2 text-2xl font-medium text-balance text-[#f2f5f4]">
        {{ result.question }}
      </p>
    </figcaption>
    <!-- Die Schräge der Balken entspricht der Neigung des Hintergrundmusters. -->
    <dl class="flex flex-col gap-4">
      <div v-for="(option, index) in result.options" :key="option.label">
        <div class="flex items-baseline justify-between gap-4">
          <dt class="min-w-0 break-words text-[#f2f5f4]">
            {{ option.label }}
          </dt>
          <dd class="shrink-0 font-semibold text-[#f2f5f4]">
            {{ option.formatted }}
          </dd>
        </div>
        <div class="mt-2 h-4 -skew-x-[11.3deg] rounded-sm bg-[#2b2b30]">
          <div
            class="h-full rounded-sm"
            :class="index === 0 ? 'bg-pr0gramm-500' : 'bg-[#f2f5f4]/45'"
            :style="{ width: `${option.percentage}%` }"></div>
        </div>
      </div>
    </dl>
    <p class="text-sm text-[#f2f5f4]/70">
      {{ result.participants }} Teilnehmer ·
      <a
        :href="result.url"
        target="_blank"
        rel="noopener"
        class="text-[#f2f5f4] underline decoration-pr0gramm-500 underline-offset-4 transition hover:text-pr0gramm-400"
        >Ganze Auswertung auf pr0gramm</a
      >
    </p>
  </figure>
</template>
