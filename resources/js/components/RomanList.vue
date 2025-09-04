<template>
    <div class="list-wrapper">
        <h3>{{ title }}</h3>
        <ul>
            <li v-for="item in items" :key="item.integer">
                {{ item.integer }} → <RomanLabel :roman="item.roman" />
                <span class="meta">({{ item.count }}×)</span>
            </li>
        </ul>
    </div>
</template>

<script setup>
import RomanLabel from './RomanLabel.vue';
defineProps({
    title: String,
    items: Array,
});
</script>

<style scoped>
.list-wrapper {
    margin-top: 1rem;
}
ul {
    list-style: none;
    padding: 0;
}
li {
    padding: 0.25rem 0;
    display: flex;
    justify-content: space-between;
}
.meta {
    font-size: 0.85rem;
    color: #666;
}
</style>
