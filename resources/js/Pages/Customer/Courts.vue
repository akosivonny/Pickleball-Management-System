<script setup>
import { Head, Link } from '@inertiajs/vue3'

defineProps({
    courts: {
        type: Array,
        default: () => [],
    },
})

function formatCurrency(amount) {
    return new Intl.NumberFormat('en-PH', {
        style: 'currency',
        currency: 'PHP',
    }).format(Number(amount ?? 0))
}
</script>

<template>
    <Head title="Available Courts" />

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
                <Link href="/customer/courts" aria-current="page" class="shrink-0 whitespace-nowrap rounded-xl bg-emerald-800 px-4 py-3 text-sm font-semibold text-white shadow-sm shadow-black/10">
                    Available courts
                </Link>
                <Link href="/my-bookings" class="shrink-0 whitespace-nowrap rounded-xl px-4 py-3 text-sm font-medium text-emerald-100 transition hover:bg-emerald-900 hover:text-white">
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
                        <p class="mb-2 text-xs font-bold uppercase tracking-[0.16em] text-emerald-700">Find your court</p>
                        <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Available courts</h1>
                        <p class="mt-2 max-w-xl text-sm leading-6 text-slate-500 sm:text-base">
                            Pick a court, choose a time, and get ready for your next game.
                        </p>
                    </div>
                    <div class="inline-flex min-h-11 items-center gap-2 self-start rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm sm:self-auto">
                        <span class="size-2 rounded-full bg-emerald-500"></span>
                        {{ courts.length }} {{ courts.length === 1 ? 'court' : 'courts' }} available
                    </div>
                </header>

                <section v-if="courts.length" aria-label="Available courts" class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
                    <article
                        v-for="court in courts"
                        :key="court.id"
                        class="group flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md"
                    >
                        <div class="flex items-start justify-between gap-3 border-b border-slate-100 px-5 py-5 sm:px-6">
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                                    <svg class="size-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <rect x="4" y="4" width="16" height="16" rx="1.5" stroke="currentColor" stroke-width="1.6" />
                                        <path d="M12 4v16M4 12h16" stroke="currentColor" stroke-width="1.4" />
                                    </svg>
                                </span>
                                <div class="min-w-0">
                                    <h2 class="truncate text-lg font-bold text-slate-900">{{ court.name }}</h2>
                                    <p class="mt-0.5 text-sm text-slate-500">{{ court.surface }} surface</p>
                                </div>
                            </div>
                            <span class="inline-flex shrink-0 items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                                <span class="size-1.5 rounded-full bg-emerald-500"></span>
                                Available
                            </span>
                        </div>

                        <div class="flex flex-1 flex-col px-5 py-5 sm:px-6">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Hourly rate</p>
                            <p class="mt-1 text-2xl font-bold tracking-tight text-slate-900">
                                {{ formatCurrency(court.hourly_rate) }}
                                <span class="text-sm font-medium text-slate-400">/ hour</span>
                            </p>
                            <p class="mt-3 flex-1 text-sm leading-6 text-slate-500">
                                Reserve this court for your next pickleball game.
                            </p>
                            <Link
                                :href="`/courts/${court.id}/book`"
                                class="mt-5 inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700"
                            >
                                Book this court
                                <svg class="size-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                    <path d="M4.2 10h11.6m-4.8-4.8 4.8 4.8-4.8 4.8" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </Link>
                        </div>
                    </article>
                </section>

                <section v-else class="rounded-2xl border border-slate-200/80 bg-white px-5 py-14 text-center shadow-sm sm:py-16">
                    <span class="mx-auto flex size-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                        <svg class="size-7" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <rect x="4" y="4" width="16" height="16" rx="1.5" stroke="currentColor" stroke-width="1.5" />
                            <path d="M12 4v16M4 12h16" stroke="currentColor" stroke-width="1.4" />
                        </svg>
                    </span>
                    <h2 class="mt-4 text-lg font-bold text-slate-900">No courts available right now</h2>
                    <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500">
                        Please check again later. We’ll show available courts here as soon as they’re ready.
                    </p>
                    <Link href="/customerdashboard" class="mt-5 inline-flex min-h-10 items-center rounded-lg px-4 py-2 text-sm font-semibold text-emerald-700 transition hover:bg-emerald-50">
                        Back to dashboard
                    </Link>
                </section>
            </div>
        </main>
    </div>
</template>
