<script setup>
import { ref, computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { useLocale } from '@/composables/useLocale';
import { usePrice } from '@/composables/usePrice';

const { t, isVi } = useLocale();
const { formatPrice } = usePrice();

const props = defineProps({
    cruise: Object,
});

const cruise = computed(() => props.cruise);
const cabins = computed(() => cruise.value.cabins || []);
const itineraries = computed(() => cruise.value.itineraries || []);

function getCruiseName(c) {
    return isVi.value ? (c.name_vi || c.name) : (c.name_en || c.name);
}

function getCruiseDesc(c) {
    return isVi.value ? (c.desc_vi || c.description_vi) : (c.desc_en || c.description_en);
}

function getCruiseRoute(c) {
    return isVi.value ? (c.route_vi || c.route) : (c.route_en || c.route);
}

// Sticky tab navigation
const activeTab = ref('overview');
const tabs = [
    { id: 'overview', label: 'tab_overview' },
    { id: 'itinerary', label: 'tab_itinerary' },
    { id: 'cabins', label: 'tab_cabins' },
    { id: 'amenities', label: 'tab_amenities' },
];

function scrollToSection(id) {
    activeTab.value = id;
    const el = document.getElementById(id);
    if (el) {
        const offset = 120;
        const y = el.getBoundingClientRect().top + window.pageYOffset - offset;
        window.scrollTo({ top: y, behavior: 'smooth' });
    }
}

// Group itineraries by day
const itineraryByDay = computed(() => {
    const groups = {};
    itineraries.value.forEach(item => {
        const day = item.day || 1;
        if (!groups[day]) groups[day] = [];
        groups[day].push(item);
    });
    return groups;
});
</script>

<template>
    <Head>
        <title>{{ getCruiseName(cruise) }} - HaLong24h</title>
        <meta name="description" :content="getCruiseDesc(cruise)" />
    </Head>

    <GuestLayout>
        <!-- ========================================
             HERO SECTION
             ======================================== -->
        <section class="relative h-80 md:h-[550px] flex items-end overflow-hidden">
            <div class="absolute inset-0">
                <img
                    :src="cruise.image || 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=1920&q=80'"
                    :alt="getCruiseName(cruise)"
                    class="w-full h-full object-cover"
                />
                <div class="absolute inset-0 bg-gradient-to-t from-navy-900/90 via-navy-900/30 to-transparent"></div>
            </div>
            <div class="relative z-10 max-w-7xl mx-auto px-4 pb-10 md:pb-16 w-full">
                <!-- Star Class -->
                <div class="flex items-center gap-1 mb-3">
                    <svg v-for="n in (cruise.star_class || 0)" :key="n" class="w-5 h-5 text-gold-400" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                </div>
                <h1 class="font-display text-3xl md:text-5xl lg:text-6xl font-bold text-white mb-3">
                    {{ getCruiseName(cruise) }}
                </h1>
                <div v-if="getCruiseRoute(cruise)" class="flex items-center gap-2 text-white/70 text-lg">
                    <svg class="w-5 h-5 text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    {{ getCruiseRoute(cruise) }}
                </div>
            </div>
        </section>

        <!-- ========================================
             STATS BAR
             ======================================== -->
        <section class="bg-white border-b border-navy-100">
            <div class="max-w-7xl mx-auto px-4">
                <div class="grid grid-cols-2 md:grid-cols-4 divide-x divide-navy-100">
                    <div class="py-6 text-center">
                        <div class="font-display text-2xl font-bold text-navy-600">{{ cruise.cabin_count || '--' }}</div>
                        <div class="text-navy-400 text-xs uppercase tracking-wider mt-1">{{ t('cabins') }}</div>
                    </div>
                    <div class="py-6 text-center">
                        <div class="font-display text-2xl font-bold text-navy-600">{{ cruise.year || '--' }}</div>
                        <div class="text-navy-400 text-xs uppercase tracking-wider mt-1">{{ t('launched') }}</div>
                    </div>
                    <div class="py-6 text-center">
                        <div class="font-display text-2xl font-bold text-navy-600">2{{ t('d') }}1{{ t('n') }}</div>
                        <div class="text-navy-400 text-xs uppercase tracking-wider mt-1">{{ t('duration') }}</div>
                    </div>
                    <div class="py-6 text-center">
                        <div class="flex items-center justify-center gap-1">
                            <svg class="w-5 h-5 text-gold-400" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                            <span class="font-display text-2xl font-bold text-navy-600">{{ cruise.rating ? Number(cruise.rating).toFixed(1) : '--' }}</span>
                        </div>
                        <div class="text-navy-400 text-xs uppercase tracking-wider mt-1">{{ t('rating') }}</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ========================================
             STICKY TAB NAVIGATION
             ======================================== -->
        <nav class="sticky top-16 z-30 bg-white/95 backdrop-blur-md border-b border-navy-100 shadow-sm">
            <div class="max-w-7xl mx-auto px-4">
                <div class="flex items-center gap-0 overflow-x-auto">
                    <button
                        v-for="tab in tabs"
                        :key="tab.id"
                        @click="scrollToSection(tab.id)"
                        class="px-6 py-4 text-sm font-semibold uppercase tracking-wider whitespace-nowrap transition-colors border-b-2"
                        :class="activeTab === tab.id
                            ? 'text-gold-600 border-gold-500'
                            : 'text-navy-400 border-transparent hover:text-navy-600'"
                    >
                        {{ t(tab.label) }}
                    </button>
                </div>
            </div>
        </nav>

        <!-- ========================================
             TAB CONTENT
             ======================================== -->
        <div class="max-w-7xl mx-auto px-4 py-12">
            <!-- OVERVIEW -->
            <section id="overview" class="mb-20">
                <h2 class="font-display text-3xl font-bold text-navy-600 mb-6 flex items-center gap-3">
                    <span class="w-8 h-0.5 bg-gold-500"></span>
                    {{ t('overview') }}
                </h2>

                <div class="lg:grid lg:grid-cols-3 lg:gap-10">
                    <div class="lg:col-span-2">
                        <div class="prose prose-navy max-w-none text-navy-500 leading-relaxed mb-8 whitespace-pre-line">{{ getCruiseDesc(cruise) }}</div>

                        <!-- Highlights -->
                        <div v-if="cruise.highlights?.length" class="mb-8">
                            <h3 class="font-display text-xl font-bold text-navy-600 mb-4">{{ t('highlights') }}</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                <div
                                    v-for="(hl, i) in cruise.highlights"
                                    :key="i"
                                    class="flex items-center gap-3 bg-cream-50 rounded-xl p-4"
                                >
                                    <div class="w-8 h-8 rounded-full bg-gold-100 flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    </div>
                                    <span class="text-navy-600 text-sm font-medium">{{ isVi ? (hl.name_vi || hl) : (hl.name_en || hl) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Rating Card -->
                    <div class="lg:col-span-1">
                        <div class="bg-navy-500 rounded-2xl p-6 text-center">
                            <div class="text-white/60 text-sm uppercase tracking-wider mb-2">{{ t('guest_rating') }}</div>
                            <div class="font-display text-5xl font-bold text-gold-400 mb-2">
                                {{ cruise.rating ? Number(cruise.rating).toFixed(1) : '--' }}
                            </div>
                            <div class="flex items-center justify-center gap-0.5 mb-3">
                                <svg v-for="n in 5" :key="n" class="w-5 h-5" :class="n <= Math.round(cruise.rating || 0) ? 'text-gold-400' : 'text-white/20'" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            </div>
                            <p class="text-white/50 text-xs">{{ t('based_on_reviews') }}</p>

                            <div class="mt-6 pt-6 border-t border-white/10">
                                <div class="text-white/50 text-xs uppercase tracking-wider mb-1">{{ t('price_from') }}</div>
                                <div class="font-display text-2xl font-bold text-gold-400">
                                    {{ cruise.price_from ? formatPrice(cruise.price_from) : '--' }}
                                </div>
                                <div class="text-white/50 text-xs">/ {{ t('person') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ITINERARY -->
            <section id="itinerary" class="mb-20">
                <h2 class="font-display text-3xl font-bold text-navy-600 mb-8 flex items-center gap-3">
                    <span class="w-8 h-0.5 bg-gold-500"></span>
                    {{ t('itinerary') }}
                </h2>

                <div v-if="Object.keys(itineraryByDay).length" class="space-y-10">
                    <div v-for="(items, day) in itineraryByDay" :key="day">
                        <!-- Day Header -->
                        <div class="flex items-center gap-4 mb-6">
                            <div class="w-14 h-14 rounded-full bg-gold-500 flex items-center justify-center shrink-0">
                                <span class="font-display text-xl font-bold text-white">{{ day }}</span>
                            </div>
                            <div>
                                <h3 class="font-display text-xl font-bold text-navy-600">
                                    {{ t('day') }} {{ day }}
                                </h3>
                                <p v-if="items[0]?.day_title" class="text-navy-400 text-sm">
                                    {{ isVi ? (items[0].day_title_vi || items[0].day_title) : (items[0].day_title_en || items[0].day_title) }}
                                </p>
                            </div>
                        </div>

                        <!-- Timeline -->
                        <div class="ml-7 border-l-2 border-gold-200 pl-8 space-y-6">
                            <div
                                v-for="(item, idx) in items"
                                :key="idx"
                                class="relative"
                            >
                                <!-- Dot -->
                                <div class="absolute -left-[41px] top-1 w-4 h-4 rounded-full bg-white border-2 border-gold-500"></div>

                                <div class="bg-cream-50 rounded-xl p-5">
                                    <div v-if="item.time" class="text-gold-600 font-semibold text-sm mb-1">{{ item.time }}</div>
                                    <h4 class="font-semibold text-navy-600 mb-1">
                                        {{ isVi ? (item.title_vi || item.title) : (item.title_en || item.title) }}
                                    </h4>
                                    <p v-if="item.description_vi || item.description_en || item.description" class="text-navy-400 text-sm leading-relaxed">
                                        {{ isVi ? (item.description_vi || item.description) : (item.description_en || item.description) }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div v-else class="text-center py-12 bg-cream-50 rounded-2xl">
                    <p class="text-navy-400">{{ t('itinerary_coming_soon') }}</p>
                </div>
            </section>

            <!-- CABINS -->
            <section id="cabins" class="mb-20">
                <h2 class="font-display text-3xl font-bold text-navy-600 mb-8 flex items-center gap-3">
                    <span class="w-8 h-0.5 bg-gold-500"></span>
                    {{ t('cabins') }}
                </h2>

                <div v-if="cabins.length" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div
                        v-for="cabin in cabins"
                        :key="cabin.id"
                        class="bg-white rounded-2xl overflow-hidden shadow-luxury hover:shadow-luxury-hover transition-all duration-500 hover:-translate-y-1"
                    >
                        <!-- Cabin Image -->
                        <div v-if="cabin.image" class="h-48 overflow-hidden">
                            <img :src="cabin.image" :alt="isVi ? cabin.name_vi : cabin.name_en" class="w-full h-full object-cover" loading="lazy" />
                        </div>
                        <div v-else class="h-48 bg-navy-100 flex items-center justify-center">
                            <svg class="w-12 h-12 text-navy-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        </div>

                        <div class="p-5">
                            <h3 class="font-display text-lg font-bold text-navy-600 mb-2">
                                {{ isVi ? (cabin.name_vi || cabin.name) : (cabin.name_en || cabin.name) }}
                            </h3>

                            <div class="space-y-2 text-sm text-navy-400 mb-4">
                                <div v-if="cabin.size" class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-gold-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/></svg>
                                    {{ cabin.size }}m²
                                </div>
                                <div v-if="cabin.bed_config || cabin.bed_config_vi" class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-gold-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 19h16M4 15h16M4 11h16M4 7h16"/></svg>
                                    {{ isVi ? (cabin.bed_config_vi || cabin.bed_config) : (cabin.bed_config_en || cabin.bed_config) }}
                                </div>
                            </div>

                            <p v-if="cabin.description_vi || cabin.description_en || cabin.description" class="text-navy-400 text-sm mb-4 line-clamp-2">
                                {{ isVi ? (cabin.description_vi || cabin.description) : (cabin.description_en || cabin.description) }}
                            </p>

                            <div class="pt-4 border-t border-navy-100">
                                <div class="text-xs text-navy-400 mb-1">{{ t('price_from') }}</div>
                                <div class="font-display text-xl font-bold text-gold-600">
                                    {{ cabin.price ? formatPrice(cabin.price) : '--' }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div v-else class="text-center py-12 bg-cream-50 rounded-2xl">
                    <p class="text-navy-400">{{ t('cabins_coming_soon') }}</p>
                </div>
            </section>

            <!-- AMENITIES -->
            <section id="amenities" class="mb-20">
                <h2 class="font-display text-3xl font-bold text-navy-600 mb-8 flex items-center gap-3">
                    <span class="w-8 h-0.5 bg-gold-500"></span>
                    {{ t('amenities') }}
                </h2>

                <div v-if="cruise.amenities?.length" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                    <div
                        v-for="(amenity, i) in cruise.amenities"
                        :key="i"
                        class="bg-cream-50 rounded-xl p-5 text-center hover:bg-white hover:shadow-luxury transition-all duration-300"
                    >
                        <div class="w-12 h-12 mx-auto mb-3 rounded-full bg-gold-100 flex items-center justify-center">
                            <svg class="w-6 h-6 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <span class="text-navy-600 text-sm font-medium">
                            {{ isVi ? (amenity.name_vi || amenity) : (amenity.name_en || amenity) }}
                        </span>
                    </div>
                </div>

                <div v-else class="text-center py-12 bg-cream-50 rounded-2xl">
                    <p class="text-navy-400">{{ t('amenities_coming_soon') }}</p>
                </div>
            </section>
        </div>

        <!-- ========================================
             CTA SECTION
             ======================================== -->
        <section class="relative py-24 px-4 overflow-hidden">
            <div class="absolute inset-0">
                <img
                    src="https://images.unsplash.com/photo-1528127269322-539801943592?w=1920&q=80"
                    alt="Ha Long Bay"
                    class="w-full h-full object-cover"
                />
                <div class="absolute inset-0 bg-navy-900/80"></div>
            </div>
            <div class="relative z-10 text-center max-w-3xl mx-auto">
                <h2 class="font-display text-3xl md:text-5xl font-bold text-white mb-4">
                    {{ t('cruise_book_cta_title') }}
                </h2>
                <p class="text-white/60 text-lg mb-10">
                    {{ t('cruise_book_cta_desc') }}
                </p>
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                    <a href="tel:0325992001" class="btn-gold text-sm tracking-widest flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        {{ t('call_now') }} - 0325 992 001
                    </a>
                    <a href="https://zalo.me/0325992001" target="_blank" class="border border-white/30 text-white px-8 py-3 rounded text-sm tracking-widest uppercase font-semibold hover:bg-white/10 transition-all duration-300 flex items-center gap-2">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm5.894 8.221l-1.97 6.53c-.145.489-.523.6-.907.373l-2.836-2.09-1.37 1.316c-.15.15-.278.278-.57.278l.204-2.89 5.263-4.756c.228-.204-.05-.318-.356-.114l-6.505 4.098-2.8-.876c-.607-.19-.618-.607.128-.9l10.937-4.217c.505-.19.95.114.782.848z"/>
                        </svg>
                        Zalo
                    </a>
                </div>
            </div>
        </section>
    </GuestLayout>
</template>
