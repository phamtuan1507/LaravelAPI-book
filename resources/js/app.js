import { createApp } from 'vue';
import App from './src/App.vue'; // Trỏ đến App.vue từ miniXepo
import router from './src/router'; // Trỏ đến router từ miniXepo
import Swal from 'sweetalert2';
// import { createVuelidate } from '@vuelidate/core';

const app = createApp(App);
app.use(router);
app.config.globalProperties.$swal = Swal; // Đăng ký SweetAlert2 toàn cục
// app.config.globalProperties.$vuelidate = createVuelidate();
app.mount('#app');
