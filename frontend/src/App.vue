<script setup>
import { computed, onMounted, ref, shallowRef } from 'vue';
import AdminBookings from '../../resources/js/Pages/Admin/Bookings/Index.vue';
import AdminCustomers from '../../resources/js/Pages/Admin/Customers/Index.vue';
import AdminDashboard from '../../resources/js/Pages/AdminDashboard.vue';
import BookingCreate from '../../resources/js/Pages/Customer/BookingCreate.vue';
import CustomerCourts from '../../resources/js/Pages/Customer/Courts.vue';
import CustomerBookings from '../../resources/js/Pages/Customer/MyBookings.vue';
import CustomerDashboard from '../../resources/js/Pages/CustomerDashboard.vue';
import CourtCreate from '../../resources/js/Pages/Courts/Create.vue';
import CourtEdit from '../../resources/js/Pages/Courts/Edit.vue';
import CourtIndex from '../../resources/js/Pages/Courts/Index.vue';
import CourtShow from '../../resources/js/Pages/Courts/Show.vue';
import Login from '../../resources/js/Pages/Login.vue';
import Register from '../../resources/js/Pages/Register.vue';
import { api, currentUser } from './api.js';
import { page, setPageProps } from './inertia-compat.js';
import { navigation, setNavigationHandler, visit } from './navigation.js';
import '../../resources/css/app.css';

const component = shallowRef(null);
const componentProps = ref({});
const loading = ref(true);
const loadError = ref('');
const authenticatedUser = computed(() => page.props.auth.user);

const errorMessage = computed(() => loadError.value);

function routeFor(path) {
    if (path === '/login') return { component: Login, public: true };
    if (path === '/register') return { component: Register, public: true };
    if (path === '/admindashboard') return { component: AdminDashboard, endpoint: '/admin/dashboard', admin: true };
    if (path === '/customerdashboard') return { component: CustomerDashboard, customer: true };
    if (path === '/courts') return { component: CourtIndex, endpoint: '/admin/courts', prop: 'courts', admin: true };
    if (path === '/courts/create') return { component: CourtCreate, admin: true };
    if (path === '/bookings') return { component: AdminBookings, endpoint: '/admin/bookings', prop: 'bookings', admin: true };
    if (path === '/customers') return { component: AdminCustomers, endpoint: '/admin/customers', prop: 'customers', admin: true };
    if (path === '/customer/courts') return { component: CustomerCourts, endpoint: '/customer/courts', prop: 'courts', customer: true };
    if (path === '/my-bookings') return { component: CustomerBookings, endpoint: '/customer/bookings', prop: 'bookings', customer: true };

    const bookingMatch = path.match(/^\/courts\/(\d+)\/book$/);
    if (bookingMatch) {
        return {
            component: BookingCreate,
            endpoint: `/customer/courts/${bookingMatch[1]}`,
            customer: true,
        };
    }

    const editMatch = path.match(/^\/courts\/(\d+)\/edit$/);
    if (editMatch) {
        return {
            component: CourtEdit,
            endpoint: `/admin/courts/${editMatch[1]}`,
            admin: true,
        };
    }

    const showMatch = path.match(/^\/courts\/(\d+)$/);
    if (showMatch) {
        return {
            component: CourtShow,
            endpoint: `/admin/courts/${showMatch[1]}`,
            admin: true,
        };
    }

    return null;
}

async function loadRoute() {
    loading.value = true;
    loadError.value = '';

    let path = navigation.path;
    if (path === '/') {
        await visit('/login', true);
        return;
    }

    try {
        const route = routeFor(path);
        if (!route) {
            await visit('/login', true);
            return;
        }

        if (!route.public && !authenticatedUser.value) {
            await visit('/login', true);
            return;
        }

        if (route.public && authenticatedUser.value) {
            await visit(authenticatedUser.value.is_admin ? '/admindashboard' : '/customerdashboard', true);
            return;
        }

        if (route.admin && !authenticatedUser.value.is_admin) {
            throw new Error('You do not have permission to access this page.');
        }

        if (route.customer && authenticatedUser.value.is_admin) {
            throw new Error('You do not have permission to access this page.');
        }

        component.value = route.component;
        componentProps.value = route.endpoint
            ? await api.get(route.endpoint).then(({ data }) => route.prop ? { [route.prop]: data[route.prop] } : data)
            : route.customer ? { customerName: authenticatedUser.value.name } : {};
        setPageProps({ auth: { user: authenticatedUser.value }, flash: page.props.flash });
    } catch (error) {
        if (error.response?.status === 401) {
            authenticatedUser.value = null;
            setPageProps({ auth: { user: null }, flash: {} });
            await visit('/login', true);
            return;
        }

        loadError.value = error.response?.data?.message || error.message || 'Unable to load this page.';
    } finally {
        loading.value = false;
    }
}

onMounted(async () => {
    try {
        const user = await currentUser();
        setPageProps({ auth: { user }, flash: {} });
        setNavigationHandler(loadRoute);
        await loadRoute();
    } catch (error) {
        loadError.value = error.message || 'Unable to connect to the backend.';
        loading.value = false;
    }
});

</script>

<template>
    <main v-if="loading" class="flex min-h-screen items-center justify-center bg-slate-50 text-slate-600">
        Loading Pickleball Club…
    </main>
    <main v-else-if="errorMessage" class="flex min-h-screen items-center justify-center bg-slate-50 px-4">
        <section class="max-w-lg rounded-2xl bg-white p-8 shadow">
            <h1 class="text-xl font-bold text-slate-900">Unable to open the app</h1>
            <p class="mt-3 text-slate-600">{{ errorMessage }}</p>
            <button class="mt-5 rounded-lg bg-emerald-700 px-4 py-2 font-semibold text-white" @click="loadRoute">
                Try again
            </button>
        </section>
    </main>
    <div v-else>
        <div
            v-if="page.props.flash?.error"
            role="alert"
            class="fixed right-4 top-4 z-50 max-w-md rounded-xl border border-rose-200 bg-white px-4 py-3 text-sm font-medium text-rose-800 shadow-lg"
        >
            {{ page.props.flash.error }}
        </div>
        <component :is="component" v-bind="componentProps" />
    </div>
</template>
