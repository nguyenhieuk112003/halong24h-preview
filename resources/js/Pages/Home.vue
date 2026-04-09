<script setup>
import { ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { useLocale } from '@/Composables/useLocale';
import { usePrice } from '@/Composables/usePrice';

const { t, isVi } = useLocale();
const { formatPrice } = usePrice();

const props = defineProps({
    featuredRooms: { type: Array, default: () => [] },
    cruises: { type: Array, default: () => [] },
    services: { type: Array, default: () => [] },
    carousels: { type: Array, default: () => [] },
});

// Search form
const searchForm = ref({
    check_in: '',
    check_out: '',
    adults: 2,
    children: 0,
});

function handleSearch() {
    router.get('/rooms', searchForm.value);
}

function tr(obj, fallback = '') {
    if (!obj) return fallback;
    if (typeof obj === 'string') return obj;
    const locale = isVi.value ? 'vi' : 'en';
    return obj[locale] || obj['vi'] || fallback;
}
</script>

<template>
    <Head>
        <title>{{ t('home_title') }}</title>
        <meta name="description" :content="t('home_description')" />
    </Head>

    <GuestLayout>
        <!-- ========================================
             HERO SECTION
             ======================================== -->
        <section class="relative h-screen min-h-[700px] flex items-center justify-center overflow-hidden">
            <!-- Background Image with Parallax -->
            <div class="absolute inset-0">
                <img
                    src="https://images.unsplash.com/photo-1573790387438-4da905039392?w=1920&q=80"
                    alt="Vịnh Hạ Long"
                    class="w-full h-full object-cover scale-110"
                    style="transform: translateZ(0);"
                />
                <div class="absolute inset-0 bg-gradient-to-b from-navy-900/60 via-navy-900/40 to-navy-900/80"></div>
            </div>

            <!-- Content -->
            <div class="relative z-10 text-center max-w-4xl mx-auto px-4">
                <div class="animate-fade-in">
                    <!-- Badge -->
                    <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm border border-white/20 rounded-full px-5 py-2 mb-8">
                        <span class="w-2 h-2 rounded-full bg-gold-400 animate-pulse"></span>
                        <span class="text-white/90 text-sm tracking-widest uppercase">{{ t('hero_badge') }}</span>
                    </div>

                    <!-- Title -->
                    <h1 class="font-display text-5xl md:text-7xl lg:text-8xl font-bold text-white leading-tight mb-6">
                        {{ t('hero_title_1') }}
                        <br />
                        <span class="text-gold-gradient">{{ t('hero_title_2') }}</span>
                    </h1>

                    <!-- Subtitle -->
                    <p class="text-white/70 text-lg md:text-xl max-w-2xl mx-auto mb-10 leading-relaxed">
                        {{ t('hero_subtitle') }}
                    </p>

                    <!-- CTA Buttons -->
                    <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                        <Link href="/rooms" class="btn-gold text-sm tracking-widest">
                            {{ t('explore_rooms') }}
                        </Link>
                        <Link href="/cruises" class="border border-white/30 text-white px-8 py-3 rounded text-sm tracking-widest uppercase font-semibold hover:bg-white/10 transition-all duration-300">
                            {{ t('explore_cruises') }}
                        </Link>
                    </div>
                </div>
            </div>

            <!-- Scroll indicator -->
            <div class="absolute bottom-8 left-1/2 -translate-x-1/2 animate-bounce">
                <div class="w-8 h-12 border-2 border-white/30 rounded-full flex justify-center pt-2">
                    <div class="w-1.5 h-3 bg-gold-400 rounded-full animate-pulse"></div>
                </div>
            </div>
        </section>

        <!-- ========================================
             SEARCH BAR
             ======================================== -->
        <section class="relative z-20 -mt-16 px-4">
            <div class="max-w-5xl mx-auto">
                <div class="bg-white rounded-2xl shadow-luxury p-6 md:p-8">
                    <form @submit.prevent="handleSearch" class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
                        <div>
                            <label class="block text-xs font-semibold text-navy-500 uppercase tracking-wider mb-2">
                                {{ t('check_in') }}
                            </label>
                            <input
                                type="date"
                                v-model="searchForm.check_in"
                                class="w-full border-navy-200 rounded-lg focus:border-gold-500 focus:ring-gold-500/20 text-navy-700"
                            />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-navy-500 uppercase tracking-wider mb-2">
                                {{ t('check_out') }}
                            </label>
                            <input
                                type="date"
                                v-model="searchForm.check_out"
                                class="w-full border-navy-200 rounded-lg focus:border-gold-500 focus:ring-gold-500/20 text-navy-700"
                            />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-navy-500 uppercase tracking-wider mb-2">
                                {{ t('adults') }}
                            </label>
                            <select v-model="searchForm.adults" class="w-full border-navy-200 rounded-lg focus:border-gold-500 focus:ring-gold-500/20 text-navy-700">
                                <option v-for="n in 20" :key="n" :value="n">{{ n }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-navy-500 uppercase tracking-wider mb-2">
                                {{ t('children') }}
                            </label>
                            <select v-model="searchForm.children" class="w-full border-navy-200 rounded-lg focus:border-gold-500 focus:ring-gold-500/20 text-navy-700">
                                <option v-for="n in 16" :key="n - 1" :value="n - 1">{{ n - 1 }}</option>
                            </select>
                        </div>
                        <div>
                            <button type="submit" class="btn-gold w-full text-sm !py-3">
                                {{ t('search') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </section>

        <!-- ========================================
             ABOUT SECTION
             ======================================== -->
        <section class="py-24 px-4">
            <div class="max-w-6xl mx-auto text-center">
                <div class="divider-diamond mb-6">
                    <span class="text-gold-500 text-2xl">&#9830;</span>
                </div>
                <h2 class="font-display text-3xl md:text-5xl font-bold text-navy-500 mb-6">
                    {{ t('about_halong_title') }}
                </h2>
                <p class="text-navy-400 text-lg max-w-3xl mx-auto leading-relaxed">
                    {{ t('about_halong_desc') }}
                </p>

                <!-- Stats -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8 mt-16">
                    <div class="text-center">
                        <div class="font-display text-4xl md:text-5xl font-bold text-gold-500 mb-2">50+</div>
                        <div class="text-navy-400 text-sm uppercase tracking-wider">{{ t('stat_rooms') }}</div>
                    </div>
                    <div class="text-center">
                        <div class="font-display text-4xl md:text-5xl font-bold text-gold-500 mb-2">6</div>
                        <div class="text-navy-400 text-sm uppercase tracking-wider">{{ t('stat_cruises') }}</div>
                    </div>
                    <div class="text-center">
                        <div class="font-display text-4xl md:text-5xl font-bold text-gold-500 mb-2">1000+</div>
                        <div class="text-navy-400 text-sm uppercase tracking-wider">{{ t('stat_guests') }}</div>
                    </div>
                    <div class="text-center">
                        <div class="font-display text-4xl md:text-5xl font-bold text-gold-500 mb-2">4.8</div>
                        <div class="text-navy-400 text-sm uppercase tracking-wider">{{ t('stat_rating') }}</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ========================================
             FEATURED ROOMS
             ======================================== -->
        <section class="py-24 px-4 bg-white">
            <div class="max-w-7xl mx-auto">
                <div class="text-center mb-16">
                    <div class="divider-diamond mb-6">
                        <span class="text-gold-500 text-2xl">&#9830;</span>
                    </div>
                    <h2 class="font-display text-3xl md:text-5xl font-bold text-navy-500 mb-4">
                        {{ t('featured_rooms_title') }}
                    </h2>
                    <p class="text-navy-400 max-w-2xl mx-auto">
                        {{ t('featured_rooms_desc') }}
                    </p>
                </div>

                <!-- Room Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <Link
                        v-for="room in featuredRooms"
                        :key="room.id"
                        :href="`/rooms/${room.slug || room.id}`"
                        class="group bg-white rounded-2xl overflow-hidden shadow-luxury hover:shadow-luxury-hover transition-all duration-500 hover:-translate-y-2 block"
                    >
                        <!-- Image -->
                        <div class="relative h-64 overflow-hidden">
                            <img
                                :src="room.thumbnail || 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800'"
                                :alt="tr(room.name)"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-navy-900/60 via-transparent to-transparent"></div>
                            <div class="absolute top-4 left-4">
                                <span class="bg-white/90 backdrop-blur-sm text-navy-700 text-xs font-bold px-3 py-1.5 rounded-full uppercase tracking-wider shadow-sm">
                                    {{ tr(room.property_type?.name) }}
                                </span>
                            </div>
                            <div class="absolute bottom-4 right-4">
                                <span class="bg-gold-500 text-white text-sm font-bold px-4 py-2 rounded-lg whitespace-nowrap shadow-lg">
                                    {{ formatPrice(room.price) }}<span class="text-gold-100 text-xs font-normal">/{{ t('night') }}</span>
                                </span>
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="p-5">
                            <!-- Room Name -->
                            <h3 class="font-display text-lg font-bold text-navy-600 mb-2 group-hover:text-gold-600 transition-colors line-clamp-1">
                                {{ tr(room.name) }}
                            </h3>

                            <!-- Specs -->
                            <div class="flex items-center gap-4 text-sm text-navy-400 mb-4">
                                <span v-if="room.area" class="flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-gold-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5v-4m0 4h-4m4 0l-5-5"/></svg>
                                    {{ room.area }}m²
                                </span>
                                <span v-if="room.bedroom_count" class="flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-gold-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-4 0h4"/></svg>
                                    {{ room.bedroom_count }} {{ t('bedrooms') || 'PN' }}
                                </span>
                                <span class="flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-gold-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    {{ room.adult }} {{ t('guests') }}
                                </span>
                            </div>

                            <span
                                class="inline-flex items-center text-gold-600 font-semibold text-sm group-hover:text-gold-700 transition-colors"
                            >
                                {{ t('view_details') }}
                                <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </span>
                        </div>
                    </Link>
                </div>

                <!-- View All -->
                <div class="text-center mt-12">
                    <Link href="/rooms" class="btn-navy text-sm tracking-widest">
                        {{ t('view_all_rooms') }}
                    </Link>
                </div>
            </div>
        </section>

        <!-- ========================================
             CRUISES SECTION
             ======================================== -->
        <section class="py-24 px-4 bg-navy-500">
            <div class="max-w-7xl mx-auto">
                <div class="text-center mb-16">
                    <div class="divider-diamond mb-6">
                        <span class="text-gold-400 text-2xl">&#9830;</span>
                    </div>
                    <h2 class="font-display text-3xl md:text-5xl font-bold text-white mb-4">
                        {{ t('cruises_title') }}
                    </h2>
                    <p class="text-white/60 max-w-2xl mx-auto">
                        {{ t('cruises_desc') }}
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <Link
                        v-for="cruise in cruises"
                        :key="cruise.id"
                        :href="`/cruises/${cruise.slug || cruise.id}`"
                        class="group bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl overflow-hidden hover:bg-white/10 transition-all duration-500 hover:-translate-y-2 block"
                    >
                        <div class="relative h-56 overflow-hidden">
                            <img
                                :src="cruise.image || 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=800'"
                                :alt="cruise.name"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                            />
                            <div class="absolute top-4 left-4 flex items-center gap-1">
                                <svg v-for="n in cruise.star_class" :key="n" class="w-4 h-4 text-gold-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            </div>
                            <div class="absolute bottom-4 right-4">
                                <span class="bg-gold-500/90 backdrop-blur-sm text-white text-xs font-bold px-3 py-1 rounded-full">
                                    {{ t('from') }} {{ cruise.price_from }}
                                </span>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="font-display text-xl font-bold text-white mb-2 group-hover:text-gold-400 transition-colors">
                                {{ cruise.name }}
                            </h3>
                            <p class="text-white/50 text-sm mb-4 line-clamp-2">
                                {{ cruise.desc?.[isVi ? 'vi' : 'en'] || cruise.desc?.vi || '' }}
                            </p>
                            <span
                                class="inline-flex items-center text-gold-400 font-semibold text-sm group-hover:text-gold-300 transition-colors"
                            >
                                {{ t('view_details') }}
                                <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </span>
                        </div>
                    </Link>
                </div>

                <div class="text-center mt-12">
                    <Link href="/cruises" class="border border-gold-500 text-gold-400 px-8 py-3 rounded text-sm tracking-widest uppercase font-semibold hover:bg-gold-500 hover:text-white transition-all duration-300">
                        {{ t('view_all_cruises') }}
                    </Link>
                </div>
            </div>
        </section>

        <!-- ========================================
             WHY CHOOSE US
             ======================================== -->
        <section class="py-24 px-4">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-16">
                    <div class="divider-diamond mb-6">
                        <span class="text-gold-500 text-2xl">&#9830;</span>
                    </div>
                    <h2 class="font-display text-3xl md:text-5xl font-bold text-navy-500 mb-4">
                        {{ t('why_choose_title') }}
                    </h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- Card 1 -->
                    <div class="text-center p-8 rounded-2xl hover:bg-white hover:shadow-luxury transition-all duration-500">
                        <div class="w-16 h-16 mx-auto mb-6 rounded-full bg-gold-100 flex items-center justify-center">
                            <svg class="w-8 h-8 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                        <h3 class="font-display text-xl font-bold text-navy-600 mb-3">{{ t('why_1_title') }}</h3>
                        <p class="text-navy-400 text-sm leading-relaxed">{{ t('why_1_desc') }}</p>
                    </div>

                    <!-- Card 2 -->
                    <div class="text-center p-8 rounded-2xl hover:bg-white hover:shadow-luxury transition-all duration-500">
                        <div class="w-16 h-16 mx-auto mb-6 rounded-full bg-gold-100 flex items-center justify-center">
                            <svg class="w-8 h-8 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h3 class="font-display text-xl font-bold text-navy-600 mb-3">{{ t('why_2_title') }}</h3>
                        <p class="text-navy-400 text-sm leading-relaxed">{{ t('why_2_desc') }}</p>
                    </div>

                    <!-- Card 3 -->
                    <div class="text-center p-8 rounded-2xl hover:bg-white hover:shadow-luxury transition-all duration-500">
                        <div class="w-16 h-16 mx-auto mb-6 rounded-full bg-gold-100 flex items-center justify-center">
                            <svg class="w-8 h-8 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                            </svg>
                        </div>
                        <h3 class="font-display text-xl font-bold text-navy-600 mb-3">{{ t('why_3_title') }}</h3>
                        <p class="text-navy-400 text-sm leading-relaxed">{{ t('why_3_desc') }}</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ========================================
             CTA SECTION
             ======================================== -->
        <section class="relative py-32 px-4 overflow-hidden">
            <div class="absolute inset-0">
                <img
                    src="https://images.unsplash.com/photo-1528127269322-539801943592?w=1920&q=80"
                    alt="Ha Long Bay"
                    class="w-full h-full object-cover"
                />
                <div class="absolute inset-0 bg-navy-900/70"></div>
            </div>
            <div class="relative z-10 text-center max-w-3xl mx-auto">
                <h2 class="font-display text-3xl md:text-5xl font-bold text-white mb-6">
                    {{ t('cta_title') }}
                </h2>
                <p class="text-white/70 text-lg mb-10">
                    {{ t('cta_desc') }}
                </p>
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                    <a href="tel:0325992001" class="btn-gold text-sm tracking-widest">
                        {{ t('call_now') }} - 0325 992 001
                    </a>
                    <a href="https://zalo.me/0325992001" target="_blank" class="border border-white/30 text-white px-8 py-3 rounded text-sm tracking-widest uppercase font-semibold hover:bg-white/10 transition-all">
                        {{ t('contact_zalo') }}
                    </a>
                </div>
            </div>
        </section>
    </GuestLayout>
</template>
