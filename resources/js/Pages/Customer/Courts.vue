<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    courts: {
        type: Array,
        default: () => [],
    },
});
</script>

<template>
    <Head title="Available Courts" />

    <div class="min-h-screen bg-gray-100 md:flex">
        <!-- Customer Sidebar -->
        <aside class="w-full bg-green-900 p-6 text-white md:min-h-screen md:w-64">
            <h1 class="mb-2 text-xl font-bold">Pickleball Club</h1>
            <p class="mb-8 text-sm text-green-200">Customer Portal</p>

            <nav class="space-y-2">
                <Link
                    href="/customerdashboard"
                    class="block rounded-lg px-4 py-3 hover:bg-green-800"
                >
                    Dashboard
                </Link>

                <Link
                    href="/customer/courts"
                    class="block rounded-lg bg-green-700 px-4 py-3"
                >
                    Available Courts
                </Link>

                <Link
                    href="/my-bookings"
                    class="block rounded-lg px-4 py-3 hover:bg-green-800"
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
            <header class="mb-8">
                <h2 class="text-3xl font-bold text-gray-800">
                    Available Courts
                </h2>
                <p class="mt-2 text-gray-500">
                    Explore our available pickleball courts.
                </p>
            </header>

            <div
                v-if="courts.length === 0"
                class="rounded-xl bg-white p-10 text-center shadow"
            >
                <h3 class="text-xl font-bold text-gray-800">
                    No Courts Available
                </h3>
                <p class="mt-2 text-gray-500">
                    Please check again later.
                </p>
            </div>

            <div v-else class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                <div
                    v-for="court in courts"
                    :key="court.id"
                    class="rounded-xl bg-white p-6 shadow"
                >
                    <div class="mb-4 flex items-center justify-between">
                        <h3 class="text-xl font-bold text-gray-800">
                            {{ court.name }}
                        </h3>

                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                            {{ court.status }}
                        </span>
                    </div>

                    <p class="text-gray-600">
                        Surface: {{ court.surface }}
                    </p>

                    <p class="mt-3 text-2xl font-bold text-green-700">
                        ₱{{ Number(court.hourly_rate).toFixed(2) }}
                        <span class="text-sm font-normal text-gray-500">/ hour</span>
                    </p>
               <!-- Book Now Button -->
                <div class="mt-5">
              <Link
        :href="`/courts/${court.id}/book`"
        class="inline-block rounded-lg bg-green-700 px-5 py-3 font-semibold text-white hover:bg-green-800"
    >
        Book Now
    </Link>
</div>
                    <p class="mt-3 text-sm text-gray-500">
                        Contact the administrator or use the booking feature to reserve a court.
                    </p>
                </div>
            </div>
        </main>
    </div>
</template>