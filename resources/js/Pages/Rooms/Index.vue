<script setup>
import { ref, computed, watch } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { useLocale } from '@/Composables/useLocale';
import { usePrice } from '@/Composables/usePrice';
import { useImage } from '@/Composables/useImage';

const { t, isVi } = useLocale();
const { formatPrice } = usePrice();
const { getRoomThumb } = useImage();

const props = defineProps({
    rooms: Object,
    propertyTypes: Array,
    roomTypes: Array,
    viewTypes: Array,
    filters: Object,
});

const showFilters = ref(false);

const form = ref({
    property_type: props.filters?.property_type || '',
    room_type: props.filters?.room_type || '',
    view_type: props.filters?.view_type || '',
    adults: props.filters?.adults || '',
    children: props.filters?.children || '',
    check_in: props.filters?.check_in || '',
    check_out: props.filters?.check_out || '',
});

function applyFilters() {
    const params = {};
    Object.entries(form.value).forEach(([key, val]) => {
        if (val) params[key] = val;
    });
    router.get('/rooms', params, { preserveState: true });
}

function clearFilters() {
    form.value = { property_type: '', room_type: '', view_type: '', adults: '', children: '', check_in: '', check_out: '' };
    router.get('/rooms');
}

function getThumb(room) {
    return getRoomThumb(room);
}

function tr(obj, fallback = '') {
    if (!obj) return fallback;
    if (typeof obj === 'string') return obj;
    const locale = isVi.value ? 'vi' : 'en';
    return obj[locale] || obj['vi'] || fallback;
}

function getRoomName(room) {
    return tr(room.name);
}

function getPropertyName(room) {
    if (!room.property_type) return '';
    return tr(room.property_type.name);
}

function getBuildingName(room) {
    if (!room.building) return '';
    return tr(room.building.name);
}

const filteredRoomTypes = computed(() => {
    if (!form.value.property_type) return props.roomTypes;
    return props.roomTypes.filter(rt => rt.property_type_id == form.value.property_type);
});
</script>

<template>
    <Head>
        <title>{{ t('nav_rooms') }} - HaLong24h</title>
    </Head>

    <GuestLayout>
        <!-- Hero Banner -->
        <section class="relative h-72 md:h-96 flex items-center justify-center overflow-hidden">
            <div class="absolute inset-0">
                <img
                    src="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=1920&q=80"
                    alt="Rooms"
                    class="w-full h-full object-cover"
                />
                <div class="absolute inset-0 bg-navy-900/60"></div>
            </div>
            <div class="relative z-10 text-center">
                <h1 class="font-display text-4xl md:text-6xl font-bold text-white mb-4">
                    {{ t('nav_rooms') }}
                </h1>
                <p class="text-white/70 text-lg">
                    {{ t('featured_rooms_desc') }}
                </p>
            </div>
        </section>

        <!-- Main Content -->
        <section class="max-w-7xl mx-auto px-4 py-12">
            <div class="lg:grid lg:grid-cols-4 lg:gap-8">
                <!-- Filters Sidebar -->
                <div class="lg:col-span-1">
                    <!-- Mobile filter toggle -->
                    <button
                        @click="showFilters = !showFilters"
                        class="lg:hidden w-full flex items-center justify-between bg-navy-500 text-white px-4 py-3 rounded-lg mb-4"
                    >
                        <span class="font-semibold">{{ t('filters') || 'Bộ lọc' }}</span>
                        <svg class="w-5 h-5 transition-transform" :class="{ 'rotate-180': showFilters }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div :class="{ 'hidden lg:block': !showFilters }" class="bg-white rounded-2xl shadow-luxury p-6 mb-8 lg:sticky lg:top-24">
                        <h3 class="font-display text-lg font-bold text-navy-600 mb-6 border-gold-accent pb-2">
                            {{ t('filters') || 'Bộ lọc' }}
                        </h3>

                        <!-- Property Type -->
                        <div class="mb-6">
                            <label class="block text-xs font-semibold text-navy-500 uppercase tracking-wider mb-3">
                                {{ t('property_type') || 'Loại' }}
                            </label>
                            <div class="flex flex-wrap gap-2">
                                <button
                                    @click="form.property_type = ''; form.room_type = ''"
                                    class="px-4 py-2 rounded-full text-sm font-medium transition-all"
                                    :class="!form.property_type ? 'bg-navy-500 text-white' : 'bg-navy-50 text-navy-600 hover:bg-navy-100'"
                                >
                                    {{ t('all') || 'Tất cả' }}
                                </button>
                                <button
                                    v-for="pt in propertyTypes"
                                    :key="pt.id"
                                    @click="form.property_type = pt.id; form.room_type = ''"
                                    class="px-4 py-2 rounded-full text-sm font-medium transition-all"
                                    :class="form.property_type == pt.id ? 'bg-navy-500 text-white' : 'bg-navy-50 text-navy-600 hover:bg-navy-100'"
                                >
                                    {{ tr(pt.name) }}
                                </button>
                            </div>
                        </div>

                        <!-- Room Type -->
                        <div class="mb-6" v-if="filteredRoomTypes.length">
                            <label class="block text-xs font-semibold text-navy-500 uppercase tracking-wider mb-3">
                                {{ t('room_type') || 'Loại phòng' }}
                            </label>
                            <div class="flex flex-wrap gap-2 max-h-28 overflow-y-auto pr-1 scrollbar-thin">
                                <button
                                    v-for="rt in filteredRoomTypes"
                                    :key="rt.id"
                                    @click="form.room_type = form.room_type == rt.id ? '' : rt.id"
                                    class="px-3 py-1.5 rounded-full text-xs font-medium transition-all whitespace-nowrap"
                                    :class="form.room_type == rt.id ? 'bg-gold-500 text-white' : 'bg-gold-50 text-gold-700 hover:bg-gold-100'"
                                >
                                    {{ tr(rt.name) }}
                                </button>
                            </div>
                        </div>

                        <!-- View Type -->
                        <div class="mb-6">
                            <label class="block text-xs font-semibold text-navy-500 uppercase tracking-wider mb-3">
                                {{ t('view') || 'View' }}
                            </label>
                            <div class="flex flex-wrap gap-2">
                                <button
                                    v-for="vt in viewTypes"
                                    :key="vt.id"
                                    @click="form.view_type = form.view_type == vt.id ? '' : vt.id"
                                    class="px-3 py-1.5 rounded-full text-xs font-medium transition-all"
                                    :class="form.view_type == vt.id ? 'bg-sea-500 text-white' : 'bg-sea-50 text-sea-600 hover:bg-sea-100'"
                                >
                                    {{ tr(vt.name) }}
                                </button>
                            </div>
                        </div>

                        <!-- Dates -->
                        <div class="mb-6 grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-navy-500 uppercase tracking-wider mb-2">{{ t('check_in') }}</label>
                                <input type="date" v-model="form.check_in" class="w-full text-sm border-navy-200 rounded-lg focus:border-gold-500 focus:ring-gold-500/20" />
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-navy-500 uppercase tracking-wider mb-2">{{ t('check_out') }}</label>
                                <input type="date" v-model="form.check_out" class="w-full text-sm border-navy-200 rounded-lg focus:border-gold-500 focus:ring-gold-500/20" />
                            </div>
                        </div>

                        <!-- Guests -->
                        <div class="mb-6 grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-navy-500 uppercase tracking-wider mb-2">{{ t('adults') }}</label>
                                <select v-model="form.adults" class="w-full text-sm border-navy-200 rounded-lg focus:border-gold-500 focus:ring-gold-500/20">
                                    <option value="">--</option>
                                    <option v-for="n in 20" :key="n" :value="n">{{ n }}</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-navy-500 uppercase tracking-wider mb-2">{{ t('children') }}</label>
                                <select v-model="form.children" class="w-full text-sm border-navy-200 rounded-lg focus:border-gold-500 focus:ring-gold-500/20">
                                    <option value="">--</option>
                                    <option v-for="n in 10" :key="n" :value="n">{{ n }}</option>
                                </select>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex gap-3">
                            <button @click="applyFilters" class="btn-gold flex-1 text-xs !py-2.5">
                                {{ t('search') }}
                            </button>
                            <button @click="clearFilters" class="flex-1 bg-navy-50 text-navy-600 text-xs font-semibold py-2.5 rounded hover:bg-navy-100 transition-colors">
                                {{ t('clear') || 'Xóa lọc' }}
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Room Grid -->
                <div class="lg:col-span-3">
                    <!-- Results count -->
                    <div class="flex items-center justify-between mb-6">
                        <p class="text-navy-400 text-sm">
                            <span class="font-bold text-navy-600">{{ rooms.total }}</span> {{ t('rooms_found') || 'phòng' }}
                        </p>
                    </div>

                    <!-- Room Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6" v-if="rooms.data.length">
                        <Link
                            v-for="room in rooms.data"
                            :key="room.id"
                            :href="`/rooms/${room.slug}`"
                            class="group bg-white rounded-2xl overflow-hidden shadow-luxury hover:shadow-luxury-hover transition-all duration-500 hover:-translate-y-1 block"
                        >
                            <!-- Image -->
                            <div class="relative h-52 overflow-hidden">
                                <img
                                    :src="getThumb(room)"
                                    :alt="getRoomName(room)"
                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                                    loading="lazy"
                                />
                                <div class="absolute top-3 left-3">
                                    <span class="bg-gold-500 text-white text-[10px] font-bold px-2.5 py-1 rounded-full uppercase tracking-wider">
                                        {{ getPropertyName(room) }}
                                    </span>
                                </div>
                                <div class="absolute bottom-3 right-3">
                                    <span class="bg-navy-500/90 backdrop-blur-sm text-white text-sm font-bold px-3 py-1.5 rounded-lg">
                                        {{ formatPrice(room.price) }}<span class="text-gold-300 text-[10px] font-normal">/{{ t('night') }}</span>
                                    </span>
                                </div>
                            </div>

                            <!-- Content -->
                            <div class="p-5">
                                <h3 class="font-display text-lg font-bold text-navy-600 mb-1 group-hover:text-gold-600 transition-colors line-clamp-1">
                                    {{ getRoomName(room) }}
                                </h3>
                                <p class="text-navy-400 text-xs mb-3">{{ getBuildingName(room) }}</p>

                                <!-- Specs -->
                                <div class="flex items-center gap-3 text-xs text-navy-400 mb-4">
                                    <span v-if="room.area" class="flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5 text-gold-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/></svg>
                                        {{ room.area }}m²
                                    </span>
                                    <span v-if="room.bedroom_count" class="flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5 text-gold-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                        {{ room.bedroom_count }} {{ t('bedrooms') }}
                                    </span>
                                    <span class="flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5 text-gold-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        {{ room.adult }} {{ t('guests') }}
                                    </span>
                                </div>

                                <!-- Rating -->
                                <div class="flex items-center justify-between">
                                    <div v-if="room.reviews_avg_rating" class="flex items-center gap-1">
                                        <svg class="w-4 h-4 text-gold-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                        <span class="text-sm font-bold text-navy-600">{{ Number(room.reviews_avg_rating).toFixed(1) }}</span>
                                        <span class="text-xs text-navy-400">({{ room.reviews_count }})</span>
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
                            </div>
                        </Link>
                    </div>

                    <!-- Empty State -->
                    <div v-else class="text-center py-20">
                        <svg class="w-16 h-16 mx-auto text-navy-200 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                        </svg>
                        <h3 class="font-display text-xl text-navy-500 mb-2">{{ t('no_rooms') || 'Không tìm thấy phòng' }}</h3>
                        <p class="text-navy-400 text-sm">{{ t('try_different_filters') || 'Thử thay đổi bộ lọc' }}</p>
                    </div>

                    <!-- Pagination -->
                    <div v-if="rooms.last_page > 1" class="flex justify-center mt-12 gap-2">
                        <Link
                            v-for="link in rooms.links"
                            :key="link.label"
                            :href="link.url || '#'"
                            class="px-4 py-2 rounded-lg text-sm font-medium transition-all"
                            :class="link.active ? 'bg-navy-500 text-white' : link.url ? 'bg-white text-navy-600 hover:bg-navy-50 shadow-sm' : 'text-navy-300 cursor-not-allowed'"
                            v-html="link.label"
                        />
                    </div>
                </div>
            </div>
        </section>
    </GuestLayout>
</template>
