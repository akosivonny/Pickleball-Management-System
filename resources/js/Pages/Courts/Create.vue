<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    name: '',
    surface: '',
    hourly_rate: '',
    status: 'active',
    opening_time: '',
    closing_time: '',
});

function submit() {
    form.post('/courts');
}
</script>

<template>
    <Head title="Add Court" />

    <div class="min-h-screen bg-gray-100 p-6 md:p-10">
        <div class="mx-auto max-w-2xl">
            <Link
                href="/courts"
                class="font-semibold text-green-700 hover:text-green-900"
            >
                ← Back to Court Management
            </Link>

            <div class="mt-6 rounded-xl bg-white p-6 shadow md:p-8">
                <h1 class="text-2xl font-bold text-gray-800">Add New Court</h1>
                <p class="mt-2 text-gray-500">
                    Enter the details of your pickleball court.
                </p>

                <form @submit.prevent="submit" class="mt-8 space-y-5">
                    <div>
                        <label class="mb-2 block font-semibold text-gray-700">
                            Court Name
                        </label>
                        <input
                            v-model="form.name"
                            type="text"
                            placeholder="e.g. Court 1"
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-green-600 focus:outline-none"
                        />
                        <p v-if="form.errors.name" class="mt-1 text-sm text-red-600">
                            {{ form.errors.name }}
                        </p>
                    </div>

                    <div>
                        <label class="mb-2 block font-semibold text-gray-700">
                            Court Surface
                        </label>
                        <input
                            v-model="form.surface"
                            type="text"
                            placeholder="e.g. Acrylic"
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-green-600 focus:outline-none"
                        />
                        <p v-if="form.errors.surface" class="mt-1 text-sm text-red-600">
                            {{ form.errors.surface }}
                        </p>
                    </div>

                    <div>
                        <label class="mb-2 block font-semibold text-gray-700">
                            Hourly Rate (₱)
                        </label>
                        <input
                            v-model="form.hourly_rate"
                            type="number"
                            min="0"
                            step="0.01"
                            placeholder="300.00"
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-green-600 focus:outline-none"
                        />
                        <p v-if="form.errors.hourly_rate" class="mt-1 text-sm text-red-600">
                            {{ form.errors.hourly_rate }}
                        </p>
                    </div>
<div>
    <label for="opening_time" class="block font-medium text-sm text-gray-700">
        Opening Time
    </label>

    <input
        id="opening_time"
        v-model="form.opening_time"
        type="time"
        required
        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
    />

    <div v-if="form.errors.opening_time" class="text-red-500 text-sm">
        {{ form.errors.opening_time }}
    </div>
</div>

<div>
    <label for="closing_time" class="block font-medium text-sm text-gray-700">
        Closing Time
    </label>

    <input
        id="closing_time"
        v-model="form.closing_time"
        type="time"
        required
        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
    />

    <div v-if="form.errors.closing_time" class="text-red-500 text-sm">
        {{ form.errors.closing_time }}
    </div>
</div>
                    <div>
                        <label class="mb-2 block font-semibold text-gray-700">
                            Status
                        </label>
                        <select
                            v-model="form.status"
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-green-600 focus:outline-none"
                        >
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                        <p v-if="form.errors.status" class="mt-1 text-sm text-red-600">
                            {{ form.errors.status }}
                        </p>
                    </div>

                    <div class="flex gap-3 pt-4">
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="rounded-lg bg-green-700 px-5 py-3 font-semibold text-white hover:bg-green-800 disabled:opacity-50"
                        >
                            {{ form.processing ? 'Saving...' : 'Save Court' }}
                        </button>

                        <Link
                            href="/courts"
                            class="rounded-lg border border-gray-300 px-5 py-3 font-semibold text-gray-700 hover:bg-gray-50"
                        >
                            Cancel
                        </Link>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>