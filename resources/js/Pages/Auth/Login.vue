<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { useLocale } from '@/Composables/useLocale';

const { t } = useLocale();

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

function submit() {
    form.post('/login', {
        onFinish: () => form.reset('password'),
    });
}
</script>

<template>
    <Head title="Login" />

    <div class="min-h-screen bg-navy-500 flex items-center justify-center px-4 py-12">
        <!-- Decorative background -->
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute -top-40 -right-40 w-96 h-96 bg-gold-500/10 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-gold-500/5 rounded-full blur-3xl"></div>
        </div>

        <div class="relative w-full max-w-md">
            <!-- Logo -->
            <div class="text-center mb-8">
                <Link href="/" class="inline-flex items-center gap-3 group">
                    <div class="w-12 h-12 rounded-full bg-gold-500 flex items-center justify-center text-white font-display font-bold text-xl group-hover:bg-gold-400 transition-colors">
                        H
                    </div>
                    <div>
                        <span class="text-white font-display text-2xl font-bold tracking-wide">HaLong</span>
                        <span class="text-gold-400 font-display text-2xl font-bold">24h</span>
                    </div>
                </Link>
            </div>

            <!-- Card -->
            <div class="bg-white rounded-2xl shadow-2xl p-8">
                <div class="text-center mb-8">
                    <h1 class="text-2xl font-display font-bold text-navy-500">{{ t('login_title') || 'Welcome Back' }}</h1>
                    <p class="text-gray-500 mt-2 text-sm">{{ t('login_subtitle') || 'Sign in to your account to continue' }}</p>
                </div>

                <form @submit.prevent="submit" class="space-y-5">
                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <input
                            id="email"
                            v-model="form.email"
                            type="email"
                            autocomplete="email"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-gold-500 focus:border-gold-500 outline-none transition-all text-sm"
                            :class="{ 'border-red-500': form.errors.email }"
                            placeholder="your@email.com"
                        />
                        <p v-if="form.errors.email" class="mt-1 text-sm text-red-600">{{ form.errors.email }}</p>
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">{{ t('password') || 'Password' }}</label>
                        <input
                            id="password"
                            v-model="form.password"
                            type="password"
                            autocomplete="current-password"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-gold-500 focus:border-gold-500 outline-none transition-all text-sm"
                            :class="{ 'border-red-500': form.errors.password }"
                            placeholder="********"
                        />
                        <p v-if="form.errors.password" class="mt-1 text-sm text-red-600">{{ form.errors.password }}</p>
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center justify-between">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input
                                v-model="form.remember"
                                type="checkbox"
                                class="w-4 h-4 rounded border-gray-300 text-gold-500 focus:ring-gold-500"
                            />
                            <span class="text-sm text-gray-600">{{ t('remember_me') || 'Remember me' }}</span>
                        </label>
                    </div>

                    <!-- Submit -->
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="w-full py-3 px-6 bg-gold-500 hover:bg-gold-600 text-white font-semibold rounded-xl transition-all duration-300 shadow-lg hover:shadow-xl disabled:opacity-50 disabled:cursor-not-allowed text-sm uppercase tracking-wider"
                    >
                        <span v-if="form.processing" class="flex items-center justify-center gap-2">
                            <svg class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            {{ t('signing_in') || 'Signing in...' }}
                        </span>
                        <span v-else>{{ t('sign_in') || 'Sign In' }}</span>
                    </button>
                </form>

                <!-- Divider -->
                <div class="mt-8 pt-6 border-t border-gray-100 text-center">
                    <p class="text-sm text-gray-500">
                        {{ t('no_account') || "Don't have an account?" }}
                        <Link href="/register" class="text-gold-600 hover:text-gold-700 font-semibold ml-1 transition-colors">
                            {{ t('register_now') || 'Register now' }}
                        </Link>
                    </p>
                </div>
            </div>

            <!-- Back to home -->
            <div class="text-center mt-6">
                <Link href="/" class="text-white/60 hover:text-gold-400 text-sm transition-colors">
                    &larr; {{ t('back_to_home') || 'Back to home' }}
                </Link>
            </div>
        </div>
    </div>
</template>
