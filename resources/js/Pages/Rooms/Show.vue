<script setup>
import { ref, computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { useLocale } from '@/composables/useLocale';
import { usePrice } from '@/composables/usePrice';

const { t, isVi } = useLocale();
const { formatPrice } = usePrice();

const props = defineProps({
    room: Object,
    relatedRooms: { type: Array, default: () => [] },
});

const room = computed(() => props.room);

// Image gallery
const selectedImageIndex = ref(0);
const lightboxOpen = ref(false);

const images = computed(() => room.value.images || []);
const mainImage = computed(() => {
    if (!images.value.length) return 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=1200&q=80';
    return `/storage/rooms/${images.value[selectedImageIndex.value].image}`;
});

function openLightbox(index) {
    selectedImageIndex.value = index;
    lightboxOpen.value = true;
    document.body.style.overflow = 'hidden';
}

function closeLightbox() {
    lightboxOpen.value = false;
    document.body.style.overflow = '';
}

function prevImage() {
    selectedImageIndex.value = (selectedImageIndex.value - 1 + images.value.length) % images.value.length;
}

function nextImage() {
    selectedImageIndex.value = (selectedImageIndex.value + 1) % images.value.length;
}

function getRoomName(r) {
    return isVi.value ? r.name_vi : r.name_en;
}

function getBuildingName(r) {
    if (!r.building) return '';
    return isVi.value ? r.building.name_vi : r.building.name_en;
}

function getPropertyName(r) {
    if (!r.property_type) return '';
    return isVi.value ? r.property_type.name_vi : r.property_type.name_en;
}

function getRoomTypeName(r) {
    if (!r.room_type) return '';
    return isVi.value ? r.room_type.name_vi : r.room_type.name_en;
}

function getViewName(r) {
    if (!r.view_type) return '';
    return isVi.value ? r.view_type.name_vi : r.view_type.name_en;
}

function getThumb(r) {
    const thumb = r.images?.find(img => img.is_thumb);
    if (thumb) return `/storage/rooms/${thumb.image}`;
    if (r.images?.length) return `/storage/rooms/${r.images[0].image}`;
    return 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800&q=80';
}

const avgRating = computed(() => {
    if (!room.value.reviews?.length) return 0;
    const sum = room.value.reviews.reduce((acc, r) => acc + Number(r.rating), 0);
    return (sum / room.value.reviews.length).toFixed(1);
});

const reviewCount = computed(() => room.value.reviews?.length || 0);

// Group facilities by category
const groupedFacilities = computed(() => {
    const facilities = room.value.facilities || [];
    const groups = {};
    facilities.forEach(f => {
        const cat = isVi.value ? (f.category_vi || f.category || 'Khác') : (f.category_en || f.category || 'Other');
        if (!groups[cat]) groups[cat] = [];
        groups[cat].push(f);
    });
    return groups;
});
</script>

<template>
    <Head>
        <title>{{ getRoomName(room) }} - HaLong24h</title>
        <meta name="description" :content="isVi ? room.description_vi : room.description_en" />
    </Head>

    <GuestLayout>
        <!-- ========================================
             HERO IMAGE GALLERY
             ======================================== -->
        <section class="pt-20">
            <div class="max-w-7xl mx-auto px-4 py-8">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                    <!-- Main Image -->
                    <div class="relative h-80 md:h-[480px] rounded-2xl overflow-hidden cursor-pointer group" @click="openLightbox(selectedImageIndex)">
                        <img
                            :src="mainImage"
                            :alt="getRoomName(room)"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                        />
                        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/10 transition-colors duration-300"></div>
                        <div class="absolute bottom-4 right-4 bg-black/50 backdrop-blur-sm text-white text-xs px-3 py-1.5 rounded-full">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                            {{ t('click_to_zoom') }}
                        </div>
                    </div>

                    <!-- Thumbnail Grid -->
                    <div class="grid grid-cols-2 gap-4">
                        <div
                            v-for="(img, index) in images.slice(0, 4)"
                            :key="img.id || index"
                            class="relative h-36 md:h-[230px] rounded-xl overflow-hidden cursor-pointer group"
                            :class="{ 'ring-2 ring-gold-500': selectedImageIndex === index }"
                            @click="openLightbox(index)"
                        >
                            <img
                                :src="`/storage/rooms/${img.image}`"
                                :alt="getRoomName(room)"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                                loading="lazy"
                            />
                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition-colors"></div>
                            <!-- Show remaining count on last thumbnail -->
                            <div v-if="index === 3 && images.length > 4" class="absolute inset-0 bg-navy-900/60 flex items-center justify-center">
                                <span class="text-white font-display text-2xl font-bold">+{{ images.length - 4 }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ========================================
             LIGHTBOX MODAL
             ======================================== -->
        <Teleport to="body">
            <Transition
                enter-active-class="transition duration-300 ease-out"
                enter-from-class="opacity-0"
                enter-to-class="opacity-100"
                leave-active-class="transition duration-200 ease-in"
                leave-from-class="opacity-100"
                leave-to-class="opacity-0"
            >
                <div v-if="lightboxOpen" class="fixed inset-0 z-[100] bg-black/95 flex items-center justify-center" @click.self="closeLightbox">
                    <!-- Close button -->
                    <button @click="closeLightbox" class="absolute top-6 right-6 text-white/70 hover:text-white transition-colors z-10">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>

                    <!-- Prev button -->
                    <button v-if="images.length > 1" @click="prevImage" class="absolute left-4 md:left-8 text-white/70 hover:text-white transition-colors z-10">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    </button>

                    <!-- Image -->
                    <img
                        v-if="images.length"
                        :src="`/storage/rooms/${images[selectedImageIndex].image}`"
                        :alt="getRoomName(room)"
                        class="max-w-[90vw] max-h-[85vh] object-contain rounded-lg"
                    />

                    <!-- Next button -->
                    <button v-if="images.length > 1" @click="nextImage" class="absolute right-4 md:right-8 text-white/70 hover:text-white transition-colors z-10">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>

                    <!-- Counter -->
                    <div class="absolute bottom-6 left-1/2 -translate-x-1/2 text-white/60 text-sm">
                        {{ selectedImageIndex + 1 }} / {{ images.length }}
                    </div>
                </div>
            </Transition>
        </Teleport>

        <!-- ========================================
             ROOM DETAILS + SIDEBAR
             ======================================== -->
        <section class="max-w-7xl mx-auto px-4 pb-20">
            <div class="lg:grid lg:grid-cols-3 lg:gap-12">
                <!-- Main Content -->
                <div class="lg:col-span-2">
                    <!-- Room Header -->
                    <div class="mb-8">
                        <div class="flex flex-wrap items-center gap-2 mb-3">
                            <span v-if="room.property_type" class="bg-gold-500 text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">
                                {{ getPropertyName(room) }}
                            </span>
                            <span v-if="room.room_type" class="bg-navy-100 text-navy-600 text-xs font-bold px-3 py-1 rounded-full">
                                {{ getRoomTypeName(room) }}
                            </span>
                            <span v-if="room.view_type" class="bg-sea-100 text-sea-600 text-xs font-bold px-3 py-1 rounded-full">
                                {{ getViewName(room) }}
                            </span>
                        </div>

                        <h1 class="font-display text-3xl md:text-4xl font-bold text-navy-600 mb-2">
                            {{ getRoomName(room) }}
                        </h1>
                        <p class="text-navy-400 text-lg">{{ getBuildingName(room) }}</p>

                        <!-- Rating -->
                        <div v-if="reviewCount" class="flex items-center gap-2 mt-4">
                            <div class="flex items-center gap-0.5">
                                <svg v-for="n in 5" :key="n" class="w-5 h-5" :class="n <= Math.round(avgRating) ? 'text-gold-400' : 'text-navy-200'" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            </div>
                            <span class="font-bold text-navy-600">{{ avgRating }}</span>
                            <span class="text-navy-400 text-sm">({{ reviewCount }} {{ t('reviews') }})</span>
                        </div>
                    </div>

                    <!-- Room Specs -->
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-10">
                        <div v-if="room.area" class="bg-cream-50 rounded-xl p-4 text-center">
                            <svg class="w-6 h-6 text-gold-500 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/></svg>
                            <div class="font-display text-xl font-bold text-navy-600">{{ room.area }}m²</div>
                            <div class="text-navy-400 text-xs uppercase tracking-wider">{{ t('area') }}</div>
                        </div>
                        <div v-if="room.bedroom_count" class="bg-cream-50 rounded-xl p-4 text-center">
                            <svg class="w-6 h-6 text-gold-500 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            <div class="font-display text-xl font-bold text-navy-600">{{ room.bedroom_count }}</div>
                            <div class="text-navy-400 text-xs uppercase tracking-wider">{{ t('bedrooms') }}</div>
                        </div>
                        <div v-if="room.bathroom_count" class="bg-cream-50 rounded-xl p-4 text-center">
                            <svg class="w-6 h-6 text-gold-500 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <div class="font-display text-xl font-bold text-navy-600">{{ room.bathroom_count }}</div>
                            <div class="text-navy-400 text-xs uppercase tracking-wider">{{ t('bathrooms') }}</div>
                        </div>
                        <div class="bg-cream-50 rounded-xl p-4 text-center">
                            <svg class="w-6 h-6 text-gold-500 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <div class="font-display text-xl font-bold text-navy-600">{{ room.adult }}</div>
                            <div class="text-navy-400 text-xs uppercase tracking-wider">{{ t('max_guests') }}</div>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="mb-12">
                        <h2 class="font-display text-2xl font-bold text-navy-600 mb-4 flex items-center gap-3">
                            <span class="w-8 h-0.5 bg-gold-500"></span>
                            {{ t('description') }}
                        </h2>
                        <div class="prose prose-navy max-w-none text-navy-500 leading-relaxed" v-html="isVi ? room.description_vi : room.description_en"></div>
                    </div>

                    <!-- Bedroom Layouts -->
                    <div v-if="room.bedroom_layouts?.length" class="mb-12">
                        <h2 class="font-display text-2xl font-bold text-navy-600 mb-6 flex items-center gap-3">
                            <span class="w-8 h-0.5 bg-gold-500"></span>
                            {{ t('bedroom_layouts') }}
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div
                                v-for="(layout, index) in room.bedroom_layouts"
                                :key="layout.id || index"
                                class="bg-white rounded-xl border border-navy-100 p-5 hover:shadow-luxury transition-all duration-300"
                            >
                                <div class="flex items-center gap-3 mb-3">
                                    <div class="w-10 h-10 rounded-full bg-gold-100 flex items-center justify-center">
                                        <span class="font-display font-bold text-gold-600">{{ index + 1 }}</span>
                                    </div>
                                    <h3 class="font-display font-bold text-navy-600">
                                        {{ isVi ? (layout.name_vi || layout.name) : (layout.name_en || layout.name) }}
                                    </h3>
                                </div>
                                <div class="text-sm text-navy-400 space-y-1">
                                    <p v-if="layout.bed_type">
                                        <span class="font-semibold text-navy-500">{{ t('bed_type') }}:</span>
                                        {{ isVi ? layout.bed_type_vi : layout.bed_type_en || layout.bed_type }}
                                    </p>
                                    <p v-if="layout.bed_count">
                                        <span class="font-semibold text-navy-500">{{ t('bed_count') }}:</span>
                                        {{ layout.bed_count }}
                                    </p>
                                    <p v-if="layout.area">
                                        <span class="font-semibold text-navy-500">{{ t('area') }}:</span>
                                        {{ layout.area }}m²
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Amenities / Facilities -->
                    <div v-if="room.facilities?.length" class="mb-12">
                        <h2 class="font-display text-2xl font-bold text-navy-600 mb-6 flex items-center gap-3">
                            <span class="w-8 h-0.5 bg-gold-500"></span>
                            {{ t('amenities') }}
                        </h2>
                        <div v-for="(items, category) in groupedFacilities" :key="category" class="mb-6">
                            <h3 class="font-semibold text-navy-500 text-sm uppercase tracking-wider mb-3">{{ category }}</h3>
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                                <div
                                    v-for="facility in items"
                                    :key="facility.id"
                                    class="flex items-center gap-2 text-sm text-navy-500"
                                >
                                    <svg class="w-4 h-4 text-gold-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    {{ isVi ? facility.name_vi : facility.name_en }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Features -->
                    <div v-if="room.features?.length" class="mb-12">
                        <h2 class="font-display text-2xl font-bold text-navy-600 mb-6 flex items-center gap-3">
                            <span class="w-8 h-0.5 bg-gold-500"></span>
                            {{ t('features') }}
                        </h2>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                            <div
                                v-for="feature in room.features"
                                :key="feature.id"
                                class="flex items-center gap-2 text-sm text-navy-500"
                            >
                                <svg class="w-4 h-4 text-sea-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                {{ isVi ? feature.name_vi : feature.name_en }}
                            </div>
                        </div>
                    </div>

                    <!-- Paid Services -->
                    <div v-if="room.paid_services?.length" class="mb-12">
                        <h2 class="font-display text-2xl font-bold text-navy-600 mb-6 flex items-center gap-3">
                            <span class="w-8 h-0.5 bg-gold-500"></span>
                            {{ t('paid_services') }}
                        </h2>
                        <div class="space-y-3">
                            <div
                                v-for="service in room.paid_services"
                                :key="service.id"
                                class="flex items-center justify-between bg-cream-50 rounded-xl p-4"
                            >
                                <div>
                                    <h4 class="font-semibold text-navy-600">{{ isVi ? service.name_vi : service.name_en }}</h4>
                                    <p v-if="service.description_vi || service.description_en" class="text-sm text-navy-400 mt-1">
                                        {{ isVi ? service.description_vi : service.description_en }}
                                    </p>
                                </div>
                                <span class="text-gold-600 font-bold whitespace-nowrap ml-4">{{ formatPrice(service.price) }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Reviews -->
                    <div v-if="room.reviews?.length" class="mb-12">
                        <h2 class="font-display text-2xl font-bold text-navy-600 mb-6 flex items-center gap-3">
                            <span class="w-8 h-0.5 bg-gold-500"></span>
                            {{ t('reviews') }} ({{ reviewCount }})
                        </h2>
                        <div class="space-y-6">
                            <div
                                v-for="review in room.reviews"
                                :key="review.id"
                                class="bg-white rounded-xl border border-navy-100 p-6"
                            >
                                <div class="flex items-start gap-4">
                                    <!-- Avatar -->
                                    <div class="w-12 h-12 rounded-full bg-navy-100 flex items-center justify-center shrink-0">
                                        <span class="font-display font-bold text-navy-500 text-lg">
                                            {{ (review.user?.name || review.guest_name || 'G').charAt(0).toUpperCase() }}
                                        </span>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center justify-between mb-1">
                                            <h4 class="font-semibold text-navy-600">{{ review.user?.name || review.guest_name }}</h4>
                                            <span class="text-xs text-navy-300">{{ review.created_at ? new Date(review.created_at).toLocaleDateString() : '' }}</span>
                                        </div>
                                        <!-- Stars -->
                                        <div class="flex items-center gap-0.5 mb-3">
                                            <svg v-for="n in 5" :key="n" class="w-4 h-4" :class="n <= review.rating ? 'text-gold-400' : 'text-navy-200'" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                            </svg>
                                        </div>
                                        <p class="text-navy-500 text-sm leading-relaxed">{{ review.comment }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ========================================
                     STICKY SIDEBAR
                     ======================================== -->
                <div class="lg:col-span-1">
                    <div class="lg:sticky lg:top-24">
                        <div class="bg-white rounded-2xl shadow-luxury p-6 mb-6">
                            <!-- Price -->
                            <div class="text-center mb-6 pb-6 border-b border-navy-100">
                                <div class="text-sm text-navy-400 mb-1">{{ t('price_from') }}</div>
                                <div class="font-display text-3xl font-bold text-gold-600">{{ formatPrice(room.price) }}</div>
                                <div class="text-navy-400 text-sm">/ {{ t('night') }}</div>
                            </div>

                            <!-- Quick Info -->
                            <div class="space-y-3 mb-6">
                                <div class="flex items-center justify-between text-sm">
                                    <span class="text-navy-400">{{ t('property_type') }}</span>
                                    <span class="font-semibold text-navy-600">{{ getPropertyName(room) }}</span>
                                </div>
                                <div class="flex items-center justify-between text-sm">
                                    <span class="text-navy-400">{{ t('room_type') }}</span>
                                    <span class="font-semibold text-navy-600">{{ getRoomTypeName(room) }}</span>
                                </div>
                                <div v-if="room.view_type" class="flex items-center justify-between text-sm">
                                    <span class="text-navy-400">{{ t('view') }}</span>
                                    <span class="font-semibold text-navy-600">{{ getViewName(room) }}</span>
                                </div>
                                <div v-if="room.area" class="flex items-center justify-between text-sm">
                                    <span class="text-navy-400">{{ t('area') }}</span>
                                    <span class="font-semibold text-navy-600">{{ room.area }}m²</span>
                                </div>
                                <div class="flex items-center justify-between text-sm">
                                    <span class="text-navy-400">{{ t('max_guests') }}</span>
                                    <span class="font-semibold text-navy-600">{{ room.adult }} {{ t('adults') }}, {{ room.children || 0 }} {{ t('children') }}</span>
                                </div>
                            </div>

                            <!-- Book Now Button -->
                            <Link
                                :href="`/booking/confirm/${room.slug}`"
                                class="btn-gold w-full text-center text-sm tracking-widest block"
                            >
                                {{ t('book_now') }}
                            </Link>

                            <!-- Contact -->
                            <div class="mt-4 text-center">
                                <p class="text-navy-400 text-xs mb-3">{{ t('or_contact_us') }}</p>
                                <div class="flex gap-3">
                                    <a href="tel:0325992001" class="flex-1 bg-green-500 text-white text-xs font-semibold py-2.5 rounded-lg hover:bg-green-600 transition-colors text-center">
                                        {{ t('call_now') }}
                                    </a>
                                    <a href="https://zalo.me/0325992001" target="_blank" class="flex-1 bg-blue-500 text-white text-xs font-semibold py-2.5 rounded-lg hover:bg-blue-600 transition-colors text-center">
                                        Zalo
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ========================================
             RELATED ROOMS
             ======================================== -->
        <section v-if="relatedRooms.length" class="py-20 px-4 bg-cream-50">
            <div class="max-w-7xl mx-auto">
                <div class="text-center mb-12">
                    <div class="divider-diamond mb-4">
                        <span class="text-gold-500 text-2xl">&#9830;</span>
                    </div>
                    <h2 class="font-display text-3xl font-bold text-navy-500">{{ t('related_rooms') }}</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div
                        v-for="r in relatedRooms"
                        :key="r.id"
                        class="group bg-white rounded-2xl overflow-hidden shadow-luxury hover:shadow-luxury-hover transition-all duration-500 hover:-translate-y-2"
                    >
                        <div class="relative h-52 overflow-hidden">
                            <img
                                :src="getThumb(r)"
                                :alt="getRoomName(r)"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                                loading="lazy"
                            />
                            <div class="absolute top-3 left-3">
                                <span class="bg-gold-500 text-white text-[10px] font-bold px-2.5 py-1 rounded-full uppercase tracking-wider">
                                    {{ getPropertyName(r) }}
                                </span>
                            </div>
                            <div class="absolute bottom-3 right-3">
                                <span class="bg-navy-500/90 backdrop-blur-sm text-white text-sm font-bold px-3 py-1.5 rounded-lg">
                                    {{ formatPrice(r.price) }}<span class="text-gold-300 text-[10px] font-normal">/{{ t('night') }}</span>
                                </span>
                            </div>
                        </div>
                        <div class="p-5">
                            <h3 class="font-display text-lg font-bold text-navy-600 mb-1 group-hover:text-gold-600 transition-colors line-clamp-1">
                                {{ getRoomName(r) }}
                            </h3>
                            <p class="text-navy-400 text-xs mb-3">{{ getBuildingName(r) }}</p>
                            <div class="flex items-center gap-3 text-xs text-navy-400 mb-4">
                                <span v-if="r.area" class="flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-gold-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/></svg>
                                    {{ r.area }}m²
                                </span>
                                <span v-if="r.bedroom_count" class="flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-gold-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                    {{ r.bedroom_count }} {{ t('bedrooms') }}
                                </span>
                                <span class="flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-gold-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    {{ r.adult }} {{ t('guests') }}
                                </span>
                            </div>
                            <Link
                                :href="`/rooms/${r.slug}`"
                                class="inline-flex items-center text-gold-600 font-semibold text-sm hover:text-gold-700 transition-colors"
                            >
                                {{ t('view_details') }}
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </GuestLayout>
</template>
