<script setup>
defineProps({
  question: { type: String, required: true },
  options: { type: Array, required: true },
});
</script>

<template>
  <figure class="flex flex-col gap-6 rounded-2xl bg-[#1d1d20] p-6 sm:p-8">
    <p class="text-2xl font-medium text-balance text-[#f2f5f4]">
      {{ question }}
    </p>
    <!-- Die Schräge der Balken entspricht der Neigung des Hintergrundmusters. -->
    <dl class="flex flex-col gap-4">
      <div v-for="(option, index) in options" :key="option.label">
        <div class="flex items-baseline justify-between gap-4">
          <dt class="min-w-0 break-words text-[#f2f5f4]">
            {{ option.label }}
          </dt>
          <dd class="shrink-0 font-semibold text-[#f2f5f4]">
            {{ option.percentage }} %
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
    <figcaption class="text-sm text-[#f2f5f4]/70">
      Beispiel mit ausgedachten Zahlen
    </figcaption>
  </figure>
</template>
