<script setup>
import { ref, computed, watch } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { useLocale } from '@/composables/useLocale';
import { usePrice } from '@/composables/usePrice';

const { t, isVi } = useLocale();
const { formatPrice } = usePrice();

const props = defineProps({
    room: Object,
});

const room = computed(() => props.room);

function getRoomName(r) {
    return isVi.value ? r.name_vi : r.name_en;
}

function getBuildingName(r) {
    if (!r.building) return '';
    return isVi.value ? r.building.name_vi : r.building.name_en;
}

function getThumb(r) {
    const thumb = r.images?.find(img => img.is_thumb);
    if (thumb) return `/storage/rooms/${thumb.image}`;
    if (r.images?.length) return `/storage/rooms/${r.images[0].image}`;
    return 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800&q=80';
}

// Booking form
const form = useForm({
    room_id: props.room.id,
    guest_name: '',
    guest_phone: '',
    check_in: '',
    check_out: '',
});

// Availability
const availabilityStatus = ref(null); // null, 'checking', 'available', 'unavailable'
const availabilityMessage = ref('');

const nights = computed(() => {
    if (!form.check_in || !form.check_out) return 0;
    const d1 = new Date(form.check_in);
    const d2 = new Date(form.check_out);
    const diff = Math.ceil((d2 - d1) / (1000 * 60 * 60 * 24));
    return diff > 0 ? diff : 0;
});

const totalPrice = computed(() => {
    return nights.value * (room.value.price || 0);
});

async function checkAvailability() {
    if (!form.check_in || !form.check_out) return;
    availabilityStatus.value = 'checking';
    try {
        const response = await fetch('/booking/check-availability', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                room_id: room.value.id,
                check_in: form.check_in,
                check_out: form.check_out,
            }),
        });
        const data = await response.json();
        if (data.status === 'available') {
            availabilityStatus.value = 'available';
            availabilityMessage.value = isVi.value
                ? `Phòng trống! ${data.nights} đêm × ${new Intl.NumberFormat('vi-VN').format(data.price_per_night)}đ = ${new Intl.NumberFormat('vi-VN').format(data.total_pay)}đ`
                : `Available! ${data.nights} nights × ${new Intl.NumberFormat('vi-VN').format(data.price_per_night)}đ = ${new Intl.NumberFormat('vi-VN').format(data.total_pay)}đ`;
        } else {
            availabilityStatus.value = 'unavailable';
            availabilityMessage.value = isVi.value ? 'Phòng đã được đặt trong thời gian này.' : 'Room is not available for these dates.';
        }
    } catch (err) {
        availabilityStatus.value = 'unavailable';
        availabilityMessage.value = isVi.value ? 'Không thể kiểm tra. Vui lòng thử lại.' : 'Could not check availability. Please try again.';
    }
}

// Reset availability when dates change
watch([() => form.check_in, () => form.check_out], () => {
    availabilityStatus.value = null;
    availabilityMessage.value = '';
});

function submitBooking() {
    form.post('/booking/store');
}
</script>

<template>
    <Head>
        <title>{{ t('booking_confirm') }} - HaLong24h</title>
    </Head>

    <GuestLayout>
        <!-- Hero Banner -->
        <section class="relative h-48 md:h-64 flex items-center justify-center overflow-hidden">
            <div class="absolute inset-0">
                <img
                    src="https://images.unsplash.com/photo-1573790387438-4da905039392?w=1920&q=80"
                    alt="Booking"
                    class="w-full h-full object-cover"
                />
                <div class="absolute inset-0 bg-navy-900/70"></div>
            </div>
            <div class="relative z-10 text-center">
                <h1 class="font-display text-3xl md:text-5xl font-bold text-white">{{ t('booking_confirm') }}</h1>
            </div>
        </section>

        <!-- Main Content -->
        <section class="max-w-5xl mx-auto px-4 py-12">
            <div class="lg:grid lg:grid-cols-5 lg:gap-10">
                <!-- Booking Form -->
                <div class="lg:col-span-3">
                    <div class="bg-white rounded-2xl shadow-luxury p-6 md:p-8">
                        <h2 class="font-display text-2xl font-bold text-navy-600 mb-6">{{ t('booking_details') }}</h2>

                        <form @submit.prevent="submitBooking">
                            <!-- Guest Name -->
                            <div class="mb-5">
                                <label class="block text-xs font-semibold text-navy-500 uppercase tracking-wider mb-2">
                                    {{ t('guest_name') }} *
                                </label>
                                <input
                                    v-model="form.guest_name"
                                    type="text"
                                    required
                                    class="w-full border-navy-200 rounded-lg focus:border-gold-500 focus:ring-gold-500/20 text-navy-700"
                                    :placeholder="t('enter_guest_name')"
                                />
                                <p v-if="form.errors.guest_name" class="text-red-500 text-xs mt-1">{{ form.errors.guest_name }}</p>
                            </div>

                            <!-- Guest Phone -->
                            <div class="mb-5">
                                <label class="block text-xs font-semibold text-navy-500 uppercase tracking-wider mb-2">
                                    {{ t('guest_phone') }} *
                                </label>
                                <input
                                    v-model="form.guest_phone"
                                    type="tel"
                                    required
                                    class="w-full border-navy-200 rounded-lg focus:border-gold-500 focus:ring-gold-500/20 text-navy-700"
                                    :placeholder="t('enter_guest_phone')"
                                />
                                <p v-if="form.errors.guest_phone" class="text-red-500 text-xs mt-1">{{ form.errors.guest_phone }}</p>
                            </div>

                            <!-- Dates -->
                            <div class="grid grid-cols-2 gap-4 mb-5">
                                <div>
                                    <label class="block text-xs font-semibold text-navy-500 uppercase tracking-wider mb-2">
                                        {{ t('check_in') }} *
                                    </label>
                                    <input
                                        v-model="form.check_in"
                                        type="date"
                                        required
                                        :min="new Date().toISOString().split('T')[0]"
                                        class="w-full border-navy-200 rounded-lg focus:border-gold-500 focus:ring-gold-500/20 text-navy-700"
                                    />
                                    <p v-if="form.errors.check_in" class="text-red-500 text-xs mt-1">{{ form.errors.check_in }}</p>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-navy-500 uppercase tracking-wider mb-2">
                                        {{ t('check_out') }} *
                                    </label>
                                    <input
                                        v-model="form.check_out"
                                        type="date"
                                        required
                                        :min="form.check_in || new Date().toISOString().split('T')[0]"
                                        class="w-full border-navy-200 rounded-lg focus:border-gold-500 focus:ring-gold-500/20 text-navy-700"
                                    />
                                    <p v-if="form.errors.check_out" class="text-red-500 text-xs mt-1">{{ form.errors.check_out }}</p>
                                </div>
                            </div>

                            <!-- Check Availability -->
                            <div class="mb-6">
                                <button
                                    type="button"
                                    @click="checkAvailability"
                                    :disabled="!form.check_in || !form.check_out || availabilityStatus === 'checking'"
                                    class="w-full bg-navy-100 text-navy-600 font-semibold py-3 rounded-lg hover:bg-navy-200 transition-colors disabled:opacity-50 disabled:cursor-not-allowed text-sm uppercase tracking-wider"
                                >
                                    <span v-if="availabilityStatus === 'checking'" class="flex items-center justify-center gap-2">
                                        <svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                        {{ t('checking') }}
                                    </span>
                                    <span v-else>{{ t('check_availability') }}</span>
                                </button>

                                <!-- Availability result -->
                                <div v-if="availabilityStatus === 'available'" class="mt-3 bg-green-50 border border-green-200 text-green-700 text-sm rounded-lg p-3 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    {{ availabilityMessage }}
                                </div>
                                <div v-if="availabilityStatus === 'unavailable'" class="mt-3 bg-red-50 border border-red-200 text-red-700 text-sm rounded-lg p-3 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    {{ availabilityMessage }}
                                </div>
                            </div>

                            <!-- Nights & Total -->
                            <div v-if="nights > 0" class="bg-cream-50 rounded-xl p-5 mb-6">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-navy-400 text-sm">{{ formatPrice(room.price) }} x {{ nights }} {{ t('nights') }}</span>
                                    <span class="font-semibold text-navy-600">{{ formatPrice(totalPrice) }}</span>
                                </div>
                                <div class="border-t border-navy-200 pt-2 mt-2">
                                    <div class="flex items-center justify-between">
                                        <span class="font-display font-bold text-navy-600">{{ t('total') }}</span>
                                        <span class="font-display text-2xl font-bold text-gold-600">{{ formatPrice(totalPrice) }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Submit -->
                            <button
                                type="submit"
                                :disabled="form.processing || !form.guest_name || !form.guest_phone || !form.check_in || !form.check_out || nights <= 0"
                                class="btn-gold w-full text-sm tracking-widest !py-4 disabled:opacity-50 disabled:cursor-not-allowed"
                            >
                                <span v-if="form.processing" class="flex items-center justify-center gap-2">
                                    <svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                    {{ t('processing') }}
                                </span>
                                <span v-else>{{ t('confirm_booking') }}</span>
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Room Summary Sidebar -->
                <div class="lg:col-span-2 mt-8 lg:mt-0">
                    <div class="bg-white rounded-2xl shadow-luxury overflow-hidden lg:sticky lg:top-24">
                        <!-- Room Image -->
                        <div class="h-48 overflow-hidden">
                            <img
                                :src="getThumb(room)"
                                :alt="getRoomName(room)"
                                class="w-full h-full object-cover"
                            />
                        </div>

                        <!-- Room Info -->
                        <div class="p-6">
                            <h3 class="font-display text-xl font-bold text-navy-600 mb-1">{{ getRoomName(room) }}</h3>
                            <p class="text-navy-400 text-sm mb-4">{{ getBuildingName(room) }}</p>

                            <div class="space-y-2 text-sm">
                                <div v-if="room.area" class="flex items-center justify-between">
                                    <span class="text-navy-400">{{ t('area') }}</span>
                                    <span class="text-navy-600 font-medium">{{ room.area }}m²</span>
                                </div>
                                <div v-if="room.bedroom_count" class="flex items-center justify-between">
                                    <span class="text-navy-400">{{ t('bedrooms') }}</span>
                                    <span class="text-navy-600 font-medium">{{ room.bedroom_count }}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-navy-400">{{ t('max_guests') }}</span>
                                    <span class="text-navy-600 font-medium">{{ room.adult }}</span>
                                </div>
                            </div>

                            <div class="mt-4 pt-4 border-t border-navy-100 text-center">
                                <div class="text-sm text-navy-400 mb-1">{{ t('price_per_night') }}</div>
                                <div class="font-display text-2xl font-bold text-gold-600">{{ formatPrice(room.price) }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Card -->
                    <div class="bg-navy-500 rounded-2xl p-6 mt-6 text-center">
                        <p class="text-white/80 text-sm mb-4">{{ t('need_help_booking') }}</p>
                        <a href="tel:0325992001" class="inline-flex items-center gap-2 text-gold-400 font-display text-xl font-bold hover:text-gold-300 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            0325 992 001
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </GuestLayout>
</template>
