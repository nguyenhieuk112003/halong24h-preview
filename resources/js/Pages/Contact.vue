<script setup>
import { ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { useLocale } from '@/Composables/useLocale';

const { t } = useLocale();

const form = ref({
    name: '',
    email: '',
    subject: '',
    message: '',
});

const sending = ref(false);
const sent = ref(false);
const error = ref('');

async function submitForm() {
    sending.value = true;
    error.value = '';
    try {
        const response = await fetch('/contact', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                'Accept': 'application/json',
            },
            body: JSON.stringify(form.value),
        });
        if (response.ok) {
            sent.value = true;
            form.value = { name: '', email: '', subject: '', message: '' };
        } else {
            const data = await response.json();
            error.value = data.message || t('contact_error');
        }
    } catch (err) {
        error.value = t('contact_error');
    } finally {
        sending.value = false;
    }
}
</script>

<template>
    <Head>
        <title>{{ t('contact_page_title') }} - HaLong24h</title>
        <meta name="description" :content="t('contact_page_desc')" />
    </Head>

    <GuestLayout>
        <!-- ========================================
             HERO
             ======================================== -->
        <section class="relative h-80 md:h-[500px] flex items-center justify-center overflow-hidden">
            <div class="absolute inset-0">
                <img
                    src="https://images.unsplash.com/photo-1573790387438-4da905039392?w=1920&q=80"
                    alt="Ha Long Bay"
                    class="w-full h-full object-cover"
                />
                <div class="absolute inset-0 bg-gradient-to-b from-navy-900/50 via-navy-900/40 to-navy-900/70"></div>
            </div>
            <div class="relative z-10 text-center max-w-4xl mx-auto px-4">
                <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm border border-white/20 rounded-full px-5 py-2 mb-6">
                    <span class="w-2 h-2 rounded-full bg-gold-400 animate-pulse"></span>
                    <span class="text-white/90 text-sm tracking-widest uppercase">{{ t('contact_us') }}</span>
                </div>
                <h1 class="font-display text-4xl md:text-6xl lg:text-7xl font-bold text-white leading-tight mb-4">
                    {{ t('contact_hero_title') }}
                </h1>
                <p class="text-white/70 text-lg md:text-xl max-w-2xl mx-auto">
                    {{ t('contact_hero_subtitle') }}
                </p>
            </div>
        </section>

        <!-- ========================================
             CONTACT INFO CARDS
             ======================================== -->
        <section class="relative z-20 -mt-12 px-4">
            <div class="max-w-5xl mx-auto">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Phone -->
                    <div class="bg-white rounded-2xl shadow-luxury p-6 text-center hover:shadow-luxury-hover hover:-translate-y-1 transition-all duration-300">
                        <div class="w-14 h-14 mx-auto mb-4 rounded-full bg-gold-100 flex items-center justify-center">
                            <svg class="w-7 h-7 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                        </div>
                        <h3 class="font-display text-lg font-bold text-navy-600 mb-2">{{ t('phone') }}</h3>
                        <a href="tel:0325992001" class="text-gold-600 font-semibold hover:text-gold-700 transition-colors">
                            0325 992 001
                        </a>
                    </div>

                    <!-- Email -->
                    <div class="bg-white rounded-2xl shadow-luxury p-6 text-center hover:shadow-luxury-hover hover:-translate-y-1 transition-all duration-300">
                        <div class="w-14 h-14 mx-auto mb-4 rounded-full bg-gold-100 flex items-center justify-center">
                            <svg class="w-7 h-7 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <h3 class="font-display text-lg font-bold text-navy-600 mb-2">Email</h3>
                        <a href="mailto:halong24h.team@gmail.com" class="text-gold-600 font-semibold hover:text-gold-700 transition-colors">
                            halong24h.team@gmail.com
                        </a>
                    </div>

                    <!-- Address -->
                    <div class="bg-white rounded-2xl shadow-luxury p-6 text-center hover:shadow-luxury-hover hover:-translate-y-1 transition-all duration-300">
                        <div class="w-14 h-14 mx-auto mb-4 rounded-full bg-gold-100 flex items-center justify-center">
                            <svg class="w-7 h-7 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <h3 class="font-display text-lg font-bold text-navy-600 mb-2">{{ t('address') }}</h3>
                        <p class="text-navy-400 text-sm">A13 Mon Bay, TP. Ha Long, Quang Ninh</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ========================================
             ABOUT US SECTION
             ======================================== -->
        <section class="py-24 px-4">
            <div class="max-w-6xl mx-auto">
                <div class="lg:grid lg:grid-cols-2 lg:gap-16 items-center">
                    <!-- Image -->
                    <div class="relative mb-10 lg:mb-0">
                        <div class="relative rounded-2xl overflow-hidden shadow-luxury">
                            <img
                                src="https://images.unsplash.com/photo-1528127269322-539801943592?w=800&q=80"
                                alt="Ha Long Bay"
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
             CONTACT FORM + MAP
             ======================================== -->
        <section class="py-20 px-4">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-16">
                    <div class="divider-diamond mb-6">
                        <span class="text-gold-500 text-2xl">&#9830;</span>
                    </div>
                    <h2 class="font-display text-3xl md:text-4xl font-bold text-navy-500 mb-4">
                        {{ t('send_message') }}
                    </h2>
                    <p class="text-navy-400 max-w-2xl mx-auto">
                        {{ t('send_message_desc') }}
                    </p>
                </div>

                <div class="lg:grid lg:grid-cols-2 lg:gap-12">
                    <!-- Contact Form -->
                    <div>
                        <!-- Success Message -->
                        <div v-if="sent" class="mb-6 bg-green-50 border border-green-200 text-green-700 rounded-xl p-4 flex items-center gap-3">
                            <svg class="w-5 h-5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            {{ t('message_sent_success') }}
                        </div>

                        <!-- Error Message -->
                        <div v-if="error" class="mb-6 bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 flex items-center gap-3">
                            <svg class="w-5 h-5 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            {{ error }}
                        </div>

                        <form @submit.prevent="submitForm" class="space-y-5">
                            <div>
                                <label class="block text-xs font-semibold text-navy-500 uppercase tracking-wider mb-2">
                                    {{ t('your_name') }} *
                                </label>
                                <input
                                    v-model="form.name"
                                    type="text"
                                    required
                                    class="w-full border-navy-200 rounded-lg focus:border-gold-500 focus:ring-gold-500/20 text-navy-700"
                                    :placeholder="t('enter_your_name')"
                                />
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-navy-500 uppercase tracking-wider mb-2">
                                    Email *
                                </label>
                                <input
                                    v-model="form.email"
                                    type="email"
                                    required
                                    class="w-full border-navy-200 rounded-lg focus:border-gold-500 focus:ring-gold-500/20 text-navy-700"
                                    :placeholder="t('enter_your_email')"
                                />
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-navy-500 uppercase tracking-wider mb-2">
                                    {{ t('subject') }}
                                </label>
                                <input
                                    v-model="form.subject"
                                    type="text"
                                    class="w-full border-navy-200 rounded-lg focus:border-gold-500 focus:ring-gold-500/20 text-navy-700"
                                    :placeholder="t('enter_subject')"
                                />
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-navy-500 uppercase tracking-wider mb-2">
                                    {{ t('message') }} *
                                </label>
                                <textarea
                                    v-model="form.message"
                                    required
                                    rows="5"
                                    class="w-full border-navy-200 rounded-lg focus:border-gold-500 focus:ring-gold-500/20 text-navy-700 resize-none"
                                    :placeholder="t('enter_message')"
                                ></textarea>
                            </div>

                            <button
                                type="submit"
                                :disabled="sending"
                                class="btn-gold w-full text-sm tracking-widest !py-4 disabled:opacity-50 disabled:cursor-not-allowed"
                            >
                                <span v-if="sending" class="flex items-center justify-center gap-2">
                                    <svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                    {{ t('sending') }}
                                </span>
                                <span v-else>{{ t('send_message') }}</span>
                            </button>
                        </form>
                    </div>

                    <!-- Google Maps -->
                    <div class="mt-12 lg:mt-0">
                        <div class="rounded-2xl overflow-hidden shadow-luxury h-[400px] lg:h-full lg:min-h-[500px]">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d59587.97785449!2d107.0448!3d20.9517!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x314a5796518cee87%3A0x55c6b0bcc85478f!2sBai%20Chay%2C%20Ha%20Long%2C%20Quang%20Ninh!5e0!3m2!1sen!2s!4v1"
                                width="100%"
                                height="100%"
                                style="border:0;"
                                allowfullscreen=""
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                class="w-full h-full"
                            ></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ========================================
             CTA — EXPLORE ROOMS
             ======================================== -->
        <section class="py-16 px-4 bg-navy-500">
            <div class="max-w-4xl mx-auto text-center">
                <h2 class="font-display text-2xl md:text-3xl font-bold text-white mb-4">
                    {{ t('about_cta_title') }}
                </h2>
                <p class="text-white/60 mb-8">
                    {{ t('about_cta_desc') }}
                </p>
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                    <Link href="/rooms" class="btn-gold text-sm tracking-widest">
                        {{ t('explore_rooms') }}
                    </Link>
                    <a href="tel:0325992001" class="border border-white/30 text-white px-8 py-3 rounded text-sm tracking-widest uppercase font-semibold hover:bg-white/10 transition-all duration-300 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        0325 992 001
                    </a>
                </div>
            </div>
        </section>
    </GuestLayout>
</template>
