<template>
    <div class="input-wrapper">
        <input
            v-model.number="integer"
            type="number"
            min="1"
            max="3999"
            placeholder="Enter integer"
            class="input"
        />
        <button @click="convert" class="btn">Convert</button>

        <div v-if="roman" class="result">
            Roman: <RomanLabel :roman="roman" />
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import axios from 'axios';
import RomanLabel from './RomanLabel.vue';

const integer = ref(null);
const roman = ref('');

async function convert() {
    if (!integer.value) return;
    try {
        const res = await axios.post('/api/v1/convert', { integer: integer.value });
        roman.value = res.data.roman;
    } catch (err) {
        roman.value = '';
        console.error('Conversion failed', err);
    }
}
</script>

<style scoped>
.input-wrapper {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}
.input {
    padding: 0.5rem;
    font-size: 1rem;
}
.btn {
    background-color: var(--color-primary, #0057ff);
    color: white;
    padding: 0.5rem 1rem;
    border: none;
}
.result {
    margin-top: 0.5rem;
    font-weight: bold;
}
</style>
