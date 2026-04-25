<script setup>
import { reactive, ref } from 'vue';
import { useStore } from 'vuex';

const store = useStore();

const form = reactive({
    name: '',
    appeal: '',
    target: 'database',
});

const isSubmitting = ref(false);
const successMessage = ref('');
const errorMessage = ref('');

const submitForm = async () => {
    isSubmitting.value = true;
    successMessage.value = '';
    errorMessage.value = '';

    try {
        await store.dispatch('submitFeedback', { ...form });

        form.name = '';
        form.appeal = '';
        form.target = 'database';
        successMessage.value = 'Форма отправлена и сохранена во Vuex.';
    } catch (error) {
        errorMessage.value = error.response?.data?.message ?? 'Не удалось отправить форму.';
    } finally {
        isSubmitting.value = false;
    }
};
</script>

<template>
    <section>
        <h1>Форма обратной связи</h1>

        <form class="form" @submit.prevent="submitForm">
            <label>
                <span>Имя</span>
                <input v-model="form.name" type="text" required maxlength="255">
            </label>

            <label>
                <span>Обращение</span>
                <textarea v-model="form.appeal" required rows="5"></textarea>
            </label>

            <label>
                <span>Куда сохранять</span>
                <select v-model="form.target">
                    <option value="database">database</option>
                    <option value="email">email</option>
                </select>
            </label>

            <button type="submit" :disabled="isSubmitting">
                {{ isSubmitting ? 'Отправка...' : 'Отправить' }}
            </button>
        </form>

        <p v-if="successMessage" class="success">{{ successMessage }}</p>
        <p v-if="errorMessage" class="error">{{ errorMessage }}</p>
    </section>
</template>

<style scoped>
h1 {
    margin: 0 0 20px;
}

.form {
    display: grid;
    gap: 16px;
}

label {
    display: grid;
    gap: 8px;
}

input,
textarea,
select,
button {
    width: 100%;
    padding: 12px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    font: inherit;
}

button {
    cursor: pointer;
    background: #111827;
    color: #ffffff;
}

button:disabled {
    opacity: 0.6;
    cursor: progress;
}

.success {
    color: #166534;
    margin-top: 16px;
}

.error {
    color: #b91c1c;
    margin-top: 16px;
}
</style>
