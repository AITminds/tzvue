import { createStore } from 'vuex';
import axios from 'axios';

const store = createStore({
    state() {
        return {
            feedbacks: [],
        };
    },
    getters: {
        feedbacks: (state) => state.feedbacks,
    },
    mutations: {
        addFeedback(state, payload) {
            state.feedbacks.unshift(payload);
        },
    },
    actions: {
        async submitFeedback({ commit }, payload) {
            const { data } = await axios.post('/api/feedback', payload);

            commit('addFeedback', data.data);

            return data;
        },
    },
});

export default store;
