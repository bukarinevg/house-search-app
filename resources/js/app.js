import './bootstrap';
import { createApp } from 'vue';
import ElementPlus from 'element-plus';
import 'element-plus/dist/index.css';
import HouseSearch from './components/HouseSearch.vue';

const app = createApp(HouseSearch);
app.use(ElementPlus);
app.mount('#app');
