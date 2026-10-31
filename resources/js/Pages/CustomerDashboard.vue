<script setup>
import { Head, Link, router } from '@inertiajs/vue3';

defineProps({
    customerName: {
        type: String,
        default: 'Customer',
    },
});

function logout() {
    router.post('/logout');
}
</script>

<template>
    <Head title="Customer Dashboard" />

    <div class="min-h-screen bg-gray-100 md:flex">
        <!-- Sidebar -->
        <aside class="w-full bg-green-900 p-6 text-white md:min-h-screen md:w-64">
            <h1 class="mb-2 text-xl font-bold">
                Pickleball Club
            </h1>

            <p class="mb-8 text-sm text-green-200">
                Customer Portal
            </p>

            <nav class="space-y-2">
                <Link
                    href="/customerdashboard"
                    class="block rounded-lg bg-green-700 px-4 py-3"
                >
                    Dashboard
                </Link>

                <Link
                    href="/customer/courts"
                    class="block rounded-lg px-4 py-3 hover:bg-green-800"
               > 
                     Available Courts
                </Link>

                <Link
                    href="/my-bookings"
                    class="block rounded-lg px-4 py-3 hover:bg-green-800"
                >
                    My Bookings
                </Link>

                <Link
                    href="/logout"
                    method="post"
                    as="button"
                    class="block w-full rounded-lg px-4 py-3 text-left hover:bg-green-800"
                >
                    Logout
                </Link>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="min-w-0 flex-1 p-6 md:p-8">
            <header class="mb-8">
                <h2 class="text-3xl font-bold text-gray-800">
                    Customer Dashboard
                </h2>

                <p class="mt-2 text-gray-500">
                    Welcome, {{ customerName }}! Manage your pickleball court bookings here.
                </p>
            </header>

            <!-- Customer Options -->
            <section class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">
                <!-- Available Courts -->
                <div class="rounded-xl bg-white p-5 shadow">
                    <p class="text-sm text-gray-500">
                        Find a Court
                    </p>

                    <h3 class="mt-3 text-xl font-bold text-green-800">
                        Available Courts
                    </h3>

                    <p class="mt-2 text-sm text-gray-500">
                        Explore available pickleball courts and choose where you want to play.
                    </p>

                    <Link
                       href="/customer/courts"
                     class="rounded-lg bg-green-700 px-4 py-2 font-semibold text-white hover:bg-green-800"
                    >
                     View Courts
                    </Link>
                </div>

                <!-- My Bookings -->
                <div class="rounded-xl bg-white p-5 shadow">
                    <p class="text-sm text-gray-500">
                        Your Reservations
                    </p>

                    <h3 class="mt-3 text-xl font-bold text-blue-700">
                        My Bookings
                    </h3>

                    <p class="mt-2 text-sm text-gray-500">
                        Check your reservations and review your booking details.
                    </p>

                    <Link
                        href="/my-bookings"
                        class="mt-5 inline-block rounded-lg bg-green-700 px-4 py-3 font-semibold text-white hover:bg-green-800"
                    >
                        View My Bookings
                    </Link>
                </div>

                <!-- My Account -->
                <div class="rounded-xl bg-white p-5 shadow">
                    <p class="text-sm text-gray-500">
                        Account Information
                    </p>

                    <h3 class="mt-3 text-xl font-bold text-purple-700">
                        My Account
                    </h3>

                    <p class="mt-2 text-sm text-gray-500">
                        You are currently signed in as:
                    </p>

                    <p class="mt-3 break-words font-semibold text-gray-800">
                        {{ customerName }}
                    </p>
                </div>
            </section>

            <!-- Welcome Information -->
            <section class="mt-8 rounded-xl bg-white p-6 shadow">
                <h3 class="text-xl font-bold text-gray-800">
                    Welcome to Pickleball Club!
                </h3>

                <p class="mt-3 leading-6 text-gray-600">
                    Book your preferred pickleball court, manage your reservations,
                    and get ready for your next game.
                </p>

                <Link
                    href="/courts"
                    class="mt-5 inline-block rounded-lg bg-green-700 px-5 py-3 font-semibold text-white hover:bg-green-800"
                >
                    Book a Court
                </Link>
            </section>
        </main>
    </div>
</template>