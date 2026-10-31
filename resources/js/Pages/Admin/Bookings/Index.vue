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
const errorMessage = computed(() => page.props.flash?.error)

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

const formatTime = (time) => {
    if (!time) return '—'

    const [hours, minutes] = time.split(':').map(Number)
    const date = new Date()
    date.setHours(hours, minutes, 0, 0)

    return date.toLocaleTimeString('en-PH', {
        hour: 'numeric',
        minute: '2-digit',
    })
}

const approveBooking = (id) => {
    if (confirm('Are you sure you want to approve this booking?')) {
        router.patch(`/bookings/${id}/approve`)
    }
}

const rejectBooking = (id) => {
    if (confirm('Are you sure you want to reject this booking?')) {
        router.patch(`/bookings/${id}/reject`)
    }
}

const statusClass = (status) => {
    switch (status) {
        case 'approved':
            return 'bg-green-100 text-green-800'
        case 'rejected':
            return 'bg-red-100 text-red-800'
        case 'cancelled':
            return 'bg-gray-200 text-gray-700'
        default:
            return 'bg-yellow-100 text-yellow-800'
    }
}
</script>

<template>
    <Head title="Booking Management" />

    <div class="min-h-screen bg-gray-100 md:flex">
        <!-- Admin Sidebar -->
        <aside class="w-full bg-green-900 p-6 text-white md:min-h-screen md:w-64">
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
                    class="block rounded-lg bg-green-700 px-4 py-3"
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
        <main class="min-w-0 flex-1 p-6 md:p-8">
            <header class="mb-8">
                <h2 class="text-3xl font-bold text-gray-800">
                    Booking Management
                </h2>

                <p class="mt-2 text-gray-500">
                    Review and manage customer court bookings.
                </p>
            </header>

            <div
                v-if="successMessage"
                class="mb-5 rounded-lg bg-green-100 p-4 text-green-800"
            >
                {{ successMessage }}
            </div>

            <div
                v-if="errorMessage"
                class="mb-5 rounded-lg bg-red-100 p-4 text-red-800"
            >
                {{ errorMessage }}
            </div>

            <section class="overflow-hidden rounded-xl bg-white shadow">
                <div class="flex items-center justify-between border-b p-5">
                    <h3 class="text-xl font-bold text-gray-800">
                        All Bookings
                    </h3>

                    <span class="rounded-full bg-green-100 px-3 py-1 text-sm font-semibold text-green-800">
                        {{ bookings.length }} total
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-green-900 text-white">
                            <tr>
                                <th class="p-4">Customer</th>
                                <th class="p-4">Court</th>
                                <th class="p-4">Date</th>
                                <th class="p-4">Time</th>
                                <th class="p-4">Amount</th>
                                <th class="p-4">Payment</th>
                                <th class="p-4">Status</th>
                                <th class="p-4">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr
                                v-for="booking in bookings"
                                :key="booking.id"
                                class="border-t hover:bg-gray-50"
                            >
                                <td class="p-4 font-medium text-gray-800">
                                    {{ booking.customer }}
                                </td>

                                <td class="p-4">
                                    {{ booking.court }}
                                </td>

                                <td class="p-4">
                                    {{ formatDate(booking.booking_date) }}
                                </td>

                                <td class="whitespace-nowrap p-4">
                                    {{ formatTime(booking.start_time) }}
                                    –
                                    {{ formatTime(booking.end_time) }}
                                </td>

                                <td class="whitespace-nowrap p-4">
                                    {{ formatCurrency(booking.total_amount) }}
                                </td>

                                <td class="p-4 capitalize">
                                    {{ booking.payment_status ?? 'unpaid' }}
                                </td>

                                <td class="p-4">
                                    <span
                                        class="rounded-full px-3 py-1 text-xs font-semibold capitalize"
                                        :class="statusClass(booking.status)"
                                    >
                                        {{ booking.status }}
                                    </span>
                                </td>

                                <td class="p-4">
                                    <div
                                        v-if="booking.status === 'pending'"
                                        class="flex gap-2"
                                    >
                                        <button
                                            type="button"
                                            class="rounded bg-green-600 px-3 py-2 text-xs font-semibold text-white hover:bg-green-700"
                                            @click="approveBooking(booking.id)"
                                        >
                                            Approve
                                        </button>

                                        <button
                                            type="button"
                                            class="rounded bg-red-600 px-3 py-2 text-xs font-semibold text-white hover:bg-red-700"
                                            @click="rejectBooking(booking.id)"
                                        >
                                            Reject
                                        </button>
                                    </div>

                                    <span
                                        v-else
                                        class="text-gray-400"
                                    >
                                        No actions
                                    </span>
                                </td>
                            </tr>

                            <tr v-if="bookings.length === 0">
                                <td
                                    colspan="8"
                                    class="p-10 text-center text-gray-500"
                                >
                                    No bookings have been submitted yet.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
</template>