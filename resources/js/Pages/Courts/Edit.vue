<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    court: {
        type: Object,
        required: true,
    },
});

const form = useForm({
    name: props.court.name,
    surface: props.court.surface,
    hourly_rate: props.court.hourly_rate,
    status: props.court.status,
    opening_time: props.court.opening_time?.substring(0, 5) ?? '09:00',
    closing_time: props.court.closing_time?.substring(0, 5) ?? '22:00',
});

function submit() {
    form.put(`/courts/${props.court.id}`);
}
</script>

<template>
    <Head title="Edit Court" />

    <div class="min-h-screen bg-gray-100 p-6 md:p-10">
        <div class="mx-auto max-w-2xl">
            <Link
                href="/courts"
                class="font-semibold text-green-700 hover:text-green-900"
            >
                ← Back to Court Management
            </Link>

            <div class="mt-6 rounded-xl bg-white p-6 shadow md:p-8">
                <h1 class="text-2xl font-bold text-gray-800">Edit Court</h1>
                <p class="mt-2 text-gray-500">
                    Update the information for {{ court.name }}.
                </p>

                <form @submit.prevent="submit" class="mt-8 space-y-5">
                    <div>
                        <label class="mb-2 block font-semibold text-gray-700">
                            Court Name
                        </label>
                        <input
                            v-model="form.name"
                            type="text"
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
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-green-600 focus:outline-none"
                        />
                        <p v-if="form.errors.hourly_rate" class="mt-1 text-sm text-red-600">
                            {{ form.errors.hourly_rate }}
                        </p>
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
                            {{ form.processing ? 'Updating...' : 'Update Court' }}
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