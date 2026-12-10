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
            return 'bg-emerald-50 text-emerald-700 ring-emerald-600/20'
        case 'rejected':
            return 'bg-rose-50 text-rose-700 ring-rose-600/20'
        case 'cancelled':
            return 'bg-slate-100 text-slate-600 ring-slate-500/20'
        default:
            return 'bg-amber-50 text-amber-700 ring-amber-600/20'
    }
}

const paymentClass = (status) => {
    return status === 'paid'
        ? 'bg-emerald-50 text-emerald-700'
        : 'bg-amber-50 text-amber-700'
}
</script>

<template>
    <Head title="Booking Management" />

    <div class="min-h-screen bg-slate-50 md:flex">
        <aside class="border-b border-emerald-950/10 bg-emerald-950 px-4 py-4 text-white md:flex md:min-h-screen md:w-64 md:shrink-0 md:flex-col md:border-b-0 md:px-5 md:py-7">
            <Link href="/admindashboard" class="flex items-center gap-3">
                <span class="flex size-11 shrink-0 items-center justify-center rounded-2xl bg-emerald-800 text-emerald-100">
                    <svg class="size-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M12 3.5c4.7 0 8.5 3.8 8.5 8.5s-3.8 8.5-8.5 8.5S3.5 16.7 3.5 12 7.3 3.5 12 3.5Z" stroke="currentColor" stroke-width="1.5" />
                        <path d="M7.2 7.2c2 1.1 3.4 2.8 4 4.8.6 2 0 4.1-1.6 6M16.8 7.2c-2 1.1-3.4 2.8-4 4.8-.6 2 0 4.1 1.6 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                    </svg>
                </span>
                <span class="min-w-0">
                    <span class="block truncate text-sm font-bold tracking-wide">PICKLEBALL</span>
                    <span class="mt-0.5 block text-xs text-emerald-200">Admin portal</span>
                </span>
            </Link>

            <p class="mb-2 mt-7 hidden px-3 text-[11px] font-semibold uppercase tracking-[0.16em] text-emerald-300 md:block">
                Workspace
            </p>

            <nav aria-label="Admin navigation" class="-mx-4 mt-4 flex gap-1 overflow-x-auto px-4 pb-1 md:mx-0 md:mt-2 md:flex-1 md:flex-col md:gap-1.5 md:overflow-visible md:px-0 md:pb-0">
                <Link href="/admindashboard" class="shrink-0 whitespace-nowrap rounded-xl px-4 py-3 text-sm font-medium text-emerald-100 transition hover:bg-emerald-900 hover:text-white">
                    Dashboard
                </Link>
                <Link href="/courts" class="shrink-0 whitespace-nowrap rounded-xl px-4 py-3 text-sm font-medium text-emerald-100 transition hover:bg-emerald-900 hover:text-white">
                    Court management
                </Link>
                <Link href="/bookings" aria-current="page" class="shrink-0 whitespace-nowrap rounded-xl bg-emerald-800 px-4 py-3 text-sm font-semibold text-white shadow-sm shadow-black/10">
                    Booking management
                </Link>
                <Link href="/customers" class="shrink-0 whitespace-nowrap rounded-xl px-4 py-3 text-sm font-medium text-emerald-100 transition hover:bg-emerald-900 hover:text-white">
                    Customer management
                </Link>
                <Link href="/logout" method="post" as="button" class="shrink-0 whitespace-nowrap rounded-xl px-4 py-3 text-left text-sm font-medium text-emerald-200 transition hover:bg-emerald-900 hover:text-white md:mt-auto">
                    Log out
                </Link>
            </nav>
        </aside>

        <main class="min-w-0 flex-1 px-4 py-6 sm:px-6 sm:py-8 lg:px-10 lg:py-10">
            <div class="mx-auto max-w-7xl">
                <header class="mb-7 flex flex-col gap-5 sm:mb-8 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="mb-2 text-xs font-bold uppercase tracking-[0.16em] text-emerald-700">Reservations</p>
                        <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Booking management</h1>
                        <p class="mt-2 max-w-xl text-sm leading-6 text-slate-500 sm:text-base">
                            Review reservation details and respond to pending requests.
                        </p>
                    </div>
                    <div class="inline-flex min-h-11 items-center gap-2 self-start rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm sm:self-auto">
                        <span class="size-2 rounded-full bg-emerald-500"></span>
                        {{ bookings.length }} {{ bookings.length === 1 ? 'booking' : 'bookings' }}
                    </div>
                </header>

                <div v-if="successMessage" role="status" class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                    {{ successMessage }}
                </div>
                <div v-if="errorMessage" role="alert" class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800">
                    {{ errorMessage }}
                </div>

                <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
                    <div class="flex flex-col gap-2 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                        <div>
                            <h2 class="text-base font-bold text-slate-900 sm:text-lg">All bookings</h2>
                            <p class="mt-1 text-sm text-slate-500">Most recent reservations appear first.</p>
                        </div>
                        <span class="self-start rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600 sm:self-auto">
                            {{ bookings.length }} total
                        </span>
                    </div>

                    <div v-if="bookings.length" class="grid gap-3 p-4 xl:hidden">
                        <article
                            v-for="booking in bookings"
                            :key="`card-${booking.id}`"
                            class="rounded-xl border border-slate-200 p-4"
                        >
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <h3 class="truncate font-semibold text-slate-900">{{ booking.customer }}</h3>
                                    <p class="mt-1 text-sm text-slate-500">{{ booking.court }}</p>
                                </div>
                                <span class="rounded-full px-2.5 py-1 text-xs font-semibold capitalize ring-1 ring-inset" :class="statusClass(booking.status)">
                                    {{ booking.status }}
                                </span>
                            </div>
                            <dl class="mt-4 grid grid-cols-2 gap-x-4 gap-y-3 border-t border-slate-100 pt-4 text-sm">
                                <div>
                                    <dt class="text-xs font-medium text-slate-400">Date</dt>
                                    <dd class="mt-1 font-medium text-slate-700">{{ formatDate(booking.booking_date) }}</dd>
                                </div>
                                <div>
                                    <dt class="text-xs font-medium text-slate-400">Time</dt>
                                    <dd class="mt-1 font-medium text-slate-700">
                                        {{ formatTime(booking.start_time) }} – {{ formatTime(booking.end_time) }}
                                    </dd>
                                </div>
                                <div>
                                    <dt class="text-xs font-medium text-slate-400">Amount</dt>
                                    <dd class="mt-1 font-semibold tabular-nums text-slate-800">{{ formatCurrency(booking.total_amount) }}</dd>
                                </div>
                                <div>
                                    <dt class="text-xs font-medium text-slate-400">Payment</dt>
                                    <dd class="mt-1">
                                        <span class="rounded-full px-2 py-0.5 text-xs font-semibold capitalize" :class="paymentClass(booking.payment_status)">
                                            {{ booking.payment_status ?? 'unpaid' }}
                                        </span>
                                    </dd>
                                </div>
                            </dl>
                            <div v-if="booking.status === 'pending'" class="mt-4 flex gap-2 border-t border-slate-100 pt-3">
                                <button type="button" class="min-h-10 flex-1 rounded-lg bg-emerald-700 px-3 py-2 text-sm font-semibold text-white transition hover:bg-emerald-800" @click="approveBooking(booking.id)">
                                    Approve
                                </button>
                                <button type="button" class="min-h-10 flex-1 rounded-lg border border-rose-200 px-3 py-2 text-sm font-semibold text-rose-700 transition hover:bg-rose-50" @click="rejectBooking(booking.id)">
                                    Reject
                                </button>
                            </div>
                        </article>
                    </div>

                    <div class="hidden overflow-x-auto xl:block">
                        <table class="w-full min-w-[1050px] text-left text-sm">
                            <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
                                <tr>
                                    <th scope="col" class="px-5 py-3.5 sm:px-6">Customer</th>
                                    <th scope="col" class="px-5 py-3.5">Court</th>
                                    <th scope="col" class="px-5 py-3.5">Date</th>
                                    <th scope="col" class="px-5 py-3.5">Time</th>
                                    <th scope="col" class="px-5 py-3.5">Amount</th>
                                    <th scope="col" class="px-5 py-3.5">Payment</th>
                                    <th scope="col" class="px-5 py-3.5">Status</th>
                                    <th scope="col" class="px-5 py-3.5">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr v-for="booking in bookings" :key="booking.id" class="transition hover:bg-slate-50/80">
                                    <td class="whitespace-nowrap px-5 py-4 font-semibold text-slate-800 sm:px-6">{{ booking.customer }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ booking.court }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ formatDate(booking.booking_date) }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                        {{ formatTime(booking.start_time) }} – {{ formatTime(booking.end_time) }}
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 font-medium tabular-nums text-slate-700">{{ formatCurrency(booking.total_amount) }}</td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <span class="rounded-full px-2.5 py-1 text-xs font-semibold capitalize" :class="paymentClass(booking.payment_status)">
                                            {{ booking.payment_status ?? 'unpaid' }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <span class="rounded-full px-2.5 py-1 text-xs font-semibold capitalize ring-1 ring-inset" :class="statusClass(booking.status)">
                                            {{ booking.status }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <div v-if="booking.status === 'pending'" class="flex gap-2">
                                            <button type="button" class="rounded-lg bg-emerald-700 px-3 py-2 text-xs font-semibold text-white transition hover:bg-emerald-800" @click="approveBooking(booking.id)">
                                                Approve
                                            </button>
                                            <button type="button" class="rounded-lg border border-rose-200 px-3 py-2 text-xs font-semibold text-rose-700 transition hover:bg-rose-50" @click="rejectBooking(booking.id)">
                                                Reject
                                            </button>
                                        </div>
                                        <span v-else class="text-xs text-slate-400">No actions</span>
                                    </td>
                                </tr>
                                <tr v-if="bookings.length === 0">
                                    <td colspan="8" class="px-6 py-14 text-center">
                                        <p class="font-semibold text-slate-700">No bookings yet</p>
                                        <p class="mt-1 text-sm text-slate-500">New reservation requests will appear here.</p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div v-if="bookings.length === 0" class="px-5 py-12 text-center xl:hidden">
                        <p class="font-semibold text-slate-700">No bookings yet</p>
                        <p class="mt-1 text-sm text-slate-500">New reservation requests will appear here.</p>
                    </div>
                </section>
            </div>
        </main>
    </div>
</template>
