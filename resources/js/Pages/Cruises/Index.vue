<script setup>
import { Head, Link } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { useLocale } from '@/composables/useLocale';
import { usePrice } from '@/composables/usePrice';

const { t, isVi } = useLocale();
const { formatPrice } = usePrice();

const props = defineProps({
    cruises: { type: Array, default: () => [] },
});

function getCruiseName(cruise) {
    return cruise.name;
}

function getCruiseDesc(cruise) {
    return isVi.value ? (cruise.desc_vi || cruise.description_vi) : (cruise.desc_en || cruise.description_en);
}

function getCruiseRoute(cruise) {
    return isVi.value ? (cruise.route_vi || cruise.route) : (cruise.route_en || cruise.route);
}
</script>

<template>
    <Head>
        <title>{{ t('cruises_page_title') }} - HaLong24h</title>
        <meta name="description" :content="t('cruises_page_desc')" />
    </Head>

    <GuestLayout>
        <!-- ========================================
             HERO BANNER
             ======================================== -->
        <section class="relative h-80 md:h-[500px] flex items-center justify-center overflow-hidden">
            <div class="absolute inset-0">
                <img
                    src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=1920&q=80"
                    alt="Du thuyền Hạ Long"
                    class="w-full h-full object-cover"
                />
                <div class="absolute inset-0 bg-gradient-to-b from-navy-900/50 via-navy-900/40 to-navy-900/70"></div>
            </div>
            <div class="relative z-10 text-center max-w-4xl mx-auto px-4">
                <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm border border-white/20 rounded-full px-5 py-2 mb-6">
                    <span class="w-2 h-2 rounded-full bg-gold-400 animate-pulse"></span>
                    <span class="text-white/90 text-sm tracking-widest uppercase">{{ t('luxury_experience') }}</span>
                </div>
                <h1 class="font-display text-4xl md:text-6xl lg:text-7xl font-bold text-white leading-tight mb-4">
                    {{ t('cruises_hero_title_1') }}
                    <br />
                    <span class="text-gold-gradient">{{ t('cruises_hero_title_2') }}</span>
                </h1>
                <p class="text-white/70 text-lg md:text-xl max-w-2xl mx-auto">
                    {{ t('cruises_hero_subtitle') }}
                </p>
            </div>
        </section>

        <!-- ========================================
             CRUISES GRID
             ======================================== -->
        <section class="py-20 px-4 bg-cream-50">
            <div class="max-w-7xl mx-auto">
                <div class="text-center mb-14">
                    <div class="divider-diamond mb-6">
                        <span class="text-gold-500 text-2xl">&#9830;</span>
                    </div>
                    <h2 class="font-display text-3xl md:text-4xl font-bold text-navy-500 mb-4">
                        {{ t('our_cruise_fleet') }}
                    </h2>
                    <p class="text-navy-400 max-w-2xl mx-auto">
                        {{ t('cruise_fleet_desc') }}
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                    <div
                        v-for="cruise in cruises"
                        :key="cruise.id"
                        class="group bg-white rounded-2xl overflow-hidden shadow-luxury hover:shadow-luxury-hover transition-all duration-500 hover:-translate-y-2"
                    >
                        <!-- Image -->
                        <div class="relative h-64 md:h-72 overflow-hidden">
                            <img
                                :src="cruise.image || 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=800'"
                                :alt="getCruiseName(cruise)"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                                loading="lazy"
                            />
                            <!-- Star Rating -->
                            <div class="absolute top-4 left-4 flex items-center gap-1 bg-black/40 backdrop-blur-sm rounded-full px-3 py-1.5">
                                <svg v-for="n in (cruise.star_class || 0)" :key="n" class="w-4 h-4 text-gold-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            </div>
                            <!-- Price badge -->
                            <div class="absolute bottom-4 right-4">
                                <span class="bg-gold-500/90 backdrop-blur-sm text-white text-sm font-bold px-4 py-2 rounded-lg">
                                    {{ t('from') }} {{ cruise.price_from ? formatPrice(cruise.price_from) : cruise.price_from }}
                                </span>
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="p-6 md:p-8">
                            <h3 class="font-display text-2xl font-bold text-navy-600 mb-2 group-hover:text-gold-600 transition-colors">
                                {{ getCruiseName(cruise) }}
                            </h3>

                            <!-- Route -->
                            <div v-if="getCruiseRoute(cruise)" class="flex items-center gap-2 text-navy-400 text-sm mb-3">
                                <svg class="w-4 h-4 text-gold-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                {{ getCruiseRoute(cruise) }}
                            </div>

                            <!-- Stats -->
                            <div class="flex items-center gap-4 text-sm text-navy-400 mb-4">
                                <span v-if="cruise.cabin_count" class="flex items-center gap-1">
                                    <svg class="w-4 h-4 text-gold-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                    {{ cruise.cabin_count }} {{ t('cabins') }}
                                </span>
                                <span v-if="cruise.year" class="flex items-center gap-1">
                                    <svg class="w-4 h-4 text-gold-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    {{ cruise.year }}
                                </span>
                                <span v-if="cruise.rating" class="flex items-center gap-1">
                                    <svg class="w-4 h-4 text-gold-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                    {{ Number(cruise.rating).toFixed(1) }}
                                </span>
                            </div>

                            <!-- Description -->
                            <p class="text-navy-400 text-sm mb-4 line-clamp-3 leading-relaxed">
                                {{ getCruiseDesc(cruise) }}
                            </p>

                            <!-- Highlights -->
                            <div v-if="cruise.highlights?.length" class="flex flex-wrap gap-2 mb-6">
                                <span
                                    v-for="(hl, i) in cruise.highlights.slice(0, 4)"
                                    :key="i"
                                    class="bg-sea-50 text-sea-600 text-xs font-medium px-3 py-1 rounded-full"
                                >
                                    {{ isVi ? (hl.name_vi || hl) : (hl.name_en || hl) }}
                                </span>
                            </div>

                            <Link
                                :href="`/cruises/${cruise.slug || cruise.id}`"
                                class="inline-flex items-center text-gold-600 font-semibold text-sm hover:text-gold-700 transition-colors group/link"
                            >
                                {{ t('view_details') }}
                                <svg class="w-4 h-4 ml-1 group-hover/link:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </Link>
                        </div>
                    </div>
                </div>

                <!-- Empty State -->
                <div v-if="!cruises.length" class="text-center py-20">
                    <svg class="w-16 h-16 mx-auto text-navy-200 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/>
                    </svg>
                    <h3 class="font-display text-xl text-navy-500 mb-2">{{ t('no_cruises') }}</h3>
                    <p class="text-navy-400 text-sm">{{ t('no_cruises_desc') }}</p>
                </div>
            </div>
        </section>

        <!-- ========================================
             CTA SECTION
             ======================================== -->
        <section class="py-24 px-4 bg-navy-500">
            <div class="max-w-4xl mx-auto text-center">
                <div class="divider-diamond mb-6">
                    <span class="text-gold-400 text-2xl">&#9830;</span>
                </div>
                <h2 class="font-display text-3xl md:text-5xl font-bold text-white mb-6">
                    {{ t('cruise_cta_title') }}
                </h2>
                <p class="text-white/60 text-lg max-w-2xl mx-auto mb-10">
                    {{ t('cruise_cta_desc') }}
                </p>
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                    <a href="tel:0325992001" class="btn-gold text-sm tracking-widest">
                        {{ t('call_now') }} - 0325 992 001
                    </a>
                    <a href="https://zalo.me/0325992001" target="_blank" class="border border-white/30 text-white px-8 py-3 rounded text-sm tracking-widest uppercase font-semibold hover:bg-white/10 transition-all duration-300">
                        {{ t('contact_zalo') }}
                    </a>
                </div>
            </div>
        </section>
    </GuestLayout>
</template>
