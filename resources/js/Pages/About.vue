<script setup>
import { Head, Link } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { useLocale } from '@/composables/useLocale';

const { t } = useLocale();
</script>

<template>
    <Head>
        <title>{{ t('about_page_title') }} - HaLong24h</title>
        <meta name="description" :content="t('about_page_desc')" />
    </Head>

    <GuestLayout>
        <!-- ========================================
             HERO
             ======================================== -->
        <section class="relative h-80 md:h-[500px] flex items-center justify-center overflow-hidden">
            <div class="absolute inset-0">
                <img
                    src="https://images.unsplash.com/photo-1573790387438-4da905039392?w=1920&q=80"
                    alt="Vịnh Hạ Long"
                    class="w-full h-full object-cover"
                />
                <div class="absolute inset-0 bg-gradient-to-b from-navy-900/50 via-navy-900/40 to-navy-900/70"></div>
            </div>
            <div class="relative z-10 text-center max-w-4xl mx-auto px-4">
                <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm border border-white/20 rounded-full px-5 py-2 mb-6">
                    <span class="w-2 h-2 rounded-full bg-gold-400 animate-pulse"></span>
                    <span class="text-white/90 text-sm tracking-widest uppercase">{{ t('about_us') }}</span>
                </div>
                <h1 class="font-display text-4xl md:text-6xl lg:text-7xl font-bold text-white leading-tight mb-4">
                    {{ t('about_hero_title_1') }}
                    <br />
                    <span class="text-gold-gradient">HaLong24h</span>
                </h1>
                <p class="text-white/70 text-lg md:text-xl max-w-2xl mx-auto">
                    {{ t('about_hero_subtitle') }}
                </p>
            </div>
        </section>

        <!-- ========================================
             ABOUT SECTION
             ======================================== -->
        <section class="py-24 px-4">
            <div class="max-w-6xl mx-auto">
                <div class="lg:grid lg:grid-cols-2 lg:gap-16 items-center">
                    <!-- Image -->
                    <div class="relative mb-10 lg:mb-0">
                        <div class="relative rounded-2xl overflow-hidden shadow-luxury">
                            <img
                                src="https://images.unsplash.com/photo-1528127269322-539801943592?w=800&q=80"
                                alt="Hạ Long Bay"
                                class="w-full h-80 md:h-[450px] object-cover"
                            />
                        </div>
                        <!-- Floating stats card -->
                        <div class="absolute -bottom-6 -right-6 bg-gold-500 rounded-2xl p-6 text-white shadow-lg hidden md:block">
                            <div class="font-display text-4xl font-bold">5+</div>
                            <div class="text-sm text-white/80 uppercase tracking-wider">{{ t('years_experience') }}</div>
                        </div>
                    </div>

                    <!-- Content -->
                    <div>
                        <div class="divider-diamond mb-6">
                            <span class="text-gold-500 text-2xl">&#9830;</span>
                        </div>
                        <h2 class="font-display text-3xl md:text-4xl font-bold text-navy-600 mb-6">
                            {{ t('about_section_title') }}
                        </h2>
                        <p class="text-navy-400 leading-relaxed mb-6">
                            {{ t('about_section_p1') }}
                        </p>
                        <p class="text-navy-400 leading-relaxed mb-8">
                            {{ t('about_section_p2') }}
                        </p>

                        <!-- Stats row -->
                        <div class="grid grid-cols-3 gap-6">
                            <div class="text-center">
                                <div class="font-display text-3xl font-bold text-gold-500">50+</div>
                                <div class="text-navy-400 text-xs uppercase tracking-wider mt-1">{{ t('stat_rooms') }}</div>
                            </div>
                            <div class="text-center">
                                <div class="font-display text-3xl font-bold text-gold-500">1000+</div>
                                <div class="text-navy-400 text-xs uppercase tracking-wider mt-1">{{ t('stat_guests') }}</div>
                            </div>
                            <div class="text-center">
                                <div class="font-display text-3xl font-bold text-gold-500">4.8</div>
                                <div class="text-navy-400 text-xs uppercase tracking-wider mt-1">{{ t('stat_rating') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ========================================
             WHY CHOOSE US
             ======================================== -->
        <section class="py-24 px-4 bg-cream-50">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-16">
                    <div class="divider-diamond mb-6">
                        <span class="text-gold-500 text-2xl">&#9830;</span>
                    </div>
                    <h2 class="font-display text-3xl md:text-4xl font-bold text-navy-500 mb-4">
                        {{ t('why_choose_title') }}
                    </h2>
                    <p class="text-navy-400 max-w-2xl mx-auto">
                        {{ t('why_choose_subtitle') }}
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- Card 1: Trust -->
                    <div class="bg-white rounded-2xl p-8 text-center shadow-luxury hover:shadow-luxury-hover hover:-translate-y-2 transition-all duration-500">
                        <div class="w-16 h-16 mx-auto mb-6 rounded-full bg-gold-100 flex items-center justify-center">
                            <svg class="w-8 h-8 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                        <h3 class="font-display text-xl font-bold text-navy-600 mb-3">{{ t('why_1_title') }}</h3>
                        <p class="text-navy-400 text-sm leading-relaxed">{{ t('why_1_desc') }}</p>
                    </div>

                    <!-- Card 2: Best Price -->
                    <div class="bg-white rounded-2xl p-8 text-center shadow-luxury hover:shadow-luxury-hover hover:-translate-y-2 transition-all duration-500">
                        <div class="w-16 h-16 mx-auto mb-6 rounded-full bg-gold-100 flex items-center justify-center">
                            <svg class="w-8 h-8 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h3 class="font-display text-xl font-bold text-navy-600 mb-3">{{ t('why_2_title') }}</h3>
                        <p class="text-navy-400 text-sm leading-relaxed">{{ t('why_2_desc') }}</p>
                    </div>

                    <!-- Card 3: 24/7 Support -->
                    <div class="bg-white rounded-2xl p-8 text-center shadow-luxury hover:shadow-luxury-hover hover:-translate-y-2 transition-all duration-500">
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
             TEAM SECTION
             ======================================== -->
        <section class="py-24 px-4 bg-navy-500">
            <div class="max-w-6xl mx-auto text-center">
                <div class="divider-diamond mb-6">
                    <span class="text-gold-400 text-2xl">&#9830;</span>
                </div>
                <h2 class="font-display text-3xl md:text-4xl font-bold text-white mb-4">
                    {{ t('our_team') }}
                </h2>
                <p class="text-white/60 max-w-2xl mx-auto mb-12">
                    {{ t('our_team_desc') }}
                </p>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- Nguyen Vu Nam - Founder & CEO -->
                    <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-8 hover:bg-white/10 transition-all duration-300 group">
                        <div class="w-28 h-28 mx-auto mb-5 rounded-full bg-gradient-to-br from-gold-400 to-gold-600 p-1">
                            <div class="w-full h-full rounded-full bg-navy-400 flex items-center justify-center overflow-hidden">
                                <svg class="w-14 h-14 text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                        </div>
                        <h3 class="font-display text-lg font-bold text-white mb-1">{{ t('team_member_1_name') }}</h3>
                        <p class="text-gold-400 text-sm font-semibold mb-3">{{ t('team_member_1_role') }}</p>
                        <p class="text-white/50 text-sm leading-relaxed mb-4">{{ t('team_member_1_desc') }}</p>
                        <div class="flex items-center justify-center gap-3">
                            <a href="https://www.facebook.com/nguyen.vu.nam.2001/" target="_blank" class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center text-white/40 hover:bg-blue-500 hover:text-white transition-all">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                            </a>
                            <a href="https://zalo.me/0325992001" target="_blank" class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center text-white/40 hover:bg-blue-400 hover:text-white transition-all" title="Zalo">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm5.894 8.221l-1.97 6.53c-.145.489-.523.6-.907.373l-2.836-2.09-1.37 1.316c-.15.15-.278.278-.57.278l.204-2.89 5.263-4.756c.228-.204-.05-.318-.356-.114l-6.505 4.098-2.8-.876c-.607-.19-.618-.607.128-.9l10.937-4.217c.505-.19.95.114.782.848z"/></svg>
                            </a>
                            <a href="tel:0325992001" class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center text-white/40 hover:bg-green-500 hover:text-white transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            </a>
                            <a href="mailto:nguyenvunam09092001@gmail.com" class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center text-white/40 hover:bg-gold-500 hover:text-white transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </a>
                        </div>
                    </div>

                    <!-- Dao Quang Trung - CTO -->
                    <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-8 hover:bg-white/10 transition-all duration-300 group">
                        <div class="w-28 h-28 mx-auto mb-5 rounded-full bg-gradient-to-br from-gold-400 to-gold-600 p-1">
                            <div class="w-full h-full rounded-full bg-navy-400 flex items-center justify-center overflow-hidden">
                                <svg class="w-14 h-14 text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                        </div>
                        <h3 class="font-display text-lg font-bold text-white mb-1">{{ t('team_member_2_name') }}</h3>
                        <p class="text-gold-400 text-sm font-semibold mb-3">{{ t('team_member_2_role') }}</p>
                        <p class="text-white/50 text-sm leading-relaxed mb-4">{{ t('team_member_2_desc') }}</p>
                        <div class="flex items-center justify-center gap-3">
                            <a href="https://www.facebook.com/katesi092" target="_blank" class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center text-white/40 hover:bg-blue-500 hover:text-white transition-all">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                            </a>
                            <a href="https://zalo.me/0976982240" target="_blank" class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center text-white/40 hover:bg-blue-400 hover:text-white transition-all" title="Zalo">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm5.894 8.221l-1.97 6.53c-.145.489-.523.6-.907.373l-2.836-2.09-1.37 1.316c-.15.15-.278.278-.57.278l.204-2.89 5.263-4.756c.228-.204-.05-.318-.356-.114l-6.505 4.098-2.8-.876c-.607-.19-.618-.607.128-.9l10.937-4.217c.505-.19.95.114.782.848z"/></svg>
                            </a>
                            <a href="tel:0976982240" class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center text-white/40 hover:bg-green-500 hover:text-white transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            </a>
                            <a href="mailto:trungnguyen7358@gmail.com" class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center text-white/40 hover:bg-gold-500 hover:text-white transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </a>
                        </div>
                    </div>

                    <!-- Le Van Thuc - Business Director -->
                    <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-8 hover:bg-white/10 transition-all duration-300 group">
                        <div class="w-28 h-28 mx-auto mb-5 rounded-full bg-gradient-to-br from-gold-400 to-gold-600 p-1">
                            <div class="w-full h-full rounded-full bg-navy-400 flex items-center justify-center overflow-hidden">
                                <svg class="w-14 h-14 text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                        </div>
                        <h3 class="font-display text-lg font-bold text-white mb-1">{{ t('team_member_3_name') }}</h3>
                        <p class="text-gold-400 text-sm font-semibold mb-3">{{ t('team_member_3_role') }}</p>
                        <p class="text-white/50 text-sm leading-relaxed mb-4">{{ t('team_member_3_desc') }}</p>
                        <div class="flex items-center justify-center gap-3">
                            <a href="https://www.facebook.com/tieu.cuong.7" target="_blank" class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center text-white/40 hover:bg-blue-500 hover:text-white transition-all">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                            </a>
                            <a href="https://zalo.me/0972825991" target="_blank" class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center text-white/40 hover:bg-blue-400 hover:text-white transition-all" title="Zalo">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm5.894 8.221l-1.97 6.53c-.145.489-.523.6-.907.373l-2.836-2.09-1.37 1.316c-.15.15-.278.278-.57.278l.204-2.89 5.263-4.756c.228-.204-.05-.318-.356-.114l-6.505 4.098-2.8-.876c-.607-.19-.618-.607.128-.9l10.937-4.217c.505-.19.95.114.782.848z"/></svg>
                            </a>
                            <a href="tel:0972825991" class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center text-white/40 hover:bg-green-500 hover:text-white transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            </a>
                            <a href="mailto:thucadong@gmail.com" class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center text-white/40 hover:bg-gold-500 hover:text-white transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ========================================
             CTA
             ======================================== -->
        <section class="py-20 px-4">
            <div class="max-w-4xl mx-auto text-center">
                <h2 class="font-display text-3xl md:text-4xl font-bold text-navy-600 mb-6">
                    {{ t('about_cta_title') }}
                </h2>
                <p class="text-navy-400 text-lg mb-10 max-w-2xl mx-auto">
                    {{ t('about_cta_desc') }}
                </p>
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                    <Link href="/rooms" class="btn-gold text-sm tracking-widest">
                        {{ t('explore_rooms') }}
                    </Link>
                    <Link href="/contact" class="btn-navy text-sm tracking-widest">
                        {{ t('contact_us') }}
                    </Link>
                </div>
            </div>
        </section>
    </GuestLayout>
</template>
