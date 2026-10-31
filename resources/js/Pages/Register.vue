<script setup>
import { useForm, Link } from '@inertiajs/vue3';

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

function submit() {
    form.post('/register');
}
</script>

<template>
    <main class="flex min-h-screen items-center justify-center bg-slate-100 px-4 py-8">
        <div class="w-full max-w-md rounded-2xl bg-white p-8 shadow-lg">
            <h1 class="text-3xl font-bold text-green-700">
                Create your account
            </h1>

            <p class="mt-2 text-slate-500">
                Join our pickleball community.
            </p>

            <form @submit.prevent="submit" class="mt-8 space-y-5">
                <div>
                    <label class="mb-1 block font-medium">Full name</label>
                    <input
                        v-model="form.name"
                        autocomplete="name"
                        required
                        class="w-full rounded-lg border border-slate-300 px-4 py-3"
                    />
                    <p v-if="form.errors.name" class="mt-1 text-sm text-red-600">
                        {{ form.errors.name }}
                    </p>
                </div>

                <div>
                    <label class="mb-1 block font-medium">Email address</label>
                    <input
                        v-model="form.email"
                        type="email"
                        autocomplete="email"
                        required
                        class="w-full rounded-lg border border-slate-300 px-4 py-3"
                    />
                    <p v-if="form.errors.email" class="mt-1 text-sm text-red-600">
                        {{ form.errors.email }}
                    </p>
                </div>

                <div>
                    <label class="mb-1 block font-medium">Password</label>
                    <input
                        v-model="form.password"
                        type="password"
                        autocomplete="new-password"
                        required
                        class="w-full rounded-lg border border-slate-300 px-4 py-3"
                    />
                    <p v-if="form.errors.password" class="mt-1 text-sm text-red-600">
                        {{ form.errors.password }}
                    </p>
                </div>

                <div>
                    <label class="mb-1 block font-medium">Confirm password</label>
                    <input
                        v-model="form.password_confirmation"
                        type="password"
                        autocomplete="new-password"
                        required
                        class="w-full rounded-lg border border-slate-300 px-4 py-3"
                    />
                </div>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="w-full rounded-lg bg-green-700 py-3 font-semibold text-white hover:bg-green-800 disabled:opacity-50"
                >
                    {{ form.processing ? 'Creating account...' : 'Create account' }}
                </button>

                <p class="text-center text-sm text-slate-600">
                    Already registered?
                    <Link href="/login" class="font-semibold text-green-700">
                        Sign in
                    </Link>
                </p>
            </form>
        </div>
    </main>
</template>
