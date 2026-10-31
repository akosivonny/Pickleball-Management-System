<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    court: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <Head title="Court Details" />

    <div class="min-h-screen bg-gray-100 p-6 md:p-10">
        <div class="mx-auto max-w-2xl">
            <Link
                href="/courts"
                class="font-semibold text-green-700 hover:text-green-900"
            >
                ← Back to Court Management
            </Link>

            <div class="mt-6 rounded-xl bg-white p-6 shadow md:p-8">
                <h1 class="text-2xl font-bold text-gray-800">
                    Court Details
                </h1>

                <div class="mt-6 space-y-5">
                    <div>
                        <p class="text-sm text-gray-500">Court ID</p>
                        <p class="mt-1 font-semibold text-gray-800">{{ court.id }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Court Name</p>
                        <p class="mt-1 font-semibold text-gray-800">{{ court.name }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Surface</p>
                        <p class="mt-1 font-semibold text-gray-800">{{ court.surface }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Hourly Rate</p>
                        <p class="mt-1 font-semibold text-gray-800">
                            ₱{{ Number(court.hourly_rate).toFixed(2) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Status</p>
                        <span
                            class="mt-1 inline-block rounded-full px-3 py-1 text-sm font-semibold"
                            :class="court.status === 'active'
                                ? 'bg-green-100 text-green-700'
                                : 'bg-red-100 text-red-700'"
                        >
                            {{ court.status }}
                        </span>
                    </div>
                </div>

                <div class="mt-8 flex gap-3">
                    <Link
                        :href="`/courts/${court.id}/edit`"
                        class="rounded-lg bg-green-700 px-5 py-3 font-semibold text-white hover:bg-green-800"
                    >
                        Edit Court
                    </Link>

                    <Link
                        href="/courts"
                        class="rounded-lg border border-gray-300 px-5 py-3 font-semibold text-gray-700 hover:bg-gray-50"
                    >
                        Back
                    </Link>
                </div>
            </div>
        </div>
    </div>
</template>