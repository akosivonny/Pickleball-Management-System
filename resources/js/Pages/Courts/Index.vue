<script setup>
import { Head, Link, router } from '@inertiajs/vue3'
import { computed } from 'vue'

const props = defineProps({
    courts: {
        type: Array,
        default: () => [],
    },
})

const activeCourts = computed(() => props.courts.filter((court) => court.status === 'active').length)
const inactiveCourts = computed(() => props.courts.length - activeCourts.value)

function deleteCourt(id) {
    if (confirm('Are you sure you want to delete this court?')) {
        router.delete(`/courts/${id}`)
    }
}

function formatCurrency(amount) {
    return new Intl.NumberFormat('en-PH', {
        style: 'currency',
        currency: 'PHP',
    }).format(Number(amount ?? 0))
}

function courtStatusClass(status) {
    return status === 'active'
        ? 'bg-emerald-50 text-emerald-700 ring-emerald-600/20'
        : 'bg-slate-100 text-slate-600 ring-slate-500/20'
}
</script>

<template>
    <Head title="Court Management" />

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
                <Link href="/courts" aria-current="page" class="shrink-0 whitespace-nowrap rounded-xl bg-emerald-800 px-4 py-3 text-sm font-semibold text-white shadow-sm shadow-black/10">
                    Court management
                </Link>
                <Link href="/bookings" class="shrink-0 whitespace-nowrap rounded-xl px-4 py-3 text-sm font-medium text-emerald-100 transition hover:bg-emerald-900 hover:text-white">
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
                        <p class="mb-2 text-xs font-bold uppercase tracking-[0.16em] text-emerald-700">Facility management</p>
                        <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Court management</h1>
                        <p class="mt-2 max-w-xl text-sm leading-6 text-slate-500 sm:text-base">
                            Manage your pickleball courts, rates, and availability.
                        </p>
                    </div>
                    <Link
                        href="/courts/create"
                        class="inline-flex min-h-11 items-center justify-center gap-2 self-start rounded-xl bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700 sm:self-auto"
                    >
                        <svg class="size-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                            <path d="M10 4v12m6-6H4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                        </svg>
                        Add court
                    </Link>
                </header>

                <div
                    v-if="$page.props.flash?.success"
                    role="status"
                    class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800"
                >
                    {{ $page.props.flash.success }}
                </div>
                <div
                    v-if="$page.props.flash?.error"
                    role="alert"
                    class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800"
                >
                    {{ $page.props.flash.error }}
                </div>

                <section aria-label="Court statistics" class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <article class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                        <p class="text-sm font-medium text-slate-500">All courts</p>
                        <p class="mt-2 text-3xl font-bold tracking-tight text-slate-900">{{ courts.length }}</p>
                    </article>
                    <article class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                        <p class="text-sm font-medium text-slate-500">Active</p>
                        <p class="mt-2 text-3xl font-bold tracking-tight text-emerald-700">{{ activeCourts }}</p>
                    </article>
                    <article class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                        <p class="text-sm font-medium text-slate-500">Inactive</p>
                        <p class="mt-2 text-3xl font-bold tracking-tight text-slate-600">{{ inactiveCourts }}</p>
                    </article>
                </section>

                <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
                    <div class="flex flex-col gap-2 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                        <div>
                            <h2 class="text-base font-bold text-slate-900 sm:text-lg">Your courts</h2>
                            <p class="mt-1 text-sm text-slate-500">View facility details and manage each court.</p>
                        </div>
                        <span class="self-start rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600 sm:self-auto">
                            {{ courts.length }} {{ courts.length === 1 ? 'court' : 'courts' }}
                        </span>
                    </div>

                    <div v-if="courts.length" class="grid gap-3 p-4 sm:grid-cols-2 md:hidden">
                        <article
                            v-for="court in courts"
                            :key="`card-${court.id}`"
                            class="rounded-xl border border-slate-200 p-4"
                        >
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <h3 class="truncate font-semibold text-slate-900">{{ court.name }}</h3>
                                    <p class="mt-1 text-sm text-slate-500">{{ court.surface }} surface</p>
                                </div>
                                <span class="shrink-0 rounded-full px-2.5 py-1 text-xs font-semibold capitalize ring-1 ring-inset" :class="courtStatusClass(court.status)">
                                    {{ court.status }}
                                </span>
                            </div>
                            <p class="mt-4 text-sm text-slate-500">Hourly rate</p>
                            <p class="mt-0.5 font-semibold text-slate-900">{{ formatCurrency(court.hourly_rate) }}</p>
                            <div class="mt-4 flex items-center gap-4 border-t border-slate-100 pt-3">
                                <Link :href="`/courts/${court.id}/edit`" class="min-h-10 rounded-lg px-3 py-2 text-sm font-semibold text-emerald-700 hover:bg-emerald-50">
                                    Edit
                                </Link>
                                <button type="button" class="min-h-10 rounded-lg px-3 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-50" @click="deleteCourt(court.id)">
                                    Delete
                                </button>
                            </div>
                        </article>
                    </div>

                    <div class="hidden overflow-x-auto md:block">
                        <table class="w-full min-w-[760px] text-left text-sm">
                            <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
                                <tr>
                                    <th scope="col" class="px-5 py-3.5 sm:px-6">ID</th>
                                    <th scope="col" class="px-5 py-3.5">Court</th>
                                    <th scope="col" class="px-5 py-3.5">Surface</th>
                                    <th scope="col" class="px-5 py-3.5">Hourly rate</th>
                                    <th scope="col" class="px-5 py-3.5">Status</th>
                                    <th scope="col" class="px-5 py-3.5">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr v-for="court in courts" :key="court.id" class="transition hover:bg-slate-50/80">
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-500 sm:px-6">{{ court.id }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 font-semibold text-slate-800">{{ court.name }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 capitalize text-slate-600">{{ court.surface }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 font-medium tabular-nums text-slate-700">{{ formatCurrency(court.hourly_rate) }}</td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <span class="rounded-full px-2.5 py-1 text-xs font-semibold capitalize ring-1 ring-inset" :class="courtStatusClass(court.status)">
                                            {{ court.status }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <div class="flex items-center gap-2">
                                            <Link :href="`/courts/${court.id}/edit`" class="rounded-lg px-3 py-2 text-xs font-semibold text-emerald-700 hover:bg-emerald-50">
                                                Edit
                                            </Link>
                                            <button type="button" class="rounded-lg px-3 py-2 text-xs font-semibold text-rose-700 hover:bg-rose-50" @click="deleteCourt(court.id)">
                                                Delete
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-if="courts.length === 0">
                                    <td colspan="6" class="px-6 py-14 text-center">
                                        <p class="font-semibold text-slate-700">No courts yet</p>
                                        <p class="mt-1 text-sm text-slate-500">Add your first court to get started.</p>
                                        <Link href="/courts/create" class="mt-4 inline-flex min-h-10 items-center rounded-lg bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800">
                                            Add a court
                                        </Link>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div v-if="courts.length === 0" class="px-5 py-12 text-center md:hidden">
                        <p class="font-semibold text-slate-700">No courts yet</p>
                        <p class="mt-1 text-sm text-slate-500">Add your first court to get started.</p>
                        <Link href="/courts/create" class="mt-4 inline-flex min-h-10 items-center rounded-lg bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800">
                            Add a court
                        </Link>
                    </div>
                </section>
            </div>
        </main>
    </div>
</template>
