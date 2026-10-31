<script setup>
import { Head, Link, router } from '@inertiajs/vue3';

defineProps({
    courts: {
        type: Array,
        default: () => [],
    },
});

function deleteCourt(id) {
    if (confirm('Are you sure you want to delete this court?')) {
        router.delete(`/courts/${id}`);
    }
}
</script>

<template>
    <Head title="Court Management" />

    <div class="min-h-screen bg-gray-100 md:flex">
        <!-- Sidebar -->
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
            class="block rounded-lg bg-green-700 px-4 py-3"
        >
            Court Management
        </Link>

        <Link
            href="/bookings"
            class="block rounded-lg px-4 py-3 hover:bg-green-800"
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
            <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <h2 class="text-3xl font-bold text-gray-800">
                        Court Management
                    </h2>
                    <p class="mt-2 text-gray-500">
                        Manage your pickleball courts, rates, and availability.
                    </p>
                </div>

                <Link
                    href="/courts/create"
                    class="inline-flex items-center justify-center rounded-lg bg-green-700 px-5 py-3 font-semibold text-white hover:bg-green-800"
                >
                    + Add Court
                </Link>
            </div>

            <!-- Success and error messages -->
            <div
                v-if="$page.props.flash?.success"
                class="mb-5 rounded-lg bg-green-100 p-4 text-green-800"
            >
                {{ $page.props.flash.success }}
            </div>

            <div
                v-if="$page.props.flash?.error"
                class="mb-5 rounded-lg bg-red-100 p-4 text-red-800"
            >
                {{ $page.props.flash.error }}
            </div>

            <!-- Courts Table -->
            <div class="overflow-hidden rounded-xl bg-white shadow">
                <div class="border-b border-gray-200 p-6">
                    <h3 class="text-lg font-bold text-gray-800">
                        All Courts
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Total courts: {{ courts.length }}
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-gray-50 text-gray-600">
                            <tr>
                                <th class="px-6 py-4 font-semibold">ID</th>
                                <th class="px-6 py-4 font-semibold">Court Name</th>
                                <th class="px-6 py-4 font-semibold">Surface</th>
                                <th class="px-6 py-4 font-semibold">Hourly Rate</th>
                                <th class="px-6 py-4 font-semibold">Status</th>
                                <th class="px-6 py-4 font-semibold">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            <tr v-for="court in courts" :key="court.id">
                                <td class="px-6 py-4">{{ court.id }}</td>
                                <td class="px-6 py-4 font-medium text-gray-800">
                                    {{ court.name }}
                                </td>
                                <td class="px-6 py-4">{{ court.surface }}</td>
                                <td class="px-6 py-4">
                                    ₱{{ Number(court.hourly_rate).toFixed(2) }}
                                </td>
                                <td class="px-6 py-4">
                                    <span
                                        :class="court.status === 'active'
                                            ? 'bg-green-100 text-green-700'
                                            : 'bg-red-100 text-red-700'"
                                        class="rounded-full px-3 py-1 text-xs font-semibold"
                                    >
                                        {{ court.status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <Link
                                            :href="`/courts/${court.id}/edit`"
                                            class="font-semibold text-blue-600 hover:text-blue-800"
                                        >
                                            Edit
                                        </Link>

                                        <button
                                            @click="deleteCourt(court.id)"
                                            class="font-semibold text-red-600 hover:text-red-800"
                                        >
                                            Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <tr v-if="courts.length === 0">
                                <td
                                    colspan="6"
                                    class="px-6 py-12 text-center text-gray-500"
                                >
                                    <p class="text-lg font-semibold">
                                        No courts found
                                    </p>
                                    <p class="mt-2">
                                        Click "Add Court" to create your first court.
                                    </p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</template>