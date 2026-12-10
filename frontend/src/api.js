import axios from 'axios';

const tokenKey = 'pickleball-api-token';
const configuredBaseUrl = import.meta.env.VITE_API_BASE_URL;
const baseURL = (configuredBaseUrl || (import.meta.env.DEV ? 'http://localhost:8000' : '')).replace(/\/+$/, '');

export const api = axios.create({
    baseURL: `${baseURL}/api`,
    headers: {
        Accept: 'application/json',
    },
});

api.interceptors.request.use((config) => {
    if (!baseURL) {
        throw new Error('Set VITE_API_BASE_URL to the deployed Laravel backend URL.');
    }

    const token = localStorage.getItem(tokenKey);
    if (token) {
        config.headers.Authorization = `Bearer ${token}`;
    }

    return config;
});

export function saveToken(token) {
    localStorage.setItem(tokenKey, token);
}

export function clearToken() {
    localStorage.removeItem(tokenKey);
}

export function hasToken() {
    return Boolean(localStorage.getItem(tokenKey));
}

export async function currentUser() {
    if (!hasToken()) {
        return null;
    }

    try {
        const { data } = await api.get('/user');
        return data.user;
    } catch (error) {
        if (error.response?.status === 401) {
            clearToken();
            return null;
        }

        throw error;
    }
}
