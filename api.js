// api.js - Implementasi sesuai konsep Modul 3
// Menggunakan Google Books API (public) untuk menampilkan buku bertema kesehatan
// Ditambahkan authentication dan dashboard functionality

/**
 * Endpoint yang digunakan:
 * GET https://www.googleapis.com/books/v1/volumes?q=healthy&maxResults=6
 * Response shape: { kind, totalItems, items: [ { id, volumeInfo: { title, authors, description, imageLinks, infoLink } } ] }
 *
 * Konsep yang diimplementasikan:
 * - async/await untuk operasi asynchronous
 * - try/catch untuk error handling
 * - Fetch API dengan method GET dan POST
 * - Tampilan hasil di UI (tidak di console)
 * - JWT token management
 * - Authentication state management
 */

// Base API URL
const BASE_URL = 'http://127.0.0.1:8000/api';

// Google Books API
const BOOKS_API = {
    endpoint: 'https://www.googleapis.com/books/v1/volumes',
    params: {
        q: 'healthy',
        maxResults: '6'
    }
};

// Kategori untuk tampilan
const WELLNESS_CATEGORIES = {
    1: { title: 'Mindfulness', icon: '🧘‍♀️', color: 'emerald' },
    2: { title: 'Nutrition', icon: '🥗', color: 'green' },
    3: { title: 'Fitness', icon: '💪', color: 'teal' },
    4: { title: 'Wellness', icon: '🌿', color: 'lime' }
};

// Helpers
function escapeHtml(str = '') {
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function truncate(str = '', n = 200) {
    if (!str) return '';
    str = str.replace(/\s+/g, ' ').trim();
    if (str.length <= n) return str;
    return str.slice(0, n - 1).trim() + '…';
}

// Build a book card
function createBookCard(item) {
    const info = item.volumeInfo || {};
    const category = WELLNESS_CATEGORIES[(Math.floor(Math.random() * 4) + 1)];
    const title = escapeHtml(info.title || 'Untitled');
    const authors = Array.isArray(info.authors) ? escapeHtml(info.authors.join(', ')) : 'Unknown';
    const description = escapeHtml(truncate(info.description || '', 220));
    const thumbnail = info.imageLinks && (info.imageLinks.thumbnail || info.imageLinks.smallThumbnail);
    const link = info.infoLink || '#';

    return `
        <article class="bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300 overflow-hidden">
            <div class="p-4 md:p-6">
                <div class="flex gap-4">
                    ${thumbnail ? `<img src="${thumbnail}" alt="${title}" class="w-28 h-36 object-cover rounded">` : ''}
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-2">
                            <span class="text-2xl" role="img" aria-label="${category.title}">${category.icon}</span>
                            <span class="bg-${category.color}-100 text-${category.color}-800 text-sm px-3 py-1 rounded-full">${category.title}</span>
                        </div>
                        <h3 class="text-lg font-semibold text-${category.color}-800">${title}</h3>
                        <p class="text-sm text-gray-500 mb-2">By ${authors}</p>
                        <p class="text-gray-600 mb-4 line-clamp-4">${description || 'No description available.'}</p>
                        <div class="flex justify-between items-center">
                            <a href="${link}" target="_blank" class="px-3 py-2 bg-${category.color}-600 text-white rounded-lg hover:bg-${category.color}-700">View on Google Books</a>
                            <button onclick="shareBook('${escapeHtml(title)}','${escapeHtml(authors)}','${escapeHtml(link)}')" class="px-3 py-2 border rounded">Share</button>
                        </div>
                    </div>
                </div>
            </div>
        </article>
    `;
}

// Fetch books and render
async function fetchWellnessArticles() {
    const statusEl = document.getElementById('loading-status');
    const container = document.getElementById('wellness-content');
    if (!statusEl || !container) return;

    try {
        statusEl.innerHTML = '<span class="spinner"></span> Loading wellness books...';
        container.innerHTML = '';

        const url = new URL(BOOKS_API.endpoint);
        Object.entries(BOOKS_API.params).forEach(([k, v]) => url.searchParams.append(k, v));

        const res = await fetch(url.toString(), { method: 'GET', headers: { 'Accept': 'application/json' } });
        if (!res.ok) throw new Error('Network response was not ok: ' + res.status);

        const data = await res.json();
        if (!data || !Array.isArray(data.items)) throw new Error('Invalid response format from Google Books API');

        const items = data.items.slice(0, Number(BOOKS_API.params.maxResults || 6));
        if (items.length === 0) {
            container.innerHTML = '<div class="p-6 text-center text-gray-600">No books found.</div>';
        } else {
            container.innerHTML = items.map(createBookCard).join('');
        }

        statusEl.textContent = '';
    } catch (err) {
        console.error('Failed to load books:', err);
        statusEl.innerHTML = `
            <div class="text-red-600 bg-red-50 p-4 rounded-lg">
                <p class="font-semibold">Failed to load books</p>
                <p class="text-sm mt-1">${escapeHtml(err.message || 'Please try again later')}</p>
                <button onclick="fetchWellnessArticles()" class="mt-3 px-4 py-2 bg-red-600 text-white rounded-lg">Try Again</button>
            </div>
        `;
    }
}

// Share helper
function shareBook(title, authors, link) {
    const text = `${title} — ${authors}\n${link}`;
    if (navigator.share) {
        navigator.share({ title: 'Wellness Book', text, url: link }).catch(() => navigator.clipboard.writeText(text));
    } else if (navigator.clipboard) {
        navigator.clipboard.writeText(text).then(() => alert('Book info copied to clipboard'));
    } else {
        alert(text);
    }
}

// Auto refresh every 10 minutes (optional)
setInterval(fetchWellnessArticles, 10 * 60 * 1000);

// Authentication Functions
function getToken() {
    return localStorage.getItem('auth_token');
}

function setToken(token) {
    localStorage.setItem('auth_token', token);
}

function removeToken() {
    localStorage.removeItem('auth_token');
}

function isAuthenticated() {
    return !!getToken();
}

async function apiRequest(endpoint, options = {}) {
    const url = `${BASE_URL}${endpoint}`;
    const token = getToken();

    const defaultHeaders = {
        'Content-Type': 'application/json',
        'Accept': 'application/json'
    };

    if (token) {
        defaultHeaders['Authorization'] = `Bearer ${token}`;
    }

    const config = {
        ...options,
        headers: {
            ...defaultHeaders,
            ...options.headers
        }
    };

    const response = await fetch(url, config);
    if (!response.ok) {
        throw new Error(`HTTP error! status: ${response.status}`);
    }
    return await response.json();
}

async function login(email, password) {
    try {
        const data = await apiRequest('/login', {
            method: 'POST',
            body: JSON.stringify({ email, password })
        });

        if (data.token) {
            setToken(data.token);
            return data;
        } else {
            throw new Error('Login failed: No token received');
        }
    } catch (error) {
        console.error('Login error:', error);
        throw error;
    }
}

async function logout() {
    try {
        removeToken();
        updateAuthUI();
    } catch (error) {
        console.error('Logout error:', error);
    }
}

async function getUser() {
    try {
        return await apiRequest('/me');
    } catch (error) {
        console.error('Get user error:', error);
        throw error;
    }
}

async function getDashboard() {
    try {
        return await apiRequest('/dashboard');
    } catch (error) {
        console.error('Get dashboard error:', error);
        throw error;
    }
}

async function getArticles() {
    try {
        return await apiRequest('/dashboard/articles');
    } catch (error) {
        console.error('Get articles error:', error);
        throw error;
    }
}

async function getServices() {
    try {
        return await apiRequest('/services');
    } catch (error) {
        console.error('Get services error:', error);
        throw error;
    }
}

// UI Update Functions
function updateAuthUI() {
    const loginForm = document.getElementById('login-form');
    const showLoginBtn = document.getElementById('show-login-btn');
    const userInfo = document.getElementById('user-info');
    const userName = document.getElementById('user-name');
    const dashboardSection = document.getElementById('dashboard-section');
    const wellnessArticles = document.getElementById('wellness-articles');

    if (isAuthenticated()) {
        loginForm.classList.add('hidden');
        showLoginBtn.classList.add('hidden');
        userInfo.classList.remove('hidden');
        dashboardSection.classList.remove('hidden');
        wellnessArticles.classList.add('hidden');

        // Load user data and dashboard
        loadUserData();
        loadDashboard();
    } else {
        loginForm.classList.add('hidden');
        showLoginBtn.classList.remove('hidden');
        userInfo.classList.add('hidden');
        dashboardSection.classList.add('hidden');
        wellnessArticles.classList.remove('hidden');
    }
}

async function loadUserData() {
    try {
        const user = await getUser();
        document.getElementById('user-name').textContent = user.name || user.email;
    } catch (error) {
        console.error('Failed to load user data:', error);
    }
}

async function loadDashboard() {
    try {
        const dashboard = await getDashboard();

        // Update stats
        document.getElementById('articles-count').textContent = dashboard.articlesCount || 0;
        document.getElementById('services-count').textContent = dashboard.servicesCount || 0;
        document.getElementById('bookings-count').textContent = dashboard.bookingsCount || 0;
        document.getElementById('users-count').textContent = dashboard.usersCount || 0;

        // Load recent articles
        loadRecentArticles();

        // Load services
        loadServices();

    } catch (error) {
        console.error('Failed to load dashboard:', error);
    }
}

async function loadRecentArticles() {
    try {
        const articles = await getArticles();
        const recentArticlesEl = document.getElementById('recent-articles');

        if (articles && articles.length > 0) {
            const recentArticles = articles.slice(0, 5);
            recentArticlesEl.innerHTML = recentArticles.map(article => `
                <div class="p-4 border-b border-gray-200">
                    <h4 class="font-semibold text-green-700">${escapeHtml(article.title)}</h4>
                    <p class="text-sm text-gray-600 mt-1">${escapeHtml(truncate(article.content, 100))}</p>
                    <small class="text-gray-500">${new Date(article.created_at).toLocaleDateString()}</small>
                </div>
            `).join('');
        } else {
            recentArticlesEl.innerHTML = '<div class="p-4 text-gray-600">No articles yet.</div>';
        }
    } catch (error) {
        console.error('Failed to load recent articles:', error);
        document.getElementById('recent-articles').innerHTML = '<div class="p-4 text-red-600">Failed to load articles.</div>';
    }
}

async function loadServices() {
    try {
        const services = await getServices();
        const servicesListEl = document.getElementById('services-list');

        if (services && services.length > 0) {
            servicesListEl.innerHTML = services.map(service => `
                <div class="bg-white p-4 rounded-lg shadow-md">
                    <h4 class="font-semibold text-green-700">${escapeHtml(service.name)}</h4>
                    <p class="text-sm text-gray-600 mt-1">${escapeHtml(truncate(service.description, 150))}</p>
                    <p class="text-lg font-bold text-green-600 mt-2">$${service.price}</p>
                </div>
            `).join('');
        } else {
            servicesListEl.innerHTML = '<div class="col-span-full text-center text-gray-600">No services available.</div>';
        }
    } catch (error) {
        console.error('Failed to load services:', error);
        document.getElementById('services-list').innerHTML = '<div class="col-span-full text-center text-red-600">Failed to load services.</div>';
    }
}

// Event Listeners
document.addEventListener('DOMContentLoaded', function() {
    // Initialize auth UI
    updateAuthUI();

    // Login form toggle
    document.getElementById('show-login-btn').addEventListener('click', function() {
        document.getElementById('login-form').classList.remove('hidden');
        document.getElementById('show-login-btn').classList.add('hidden');
    });

    // Login form submission
    document.getElementById('login-btn').addEventListener('click', async function() {
        const email = document.getElementById('login-email').value;
        const password = document.getElementById('login-password').value;

        if (!email || !password) {
            alert('Please enter both email and password');
            return;
        }

        try {
            await login(email, password);
            updateAuthUI();
            document.getElementById('login-email').value = '';
            document.getElementById('login-password').value = '';
        } catch (error) {
            alert('Login failed: ' + error.message);
        }
    });

    // Logout
    document.getElementById('logout-btn').addEventListener('click', logout);

    // Load wellness articles
    fetchWellnessArticles();
});
