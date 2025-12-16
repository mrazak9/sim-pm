/**
 * We'll load the axios HTTP library which allows us to easily issue requests
 * to our Laravel back-end. This library automatically handles sending the
 * CSRF token as a header based on the value of the "XSRF" token cookie.
 */

import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
window.axios.defaults.headers.common['Accept'] = 'application/json';
window.axios.defaults.baseURL = window.location.origin;

// Add token from localStorage if exists
const token = localStorage.getItem('token');
if (token) {
    window.axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;
}

// Add session token to all requests
axios.interceptors.request.use(config => {
    // Re-check token on every request for reliability
    const currentToken = localStorage.getItem('token');
    if (currentToken) {
        config.headers['Authorization'] = `Bearer ${currentToken}`;
    }
    
    const sessionToken = localStorage.getItem('session_token');
    if (sessionToken) {
        config.headers['X-Session-Token'] = sessionToken;
    }
    return config;
}, error => {
    return Promise.reject(error);
});

// Handle session expiration
axios.interceptors.response.use(
    response => response,
    error => {
        // If session expired or invalid, redirect to module selection
        if (error.response?.status === 403 && 
            error.response?.data?.message?.toLowerCase().includes('session')) {
            localStorage.removeItem('session_token');
            // Only redirect if not already on module-selection or login page
            if (!window.location.pathname.includes('/module-selection') && 
                !window.location.pathname.includes('/login')) {
                window.location.href = '/module-selection';
            }
        }
        return Promise.reject(error);
    }
);

/**
 * Echo exposes an expressive API for subscribing to channels and listening
 * for events that are broadcast by Laravel. Echo and event broadcasting
 * allows your team to easily build robust real-time web applications.
 */

// import Echo from 'laravel-echo';

// import Pusher from 'pusher-js';
// window.Pusher = Pusher;

// window.Echo = new Echo({
//     broadcaster: 'pusher',
//     key: import.meta.env.VITE_PUSHER_APP_KEY,
//     cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER ?? 'mt1',
//     wsHost: import.meta.env.VITE_PUSHER_HOST ? import.meta.env.VITE_PUSHER_HOST : `ws-${import.meta.env.VITE_PUSHER_APP_CLUSTER}.pusher.com`,
//     wsPort: import.meta.env.VITE_PUSHER_PORT ?? 80,
//     wssPort: import.meta.env.VITE_PUSHER_PORT ?? 443,
//     forceTLS: (import.meta.env.VITE_PUSHER_SCHEME ?? 'https') === 'https',
//     enabledTransports: ['ws', 'wss'],
// });
