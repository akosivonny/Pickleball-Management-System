<script setup>
import { Head, Link } from '@inertiajs/vue3'

defineProps({
    customers: {
        type: Array,
        default: () => [],
    },
})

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
                <Link href="/bookings" class="shrink-0 whitespace-nowrap rounded-xl px-4 py-3 text-sm font-medium text-emerald-100 transition hover:bg-emerald-900 hover:text-white">
                    Booking management
                </Link>
                <Link href="/customers" aria-current="page" class="shrink-0 whitespace-nowrap rounded-xl bg-emerald-800 px-4 py-3 text-sm font-semibold text-white shadow-sm shadow-black/10">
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
                        <p class="mb-2 text-xs font-bold uppercase tracking-[0.16em] text-emerald-700">Community</p>
                        <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Customer management</h1>
                        <p class="mt-2 max-w-xl text-sm leading-6 text-slate-500 sm:text-base">
                            View the registered players in your pickleball community.
                        </p>
                    </div>
                    <div class="inline-flex min-h-11 items-center gap-2 self-start rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm sm:self-auto">
                        <span class="flex size-7 items-center justify-center rounded-lg bg-violet-50 text-violet-700">
                            <svg class="size-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                <path d="M7.5 9a3 3 0 1 0 0-6 3 3 0 0 0 0 6ZM2.5 16v-1a5 5 0 0 1 10 0v1h-10ZM13 4a3 3 0 0 1 0 5.8m1.2 2.2a5 5 0 0 1 3.3 4.7V16h-3.3" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                        {{ customers.length }} {{ customers.length === 1 ? 'customer' : 'customers' }}
                    </div>
                </header>

                <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
                    <div class="flex flex-col gap-2 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                        <div>
                            <h2 class="text-base font-bold text-slate-900 sm:text-lg">Registered customers</h2>
                            <p class="mt-1 text-sm text-slate-500">Customer account details and registration dates.</p>
                        </div>
                        <span class="self-start rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600 sm:self-auto">
                            Directory
                        </span>
                    </div>

                    <div v-if="customers.length" class="grid gap-3 p-4 sm:grid-cols-2 lg:hidden">
                        <article
                            v-for="customer in customers"
                            :key="`card-${customer.id}`"
                            class="rounded-xl border border-slate-200 p-4"
                        >
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-sm font-bold uppercase text-emerald-800">
                                    {{ customer.name?.charAt(0) ?? '?' }}
                                </span>
                                <div class="min-w-0">
                                    <h3 class="truncate font-semibold text-slate-900">{{ customer.name }}</h3>
                                    <p class="mt-0.5 break-all text-sm text-slate-500">{{ customer.email }}</p>
                                </div>
                            </div>
                            <div class="mt-4 flex items-center justify-between gap-3 border-t border-slate-100 pt-3 text-sm">
                                <span class="text-slate-400">Customer #{{ customer.id }}</span>
                                <span class="text-right text-slate-600">{{ formatDate(customer.created_at) }}</span>
                            </div>
                        </article>
                    </div>

                    <div class="hidden overflow-x-auto lg:block">
                        <table class="w-full min-w-[760px] text-left text-sm">
                            <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
                                <tr>
                                    <th scope="col" class="px-5 py-3.5 sm:px-6">ID</th>
                                    <th scope="col" class="px-5 py-3.5">Customer</th>
                                    <th scope="col" class="px-5 py-3.5">Email address</th>
                                    <th scope="col" class="px-5 py-3.5">Registration date</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr v-for="customer in customers" :key="customer.id" class="transition hover:bg-slate-50/80">
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-500 sm:px-6">{{ customer.id }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 font-semibold text-slate-800">{{ customer.name }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ customer.email }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ formatDate(customer.created_at) }}</td>
                                </tr>
                                <tr v-if="customers.length === 0">
                                    <td colspan="4" class="px-6 py-14 text-center">
                                        <p class="font-semibold text-slate-700">No registered customers</p>
                                        <p class="mt-1 text-sm text-slate-500">New customer accounts will appear here.</p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div v-if="customers.length === 0" class="px-5 py-12 text-center lg:hidden">
                        <p class="font-semibold text-slate-700">No registered customers</p>
                        <p class="mt-1 text-sm text-slate-500">New customer accounts will appear here.</p>
                    </div>
                </section>
            </div>
        </main>
    </div>
</template>
