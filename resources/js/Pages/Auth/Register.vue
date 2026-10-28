<script setup>
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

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

    <div class="min-h-screen bg-brand-light text-slate-800 font-sans antialiased flex flex-col justify-between selection:bg-brand-secondary selection:text-brand-primary">
        <!-- Header / Navigation -->
        <header class="bg-brand-primary text-white shadow-md">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
                <Link href="/" class="flex items-center gap-3 group">
                    <div class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center group-hover:bg-white/20 transition">
                        <svg class="w-6 h-6 text-brand-secondary" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14.5v-5l-4 2.25v-2.5l4-2.25V4.5l5 3v9l-5 2.25z"/>
                        </svg>
                    </div>
                    <span class="text-2xl font-black tracking-wider text-white">TALENVYRA</span>
                </Link>

                <div class="flex items-center gap-4">
                    <span class="text-xs text-slate-300 hidden sm:inline">Already have an account?</span>
                    <Link
                        :href="route('login')"
                        class="px-5 py-2 rounded-full border border-white/20 text-white text-sm font-medium hover:bg-white/10 transition"
                    >
                        Sign In
                    </Link>
                </div>
            </div>
        </header>

        <!-- Main Form Card Container -->
        <main class="flex-grow flex items-center justify-center p-4 sm:p-6 my-8">
            <div class="w-full max-w-md bg-white rounded-3xl shadow-xl border border-slate-200/80 p-8 sm:p-10">
                
                <!-- Card Title & Subtitle -->
                <div class="mb-8 text-center sm:text-left">
                    <h1 class="text-2xl sm:text-3xl font-black text-brand-primary tracking-tight">
                        Create Account
                    </h1>
                    <p class="text-sm text-slate-500 mt-1">
                        Get started with TALENVYRA today.
                    </p>
                </div>

                <form @submit.prevent="submit" class="space-y-5">
                    <!-- Full Name Field -->
                    <div>
                        <InputLabel for="name" value="Full Name" class="text-slate-700 font-semibold" />

                        <TextInput
                            id="name"
                            type="text"
                            class="mt-1.5 block w-full rounded-xl border-slate-300 focus:border-brand-primary focus:ring-brand-primary shadow-sm text-sm py-2.5"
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
                        <InputLabel for="email" value="Email address" class="text-slate-700 font-semibold" />

                        <TextInput
                            id="email"
                            type="email"
                            class="mt-1.5 block w-full rounded-xl border-slate-300 focus:border-brand-primary focus:ring-brand-primary shadow-sm text-sm py-2.5"
                            v-model="form.email"
                            required
                            autocomplete="username"
                            placeholder="Insert email"
                        />

                        <InputError class="mt-2" :message="form.errors.email" />
                    </div>

                    <!-- Password Field -->
                    <div>
                        <InputLabel for="password" value="Password" class="text-slate-700 font-semibold" />

                        <TextInput
                            id="password"
                            type="password"
                            class="mt-1.5 block w-full rounded-xl border-slate-300 focus:border-brand-primary focus:ring-brand-primary shadow-sm text-sm py-2.5"
                            v-model="form.password"
                            required
                            autocomplete="new-password"
                            placeholder="••••••••"
                        />

                        <InputError class="mt-2" :message="form.errors.password" />
                    </div>

                    <!-- Confirm Password Field -->
                    <div>
                        <InputLabel for="password_confirmation" value="Confirm Password" class="text-slate-700 font-semibold" />

                        <TextInput
                            id="password_confirmation"
                            type="password"
                            class="mt-1.5 block w-full rounded-xl border-slate-300 focus:border-brand-primary focus:ring-brand-primary shadow-sm text-sm py-2.5"
                            v-model="form.password_confirmation"
                            required
                            autocomplete="new-password"
                            placeholder="••••••••"
                        />

                        <InputError class="mt-2" :message="form.errors.password_confirmation" />
                    </div>

                    <!-- Submit Button & Links -->
                    <div class="pt-3 space-y-4">
                        <button
                            type="submit"
                            class="w-full py-3 px-6 rounded-full bg-brand-secondary text-brand-primary font-bold text-sm hover:brightness-105 active:scale-[0.99] transition shadow-sm disabled:opacity-50 flex items-center justify-center gap-2"
                            :class="{ 'opacity-25': form.processing }"
                            :disabled="form.processing"
                        >
                            <svg v-if="form.processing" class="animate-spin h-4 w-4 text-brand-primary" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span>Create account</span>
                        </button>

                        <div class="text-center">
                            <Link
                                :href="route('login')"
                                class="text-xs font-medium text-slate-500 hover:text-brand-primary transition"
                            >
                                Already registered? Sign in instead
                            </Link>
                        </div>
                    </div>
                </form>
            </div>
        </main>

        <!-- Footer -->
        <footer class="border-t border-slate-200 bg-brand-light py-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-400 gap-4">
                <p>TALENVYRA recruitment platform</p>
                <div class="flex items-center gap-6">
                    <a href="#" class="hover:text-slate-600 transition">Privacy</a>
                    <a href="#" class="hover:text-slate-600 transition">Terms</a>
                    <a href="#" class="hover:text-slate-600 transition">Help</a>
                </div>
            </div>
        </footer>
    </div>
</template>