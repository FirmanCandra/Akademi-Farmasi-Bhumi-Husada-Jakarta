import 'bootstrap'; // <— penting, ini yang aktifkan komponen JS Bootstrap

import axios from 'axios';
window.axios = axios;
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';