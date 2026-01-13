// import axios from 'axios';
// window.axios = axios;

// window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

import axios from 'axios';

axios.defaults.baseURL = 'http://localhost:8000'; // adapte selon ton serveur
axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// Pour les requêtes protégées après login :
axios.defaults.headers.common['Authorization'] = `Bearer ${localStorage.getItem('token')}`;
