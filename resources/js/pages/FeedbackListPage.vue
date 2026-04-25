<script setup>
import { computed } from 'vue';
import { useStore } from 'vuex';

const store = useStore();

const feedbacks = computed(() => store.getters.feedbacks);
</script>

<template>
    <section>
        <h1>Отправленные формы</h1>

        <p v-if="!feedbacks.length">Во Vuex пока нет отправленных форм.</p>

        <ul v-else class="list">
            <li v-for="item in feedbacks" :key="item.id" class="item">
                <strong>{{ item.name }}</strong>
                <p>{{ item.appeal }}</p>
                <small>Канал: {{ item.target }}</small>
            </li>
        </ul>
    </section>
</template>

<style scoped>
h1 {
    margin: 0 0 20px;
}

.list {
    list-style: none;
    padding: 0;
    margin: 0;
    display: grid;
    gap: 12px;
}

.item {
    padding: 16px;
    border-radius: 10px;
    background: #f9fafb;
    border: 1px solid #e5e7eb;
}

.item p {
    margin: 8px 0;
}
</style>
