<script setup>
import { Head, Link } from '@inertiajs/vue3'

defineProps({
    customerName: {
        type: String,
        default: 'Customer',
    },
})
</script>

<template>
    <Head title="Customer Dashboard" />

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
                <Link
                    href="/customerdashboard"
                    aria-current="page"
                    class="shrink-0 whitespace-nowrap rounded-xl bg-emerald-800 px-4 py-3 text-sm font-semibold text-white shadow-sm shadow-black/10"
                >
                    Dashboard
                </Link>
                <Link
                    href="/customer/courts"
                    class="shrink-0 whitespace-nowrap rounded-xl px-4 py-3 text-sm font-medium text-emerald-100 transition hover:bg-emerald-900 hover:text-white"
                >
                    Available courts
                </Link>
                <Link
                    href="/my-bookings"
                    class="shrink-0 whitespace-nowrap rounded-xl px-4 py-3 text-sm font-medium text-emerald-100 transition hover:bg-emerald-900 hover:text-white"
                >
                    My bookings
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
                <header class="mb-6 sm:mb-8">
                    <p class="mb-2 text-xs font-bold uppercase tracking-[0.16em] text-emerald-700">Your pickleball hub</p>
                    <h1 class="break-words text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                        Welcome back, {{ customerName }}
                    </h1>
                    <p class="mt-2 text-sm leading-6 text-slate-500 sm:text-base">
                        Find your next court and keep track of your reservations.
                    </p>
                </header>

                <section class="relative isolate overflow-hidden rounded-3xl bg-gradient-to-br from-emerald-950 via-emerald-800 to-teal-700 px-5 py-7 text-white shadow-lg shadow-emerald-950/10 sm:px-8 sm:py-9 lg:px-10">
                    <div class="pointer-events-none absolute -right-12 -top-20 -z-10 size-64 rounded-full border border-white/10 sm:size-80"></div>
                    <div class="pointer-events-none absolute -right-2 -top-10 -z-10 size-44 rounded-full border border-white/10 sm:size-56"></div>
                    <div class="max-w-2xl">
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-emerald-200">Make time for a game</p>
                        <h2 class="mt-3 text-2xl font-bold tracking-tight sm:text-3xl">
                            Your next match starts here.
                        </h2>
                        <p class="mt-3 max-w-xl text-sm leading-6 text-emerald-50/85 sm:text-base">
                            Browse available courts, choose a time that works for you, and get ready to play.
                        </p>
                        <div class="mt-6 flex flex-col gap-3 sm:mt-7 sm:flex-row">
                            <Link
                                href="/customer/courts"
                                class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-white px-4 py-2.5 text-sm font-semibold text-emerald-900 shadow-sm transition hover:bg-emerald-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
                            >
                                Explore courts
                                <svg class="size-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                    <path d="M4.2 10h11.6m-4.8-4.8 4.8 4.8-4.8 4.8" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </Link>
                            <Link
                                href="/my-bookings"
                                class="inline-flex min-h-11 items-center justify-center rounded-xl border border-white/30 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-white/10 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
                            >
                                View my bookings
                            </Link>
                        </div>
                    </div>
                </section>

                <section aria-labelledby="dashboard-actions" class="mt-8 sm:mt-10">
                    <div class="mb-4">
                        <h2 id="dashboard-actions" class="text-lg font-bold text-slate-900">Your shortcuts</h2>
                        <p class="mt-1 text-sm text-slate-500">The things you need, all in one place.</p>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
                        <article class="flex h-full flex-col rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md sm:p-6">
                            <span class="flex size-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <rect x="4" y="4" width="16" height="16" rx="1.5" stroke="currentColor" stroke-width="1.6" />
                                    <path d="M12 4v16M4 12h16" stroke="currentColor" stroke-width="1.4" />
                                </svg>
                            </span>
                            <p class="mt-5 text-xs font-bold uppercase tracking-wide text-emerald-700">Find a court</p>
                            <h3 class="mt-1 text-lg font-bold text-slate-900">Available courts</h3>
                            <p class="mt-2 flex-1 text-sm leading-6 text-slate-500">
                                Explore courts and choose where you want to play.
                            </p>
                            <Link
                                href="/customer/courts"
                                class="mt-5 inline-flex min-h-10 items-center gap-2 self-start rounded-lg px-3 text-sm font-semibold text-emerald-700 transition hover:bg-emerald-50"
                            >
                                Browse courts
                                <svg class="size-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                    <path d="M4.2 10h11.6m-4.8-4.8 4.8 4.8-4.8 4.8" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </Link>
                        </article>

                        <article class="flex h-full flex-col rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md sm:p-6">
                            <span class="flex size-11 items-center justify-center rounded-xl bg-sky-50 text-sky-700">
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <rect x="4" y="5.5" width="16" height="15" rx="2" stroke="currentColor" stroke-width="1.6" />
                                    <path d="M8 3.5v4M16 3.5v4M4 10h16" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" />
                                </svg>
                            </span>
                            <p class="mt-5 text-xs font-bold uppercase tracking-wide text-sky-700">Your reservations</p>
                            <h3 class="mt-1 text-lg font-bold text-slate-900">My bookings</h3>
                            <p class="mt-2 flex-1 text-sm leading-6 text-slate-500">
                                Review your reservations and check the details of upcoming games.
                            </p>
                            <Link
                                href="/my-bookings"
                                class="mt-5 inline-flex min-h-10 items-center gap-2 self-start rounded-lg px-3 text-sm font-semibold text-emerald-700 transition hover:bg-emerald-50"
                            >
                                View bookings
                                <svg class="size-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                    <path d="M4.2 10h11.6m-4.8-4.8 4.8 4.8-4.8 4.8" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </Link>
                        </article>

                        <article class="flex h-full flex-col rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md sm:col-span-2 sm:p-6 xl:col-span-1">
                            <span class="flex size-11 items-center justify-center rounded-xl bg-violet-50 text-violet-700">
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <circle cx="12" cy="8" r="3.2" stroke="currentColor" stroke-width="1.6" />
                                    <path d="M5 20v-1.3a7 7 0 0 1 14 0V20H5Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <p class="mt-5 text-xs font-bold uppercase tracking-wide text-violet-700">Account information</p>
                            <h3 class="mt-1 text-lg font-bold text-slate-900">My account</h3>
                            <p class="mt-2 text-sm leading-6 text-slate-500">
                                You are signed in as
                            </p>
                            <p class="mt-2 break-all font-semibold text-slate-800">
                                {{ customerName }}
                            </p>
                        </article>
                    </div>
                </section>
            </div>
        </main>
    </div>
</template>
