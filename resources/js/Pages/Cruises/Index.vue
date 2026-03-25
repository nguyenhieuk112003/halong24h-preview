<script setup>
import { Head, Link } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { useLocale } from '@/Composables/useLocale';
import { usePrice } from '@/Composables/usePrice';

const { t, isVi } = useLocale();
const { formatPrice } = usePrice();

const props = defineProps({
    cruises: { type: Array, default: () => [] },
});

function tr(obj, fallback = '') {
    if (!obj) return fallback;
    if (typeof obj === 'string') return obj;
    const locale = isVi.value ? 'vi' : 'en';
    return obj[locale] || obj['vi'] || fallback;
}

function trArr(obj) {
    if (!obj) return [];
    if (Array.isArray(obj)) return obj;
    const locale = isVi.value ? 'vi' : 'en';
    return obj[locale] || obj['vi'] || [];
}

function getCruiseName(cruise) {
    return tr(cruise.name);
}

function getCruiseDesc(cruise) {
    return tr(cruise.desc) || tr(cruise.description);
}

function getCruiseRoute(cruise) {
    return tr(cruise.route);
}

function getHighlights(cruise) {
    const raw = trArr(cruise.highlights);
    if (!raw?.length) return { tags: [], activities: [] };
    return {
        tags: raw.slice(0, 3),
        activities: raw.slice(3, 5),
    };
}

function getAmenities(cruise) {
    return trArr(cruise.amenities);
}

function getDuration(cruise) {
    if (cruise.price_2d1n && cruise.price_3d2n) return isVi.value ? '2N1D & 3N2D' : '2D1N & 3D2N';
    if (cruise.price_3d2n) return isVi.value ? '3 ngay 2 dem' : '3 days 2 nights';
    return isVi.value ? '2 ngay 1 dem' : '2 days 1 night';
}

function getDisplayPrice(cruise) {
    return cruise.price_2d1n || cruise.price_from;
}
</script>

<template>
    <Head>
        <title>{{ t('cruises_page_title') }} - HaLong24h</title>
        <meta name="description" :content="t('cruises_page_desc')" />
    </Head>

    <GuestLayout>
        <!-- HERO BANNER -->
        <section class="relative h-80 md:h-[500px] flex items-center justify-center overflow-hidden">
            <div class="absolute inset-0">
                <img
                    src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=1920&q=80"
                    alt="Du thuyen Ha Long"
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

        <!-- CRUISES GRID -->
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

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <Link
                        v-for="cruise in cruises"
                        :key="cruise.id"
                        :href="`/cruises/${cruise.slug || cruise.id}`"
                        class="group bg-white rounded-2xl overflow-hidden shadow-luxury hover:shadow-luxury-hover transition-all duration-500 hover:-translate-y-2 block"
                    >
                        <!-- Image -->
                        <div class="relative h-56 md:h-60 overflow-hidden">
                            <img
                                :src="cruise.image || 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=800'"
                                :alt="getCruiseName(cruise)"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                                loading="lazy"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent"></div>

                            <!-- Stars + SAO label (top-left, no background) -->
                            <div class="absolute top-3 left-3 flex items-center gap-1.5 drop-shadow-lg">
                                <div class="flex gap-0.5">
                                    <svg v-for="n in (cruise.star_class || 0)" :key="n" class="w-3.5 h-3.5 text-gold-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                </div>
                                <span class="text-white text-[10px] font-bold tracking-wider drop-shadow">{{ cruise.star_class }} SAO</span>
                            </div>

                            <!-- Price (bottom-right, no background) -->
                            <div v-if="getDisplayPrice(cruise)" class="absolute bottom-3 right-3 text-right drop-shadow-lg">
                                <span class="text-gold-300 text-[9px] uppercase tracking-wider drop-shadow">{{ t('from') }}</span>
                                <div class="text-gold-400 text-sm font-bold leading-tight drop-shadow">{{ formatPrice(getDisplayPrice(cruise)) }}</div>
                                <span class="text-gold-400/70 text-[9px] drop-shadow">VND/{{ isVi ? 'nguoi' : 'person' }}</span>
                            </div>
                            <div v-else class="absolute bottom-3 right-3 drop-shadow-lg">
                                <span class="text-gold-400 text-sm font-bold drop-shadow">
                                    {{ isVi ? 'Lien he' : 'Contact us' }}
                                </span>
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="p-5 md:p-6">
                            <!-- Name + Duration -->
                            <div class="flex items-start justify-between gap-3 mb-3">
                                <h3 class="font-display text-lg md:text-xl font-bold text-navy-600 group-hover:text-gold-600 transition-colors leading-tight">
                                    {{ getCruiseName(cruise) }}
                                </h3>
                                <span class="shrink-0 flex items-center gap-1 text-[11px] text-emerald-600 border border-emerald-500/30 bg-emerald-50 rounded-full px-2.5 py-1 whitespace-nowrap">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    {{ getDuration(cruise) }}
                                </span>
                            </div>

                            <!-- Description -->
                            <p class="text-navy-400 text-sm mb-4 line-clamp-3 leading-relaxed">
                                {{ getCruiseDesc(cruise) }}
                            </p>

                            <!-- Highlight tags -->
                            <div v-if="getHighlights(cruise).tags.length" class="flex flex-wrap gap-1.5 mb-3">
                                <span
                                    v-for="(tag, i) in getHighlights(cruise).tags"
                                    :key="'tag-'+i"
                                    class="bg-sea-50 text-sea-600 text-[11px] font-medium px-2.5 py-1 rounded-full"
                                >
                                    {{ tag }}
                                </span>
                            </div>

                            <!-- Activities with checkmarks -->
                            <div v-if="getHighlights(cruise).activities.length" class="flex flex-wrap gap-x-4 gap-y-1 mb-3">
                                <span
                                    v-for="(act, i) in getHighlights(cruise).activities"
                                    :key="'act-'+i"
                                    class="flex items-center gap-1 text-emerald-600 text-xs"
                                >
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    {{ act }}
                                </span>
                            </div>

                            <!-- Amenities / Services -->
                            <div v-if="getAmenities(cruise).length" class="flex flex-wrap gap-1.5 mb-5">
                                <span
                                    v-for="(item, i) in getAmenities(cruise).slice(0, 6)"
                                    :key="'ame-'+i"
                                    class="bg-gold-50 text-gold-700 text-[11px] font-medium px-2.5 py-1 rounded-full border border-gold-200/50"
                                >
                                    {{ item }}
                                </span>
                            </div>

                            <!-- CTA -->
                            <span
                                class="flex items-center justify-center gap-2 w-full text-gold-600 text-sm font-semibold border border-gold-500/30 rounded-full px-6 py-2.5 group-hover:bg-gold-50 group-hover:border-gold-500/50 transition-all duration-300"
                            >
                                <span>&rarr;</span>
                                {{ t('view_details') }}
                            </span>
                        </div>
                    </Link>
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

        <!-- CTA SECTION -->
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
