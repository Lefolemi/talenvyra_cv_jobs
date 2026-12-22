<script setup>
import { ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { Eye, EyeOff } from 'lucide-vue-next';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import Checkbox from '@/Components/Checkbox.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const showPassword = ref(false);

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <Head title="Log in - TALENVYRA" />

    <div class="flex min-h-screen flex-col justify-between bg-brand-light font-sans text-slate-800 antialiased selection:bg-emerald-600 selection:text-white">
        <!-- Clean White Top Navbar -->
        <header class="border-b border-slate-200 bg-white">
            <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
                <Link href="/" class="group flex items-center gap-2.5">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-slate-50 p-1.5 border border-slate-200/80 transition group-hover:bg-slate-100">
                        <ApplicationLogo class="h-full w-full" />
                    </div>
                    <span class="text-xl font-black tracking-tight">
                        <span class="text-brand-primary">TALEN</span><span class="text-emerald-600">VYRA</span>
                    </span>
                </Link>

                <div class="flex items-center gap-3">
                    <span class="hidden text-xs text-slate-500 sm:inline">Don't have an account?</span>
                    <Link
                        :href="route('register')"
                        class="rounded-full bg-emerald-600 px-5 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-emerald-700"
                    >
                        Create Account
                    </Link>
                </div>
            </div>
        </header>

        <!-- Main Form Card Container -->
        <main class="my-8 flex flex-grow items-center justify-center p-4 sm:p-6">
            <div class="w-full max-w-md rounded-3xl border border-slate-200/80 bg-white p-8 shadow-sm sm:p-10">
                <div class="mb-8 text-center sm:text-left">
                    <h1 class="text-2xl font-black tracking-tight text-brand-primary sm:text-3xl">
                        Welcome Back
                    </h1>
                    <p class="mt-1 text-sm text-slate-500">
                        Sign in to access your TALENVYRA portal.
                    </p>
                </div>

                <!-- Session Status Message -->
                <div
                    v-if="status"
                    class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-sm font-medium text-emerald-700"
                >
                    {{ status }}
                </div>

                <form @submit.prevent="submit" class="space-y-5">
                    <!-- Email Field -->
                    <div>
                        <InputLabel for="email" value="Email address" class="font-semibold text-slate-700" />
                        <TextInput
                            id="email"
                            type="email"
                            class="mt-1.5 block w-full rounded-xl border-slate-300 py-2.5 text-sm shadow-sm focus:border-brand-primary focus:ring-brand-primary"
                            v-model="form.email"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="name@company.com"
                        />
                        <InputError class="mt-2" :message="form.errors.email" />
                    </div>

                    <!-- Password Field with Toggle -->
                    <div>
                        <div class="flex items-center justify-between">
                            <InputLabel for="password" value="Password" class="font-semibold text-slate-700" />
                            <Link
                                v-if="canResetPassword"
                                :href="route('password.request')"
                                class="text-xs font-semibold text-slate-500 transition hover:text-brand-primary"
                            >
                                Forgot password?
                            </Link>
                        </div>

                        <div class="relative mt-1.5">
                            <TextInput
                                id="password"
                                :type="showPassword ? 'text' : 'password'"
                                class="block w-full rounded-xl border-slate-300 py-2.5 pr-10 text-sm shadow-sm focus:border-brand-primary focus:ring-brand-primary"
                                v-model="form.password"
                                required
                                autocomplete="current-password"
                                placeholder="••••••••"
                            />
                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                :aria-label="showPassword ? 'Hide password' : 'Show password'"
                                class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 transition hover:text-slate-600"
                            >
                                <EyeOff v-if="showPassword" class="h-4 w-4" />
                                <Eye v-else class="h-4 w-4" />
                            </button>
                        </div>

                        <InputError class="mt-2" :message="form.errors.password" />
                    </div>

                    <!-- Remember Me -->
                    <div class="pt-1">
                        <label class="flex items-center">
                            <Checkbox
                                name="remember"
                                v-model:checked="form.remember"
                                class="rounded border-slate-300 text-brand-primary focus:ring-brand-primary"
                            />
                            <span class="ms-2.5 text-xs font-medium text-slate-600">Remember this device</span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-3">
                        <button
                            type="submit"
                            class="flex w-full items-center justify-center gap-2 rounded-full bg-emerald-600 px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-700 active:scale-[0.99] disabled:opacity-50"
                            :disabled="form.processing"
                        >
                            <svg v-if="form.processing" class="h-4 w-4 animate-spin text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span>Sign in</span>
                        </button>
                    </div>
                </form>
            </div>
        </main>

        <!-- Footer -->
        <footer class="border-t border-slate-200 bg-white py-6">
            <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-4 text-xs text-slate-400 sm:flex-row sm:px-6 lg:px-8">
                <p>TALENVYRA recruitment platform</p>
                <div class="flex items-center gap-6">
                    <a href="#" class="transition hover:text-slate-600">Privacy</a>
                    <a href="#" class="transition hover:text-slate-600">Terms</a>
                    <a href="#" class="transition hover:text-slate-600">Help</a>
                </div>
            </div>
        </footer>
    </div>
</template>