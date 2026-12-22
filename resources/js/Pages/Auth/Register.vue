<script setup>
import { ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { Eye, EyeOff } from 'lucide-vue-next';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';

const showPassword = ref(false);
const showConfirmPassword = ref(false);

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <Head title="Create Account - TALENVYRA" />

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
                    <span class="hidden text-xs text-slate-500 sm:inline">Already have an account?</span>
                    <Link
                        :href="route('login')"
                        class="rounded-full border border-slate-300 bg-white px-5 py-2 text-xs font-bold text-slate-700 shadow-sm transition hover:bg-slate-50"
                    >
                        Sign In
                    </Link>
                </div>
            </div>
        </header>

        <!-- Main Form Card Container -->
        <main class="my-8 flex flex-grow items-center justify-center p-4 sm:p-6">
            <div class="w-full max-w-md rounded-3xl border border-slate-200/80 bg-white p-8 shadow-sm sm:p-10">
                <div class="mb-8 text-center sm:text-left">
                    <h1 class="text-2xl font-black tracking-tight text-brand-primary sm:text-3xl">
                        Create Account
                    </h1>
                    <p class="mt-1 text-sm text-slate-500">
                        Get started with TALENVYRA today.
                    </p>
                </div>

                <form @submit.prevent="submit" class="space-y-5">
                    <!-- Full Name Field -->
                    <div>
                        <InputLabel for="name" value="Full Name" class="font-semibold text-slate-700" />
                        <TextInput
                            id="name"
                            type="text"
                            class="mt-1.5 block w-full rounded-xl border-slate-300 py-2.5 text-sm shadow-sm focus:border-brand-primary focus:ring-brand-primary"
                            v-model="form.name"
                            required
                            autofocus
                            autocomplete="name"
                            placeholder="Insert name"
                        />
                        <InputError class="mt-2" :message="form.errors.name" />
                    </div>

                    <!-- Email Address Field -->
                    <div>
                        <InputLabel for="email" value="Email address" class="font-semibold text-slate-700" />
                        <TextInput
                            id="email"
                            type="email"
                            class="mt-1.5 block w-full rounded-xl border-slate-300 py-2.5 text-sm shadow-sm focus:border-brand-primary focus:ring-brand-primary"
                            v-model="form.email"
                            required
                            autocomplete="username"
                            placeholder="Insert email"
                        />
                        <InputError class="mt-2" :message="form.errors.email" />
                    </div>

                    <!-- Password Field with Toggle -->
                    <div>
                        <InputLabel for="password" value="Password" class="font-semibold text-slate-700" />
                        <div class="relative mt-1.5">
                            <TextInput
                                id="password"
                                :type="showPassword ? 'text' : 'password'"
                                class="block w-full rounded-xl border-slate-300 py-2.5 pr-10 text-sm shadow-sm focus:border-brand-primary focus:ring-brand-primary"
                                v-model="form.password"
                                required
                                autocomplete="new-password"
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

                    <!-- Confirm Password Field with Toggle -->
                    <div>
                        <InputLabel for="password_confirmation" value="Confirm Password" class="font-semibold text-slate-700" />
                        <div class="relative mt-1.5">
                            <TextInput
                                id="password_confirmation"
                                :type="showConfirmPassword ? 'text' : 'password'"
                                class="block w-full rounded-xl border-slate-300 py-2.5 pr-10 text-sm shadow-sm focus:border-brand-primary focus:ring-brand-primary"
                                v-model="form.password_confirmation"
                                required
                                autocomplete="new-password"
                                placeholder="••••••••"
                            />
                            <button
                                type="button"
                                @click="showConfirmPassword = !showConfirmPassword"
                                :aria-label="showConfirmPassword ? 'Hide password' : 'Show password'"
                                class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 transition hover:text-slate-600"
                            >
                                <EyeOff v-if="showConfirmPassword" class="h-4 w-4" />
                                <Eye v-else class="h-4 w-4" />
                            </button>
                        </div>
                        <InputError class="mt-2" :message="form.errors.password_confirmation" />
                    </div>

                    <!-- Submit Button & Links -->
                    <div class="space-y-4 pt-3">
                        <button
                            type="submit"
                            class="flex w-full items-center justify-center gap-2 rounded-full bg-emerald-600 px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-700 active:scale-[0.99] disabled:opacity-50"
                            :disabled="form.processing"
                        >
                            <svg v-if="form.processing" class="h-4 w-4 animate-spin text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span>Create account</span>
                        </button>

                        <div class="text-center">
                            <Link
                                :href="route('login')"
                                class="text-xs font-medium text-slate-500 transition hover:text-brand-primary"
                            >
                                Already registered? Sign in instead
                            </Link>
                        </div>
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