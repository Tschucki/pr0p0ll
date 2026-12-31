<script>
export default {
  name: 'Pr0Button',
  props: {
    href: { type: String, required: true },
    large: Boolean,
  },
};
</script>

<template>
  <a
    :href="href"
    :class="large ? 'px-6 py-3 text-base' : 'px-4 py-1.5 text-sm'"
    class="inline-flex items-center justify-center rounded-lg bg-pr0gramm-500 font-semibold text-white transition hover:bg-pr0gramm-600 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-pr0gramm-400">
    <slot />
  </a>
</template>
