import './bootstrap';
import { createApp } from 'vue';

// Importa el component
import PosterCarousel from './components/PosterCarousel.vue';

const app = createApp({});

// Registra el component
app.component('poster-carousel', PosterCarousel);

// Munta Vue
app.mount('#app');
