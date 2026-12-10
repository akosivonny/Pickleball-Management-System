<script setup>
import { Head, Link, usePage } from '@inertiajs/vue3'
import { computed } from 'vue'

defineProps({
    bookings: {
        type: Array,
        default: () => [],
    },
})

const page = usePage()
const successMessage = computed(() => page.props.flash?.success)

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

const statusClass = (status) => {
    switch (status) {
        case 'approved':
            return 'bg-emerald-50 text-emerald-700 ring-emerald-600/20'
        case 'rejected':
        case 'cancelled':
            return 'bg-rose-50 text-rose-700 ring-rose-600/20'
        default:
            return 'bg-amber-50 text-amber-700 ring-amber-600/20'
    }
}

const paymentClass = (status) => {
    return status === 'paid'
        ? 'bg-emerald-50 text-emerald-700'
        : 'bg-slate-100 text-slate-600'
}
</script>

<template>
    <Head title="My Bookings" />

    <div class="min-h-screen bg-slate-50 md:flex">
        <aside class="border-b border-emerald-950/10 bg-emerald-950 px-4 py-4 text-white md:flex md:min-h-screen md:w-64 md:shrink-0 md:flex-col md:border-b-0 md:px-5 md:py-7">
            <Link href="/customerdashboard" class="flex items-center gap-3">
                <span class="flex size-11 shrink-0 items-center justify-center rounded-2xl bg-emerald-800 text-emerald-100">
                    <svg class="size-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M12 3.5c4.7 0 8.5 3.8 8.5 8.5s-3.8 8.5-8.5 8.5S3.5 16.7 3.5 12 7.3 3.5 12 3.5Z" stroke="currentColor" stroke-width="1.5" />
                        <path d="M7.2 7.2c2 1.1 3.4 2.8 4 4.8.6 2 0 4.1-1.6 6M16.8 7.2c-2 1.1-3.4 2.8-4 4.8-.6 2 0 4.1 1.6 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                    </svg>
                </span>
                <span class="min-w-0">
                    <span class="block truncate text-sm font-bold tracking-wide">PICKLEBALL</span>
                    <span class="mt-0.5 block text-xs text-emerald-200">Customer portal</span>
                </span>
            </Link>

            <p class="mb-2 mt-7 hidden px-3 text-[11px] font-semibold uppercase tracking-[0.16em] text-emerald-300 md:block">
                Your account
            </p>

            <nav aria-label="Customer navigation" class="-mx-4 mt-4 flex gap-1 overflow-x-auto px-4 pb-1 md:mx-0 md:mt-2 md:flex-1 md:flex-col md:gap-1.5 md:overflow-visible md:px-0 md:pb-0">
                <Link href="/customerdashboard" class="shrink-0 whitespace-nowrap rounded-xl px-4 py-3 text-sm font-medium text-emerald-100 transition hover:bg-emerald-900 hover:text-white">
                    Dashboard
                </Link>
                <Link href="/customer/courts" class="shrink-0 whitespace-nowrap rounded-xl px-4 py-3 text-sm font-medium text-emerald-100 transition hover:bg-emerald-900 hover:text-white">
                    Available courts
                </Link>
                <Link href="/my-bookings" aria-current="page" class="shrink-0 whitespace-nowrap rounded-xl bg-emerald-800 px-4 py-3 text-sm font-semibold text-white shadow-sm shadow-black/10">
                    My bookings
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
                        <p class="mb-2 text-xs font-bold uppercase tracking-[0.16em] text-emerald-700">Your reservations</p>
                        <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">My bookings</h1>
                        <p class="mt-2 max-w-xl text-sm leading-6 text-slate-500 sm:text-base">
                            Keep track of your court reservations, booking status, and payments.
                        </p>
                    </div>
                    <Link
                        href="/customer/courts"
                        class="inline-flex min-h-11 items-center justify-center gap-2 self-start rounded-xl bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700 sm:self-auto"
                    >
                        <svg class="size-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                            <path d="M10 4v12m6-6H4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                        </svg>
                        Book a court
                    </Link>
                </header>

                <div v-if="successMessage" role="status" class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                    {{ successMessage }}
                </div>

                <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
                    <div class="flex flex-col gap-2 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                        <div>
                            <h2 class="text-base font-bold text-slate-900 sm:text-lg">Booking history</h2>
                            <p class="mt-1 text-sm text-slate-500">Your latest reservations are shown first.</p>
                        </div>
                        <span class="self-start rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600 sm:self-auto">
                            {{ bookings.length }} {{ bookings.length === 1 ? 'booking' : 'bookings' }}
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
                                    <h3 class="truncate font-semibold text-slate-900">{{ booking.court?.name ?? 'Court unavailable' }}</h3>
                                    <p class="mt-1 text-sm text-slate-500">{{ formatDate(booking.booking_date) }}</p>
                                </div>
                                <span class="rounded-full px-2.5 py-1 text-xs font-semibold capitalize ring-1 ring-inset" :class="statusClass(booking.status)">
                                    {{ booking.status }}
                                </span>
                            </div>
                            <dl class="mt-4 grid grid-cols-2 gap-x-4 gap-y-3 border-t border-slate-100 pt-4 text-sm">
                                <div>
                                    <dt class="text-xs font-medium text-slate-400">Start time</dt>
                                    <dd class="mt-1 font-medium text-slate-700">{{ formatTime(booking.start_time) }}</dd>
                                </div>
                                <div>
                                    <dt class="text-xs font-medium text-slate-400">End time</dt>
                                    <dd class="mt-1 font-medium text-slate-700">{{ formatTime(booking.end_time) }}</dd>
                                </div>
                                <div>
                                    <dt class="text-xs font-medium text-slate-400">Total amount</dt>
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
                        </article>
                    </div>

                    <div class="hidden overflow-x-auto xl:block">
                        <table class="w-full min-w-[980px] text-left text-sm">
                            <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
                                <tr>
                                    <th scope="col" class="px-5 py-3.5 sm:px-6">Court</th>
                                    <th scope="col" class="px-5 py-3.5">Date</th>
                                    <th scope="col" class="px-5 py-3.5">Start time</th>
                                    <th scope="col" class="px-5 py-3.5">End time</th>
                                    <th scope="col" class="px-5 py-3.5">Total amount</th>
                                    <th scope="col" class="px-5 py-3.5">Status</th>
                                    <th scope="col" class="px-5 py-3.5">Payment</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr v-for="booking in bookings" :key="booking.id" class="transition hover:bg-slate-50/80">
                                    <td class="whitespace-nowrap px-5 py-4 font-semibold text-slate-800 sm:px-6">{{ booking.court?.name ?? 'Court unavailable' }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ formatDate(booking.booking_date) }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ formatTime(booking.start_time) }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ formatTime(booking.end_time) }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 font-semibold tabular-nums text-slate-800">{{ formatCurrency(booking.total_amount) }}</td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <span class="rounded-full px-2.5 py-1 text-xs font-semibold capitalize ring-1 ring-inset" :class="statusClass(booking.status)">
                                            {{ booking.status }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <span class="rounded-full px-2.5 py-1 text-xs font-semibold capitalize" :class="paymentClass(booking.payment_status)">
                                            {{ booking.payment_status ?? 'unpaid' }}
                                        </span>
                                    </td>
                                </tr>
                                <tr v-if="bookings.length === 0">
                                    <td colspan="7" class="px-6 py-14 text-center">
                                        <p class="font-semibold text-slate-700">No bookings yet</p>
                                        <p class="mt-1 text-sm text-slate-500">Your court reservations will appear here.</p>
                                        <Link href="/customer/courts" class="mt-4 inline-flex min-h-10 items-center rounded-lg bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800">
                                            Browse available courts
                                        </Link>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div v-if="bookings.length === 0" class="px-5 py-12 text-center xl:hidden">
                        <span class="mx-auto flex size-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                            <svg class="size-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <rect x="4" y="5.5" width="16" height="15" rx="2" stroke="currentColor" stroke-width="1.5" />
                                <path d="M8 3.5v4M16 3.5v4M4 10h16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                            </svg>
                        </span>
                        <p class="mt-3 font-semibold text-slate-700">No bookings yet</p>
                        <p class="mt-1 text-sm text-slate-500">Your court reservations will appear here.</p>
                        <Link href="/customer/courts" class="mt-4 inline-flex min-h-10 items-center rounded-lg bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800">
                            Browse available courts
                        </Link>
                    </div>
                </section>
            </div>
        </main>
    </div>
</template>
