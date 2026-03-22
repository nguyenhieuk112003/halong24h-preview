<script setup>
import { Head } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { useLocale } from '@/Composables/useLocale';
import { usePrice } from '@/Composables/usePrice';
import { computed } from 'vue';

const { t, isVi } = useLocale();
const { formatPrice } = usePrice();

const props = defineProps({
    services: { type: Array, default: () => [] },
});

const regularServices = computed(() => props.services.filter(s => !s.is_combo));
const comboServices = computed(() => props.services.filter(s => s.is_combo));

function tr(obj, fallback = '') {
    if (!obj) return fallback;
    if (typeof obj === 'string') return obj;
    const locale = isVi.value ? 'vi' : 'en';
    return obj[locale] || obj['vi'] || fallback;
}

function getName(s) {
    return tr(s.name);
}

function getDesc(s) {
    return tr(s.desc);
}

function getHighlights(s) {
    const raw = s.highlights;
    if (!raw) return [];
    const locale = isVi.value ? 'vi' : 'en';
    const items = typeof raw === 'object' ? (raw[locale] || raw['vi']) : raw;
    if (!items) return [];
    if (typeof items === 'string') {
        try { return JSON.parse(items); } catch { return []; }
    }
    return Array.isArray(items) ? items : [];
}

function getCategory(s) {
    return tr(s.category);
}

function renderStars(rating) {
    const full = Math.floor(rating);
    const half = rating % 1 >= 0.3;
    return { full, half };
}
</script>

<template>
    <Head>
        <title>{{ t('services_page_title') }} - HaLong24h</title>
        <meta name="description" :content="t('services_page_desc')" />
    </Head>

    <GuestLayout>
        <!-- ========================================
             HERO BANNER
             ======================================== -->
        <section class="relative h-80 md:h-[450px] flex items-center justify-center overflow-hidden">
            <div class="absolute inset-0">
                <img
                    src="https://images.unsplash.com/photo-1528127269322-539801943592?w=1920&q=80"
                    alt="Services"
                    class="w-full h-full object-cover"
                />
                <div class="absolute inset-0 bg-gradient-to-b from-navy-900/50 via-navy-900/40 to-navy-900/70"></div>
            </div>
            <div class="relative z-10 text-center max-w-4xl mx-auto px-4">
                <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm border border-white/20 rounded-full px-5 py-2 mb-6">
                    <span class="w-2 h-2 rounded-full bg-gold-400 animate-pulse"></span>
                    <span class="text-white/90 text-sm tracking-widest uppercase">{{ t('tourist_services') }}</span>
                </div>
                <h1 class="font-display text-4xl md:text-6xl font-bold text-white leading-tight mb-4">
                    {{ t('services_hero_title') }}
                </h1>
                <p class="text-white/70 text-lg md:text-xl max-w-2xl mx-auto">
                    {{ t('services_hero_subtitle') }}
                </p>
            </div>
        </section>

        <!-- ========================================
             PAGE TITLE
             ======================================== -->
        <section class="pt-12 pb-8 px-4 bg-white">
            <div class="max-w-6xl mx-auto text-center">
                <h2 class="font-display text-3xl md:text-4xl font-bold text-gray-900 mb-3">
                    {{ isVi ? 'Vé Tham Quan Sun World Hạ Long' : 'Sun World Ha Long Tickets' }}
                </h2>
                <p class="text-gray-500 max-w-3xl mx-auto text-sm md:text-base leading-relaxed">
                    {{ isVi
                        ? 'Khám phá quần thể giải trí Sun World Hạ Long với cáp treo, công viên giải trí, công viên nước, và nhiều trải nghiệm hấp dẫn khác'
                        : 'Explore Sun World Ha Long with cable cars, amusement parks, water parks, and many more exciting experiences'
                    }}
                </p>
            </div>
        </section>

        <!-- ========================================
             REGULAR SERVICE CARDS (Alternating layout)
             ======================================== -->
        <section class="py-8 px-4 bg-gray-50/50">
            <div class="max-w-6xl mx-auto space-y-8">
                <div
                    v-for="(service, index) in regularServices"
                    :key="service.id"
                    class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-lg transition-shadow duration-300"
                >
                    <div class="flex flex-col" :class="index % 2 === 0 ? 'md:flex-row' : 'md:flex-row-reverse'">
                        <!-- Image side -->
                        <div class="relative md:w-[45%] h-64 md:h-auto md:min-h-[360px] overflow-hidden">
                            <img
                                :src="service.image || 'https://images.unsplash.com/photo-1528127269322-539801943592?w=800&q=80'"
                                :alt="getName(service)"
                                class="w-full h-full object-cover"
                            />
                            <!-- Category badge -->
                            <div v-if="getCategory(service)" class="absolute top-4 left-4 bg-emerald-700/90 text-white text-xs font-medium px-3 py-1.5 rounded-full backdrop-blur-sm flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                {{ getCategory(service) }}
                            </div>
                        </div>

                        <!-- Content side -->
                        <div class="md:w-[55%] p-6 md:p-8 flex flex-col justify-center">
                            <!-- Title + Rating -->
                            <div class="mb-3">
                                <h2 class="font-display text-xl md:text-2xl font-bold text-gray-900 mb-2">
                                    {{ getName(service) }}
                                </h2>
                                <div v-if="service.rating" class="flex items-center gap-2">
                                    <div class="flex items-center gap-0.5">
                                        <template v-for="i in renderStars(service.rating).full" :key="'full-'+i">
                                            <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        </template>
                                        <svg v-if="renderStars(service.rating).half" class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    </div>
                                    <span class="text-sm font-semibold text-gray-800">{{ service.rating }}</span>
                                    <span v-if="service.review_count" class="text-xs text-gray-400">({{ service.review_count.toLocaleString() }} {{ isVi ? 'đánh giá' : 'reviews' }})</span>
                                </div>
                            </div>

                            <!-- Description -->
                            <p class="text-gray-500 text-sm leading-relaxed mb-4">
                                {{ getDesc(service) }}
                            </p>

                            <!-- Highlights -->
                            <div v-if="getHighlights(service).length" class="flex flex-wrap gap-x-6 gap-y-2 mb-5">
                                <div v-for="(hl, hi) in getHighlights(service)" :key="hi" class="flex items-center gap-2 text-sm text-gray-600">
                                    <svg class="w-4 h-4 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    {{ hl }}
                                </div>
                            </div>

                            <!-- Price boxes -->
                            <div v-if="service.price_adult" class="flex flex-wrap gap-3 mb-3">
                                <div class="border border-gray-200 rounded-xl px-5 py-3 text-center min-w-[130px]">
                                    <div class="flex items-center justify-center gap-1.5 text-xs text-gray-400 mb-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                        {{ isVi ? 'Người lớn' : 'Adult' }}
                                    </div>
                                    <div class="text-lg font-bold text-emerald-700">{{ formatPrice(service.price_adult) }}</div>
                                </div>
                                <div v-if="service.price_child" class="border border-gray-200 rounded-xl px-5 py-3 text-center min-w-[130px]">
                                    <div class="flex items-center justify-center gap-1.5 text-xs text-gray-400 mb-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                        {{ isVi ? 'Trẻ em' : 'Children' }}
                                    </div>
                                    <div class="text-lg font-bold text-emerald-700">{{ formatPrice(service.price_child) }}</div>
                                </div>
                            </div>

                            <!-- Free note -->
                            <p v-if="service.price_adult" class="text-xs text-gray-400 italic mb-5">
                                <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                {{ isVi ? 'Miễn phí trẻ em dưới 1m chiều cao' : 'Free for children under 1m height' }}
                            </p>

                            <!-- Action buttons -->
                            <div class="flex flex-wrap gap-3">
                                <a href="https://zalo.me/0325992001" target="_blank" class="inline-flex items-center justify-center gap-2 px-6 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white rounded-lg text-sm font-semibold transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                                    {{ isVi ? 'Đặt vé ngay' : 'Book Now' }}
                                </a>
                                <a href="https://zalo.me/0325992001" target="_blank" class="inline-flex items-center justify-center gap-2 px-6 py-2.5 bg-blue-500 hover:bg-blue-600 text-white rounded-lg text-sm font-semibold transition-colors">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm4.64 6.8c-.15 1.58-.8 5.42-1.13 7.19-.14.75-.42 1-.68 1.03-.58.05-1.02-.38-1.58-.75-.88-.58-1.38-.94-2.23-1.5-.99-.65-.35-1.01.22-1.59.15-.15 2.71-2.48 2.76-2.69.01-.03.01-.14-.07-.2-.08-.06-.19-.04-.27-.02-.12.03-1.99 1.27-5.63 3.72-.53.37-1.01.55-1.44.54-.47-.01-1.38-.27-2.06-.49-.83-.27-1.49-.42-1.43-.88.03-.24.37-.49 1.02-.75 3.98-1.73 6.64-2.88 7.97-3.44 3.8-1.58 4.59-1.86 5.1-1.87.11 0 .37.03.53.17.14.12.18.28.2.45-.01.06.01.24 0 .37z"/></svg>
                                    Zalo
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ========================================
             COMBO SECTION
             ======================================== -->
        <section v-if="comboServices.length" class="relative py-16 md:py-20 px-4 overflow-hidden bg-gradient-to-br from-emerald-50 via-white to-teal-50">
            <!-- Decorative background elements -->
            <div class="absolute inset-0 pointer-events-none">
                <div class="absolute top-0 left-1/4 w-72 h-72 bg-emerald-200/20 rounded-full blur-3xl"></div>
                <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-teal-200/20 rounded-full blur-3xl"></div>
                <div class="absolute top-1/2 left-0 w-48 h-48 bg-yellow-200/15 rounded-full blur-2xl"></div>
            </div>

            <div class="relative max-w-6xl mx-auto">
                <!-- Section header -->
                <div class="text-center mb-12">
                    <span class="inline-flex items-center gap-2 bg-gradient-to-r from-emerald-500 to-teal-500 text-white text-xs font-bold px-5 py-2 rounded-full mb-4 shadow-lg shadow-emerald-500/25">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ isVi ? 'Combo tiết kiệm' : 'Value Combos' }}
                    </span>
                    <h2 class="font-display text-3xl md:text-4xl font-bold text-gray-900 mb-3">
                        {{ isVi ? 'Combo Vé Tiết Kiệm' : 'Value Combo Tickets' }}
                    </h2>
                    <p class="text-gray-500 text-base max-w-lg mx-auto">
                        {{ isVi ? 'Mua combo để tiết kiệm đến 40% so với mua vé lẻ' : 'Buy combos to save up to 40% compared to individual tickets' }}
                    </p>
                </div>

                <!-- Combo cards grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div
                        v-for="(combo, ci) in comboServices"
                        :key="combo.id"
                        class="group relative rounded-3xl overflow-hidden transition-all duration-500 hover:-translate-y-2"
                        :class="ci === 0
                            ? 'bg-white border-2 border-gray-200 hover:border-emerald-300 hover:shadow-xl hover:shadow-emerald-100/50'
                            : 'bg-gradient-to-br from-emerald-600 to-teal-700 border-2 border-emerald-500 hover:shadow-2xl hover:shadow-emerald-500/30'"
                    >
                        <!-- Best value ribbon for premium combo -->
                        <div v-if="ci === 1" class="absolute top-5 -right-[35px] z-10 rotate-45">
                            <div class="bg-gradient-to-r from-red-500 via-orange-500 to-red-500 text-white text-[10px] font-bold px-10 py-1.5 text-center shadow-lg shadow-red-500/40 animate-pulse">
                                {{ isVi ? 'Tiết kiệm nhất' : 'Best Value' }}
                            </div>
                        </div>

                        <!-- Decorative pattern for premium card -->
                        <div v-if="ci === 1" class="absolute inset-0 pointer-events-none opacity-10">
                            <div class="absolute top-4 right-12 w-24 h-24 border-2 border-white rounded-full"></div>
                            <div class="absolute bottom-8 left-6 w-16 h-16 border-2 border-white rounded-full"></div>
                            <div class="absolute top-1/2 right-6 w-8 h-8 border-2 border-white rounded-full"></div>
                        </div>

                        <div class="relative p-7 md:p-9">
                            <!-- Icon + Title -->
                            <div class="flex items-center gap-4 mb-5">
                                <div class="w-14 h-14 rounded-2xl flex items-center justify-center shadow-md transition-transform duration-300 group-hover:scale-110 group-hover:rotate-3"
                                    :class="ci === 0 ? 'bg-gradient-to-br from-emerald-50 to-teal-100' : 'bg-white/20 backdrop-blur-sm'"
                                >
                                    <svg class="w-7 h-7" :class="ci === 0 ? 'text-emerald-600' : 'text-white'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                                </div>
                                <div>
                                    <h3 class="text-xl font-bold" :class="ci === 0 ? 'text-gray-900' : 'text-white'">
                                        {{ getName(combo) }}
                                    </h3>
                                    <div class="flex items-center gap-1 mt-1">
                                        <template v-for="i in 5" :key="'combo-star-'+ci+'-'+i">
                                            <svg class="w-3.5 h-3.5" :class="ci === 0 ? 'text-yellow-400' : 'text-yellow-300'" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        </template>
                                        <span class="text-xs ml-1" :class="ci === 0 ? 'text-gray-400' : 'text-white/60'">{{ combo.rating }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Description -->
                            <p class="text-sm leading-relaxed mb-6" :class="ci === 0 ? 'text-gray-500' : 'text-white/80'">
                                {{ getDesc(combo) }}
                            </p>

                            <!-- Price boxes -->
                            <div class="flex gap-4 mb-6">
                                <div class="flex-1 rounded-2xl p-4 text-center transition-transform duration-300 group-hover:scale-[1.02]"
                                    :class="ci === 0
                                        ? 'bg-gradient-to-b from-gray-50 to-white border border-gray-200 shadow-sm'
                                        : 'bg-white/15 backdrop-blur-sm border border-white/20'"
                                >
                                    <div class="text-xs mb-2 font-medium" :class="ci === 0 ? 'text-gray-400' : 'text-white/60'">
                                        {{ isVi ? 'Người lớn' : 'Adult' }}
                                    </div>
                                    <div class="text-2xl font-extrabold tracking-tight" :class="ci === 0 ? 'text-emerald-700' : 'text-white'">
                                        {{ formatPrice(combo.price_adult) }}
                                    </div>
                                </div>
                                <div class="flex-1 rounded-2xl p-4 text-center transition-transform duration-300 group-hover:scale-[1.02]"
                                    :class="ci === 0
                                        ? 'bg-gradient-to-b from-gray-50 to-white border border-gray-200 shadow-sm'
                                        : 'bg-white/15 backdrop-blur-sm border border-white/20'"
                                >
                                    <div class="text-xs mb-2 font-medium" :class="ci === 0 ? 'text-gray-400' : 'text-white/60'">
                                        {{ isVi ? 'Trẻ em' : 'Children' }}
                                    </div>
                                    <div class="text-2xl font-extrabold tracking-tight" :class="ci === 0 ? 'text-emerald-700' : 'text-white'">
                                        {{ formatPrice(combo.price_child) }}
                                    </div>
                                </div>
                            </div>

                            <!-- Highlights -->
                            <ul class="space-y-3 mb-7">
                                <li v-for="(hl, hi) in getHighlights(combo)" :key="hi" class="flex items-center gap-3 text-sm">
                                    <span class="flex-shrink-0 w-5 h-5 rounded-full flex items-center justify-center"
                                        :class="ci === 0 ? 'bg-emerald-100' : 'bg-white/20'"
                                    >
                                        <svg class="w-3 h-3" :class="ci === 0 ? 'text-emerald-600' : 'text-white'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                    </span>
                                    <span :class="ci === 0 ? 'text-gray-600' : 'text-white/90'">{{ hl }}</span>
                                </li>
                            </ul>

                            <!-- Action buttons -->
                            <div class="flex gap-3">
                                <a href="https://zalo.me/0325992001" target="_blank"
                                    class="flex-1 inline-flex items-center justify-center gap-2 py-3 rounded-xl text-sm font-bold transition-all duration-300 shadow-md hover:shadow-lg active:scale-95"
                                    :class="ci === 0
                                        ? 'bg-gradient-to-r from-emerald-600 to-emerald-700 hover:from-emerald-700 hover:to-emerald-800 text-white shadow-emerald-600/25'
                                        : 'bg-white text-emerald-700 hover:bg-gray-50 shadow-white/25'"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                                    {{ isVi ? 'Đặt vé ngay' : 'Book Now' }}
                                </a>
                                <a href="https://zalo.me/0325992001" target="_blank"
                                    class="flex-1 inline-flex items-center justify-center gap-2 py-3 rounded-xl text-sm font-bold transition-all duration-300 shadow-md hover:shadow-lg active:scale-95"
                                    :class="ci === 0
                                        ? 'bg-blue-500 hover:bg-blue-600 text-white shadow-blue-500/25'
                                        : 'bg-blue-500 hover:bg-blue-600 text-white shadow-blue-500/25'"
                                >
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm4.64 6.8c-.15 1.58-.8 5.42-1.13 7.19-.14.75-.42 1-.68 1.03-.58.05-1.02-.38-1.58-.75-.88-.58-1.38-.94-2.23-1.5-.99-.65-.35-1.01.22-1.59.15-.15 2.71-2.48 2.76-2.69.01-.03.01-.14-.07-.2-.08-.06-.19-.04-.27-.02-.12.03-1.99 1.27-5.63 3.72-.53.37-1.01.55-1.44.54-.47-.01-1.38-.27-2.06-.49-.83-.27-1.49-.42-1.43-.88.03-.24.37-.49 1.02-.75 3.98-1.73 6.64-2.88 7.97-3.44 3.8-1.58 4.59-1.86 5.1-1.87.11 0 .37.03.53.17.14.12.18.28.2.45-.01.06.01.24 0 .37z"/></svg>
                                    Zalo
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ========================================
             PRICE COMPARISON TABLE
             ======================================== -->
        <section class="py-16 md:py-20 px-4 bg-white">
            <div class="max-w-5xl mx-auto">
                <div class="text-center mb-10">
                    <h2 class="font-display text-3xl md:text-4xl font-bold text-gray-900 mb-3">
                        {{ isVi ? 'Bảng Giá Vé Sun World Hạ Long' : 'Sun World Ha Long Price List' }}
                    </h2>
                    <p class="text-gray-500 text-base">
                        {{ isVi ? 'So sánh giá vé các khu vui chơi và combo tiết kiệm' : 'Compare ticket prices for all parks and value combos' }}
                    </p>
                </div>

                <div class="bg-white rounded-3xl overflow-hidden shadow-xl shadow-gray-200/50 border border-gray-100">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="bg-gradient-to-r from-emerald-700 to-teal-700">
                                    <th class="text-left py-4 px-6 text-xs font-bold text-white uppercase tracking-wider">
                                        {{ isVi ? 'Dịch vụ' : 'Service' }}
                                    </th>
                                    <th class="text-center py-4 px-5 text-xs font-bold text-white uppercase tracking-wider">
                                        <div class="flex flex-col items-center gap-1">
                                            <svg class="w-4 h-4 text-emerald-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                            {{ isVi ? 'Người lớn' : 'Adult' }}
                                        </div>
                                    </th>
                                    <th class="text-center py-4 px-5 text-xs font-bold text-white uppercase tracking-wider">
                                        <div class="flex flex-col items-center gap-1">
                                            <svg class="w-4 h-4 text-emerald-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                            {{ isVi ? 'Trẻ em' : 'Children' }}
                                        </div>
                                    </th>
                                    <th class="text-center py-4 px-5 text-xs font-bold text-white uppercase tracking-wider">
                                        <div class="flex flex-col items-center gap-1">
                                            <svg class="w-4 h-4 text-emerald-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            {{ isVi ? 'Hiệu lực' : 'Validity' }}
                                        </div>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-for="(service, si) in services" :key="'table-'+service.id">
                                    <tr v-if="service.price_adult"
                                        class="border-b border-gray-100 transition-all duration-200 hover:bg-emerald-50/50 group"
                                        :class="service.is_combo ? 'bg-gradient-to-r from-emerald-50/80 to-teal-50/80' : (si % 2 === 0 ? 'bg-white' : 'bg-gray-50/30')"
                                    >
                                        <td class="py-4 px-6">
                                            <div class="flex items-center gap-3">
                                                <div class="w-1 h-8 rounded-full transition-all duration-300 group-hover:h-10"
                                                    :class="service.is_combo ? 'bg-gradient-to-b from-red-400 to-orange-400' : 'bg-emerald-400 opacity-0 group-hover:opacity-100'"
                                                ></div>
                                                <span class="font-semibold text-sm" :class="service.is_combo ? 'text-emerald-800' : 'text-gray-800'">
                                                    {{ getName(service) }}
                                                </span>
                                                <span v-if="service.is_combo"
                                                    class="bg-gradient-to-r from-red-500 to-orange-500 text-white text-[10px] font-bold px-2.5 py-1 rounded-full shadow-sm shadow-red-500/20"
                                                >
                                                    {{ isVi ? 'Tiết kiệm nhất' : 'Best Value' }}
                                                </span>
                                            </div>
                                        </td>
                                        <td class="py-4 px-5 text-center">
                                            <span class="text-sm font-bold" :class="service.is_combo ? 'text-emerald-700' : 'text-gray-700'">
                                                {{ formatPrice(service.price_adult) }}
                                            </span>
                                        </td>
                                        <td class="py-4 px-5 text-center">
                                            <span class="text-sm" :class="service.is_combo ? 'font-bold text-emerald-700' : 'text-gray-600'">
                                                {{ service.price_child ? formatPrice(service.price_child) : '-' }}
                                            </span>
                                        </td>
                                        <td class="py-4 px-5 text-center">
                                            <span class="inline-flex items-center gap-1 text-xs font-medium px-3 py-1 rounded-full"
                                                :class="service.is_combo && service.slug === 'combo-3-parks'
                                                    ? 'bg-teal-100 text-teal-700'
                                                    : 'bg-gray-100 text-gray-500'"
                                            >
                                                {{ service.is_combo && service.slug === 'combo-3-parks'
                                                    ? (isVi ? '2 ngày liên tiếp' : '2 consecutive days')
                                                    : (isVi ? 'Trong ngày' : 'Same day')
                                                }}
                                            </span>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-5 flex flex-col sm:flex-row items-center justify-between gap-3">
                    <p class="text-xs text-gray-400 italic flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-gray-300 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ isVi
                            ? 'Miễn phí trẻ em dưới 1m chiều cao | Giá có thể thay đổi theo mùa. Liên hệ để biết giá ưu đãi mới nhất.'
                            : 'Free for children under 1m height | Prices may vary by season. Contact us for the latest promotional prices.'
                        }}
                    </p>
                    <a href="https://zalo.me/0325992001" target="_blank"
                        class="inline-flex items-center gap-2 text-xs font-semibold text-emerald-600 hover:text-emerald-700 transition-colors whitespace-nowrap"
                    >
                        {{ isVi ? 'Liên hệ tư vấn' : 'Contact us' }}
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                </div>
            </div>
        </section>

        <!-- Empty state -->
        <section v-if="!services.length" class="py-20 px-4">
            <div class="text-center">
                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                </div>
                <p class="text-gray-400">{{ t('no_services_yet') }}</p>
            </div>
        </section>
    </GuestLayout>
</template>
