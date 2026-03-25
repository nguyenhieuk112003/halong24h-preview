<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { Link, usePage, router } from '@inertiajs/vue3';
import { useLocale } from '@/Composables/useLocale';

const props = defineProps({
    solidHeader: { type: Boolean, default: false },
});

const { t, locale, switchLocale } = useLocale();
const page = usePage();

const isScrolled = ref(false);
const isMobileMenuOpen = ref(false);
const isUserMenuOpen = ref(false);

function logout() {
    router.post('/logout');
}

function toggleUserMenu() {
    isUserMenuOpen.value = !isUserMenuOpen.value;
}

function closeUserMenu() {
    isUserMenuOpen.value = false;
}

const navLinks = [
    { name: 'nav_home', href: '/' },
    { name: 'nav_rooms', href: '/rooms' },
    { name: 'nav_cruises', href: '/cruises' },
    { name: 'nav_services', href: '/services' },
    { name: 'nav_blog', href: '/blog' },
    { name: 'nav_contact', href: '/contact' },
];

function handleScroll() {
    isScrolled.value = window.scrollY > 50;
}

onMounted(() => {
    window.addEventListener('scroll', handleScroll);
});

onUnmounted(() => {
    window.removeEventListener('scroll', handleScroll);
});
</script>

<template>
    <!-- Navbar -->
    <nav
        class="fixed top-0 left-0 right-0 z-50 transition-all duration-500"
        :class="(isScrolled || solidHeader)
            ? 'bg-navy-500/95 backdrop-blur-md shadow-lg py-2'
            : 'bg-transparent py-4'"
    >
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between">
                <!-- Logo -->
                <Link href="/" class="flex items-center gap-3 group">
                    <div class="w-10 h-10 rounded-full bg-gold-500 flex items-center justify-center text-white font-display font-bold text-lg group-hover:bg-gold-400 transition-colors">
                        H
                    </div>
                    <div>
                        <span class="text-white font-display text-xl font-bold tracking-wide">HaLong</span>
                        <span class="text-gold-400 font-display text-xl font-bold">24h</span>
                    </div>
                </Link>

                <!-- Desktop Nav -->
                <div class="hidden lg:flex items-center gap-1">
                    <Link
                        v-for="link in navLinks"
                        :key="link.name"
                        :href="link.href"
                        class="px-4 py-2 text-sm font-medium text-white/80 hover:text-gold-400 transition-colors duration-300 tracking-wide uppercase"
                    >
                        {{ t(link.name) }}
                    </Link>
                </div>

                <!-- Right side -->
                <div class="hidden lg:flex items-center gap-4">
                    <!-- Language Switcher -->
                    <div class="flex items-center bg-white/10 rounded-full overflow-hidden">
                        <button
                            @click="switchLocale('vi')"
                            class="px-3 py-1.5 text-xs font-semibold transition-all duration-300"
                            :class="locale === 'vi' ? 'bg-gold-500 text-white' : 'text-white/70 hover:text-white'"
                        >
                            VI
                        </button>
                        <button
                            @click="switchLocale('en')"
                            class="px-3 py-1.5 text-xs font-semibold transition-all duration-300"
                            :class="locale === 'en' ? 'bg-gold-500 text-white' : 'text-white/70 hover:text-white'"
                        >
                            EN
                        </button>
                    </div>

                    <!-- Auth -->
                    <template v-if="page.props.auth.user">
                        <div class="relative">
                            <button
                                @click="toggleUserMenu"
                                class="flex items-center gap-2 text-white/80 hover:text-gold-400 text-sm font-medium transition-colors"
                            >
                                <div class="w-8 h-8 rounded-full bg-gold-500/20 border border-gold-500/40 flex items-center justify-center text-gold-400 text-xs font-bold uppercase">
                                    {{ page.props.auth.user.name.charAt(0) }}
                                </div>
                                <span class="max-w-[120px] truncate">{{ page.props.auth.user.name }}</span>
                                <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': isUserMenuOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <!-- Dropdown -->
                            <Transition
                                enter-active-class="transition duration-200 ease-out"
                                enter-from-class="opacity-0 scale-95 -translate-y-1"
                                enter-to-class="opacity-100 scale-100 translate-y-0"
                                leave-active-class="transition duration-150 ease-in"
                                leave-from-class="opacity-100 scale-100 translate-y-0"
                                leave-to-class="opacity-0 scale-95 -translate-y-1"
                            >
                                <div
                                    v-if="isUserMenuOpen"
                                    class="absolute right-0 mt-3 w-56 bg-white rounded-xl shadow-2xl border border-gray-100 py-2 z-50"
                                    @mouseleave="closeUserMenu"
                                >
                                    <div class="px-4 py-3 border-b border-gray-100">
                                        <p class="text-sm font-semibold text-navy-500 truncate">{{ page.props.auth.user.name }}</p>
                                        <p class="text-xs text-gray-400 truncate">{{ page.props.auth.user.email }}</p>
                                    </div>

                                    <div class="py-1">
                                        <Link href="/booking/success" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-gold-50 hover:text-gold-700 transition-colors" @click="closeUserMenu">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                            </svg>
                                            {{ t('my_bookings') || 'My Bookings' }}
                                        </Link>

                                        <Link href="/profile" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-gold-50 hover:text-gold-700 transition-colors" @click="closeUserMenu">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                            </svg>
                                            {{ t('profile') || 'Profile' }}
                                        </Link>

                                        <Link v-if="page.props.auth.user.is_admin" href="/admin" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-gold-50 hover:text-gold-700 transition-colors" @click="closeUserMenu">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                            {{ t('admin_panel') || 'Admin Panel' }}
                                        </Link>
                                    </div>

                                    <div class="border-t border-gray-100 pt-1">
                                        <button @click="logout(); closeUserMenu()" class="flex items-center gap-3 w-full px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                            </svg>
                                            {{ t('logout') || 'Logout' }}
                                        </button>
                                    </div>
                                </div>
                            </Transition>
                        </div>
                    </template>
                    <template v-else>
                        <Link href="/login" class="text-white/80 hover:text-gold-400 text-sm font-medium transition-colors">
                            {{ t('login') || 'Login' }}
                        </Link>
                        <Link href="/register" class="btn-gold text-xs !py-2 !px-4">
                            {{ t('register') || 'Register' }}
                        </Link>
                    </template>
                </div>

                <!-- Mobile menu button -->
                <button
                    @click="isMobileMenuOpen = !isMobileMenuOpen"
                    class="lg:hidden text-white p-2"
                >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path v-if="!isMobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Mobile Menu -->
            <Transition
                enter-active-class="transition duration-300 ease-out"
                enter-from-class="opacity-0 -translate-y-4"
                enter-to-class="opacity-100 translate-y-0"
                leave-active-class="transition duration-200 ease-in"
                leave-from-class="opacity-100 translate-y-0"
                leave-to-class="opacity-0 -translate-y-4"
            >
                <div v-if="isMobileMenuOpen" class="lg:hidden mt-4 pb-4 border-t border-white/10">
                    <div class="flex flex-col gap-1 mt-4">
                        <Link
                            v-for="link in navLinks"
                            :key="link.name"
                            :href="link.href"
                            class="px-4 py-3 text-white/80 hover:text-gold-400 hover:bg-white/5 rounded-lg transition-all text-sm uppercase tracking-wide"
                            @click="isMobileMenuOpen = false"
                        >
                            {{ t(link.name) }}
                        </Link>
                    </div>

                    <!-- Mobile Auth -->
                    <div class="mt-4 pt-4 border-t border-white/10">
                        <template v-if="page.props.auth.user">
                            <div class="px-4 py-2 mb-2">
                                <p class="text-white font-semibold text-sm">{{ page.props.auth.user.name }}</p>
                                <p class="text-white/50 text-xs">{{ page.props.auth.user.email }}</p>
                            </div>
                            <Link href="/booking/success" class="px-4 py-3 text-white/80 hover:text-gold-400 hover:bg-white/5 rounded-lg transition-all text-sm flex items-center gap-2" @click="isMobileMenuOpen = false">
                                {{ t('my_bookings') || 'My Bookings' }}
                            </Link>
                            <Link href="/profile" class="px-4 py-3 text-white/80 hover:text-gold-400 hover:bg-white/5 rounded-lg transition-all text-sm flex items-center gap-2" @click="isMobileMenuOpen = false">
                                {{ t('profile') || 'Profile' }}
                            </Link>
                            <Link v-if="page.props.auth.user.is_admin" href="/admin" class="px-4 py-3 text-white/80 hover:text-gold-400 hover:bg-white/5 rounded-lg transition-all text-sm flex items-center gap-2" @click="isMobileMenuOpen = false">
                                {{ t('admin_panel') || 'Admin Panel' }}
                            </Link>
                            <button @click="logout(); isMobileMenuOpen = false" class="w-full text-left px-4 py-3 text-red-400 hover:bg-white/5 rounded-lg transition-all text-sm flex items-center gap-2">
                                {{ t('logout') || 'Logout' }}
                            </button>
                        </template>
                        <template v-else>
                            <div class="flex items-center gap-3 px-4">
                                <Link href="/login" class="flex-1 text-center py-2.5 text-white/80 border border-white/20 rounded-lg hover:bg-white/5 text-sm font-medium transition-all" @click="isMobileMenuOpen = false">
                                    {{ t('login') || 'Login' }}
                                </Link>
                                <Link href="/register" class="flex-1 text-center py-2.5 bg-gold-500 text-white rounded-lg hover:bg-gold-600 text-sm font-medium transition-all" @click="isMobileMenuOpen = false">
                                    {{ t('register') || 'Register' }}
                                </Link>
                            </div>
                        </template>
                    </div>
                </div>
            </Transition>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        <slot />
    </main>

    <!-- Footer -->
    <footer class="bg-navy-700 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                <!-- Brand -->
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-full bg-gold-500 flex items-center justify-center text-white font-display font-bold text-lg">
                            H
                        </div>
                        <div>
                            <span class="font-display text-xl font-bold">HaLong</span>
                            <span class="text-gold-400 font-display text-xl font-bold">24h</span>
                        </div>
                    </div>
                    <p class="text-white/60 text-sm leading-relaxed">
                        {{ t('footer_about') }}
                    </p>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="font-display text-gold-400 text-lg mb-4">{{ t('quick_links') }}</h4>
                    <div class="flex flex-col gap-2">
                        <Link
                            v-for="link in navLinks"
                            :key="link.name"
                            :href="link.href"
                            class="text-white/60 hover:text-gold-400 text-sm transition-colors"
                        >
                            {{ t(link.name) }}
                        </Link>
                    </div>
                </div>

                <!-- Contact -->
                <div>
                    <h4 class="font-display text-gold-400 text-lg mb-4">{{ t('contact') }}</h4>
                    <div class="flex flex-col gap-3 text-sm text-white/60">
                        <div class="flex items-start gap-2">
                            <svg class="w-4 h-4 mt-0.5 text-gold-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>A13 Mon Bay, TP. Hạ Long, Quảng Ninh</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-gold-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            <a href="tel:0325992001" class="hover:text-gold-400 transition-colors">0325 992 001</a>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-gold-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <a href="mailto:halong24h.team@gmail.com" class="hover:text-gold-400 transition-colors">halong24h.team@gmail.com</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom bar -->
        <div class="border-t border-white/10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col sm:flex-row justify-between items-center gap-4">
                <p class="text-white/40 text-xs">
                    &copy; {{ new Date().getFullYear() }} HaLong24h. All rights reserved.
                </p>
                <div class="flex items-center gap-4">
                    <button @click="switchLocale('vi')" class="text-white/40 hover:text-gold-400 text-xs transition-colors">Tiếng Việt</button>
                    <span class="text-white/20">|</span>
                    <button @click="switchLocale('en')" class="text-white/40 hover:text-gold-400 text-xs transition-colors">English</button>
                </div>
            </div>
        </div>
    </footer>

    <!-- Floating Contact -->
    <div class="fixed bottom-6 right-6 z-40 flex flex-col gap-3">
        <a
            href="https://zalo.me/0325992001"
            target="_blank"
            class="w-14 h-14 rounded-full bg-blue-500 flex items-center justify-center text-white shadow-lg hover:shadow-xl hover:-translate-y-1 transition-all duration-300"
            title="Zalo"
        >
            <svg class="w-7 h-7" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm5.894 8.221l-1.97 6.53c-.145.489-.523.6-.907.373l-2.836-2.09-1.37 1.316c-.15.15-.278.278-.57.278l.204-2.89 5.263-4.756c.228-.204-.05-.318-.356-.114l-6.505 4.098-2.8-.876c-.607-.19-.618-.607.128-.9l10.937-4.217c.505-.19.95.114.782.848z"/>
            </svg>
        </a>
        <a
            href="tel:0325992001"
            class="w-14 h-14 rounded-full bg-green-500 flex items-center justify-center text-white shadow-lg hover:shadow-xl hover:-translate-y-1 transition-all duration-300 animate-pulse"
            title="Gọi ngay"
        >
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
            </svg>
        </a>
    </div>
</template>
