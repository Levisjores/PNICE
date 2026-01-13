 import './assets/main.css';

import './bootstrap';
import { createApp } from 'vue';
import App from './components/App.vue';
import './components/Register.vue';
import './components/Dashboard.vue';
import router from './router';

createApp(App).use(router).mount('#app');
