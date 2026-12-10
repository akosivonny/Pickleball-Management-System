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
</script>

<template>
    <Head title="Admin Dashboard" />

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
                <Link
                    href="/admindashboard"
                    aria-current="page"
                    class="shrink-0 whitespace-nowrap rounded-xl bg-emerald-800 px-4 py-3 text-sm font-semibold text-white shadow-sm shadow-black/10"
                >
                    Dashboard
                </Link>
                <Link
                    href="/courts"
                    class="shrink-0 whitespace-nowrap rounded-xl px-4 py-3 text-sm font-medium text-emerald-100 transition hover:bg-emerald-900 hover:text-white"
                >
                    Court management
                </Link>
                <Link
                    href="/bookings"
                    class="shrink-0 whitespace-nowrap rounded-xl px-4 py-3 text-sm font-medium text-emerald-100 transition hover:bg-emerald-900 hover:text-white"
                >
                    Booking management
                </Link>
                <Link
                    href="/customers"
                    class="shrink-0 whitespace-nowrap rounded-xl px-4 py-3 text-sm font-medium text-emerald-100 transition hover:bg-emerald-900 hover:text-white"
                >
                    Customer management
                </Link>

                <Link
                    href="/logout"
                    method="post"
                    as="button"
                    class="shrink-0 whitespace-nowrap rounded-xl px-4 py-3 text-left text-sm font-medium text-emerald-200 transition hover:bg-emerald-900 hover:text-white md:mt-auto"
                >
                    Log out
                </Link>
            </nav>
        </aside>

        <main class="min-w-0 flex-1 px-4 py-6 sm:px-6 sm:py-8 lg:px-10 lg:py-10">
            <div class="mx-auto max-w-7xl">
                <header class="mb-8 flex flex-col gap-5 sm:mb-9 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="mb-2 text-xs font-bold uppercase tracking-[0.16em] text-emerald-700">
                            Admin overview
                        </p>
                        <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                            Dashboard
                        </h1>
                        <p class="mt-2 max-w-xl text-sm leading-6 text-slate-500 sm:text-base">
                            A quick look at your courts, bookings, customers, and revenue.
                        </p>
                    </div>
                    <Link
                        href="/bookings"
                        class="inline-flex min-h-11 items-center justify-center gap-2 self-start rounded-xl bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700 sm:self-auto"
                    >
                        Review bookings
                        <svg class="size-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                            <path d="M4.2 10h11.6m-4.8-4.8 4.8 4.8-4.8 4.8" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </Link>
                </header>

                <section aria-label="Key statistics" class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-5">
                    <article class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-sm font-medium text-slate-500">Total courts</p>
                                <p class="mt-3 text-3xl font-bold tracking-tight text-slate-900">{{ stats.totalCourts }}</p>
                            </div>
                            <span class="flex size-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <rect x="4" y="4" width="16" height="16" rx="1.5" stroke="currentColor" stroke-width="1.6" />
                                    <path d="M12 4v16M4 12h16" stroke="currentColor" stroke-width="1.4" />
                                </svg>
                            </span>
                        </div>
                        <p class="mt-4 text-xs text-slate-400">Across all locations</p>
                    </article>

                    <article class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-sm font-medium text-slate-500">Active courts</p>
                                <p class="mt-3 text-3xl font-bold tracking-tight text-slate-900">{{ stats.activeCourts }}</p>
                            </div>
                            <span class="flex size-10 items-center justify-center rounded-xl bg-teal-50 text-teal-700">
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="m5 12.5 4.2 4.2L19 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.5" />
                                </svg>
                            </span>
                        </div>
                        <p class="mt-4 text-xs text-slate-400">Ready for reservations</p>
                    </article>

                    <article class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-sm font-medium text-slate-500">Today's bookings</p>
                                <p class="mt-3 text-3xl font-bold tracking-tight text-slate-900">{{ stats.todayBookings }}</p>
                            </div>
                            <span class="flex size-10 items-center justify-center rounded-xl bg-sky-50 text-sky-700">
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <rect x="4" y="5.5" width="16" height="15" rx="2" stroke="currentColor" stroke-width="1.6" />
                                    <path d="M8 3.5v4M16 3.5v4M4 10h16" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" />
                                </svg>
                            </span>
                        </div>
                        <p class="mt-4 text-xs text-slate-400">Scheduled for today</p>
                    </article>

                    <article class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-sm font-medium text-slate-500">Total customers</p>
                                <p class="mt-3 text-3xl font-bold tracking-tight text-slate-900">{{ stats.totalCustomers }}</p>
                            </div>
                            <span class="flex size-10 items-center justify-center rounded-xl bg-violet-50 text-violet-700">
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <circle cx="9" cy="8" r="3.2" stroke="currentColor" stroke-width="1.6" />
                                    <path d="M3.5 19v-1.3a5.5 5.5 0 0 1 11 0V19h-11ZM16 5.2a3.2 3.2 0 0 1 0 6.2m1.3 2.2a5.5 5.5 0 0 1 3.2 5V19h-3.2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                        </div>
                        <p class="mt-4 text-xs text-slate-400">Registered accounts</p>
                    </article>

                    <article class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-slate-500">Total revenue</p>
                                <p class="mt-3 truncate text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                                    {{ formatCurrency(stats.totalRevenue) }}
                                </p>
                            </div>
                            <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-700">
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M12 3v18m4-13.5c0-1.4-1.8-2.5-4-2.5s-4 1.1-4 2.5 1.8 2.5 4 2.5 4 1.1 4 2.5-1.8 2.5-4 2.5-4-1.1-4-2.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" />
                                </svg>
                            </span>
                        </div>
                        <p class="mt-4 text-xs text-slate-400">From paid bookings</p>
                    </article>
                </section>

                <section class="mt-7 overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm sm:mt-8">
                    <div class="flex flex-col gap-3 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                        <div>
                            <h2 class="text-base font-bold text-slate-900 sm:text-lg">Recent bookings</h2>
                            <p class="mt-1 text-sm text-slate-500">The latest reservations made at your courts.</p>
                        </div>
                        <Link
                            href="/bookings"
                            class="inline-flex items-center gap-1 self-start text-sm font-semibold text-emerald-700 transition hover:text-emerald-900 sm:self-auto"
                        >
                            View all
                            <svg class="size-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                <path d="M4.2 10h11.6m-4.8-4.8 4.8 4.8-4.8 4.8" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </Link>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[720px] text-left text-sm">
                            <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
                                <tr>
                                    <th scope="col" class="px-5 py-3.5 sm:px-6">Customer</th>
                                    <th scope="col" class="px-5 py-3.5">Court</th>
                                    <th scope="col" class="px-5 py-3.5">Date</th>
                                    <th scope="col" class="px-5 py-3.5">Time</th>
                                    <th scope="col" class="px-5 py-3.5">Status</th>
                                    <th scope="col" class="px-5 py-3.5 text-right sm:px-6">Amount</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr
                                    v-for="booking in recentBookings"
                                    :key="booking.id"
                                    class="transition hover:bg-slate-50/80"
                                >
                                    <td class="whitespace-nowrap px-5 py-4 font-semibold text-slate-800 sm:px-6">
                                        {{ booking.customer }}
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ booking.court }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ booking.date }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ booking.time }}</td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <span
                                            class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold capitalize ring-1 ring-inset"
                                            :class="statusClass(booking.status)"
                                        >
                                            {{ booking.status }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-right font-semibold tabular-nums text-slate-800 sm:px-6">
                                        {{ formatCurrency(booking.amount) }}
                                    </td>
                                </tr>
                                <tr v-if="recentBookings.length === 0">
                                    <td colspan="6" class="px-6 py-14 text-center">
                                        <div class="mx-auto flex size-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                            <svg class="size-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                                <rect x="4" y="5.5" width="16" height="15" rx="2" stroke="currentColor" stroke-width="1.5" />
                                                <path d="M8 3.5v4M16 3.5v4M4 10h16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                                            </svg>
                                        </div>
                                        <p class="mt-3 text-sm font-semibold text-slate-700">No bookings yet</p>
                                        <p class="mt-1 text-sm text-slate-500">New reservations will show up here.</p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>
        </main>
    </div>
</template>
