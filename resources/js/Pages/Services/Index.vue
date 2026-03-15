<script setup>
import { Head, Link } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { useLocale } from '@/composables/useLocale';
import { usePrice } from '@/composables/usePrice';

const { t, isVi } = useLocale();
const { formatPrice } = usePrice();

const props = defineProps({
    services: { type: Array, default: () => [] },
});

function getName(s) {
    return isVi.value ? (s.name_vi || s.name) : (s.name_en || s.name);
}

function getDesc(s) {
    return isVi.value ? (s.description_vi || '') : (s.description_en || '');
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
             SERVICES GRID
             ======================================== -->
        <section class="py-24 px-4">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-16">
                    <div class="divider-diamond mb-6">
                        <span class="text-gold-500 text-2xl">&#9830;</span>
                    </div>
                    <h2 class="font-display text-3xl md:text-4xl font-bold text-navy-500 mb-4">
                        {{ t('our_services') }}
                    </h2>
                    <p class="text-navy-400 max-w-2xl mx-auto">
                        {{ t('our_services_desc') }}
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div
                        v-for="service in services"
                        :key="service.id"
                        class="bg-white rounded-2xl overflow-hidden shadow-luxury hover:shadow-luxury-hover hover:-translate-y-2 transition-all duration-500 group"
                    >
                        <!-- Image -->
                        <div class="relative h-52 overflow-hidden">
                            <img
                                :src="service.image || 'https://images.unsplash.com/photo-1528127269322-539801943592?w=600&q=80'"
                                :alt="getName(service)"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                            />
                            <div v-if="service.price_adult" class="absolute top-4 right-4 bg-gold-500 text-white px-3 py-1.5 rounded-lg text-sm font-bold shadow-lg">
                                {{ formatPrice(service.price_adult) }}
                            </div>
                        </div>

                        <div class="p-6">
                            <h3 class="font-display text-xl font-bold text-navy-600 mb-3 group-hover:text-gold-600 transition-colors">
                                {{ getName(service) }}
                            </h3>
                            <p class="text-navy-400 text-sm leading-relaxed line-clamp-3 mb-4">
                                {{ getDesc(service) }}
                            </p>
                            <div class="flex gap-3">
                                <a href="https://zalo.me/0325992001" target="_blank" class="flex-1 text-center py-2.5 bg-blue-500 text-white rounded-xl text-sm font-semibold hover:bg-blue-600 transition-colors">
                                    Zalo
                                </a>
                                <a href="tel:0325992001" class="flex-1 text-center py-2.5 btn-gold rounded-xl text-sm font-semibold">
                                    {{ t('call_now') }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Empty state -->
                <div v-if="!services.length" class="text-center py-20">
                    <div class="w-20 h-20 bg-navy-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-10 h-10 text-navy-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                        </svg>
                    </div>
                    <p class="text-navy-400">{{ t('no_services_yet') }}</p>
                </div>
            </div>
        </section>

        <!-- ========================================
             COMING SOON / CTA
             ======================================== -->
        <section class="py-24 px-4 bg-cream-50">
            <div class="max-w-4xl mx-auto text-center">
                <div class="bg-white rounded-2xl shadow-luxury p-10 md:p-16">
                    <div class="w-20 h-20 mx-auto mb-6 rounded-full bg-gold-100 flex items-center justify-center">
                        <svg class="w-10 h-10 text-gold-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h2 class="font-display text-2xl md:text-3xl font-bold text-navy-600 mb-4">
                        {{ t('services_coming_soon_title') }}
                    </h2>
                    <p class="text-navy-400 text-lg mb-8 max-w-xl mx-auto">
                        {{ t('services_coming_soon_desc') }}
                    </p>
                    <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                        <a href="tel:0325992001" class="btn-gold text-sm tracking-widest">
                            {{ t('call_now') }} - 0325 992 001
                        </a>
                        <a href="https://zalo.me/0325992001" target="_blank" class="btn-navy text-sm tracking-widest">
                            {{ t('contact_zalo') }}
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </GuestLayout>
</template>
