import './bootstrap';
import { createApp } from 'vue';
import { createPinia } from 'pinia';
import router from './router';
import App from './App.vue';
import { clickOutside } from './directives/clickOutside';
import { useAuthStore } from './stores/auth';

const app = createApp(App);
const pinia = createPinia();

app.use(pinia);
app.use(router);

// Register directives
app.directive('click-outside', clickOutside);

// Initialize auth state from localStorage
const authStore = useAuthStore();
authStore.initAuth();

app.mount('#app');
