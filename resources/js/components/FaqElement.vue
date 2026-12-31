<script>
export default {
  name: 'FaqElement',
  props: {
    question: String,
  },
};
</script>

<template>
  <details class="group border-t border-[#f2f5f4]/15 last:border-b">
    <summary
      class="flex cursor-pointer list-none items-center justify-between gap-6 py-5 text-lg font-medium text-[#f2f5f4] transition hover:text-pr0gramm-400 focus-visible:outline-2 focus-visible:outline-pr0gramm-400 [&::-webkit-details-marker]:hidden">
      {{ question }}
      <svg
        aria-hidden="true"
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        stroke-width="1.5"
        class="h-5 w-5 shrink-0 transition group-open:rotate-45">
        <path stroke-linecap="round" d="M12 5v14M5 12h14" />
      </svg>
    </summary>
    <div class="max-w-2xl pb-6 text-[#f2f5f4]/80">
      <slot />
    </div>
  </details>
</template>
