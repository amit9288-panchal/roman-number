<template>
  <span class="roman-label" :data-testid="testId">
    {{ roman || '—' }}
  </span>
</template>

<script setup>
defineProps({ roman: String, testId: String });
</script>

<style scoped>
.roman-label {
    font-variant: small-caps;
    font-weight: 600;
    letter-spacing: 0.05em;
    font-family: var(--font-roman, 'Georgia', serif);
    color: var(--color-roman, #4b0082);
}
</style>
