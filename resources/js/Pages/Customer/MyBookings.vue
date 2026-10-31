<script setup>
import { Head, Link, router, usePage } from '@inertiajs/vue3'
import { computed } from 'vue'

defineProps({
    bookings: {
        type: Array,
        default: () => [],
    },
})

const page = usePage()
const successMessage = computed(() => page.props.flash?.success)

function logout() {
    router.post('/logout')
}

const formatCurrency = (amount) => {
    return new Intl.NumberFormat('en-PH', {
        style: 'currency',
        currency: 'PHP',
    }).format(Number(amount ?? 0))
}

const formatDate = (date) => {
    if (!date) return '—'

    return new Date(`${date}T00:00:00`).toLocaleDateString('en-PH', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
    })
}
</script>

<template>
    <Head title="My Bookings" />

    <div class="min-h-screen bg-gray-100 md:flex">
        <!-- Sidebar: Same design as Customer Dashboard -->
        <aside
            class="w-full bg-green-900 p-6 text-white md:min-h-screen md:w-64"
        >
            <h1 class="mb-2 text-xl font-bold">
                Pickleball Club
            </h1>

            <p class="mb-8 text-sm text-green-200">
                Customer Portal
            </p>

            <nav class="space-y-2">
                <Link
                    href="/customerdashboard"
                    class="block rounded-lg px-4 py-3 hover:bg-green-800"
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
                    class="block rounded-lg bg-green-700 px-4 py-3"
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
            <!-- Page Header -->
            <header
                class="mb-8 flex flex-wrap items-center justify-between gap-4"
            >
                <div>
                    <h2 class="text-3xl font-bold text-gray-800">
                        My Bookings
                    </h2>

                    <p class="mt-2 text-gray-500">
                        View your pickleball court booking requests.
                    </p>
                </div>

                <Link
                    href="/customer/courts"
                    class="rounded-lg bg-green-700 px-5 py-3 font-semibold text-white hover:bg-green-800"
                >
                    Book a Court
                </Link>
            </header>

            <!-- Success Message -->
            <div
                v-if="successMessage"
                class="mb-6 rounded-lg bg-green-100 p-4 text-green-800"
            >
                {{ successMessage }}
            </div>

            <!-- Booking Table -->
            <section class="overflow-hidden rounded-xl bg-white shadow">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-green-900 text-white">
                            <tr>
                                <th class="p-4">Court</th>
                                <th class="p-4">Date</th>
                                <th class="p-4">Start Time</th>
                                <th class="p-4">End Time</th>
                                <th class="p-4">Total Amount</th>
                                <th class="p-4">Status</th>
                                <th class="p-4">Payment</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr
                                v-for="booking in bookings"
                                :key="booking.id"
                                class="border-t hover:bg-gray-50"
                            >
                                <td class="p-4 font-medium text-gray-800">
                                    {{ booking.court?.name ?? 'Court unavailable' }}
                                </td>

                                <td class="p-4">
                                    {{ formatDate(booking.booking_date) }}
                                </td>

                                <td class="p-4">
                                    {{ booking.start_time }}
                                </td>

                                <td class="p-4">
                                    {{ booking.end_time }}
                                </td>

                                <td class="p-4">
                                    {{ formatCurrency(booking.total_amount) }}
                                </td>

                                <!-- Booking Status -->
                                <td class="p-4">
                                    <span
                                        class="inline-block rounded-full px-3 py-1 text-xs font-semibold"
                                        :class="{
                                            'bg-yellow-100 text-yellow-800': booking.status === 'pending',
                                            'bg-green-100 text-green-800': booking.status === 'approved',
                                            'bg-red-100 text-red-800': ['rejected', 'cancelled'].includes(booking.status),
                                        }"
                                    >
                                        {{ booking.status }}
                                    </span>
                                </td>

                                <!-- Payment Status -->
                                <td class="p-4">
                                    {{ booking.payment_status ?? 'Unpaid' }}
                                </td>
                            </tr>

                            <!-- Empty Booking List -->
                            <tr v-if="bookings.length === 0">
                                <td
                                    colspan="7"
                                    class="p-8 text-center text-gray-500"
                                >
                                    You haven't made any bookings yet.

                                    <div class="mt-4">
                                        <Link
                                            href="/customer/courts"
                                            class="font-semibold text-green-700 hover:underline"
                                        >
                                            Browse Available Courts
                                        </Link>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
</template>