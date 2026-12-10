import { createApp } from 'vue';
import App from './App.vue';
import { page } from './inertia-compat.js';

const app = createApp(App);
app.config.globalProperties.$page = page;
app.mount('#app');
