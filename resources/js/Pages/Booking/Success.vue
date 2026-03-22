<script setup>
import { ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { useLocale } from '@/Composables/useLocale';
import { usePrice } from '@/Composables/usePrice';

const { t, isVi } = useLocale();
const { formatPrice } = usePrice();

const props = defineProps({
    booking: Object,
});

const booking = props.booking;
const room = booking.room;
const detail = booking.detail;

function tr(obj, fallback = '') {
    if (!obj) return fallback;
    if (typeof obj === 'string') return obj;
    const locale = isVi.value ? 'vi' : 'en';
    return obj[locale] || obj['vi'] || fallback;
}

function getRoomName(r) {
    if (!r) return '';
    return tr(r.name);
}

function getBuildingName(r) {
    if (!r?.building) return '';
    return tr(r.building.name);
}

const nights = (() => {
    if (!booking.check_in || !booking.check_out) return 0;
    const d1 = new Date(booking.check_in);
    const d2 = new Date(booking.check_out);
    return Math.ceil((d2 - d1) / (1000 * 60 * 60 * 24));
})();

const copied = ref(false);

function copyCode() {
    const code = booking.code || booking.booking_code;
    if (code) {
        navigator.clipboard.writeText(code).then(() => {
            copied.value = true;
            setTimeout(() => { copied.value = false; }, 2000);
        });
    }
}

const bookingCode = booking.code || booking.booking_code || '';
const transferContent = `HALONG24H ${bookingCode} ${booking.guest_name || ''}`.trim();
</script>

<template>
    <Head>
        <title>{{ t('booking_success') }} - HaLong24h</title>
    </Head>

    <GuestLayout>
        <section class="pt-28 pb-20 px-4">
            <div class="max-w-3xl mx-auto">
                <!-- Success Header -->
                <div class="text-center mb-10">
                    <!-- Green Checkmark -->
                    <div class="w-20 h-20 mx-auto mb-6 rounded-full bg-green-100 flex items-center justify-center">
                        <svg class="w-10 h-10 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <h1 class="font-display text-3xl md:text-4xl font-bold text-navy-600 mb-3">
                        {{ t('booking_success_title') }}
                    </h1>
                    <p class="text-navy-400 text-lg">
                        {{ t('booking_success_desc') }}
                    </p>
                </div>

                <!-- Booking Code -->
                <div class="bg-cream-50 rounded-2xl p-6 mb-8 text-center border-2 border-gold-200">
                    <div class="text-sm text-navy-400 uppercase tracking-wider mb-2">{{ t('booking_code') }}</div>
                    <div class="flex items-center justify-center gap-3">
                        <span class="font-mono text-3xl md:text-4xl font-bold text-navy-600 tracking-widest">
                            {{ bookingCode }}
                        </span>
                        <button
                            @click="copyCode"
                            class="p-2 rounded-lg bg-white hover:bg-gold-50 border border-navy-200 transition-colors"
                            :title="t('copy')"
                        >
                            <svg v-if="!copied" class="w-5 h-5 text-navy-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                            </svg>
                            <svg v-else class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                        </button>
                    </div>
                    <p v-if="copied" class="text-green-500 text-sm mt-2">{{ t('copied') }}</p>
                </div>

                <!-- Booking Details Table -->
                <div class="bg-white rounded-2xl shadow-luxury p-6 md:p-8 mb-8">
                    <h2 class="font-display text-xl font-bold text-navy-600 mb-6 flex items-center gap-3">
                        <span class="w-6 h-0.5 bg-gold-500"></span>
                        {{ t('booking_details') }}
                    </h2>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between py-3 border-b border-navy-50">
                            <span class="text-navy-400">{{ t('guest_name') }}</span>
                            <span class="font-semibold text-navy-600">{{ booking.guest_name }}</span>
                        </div>
                        <div class="flex items-center justify-between py-3 border-b border-navy-50">
                            <span class="text-navy-400">{{ t('guest_phone') }}</span>
                            <span class="font-semibold text-navy-600">{{ booking.guest_phone }}</span>
                        </div>
                        <div class="flex items-center justify-between py-3 border-b border-navy-50">
                            <span class="text-navy-400">{{ t('room') }}</span>
                            <span class="font-semibold text-navy-600">{{ getRoomName(room) }}</span>
                        </div>
                        <div v-if="room" class="flex items-center justify-between py-3 border-b border-navy-50">
                            <span class="text-navy-400">{{ t('building') }}</span>
                            <span class="font-semibold text-navy-600">{{ getBuildingName(room) }}</span>
                        </div>
                        <div class="flex items-center justify-between py-3 border-b border-navy-50">
                            <span class="text-navy-400">{{ t('check_in') }}</span>
                            <span class="font-semibold text-navy-600">{{ booking.check_in }}</span>
                        </div>
                        <div class="flex items-center justify-between py-3 border-b border-navy-50">
                            <span class="text-navy-400">{{ t('check_out') }}</span>
                            <span class="font-semibold text-navy-600">{{ booking.check_out }}</span>
                        </div>
                        <div class="flex items-center justify-between py-3 border-b border-navy-50">
                            <span class="text-navy-400">{{ t('nights') }}</span>
                            <span class="font-semibold text-navy-600">{{ nights }}</span>
                        </div>
                        <div class="flex items-center justify-between py-3">
                            <span class="font-display font-bold text-navy-600 text-lg">{{ t('total') }}</span>
                            <span class="font-display text-2xl font-bold text-gold-600">{{ formatPrice(booking.total || detail?.total) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Bank Transfer Info -->
                <div class="bg-navy-500 rounded-2xl p-6 md:p-8 mb-8 text-white">
                    <h2 class="font-display text-xl font-bold mb-6 flex items-center gap-3">
                        <span class="w-6 h-0.5 bg-gold-400"></span>
                        {{ t('bank_transfer_info') }}
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- QR Code Placeholder -->
                        <div class="flex items-center justify-center">
                            <div class="w-48 h-48 bg-white rounded-xl flex items-center justify-center">
                                <div class="text-center">
                                    <svg class="w-16 h-16 text-navy-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                                    </svg>
                                    <span class="text-navy-400 text-xs">QR Code</span>
                                </div>
                            </div>
                        </div>

                        <!-- Bank Details -->
                        <div class="space-y-4">
                            <div>
                                <div class="text-white/50 text-xs uppercase tracking-wider mb-1">{{ t('bank_name') }}</div>
                                <div class="font-semibold">VietinBank</div>
                            </div>
                            <div>
                                <div class="text-white/50 text-xs uppercase tracking-wider mb-1">{{ t('account_number') }}</div>
                                <div class="font-semibold font-mono tracking-wider">0325992001</div>
                            </div>
                            <div>
                                <div class="text-white/50 text-xs uppercase tracking-wider mb-1">{{ t('account_name') }}</div>
                                <div class="font-semibold">NGUYEN VU NAM</div>
                            </div>
                            <div>
                                <div class="text-white/50 text-xs uppercase tracking-wider mb-1">{{ t('transfer_content') }}</div>
                                <div class="bg-white/10 rounded-lg p-3 font-mono text-gold-400 font-bold text-sm">
                                    {{ transferContent }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 mb-8">
                    <a
                        href="https://zalo.me/0325992001"
                        target="_blank"
                        class="flex-1 bg-blue-500 text-white font-semibold py-4 rounded-xl hover:bg-blue-600 transition-colors text-center flex items-center justify-center gap-2"
                    >
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm5.894 8.221l-1.97 6.53c-.145.489-.523.6-.907.373l-2.836-2.09-1.37 1.316c-.15.15-.278.278-.57.278l.204-2.89 5.263-4.756c.228-.204-.05-.318-.356-.114l-6.505 4.098-2.8-.876c-.607-.19-.618-.607.128-.9l10.937-4.217c.505-.19.95.114.782.848z"/>
                        </svg>
                        {{ t('contact_zalo') }}
                    </a>
                    <a
                        href="tel:0325992001"
                        class="flex-1 bg-green-500 text-white font-semibold py-4 rounded-xl hover:bg-green-600 transition-colors text-center flex items-center justify-center gap-2"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                        {{ t('call_now') }} - 0325 992 001
                    </a>
                </div>

                <!-- Browse More -->
                <div class="text-center">
                    <Link href="/rooms" class="inline-flex items-center text-gold-600 font-semibold hover:text-gold-700 transition-colors group">
                        <svg class="w-5 h-5 mr-2 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                        {{ t('browse_more_rooms') }}
                    </Link>
                </div>
            </div>
        </section>
    </GuestLayout>
</template>
