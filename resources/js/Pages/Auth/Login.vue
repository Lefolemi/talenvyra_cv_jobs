<script setup>
import Checkbox from '@/Components/Checkbox.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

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
                    <span class="text-xs text-slate-300 hidden sm:inline">Don't have an account?</span>
                    <Link
                        :href="route('register')"
                        class="px-5 py-2 rounded-full border border-white/20 text-white text-sm font-medium hover:bg-white/10 transition"
                    >
                        Sign Up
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
                        Welcome Back
                    </h1>
                    <p class="text-sm text-slate-500 mt-1">
                        Sign in to access your TALENVYRA portal.
                    </p>
                </div>

                <!-- Session Status Message -->
                <div v-if="status" class="mb-6 p-3 rounded-xl bg-lime-50 text-[#497014] text-sm font-medium border border-brand-secondary/30">
                    {{ status }}
                </div>

                <form @submit.prevent="submit" class="space-y-5">
                    <!-- Email Field -->
                    <div>
                        <InputLabel for="email" value="Email address" class="text-slate-700 font-semibold" />

                        <TextInput
                            id="email"
                            type="email"
                            class="mt-1.5 block w-full rounded-xl border-slate-300 focus:border-brand-primary focus:ring-brand-primary shadow-sm text-sm py-2.5"
                            v-model="form.email"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="name@company.com"
                        />

                        <InputError class="mt-2" :message="form.errors.email" />
                    </div>

                    <!-- Password Field -->
                    <div>
                        <div class="flex items-center justify-between">
                            <InputLabel for="password" value="Password" class="text-slate-700 font-semibold" />
                            
                            <Link
                                v-if="canResetPassword"
                                :href="route('password.request')"
                                class="text-xs font-semibold text-slate-500 hover:text-brand-primary transition"
                            >
                                Forgot password?
                            </Link>
                        </div>

                        <TextInput
                            id="password"
                            type="password"
                            class="mt-1.5 block w-full rounded-xl border-slate-300 focus:border-brand-primary focus:ring-brand-primary shadow-sm text-sm py-2.5"
                            v-model="form.password"
                            required
                            autocomplete="current-password"
                            placeholder="••••••••"
                        />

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
                            <span class="ms-2.5 text-xs text-slate-600 font-medium">Remember this device</span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-3">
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
                            <span>Sign in</span>
                        </button>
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