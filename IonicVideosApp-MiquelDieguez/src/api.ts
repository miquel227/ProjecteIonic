import axios from 'axios';

const api = axios.create({
    // Aquesta és la ruta on el teu Laravel està escoltant
    baseURL: 'http://127.0.0.1:8000/api',
    headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json'
    }
});

// Aquest codi s'assegura que si tenim un token guardat, l'enviï a Laravel sempre
api.interceptors.request.use(config => {
    const token = localStorage.getItem('token');
    if (token) {
        config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
});

export default api;