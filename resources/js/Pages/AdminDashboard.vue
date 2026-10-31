<script setup>
import { Head, Link } from '@inertiajs/vue3'

defineProps({
    stats: {
        type: Object,
        required: true,
    },
    recentBookings: {
        type: Array,
        default: () => [],
    },
})

const formatCurrency = (amount) => {
    return new Intl.NumberFormat('en-PH', {
        style: 'currency',
        currency: 'PHP',
    }).format(amount ?? 0)
}
</script>

<template>
    <Head title="Admin Dashboard" />

    <div class="min-h-screen bg-gray-100 md:flex">
        <!-- Sidebar -->
        <aside class="w-full bg-green-900 p-6 text-white md:min-h-screen md:w-64">
            <h1 class="mb-8 text-xl font-bold">
                Pickleball Admin
            </h1>

            <nav class="space-y-2">
                <Link
                    href="/dashboard"
                    class="block rounded-lg bg-green-700 px-4 py-3"
                >
                    Dashboard
                </Link>

                <Link
                    href="/courts"
                    class="block rounded-lg px-4 py-3 hover:bg-green-800"
                >
                    Court Management
                </Link>

                <Link
                    href="/bookings"
                    class="block rounded-lg px-4 py-3 hover:bg-green-800"
                >
                    Booking Management
                </Link>

                <Link
                    href="/customers"
                    class="block rounded-lg px-4 py-3 hover:bg-green-800"
                >
                    Customer Management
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
        <main class="flex-1 p-6 md:p-8">
            <header class="mb-8">
                <h2 class="text-3xl font-bold text-gray-800">
                    Admin Dashboard
                </h2>

                <p class="mt-2 text-gray-500">
                    Welcome to your Pickleball Court Management System.
                </p>
            </header>

            <!-- Statistics -->
            <section class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-5">
                <div class="rounded-xl bg-white p-5 shadow">
                    <p class="text-sm text-gray-500">Total Courts</p>
                    <p class="mt-3 text-3xl font-bold text-green-800">
                        {{ stats.totalCourts }}
                    </p>
                </div>

                <div class="rounded-xl bg-white p-5 shadow">
                    <p class="text-sm text-gray-500">Active Courts</p>
                    <p class="mt-3 text-3xl font-bold text-green-800">
                        {{ stats.activeCourts }}
                    </p>
                </div>

                <div class="rounded-xl bg-white p-5 shadow">
                    <p class="text-sm text-gray-500">Today's Bookings</p>
                    <p class="mt-3 text-3xl font-bold text-blue-700">
                        {{ stats.todayBookings }}
                    </p>
                </div>

                <div class="rounded-xl bg-white p-5 shadow">
                    <p class="text-sm text-gray-500">Total Customers</p>
                    <p class="mt-3 text-3xl font-bold text-purple-700">
                        {{ stats.totalCustomers }}
                    </p>
                </div>

                <div class="rounded-xl bg-white p-5 shadow">
                    <p class="text-sm text-gray-500">Total Revenue</p>
                    <p class="mt-3 text-2xl font-bold text-emerald-700">
                        {{ formatCurrency(stats.totalRevenue) }}
                    </p>
                </div>
            </section>

            <!-- Recent Bookings -->
            <section class="mt-8 overflow-hidden rounded-xl bg-white shadow">
                <div class="border-b p-5">
                    <h3 class="text-xl font-bold text-gray-800">
                        Recent Bookings
                    </h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-gray-50 text-gray-600">
                            <tr>
                                <th class="p-4">Customer</th>
                                <th class="p-4">Court</th>
                                <th class="p-4">Date</th>
                                <th class="p-4">Time</th>
                                <th class="p-4">Status</th>
                                <th class="p-4">Amount</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr
                                v-for="booking in recentBookings"
                                :key="booking.id"
                                class="border-t"
                            >
                                <td class="p-4">{{ booking.customer }}</td>
                                <td class="p-4">{{ booking.court }}</td>
                                <td class="p-4">{{ booking.date }}</td>
                                <td class="p-4">{{ booking.time }}</td>
                                <td class="p-4">
                                    <span class="rounded-full bg-gray-100 px-3 py-1">
                                        {{ booking.status }}
                                    </span>
                                </td>
                                <td class="p-4">
                                    {{ formatCurrency(booking.amount) }}
                                </td>
                            </tr>

                            <tr v-if="recentBookings.length === 0">
                                <td
                                    colspan="6"
                                    class="p-8 text-center text-gray-500"
                                >
                                    No bookings found yet.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
</template>