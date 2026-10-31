<script setup>
import { Head, Link, router } from '@inertiajs/vue3'

defineProps({
    customers: {
        type: Array,
        default: () => [],
    },
})

function logout() {
    router.post('/logout')
}

function formatDate(date) {
    if (!date) return '—'

    return new Date(date).toLocaleDateString('en-PH', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
    })
}
</script>

<template>
    <Head title="Customer Management" />

    <div class="min-h-screen bg-gray-100 md:flex">
        <!-- Sidebar: Matches Admin Dashboard -->
        <aside
            class="w-full bg-green-900 p-6 text-white md:min-h-screen md:w-64"
        >
            <h1 class="mb-8 text-xl font-bold">
                Pickleball Admin
            </h1>

            <nav class="space-y-2">
                <Link
                    href="/admindashboard"
                    class="block rounded-lg px-4 py-3 hover:bg-green-800"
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
                    class="block rounded-lg bg-green-700 px-4 py-3"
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
        <main class="min-w-0 flex-1 p-6 md:p-8">
            <!-- Page Header -->
            <header class="mb-8">
                <h2 class="text-3xl font-bold text-gray-800">
                    Customer Management
                </h2>

                <p class="mt-2 text-gray-500">
                    View and manage registered customer accounts.
                </p>
            </header>

            <!-- Customer Statistics -->
            <section
                class="mb-8 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3"
            >
                <div class="rounded-xl bg-white p-5 shadow">
                    <p class="text-sm text-gray-500">
                        Total Customers
                    </p>

                    <p class="mt-3 text-3xl font-bold text-purple-700">
                        {{ customers.length }}
                    </p>
                </div>

                <div class="rounded-xl bg-white p-5 shadow">
                    <p class="text-sm text-gray-500">
                        Registered Accounts
                    </p>

                    <p class="mt-3 text-3xl font-bold text-green-800">
                        {{ customers.length }}
                    </p>
                </div>

                <div class="rounded-xl bg-white p-5 shadow">
                    <p class="text-sm text-gray-500">
                        Account Management
                    </p>

                    <p class="mt-3 text-lg font-bold text-blue-700">
                        Customer Directory
                    </p>

                    <p class="mt-1 text-sm text-gray-500">
                        View customer information below.
                    </p>
                </div>
            </section>

            <!-- Customer Table -->
            <section class="overflow-hidden rounded-xl bg-white shadow">
                <div class="border-b p-5">
                    <h3 class="text-xl font-bold text-gray-800">
                        Registered Customers
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        List of customer accounts in the system.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-gray-50 text-gray-600">
                            <tr>
                                <th class="p-4">ID</th>
                                <th class="p-4">Customer Name</th>
                                <th class="p-4">Email Address</th>
                                <th class="p-4">Registration Date</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr
                                v-for="customer in customers"
                                :key="customer.id"
                                class="border-t hover:bg-gray-50"
                            >
                                <td class="p-4">
                                    {{ customer.id }}
                                </td>

                                <td class="p-4 font-medium text-gray-800">
                                    {{ customer.name }}
                                </td>

                                <td class="p-4 text-gray-600">
                                    {{ customer.email }}
                                </td>

                                <td class="p-4 text-gray-600">
                                    {{ formatDate(customer.created_at) }}
                                </td>
                            </tr>

                            <tr v-if="customers.length === 0">
                                <td
                                    colspan="4"
                                    class="p-8 text-center text-gray-500"
                                >
                                    No registered customers found.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
</template>