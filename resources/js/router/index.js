import { createRouter, createWebHistory } from 'vue-router';
import FeedbackFormPage from '../pages/FeedbackFormPage.vue';
import FeedbackListPage from '../pages/FeedbackListPage.vue';

const router = createRouter({
    history: createWebHistory(),
    routes: [
        {
            path: '/',
            name: 'form',
            component: FeedbackFormPage,
        },
        {
            path: '/submissions',
            name: 'submissions',
            component: FeedbackListPage,
        },
    ],
});

export default router;
