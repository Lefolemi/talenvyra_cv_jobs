<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();
const user = computed(() => page.props.auth?.user);
</script>

<template>
    <div class="min-h-screen bg-brand-light text-slate-800 font-sans antialiased flex flex-col justify-between selection:bg-brand-secondary selection:text-brand-primary">
        <!-- Top Navigation -->
        <header class="bg-brand-primary text-white sticky top-0 z-50 shadow-md">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
                <!-- Brand Logo -->
                <Link href="/" class="flex items-center gap-3 group">
                    <div class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center group-hover:bg-white/20 transition">
                        <svg class="w-6 h-6 text-brand-secondary" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14.5v-5l-4 2.25v-2.5l4-2.25V4.5l5 3v9l-5 2.25z"/>
                        </svg>
                    </div>
                    <span class="text-2xl font-black tracking-wider text-white">TALENVYRA</span>
                </Link>

                <!-- Action Items -->
                <nav class="flex items-center gap-3 sm:gap-4">
                    <template v-if="user">
                        <Link
                            :href="route('dashboard')"
                            class="px-5 py-2.5 rounded-full bg-brand-secondary text-brand-primary font-bold text-sm hover:brightness-105 transition shadow-sm"
                        >
                            Dashboard
                        </Link>
                    </template>
                    <template v-else>
                        <slot name="nav-actions">
                            <Link
                                :href="route('login')"
                                class="px-4 py-2 rounded-full border border-white/20 text-white text-sm font-medium hover:bg-white/10 transition"
                            >
                                My Applications
                            </Link>
                            <Link
                                :href="route('login')"
                                class="px-5 py-2.5 rounded-full bg-brand-secondary text-brand-primary font-bold text-sm hover:brightness-105 transition shadow-sm"
                            >
                                HR / Admin Login
                            </Link>
                        </slot>
                    </template>
                </nav>
            </div>
        </header>

        <!-- Main Dynamic Content -->
        <main class="flex-grow">
            <slot />
        </main>

        <!-- Global Footer -->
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