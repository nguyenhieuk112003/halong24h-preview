<script setup>
import { ref, computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { useLocale } from '@/composables/useLocale';
import { usePrice } from '@/composables/usePrice';

const { t, isVi } = useLocale();
const { formatPrice } = usePrice();

const props = defineProps({
    cruise: Object,
});

const cruise = computed(() => props.cruise);
const cabins = computed(() => cruise.value.cabins || []);
const itineraries = computed(() => cruise.value.itineraries || []);

function loc(viField, enField) {
    return isVi.value ? (cruise.value[viField] || cruise.value[enField]) : (cruise.value[enField] || cruise.value[viField]);
}

function getCruiseName() { return cruise.value.name; }
function getLongDesc() { return loc('long_desc_vi', 'long_desc_en') || loc('desc_vi', 'desc_en'); }
function getRoute() { return loc('route_vi', 'route_en'); }
function getHighlights() { return loc('highlights_vi', 'highlights_en') || []; }
function getAmenities() { return loc('amenities_vi', 'amenities_en') || []; }
function getIncludes() { return loc('includes_vi', 'includes_en') || []; }
function getExcludes() { return loc('excludes_vi', 'excludes_en') || []; }

// Sticky tab navigation
const activeTab = ref('overview');
const tabs = computed(() => {
    const list = [
        { id: 'overview', label: 'tab_overview' },
        { id: 'itinerary', label: 'tab_itinerary' },
        { id: 'cabins', label: 'tab_cabins' },
        { id: 'amenities', label: 'tab_amenities' },
    ];
    if (getIncludes().length || getExcludes().length) {
        list.push({ id: 'includes', label: 'tab_includes' });
    }
    return list;
});

function scrollToSection(id) {
    activeTab.value = id;
    const el = document.getElementById(id);
    if (el) {
        const y = el.getBoundingClientRect().top + window.pageYOffset - 120;
        window.scrollTo({ top: y, behavior: 'smooth' });
    }
}

// Separate 2D1N and 3D2N itineraries (day_number 1-10 = 2D1N, 11+ = 3D2N extra days)
const itinerary2d1n = computed(() => itineraries.value.filter(i => i.day_number <= 10).sort((a, b) => a.sort_order - b.sort_order));
const itinerary3d2n = computed(() => itineraries.value.filter(i => i.day_number > 10).sort((a, b) => a.sort_order - b.sort_order));

function getItineraryTitle(item) {
    return isVi.value ? (item.title_vi || item.title_en) : (item.title_en || item.title_vi);
}

function getItineraryItems(item) {
    return isVi.value ? (item.items_vi || item.items_en || []) : (item.items_en || item.items_vi || []);
}

const amenityDescMap = {
    vi: {
        'restaurant': 'Nha hang phuc vu am thuc quoc te va dac san dia phuong',
        'nha hang': 'Nha hang phuc vu am thuc quoc te va dac san dia phuong',
        'piano': 'Khong gian thuong thuc nhac song tao nha moi toi',
        'lounge': 'Khong gian sang trong de thu gian va giao luu',
        'bar': 'Pha che do uong dac biet voi view toan canh vinh',
        'sundeck': 'San thuong 360° ngam binh minh va hoang hon tren vinh',
        'panoram': 'Tam nhin toan canh vinh Ha Long tu moi goc do',
        'jacuzzi': 'Be tam nuoc nong ngoai troi giua khong gian vinh',
        'pool': 'Ho boi thu gian voi tam nhin ra vinh',
        'ho boi': 'Ho boi thu gian voi tam nhin ra vinh',
        'spa': 'Lieu trinh cham soc suc khoe & sac dep chuyen nghiep',
        'beaute': 'Lieu trinh cham soc suc khoe & sac dep chuyen nghiep',
        'massage': 'Dich vu massage thu gian sau ngay kham pha',
        'bridge': 'Diem check-in doc dao voi san kinh giua troi va bien',
        'glass': 'Diem check-in doc dao voi san kinh giua troi va bien',
        'wi-fi': 'Ket noi internet mien phi tren toan tau',
        'wifi': 'Ket noi internet mien phi tren toan tau',
        'butler': 'Dich vu ho tro ca nhan 24/7 tan noi cabin',
        'concierge': 'Dich vu ho tro ca nhan 24/7 tan noi cabin',
        'kayak': 'Cheo kayak kham pha cac hang dong va vinh hoang so',
        'gym': 'Phong tap the duc hien dai voi tam nhin ra bien',
        'fitness': 'Phong tap the duc hien dai voi tam nhin ra bien',
        'karaoke': 'Phong karaoke giai tri cho nhom ban be & gia dinh',
        'library': 'Khong gian doc sach va thu gian yen tinh',
        'thu vien': 'Khong gian doc sach va thu gian yen tinh',
        'wine': 'Bo suu tap ruou vang quoc te tuyen chon',
        'ruou': 'Bo suu tap ruou vang quoc te tuyen chon',
        'ham': 'Ham ruou voi cac dong vang tuyen chon tu chau Au',
        'gallery': 'Trien lam nghe thuat doc dao tren du thuyen',
        'tranh': 'Trien lam nghe thuat doc dao tren du thuyen',
        'golf': 'San mini golf thu gian tren tang thuong',
        'kid': 'Khu vui choi an toan danh rieng cho tre nho',
        'tre em': 'Khu vui choi an toan danh rieng cho tre nho',
        'sauna': 'Phong xong hoi thu gian sau ngay hoat dong',
    },
    en: {
        'restaurant': 'International cuisine and local specialties dining',
        'piano': 'Elegant live music performances every evening',
        'lounge': 'Sophisticated space for relaxation and socializing',
        'bar': 'Signature cocktails with panoramic bay views',
        'sundeck': '360° sundeck for sunrise and sunset over the bay',
        'panoram': 'Panoramic views of Ha Long Bay from every angle',
        'jacuzzi': 'Open-air hot tub immersed in the bay scenery',
        'pool': 'Swimming pool with breathtaking bay views',
        'spa': 'Professional health & beauty treatment programs',
        'beaute': 'Professional health & beauty treatment programs',
        'massage': 'Relaxing massage after a day of exploration',
        'bridge': 'Unique glass-floor photo spot between sky and sea',
        'glass': 'Unique glass-floor photo spot between sky and sea',
        'wi-fi': 'Complimentary internet throughout the vessel',
        'wifi': 'Complimentary internet throughout the vessel',
        'butler': 'Personal 24/7 assistance delivered to your cabin',
        'concierge': 'Personal 24/7 assistance delivered to your cabin',
        'kayak': 'Kayaking through caves and pristine bay waters',
        'gym': 'Modern fitness center with ocean views',
        'fitness': 'Modern fitness center with ocean views',
        'karaoke': 'Private karaoke room for groups and families',
        'library': 'Quiet reading and relaxation space',
        'wine': 'Curated international wine collection',
        'gallery': 'Unique art exhibitions aboard the cruise',
        'golf': 'Rooftop mini golf for leisure time',
        'kid': 'Safe play area dedicated for young guests',
        'children': 'Safe play area dedicated for young guests',
        'sauna': 'Steam room for post-activity relaxation',
    },
};

function getAmenityDesc(amenity) {
    const lang = isVi.value ? 'vi' : 'en';
    const map = amenityDescMap[lang];
    const lower = amenity.toLowerCase();
    for (const [key, desc] of Object.entries(map)) {
        if (lower.includes(key)) return desc;
    }
    return isVi.value ? 'Tien nghi dang cap phuc vu tren tau' : 'Premium onboard facility';
}
</script>

<template>
    <Head>
        <title>{{ getCruiseName() }} - HaLong24h</title>
        <meta name="description" :content="loc('desc_vi', 'desc_en')" />
    </Head>

    <GuestLayout>
        <!-- HERO -->
        <section class="relative h-80 md:h-[550px] flex items-end overflow-hidden">
            <div class="absolute inset-0">
                <img
                    :src="cruise.image || 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=1920&q=80'"
                    :alt="getCruiseName()"
                    class="w-full h-full object-cover"
                />
                <div class="absolute inset-0 bg-gradient-to-t from-navy-900/90 via-navy-900/30 to-transparent"></div>
            </div>
            <div class="relative z-10 max-w-7xl mx-auto px-4 pb-10 md:pb-16 w-full">
                <div class="flex items-center gap-1 mb-3">
                    <svg v-for="n in (cruise.star_class || 0)" :key="n" class="w-5 h-5 text-gold-400" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                </div>
                <h1 class="font-display text-3xl md:text-5xl lg:text-6xl font-bold text-white mb-3">
                    {{ getCruiseName() }}
                </h1>
                <div v-if="getRoute()" class="flex items-center gap-2 text-white/70 text-lg">
                    <svg class="w-5 h-5 text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    {{ getRoute() }}
                </div>
            </div>
        </section>

        <!-- STATS BAR -->
        <section class="bg-white border-b border-navy-100">
            <div class="max-w-7xl mx-auto px-4">
                <div class="grid grid-cols-2 md:grid-cols-4 divide-x divide-navy-100">
                    <div class="py-6 text-center">
                        <div class="font-display text-2xl font-bold text-navy-600">{{ cruise.cabin_count || '--' }}</div>
                        <div class="text-navy-400 text-xs uppercase tracking-wider mt-1">{{ t('cabins') }}</div>
                    </div>
                    <div class="py-6 text-center">
                        <div class="font-display text-2xl font-bold text-navy-600">{{ cruise.guest_capacity || '--' }}</div>
                        <div class="text-navy-400 text-xs uppercase tracking-wider mt-1">{{ isVi ? 'Khach' : 'Guests' }}</div>
                    </div>
                    <div class="py-6 text-center">
                        <div class="font-display text-2xl font-bold text-navy-600">{{ cruise.year_launched || '--' }}</div>
                        <div class="text-navy-400 text-xs uppercase tracking-wider mt-1">{{ t('launched') }}</div>
                    </div>
                    <div class="py-6 text-center">
                        <div class="font-display text-2xl font-bold text-navy-600">
                            {{ cruise.price_3d2n ? '2-3' : '2' }}{{ t('d') }}{{ cruise.price_3d2n ? '1-2' : '1' }}{{ t('n') }}
                        </div>
                        <div class="text-navy-400 text-xs uppercase tracking-wider mt-1">{{ t('duration') }}</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- STICKY TAB -->
        <nav class="sticky top-16 z-30 bg-white/95 backdrop-blur-md border-b border-navy-100 shadow-sm">
            <div class="max-w-7xl mx-auto px-4">
                <div class="flex items-center gap-0 overflow-x-auto">
                    <button
                        v-for="tab in tabs"
                        :key="tab.id"
                        @click="scrollToSection(tab.id)"
                        class="px-6 py-4 text-sm font-semibold uppercase tracking-wider whitespace-nowrap transition-colors border-b-2"
                        :class="activeTab === tab.id
                            ? 'text-gold-600 border-gold-500'
                            : 'text-navy-400 border-transparent hover:text-navy-600'"
                    >
                        {{ t(tab.label) }}
                    </button>
                </div>
            </div>
        </nav>

        <!-- CONTENT -->
        <div class="max-w-7xl mx-auto px-4 py-12">

            <!-- OVERVIEW -->
            <section id="overview" class="mb-20">
                <h2 class="font-display text-3xl font-bold text-navy-600 mb-6 flex items-center gap-3">
                    <span class="w-8 h-0.5 bg-gold-500"></span>
                    {{ t('overview') }}
                </h2>

                <div class="lg:grid lg:grid-cols-3 lg:gap-10">
                    <div class="lg:col-span-2">
                        <div class="prose prose-navy max-w-none text-navy-500 leading-relaxed mb-8 whitespace-pre-line">{{ getLongDesc() }}</div>

                        <!-- Highlights -->
                        <div v-if="getHighlights().length" class="mb-8">
                            <h3 class="font-display text-xl font-bold text-navy-600 mb-4">{{ t('highlights') }}</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                <div
                                    v-for="(hl, i) in getHighlights()"
                                    :key="i"
                                    class="flex items-center gap-3 bg-cream-50 rounded-xl p-4"
                                >
                                    <div class="w-8 h-8 rounded-full bg-gold-100 flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    </div>
                                    <span class="text-navy-600 text-sm font-medium">{{ hl }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Price Card -->
                    <div class="lg:col-span-1">
                        <div class="bg-navy-500 rounded-2xl p-6 text-center sticky top-40">
                            <div class="text-white/60 text-sm uppercase tracking-wider mb-4">{{ isVi ? 'Gia tu' : 'Price from' }}</div>

                            <div class="space-y-4">
                                <div v-if="cruise.price_2d1n">
                                    <div class="text-white/50 text-xs uppercase tracking-wider mb-1">2 {{ isVi ? 'Ngay' : 'Days' }} 1 {{ isVi ? 'Dem' : 'Night' }}</div>
                                    <div class="font-display text-2xl font-bold text-gold-400">
                                        {{ formatPrice(cruise.price_2d1n) }}
                                    </div>
                                    <div class="text-white/50 text-xs">/ cabin</div>
                                </div>
                                <div v-if="cruise.price_3d2n">
                                    <div class="text-white/50 text-xs uppercase tracking-wider mb-1">3 {{ isVi ? 'Ngay' : 'Days' }} 2 {{ isVi ? 'Dem' : 'Nights' }}</div>
                                    <div class="font-display text-xl font-bold text-sea-300">
                                        {{ formatPrice(cruise.price_3d2n) }}
                                    </div>
                                    <div class="text-white/50 text-xs">/ cabin</div>
                                </div>
                                <div v-if="!cruise.price_2d1n && !cruise.price_3d2n && cruise.price_from">
                                    <div class="font-display text-2xl font-bold text-gold-400">
                                        {{ formatPrice(cruise.price_from) }}
                                    </div>
                                    <div class="text-white/50 text-xs">/ cabin</div>
                                </div>
                                <div v-if="!cruise.price_2d1n && !cruise.price_3d2n && !cruise.price_from">
                                    <div class="font-display text-xl font-bold text-gold-400">
                                        {{ isVi ? 'Lien he de biet gia' : 'Contact for pricing' }}
                                    </div>
                                </div>
                            </div>

                            <div class="mt-6 pt-6 border-t border-white/10 space-y-3">
                                <a href="tel:0325992001" class="btn-gold w-full text-sm tracking-widest flex items-center justify-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                    0325 992 001
                                </a>
                                <a href="https://zalo.me/0325992001" target="_blank" class="block w-full text-center border border-white/30 text-white px-4 py-2.5 rounded text-sm font-semibold hover:bg-white/10 transition-all">
                                    Zalo
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ITINERARY -->
            <section id="itinerary" class="mb-20">
                <h2 class="font-display text-3xl font-bold text-navy-600 mb-8 flex items-center gap-3">
                    <span class="w-8 h-0.5 bg-gold-500"></span>
                    {{ t('itinerary') }}
                </h2>

                <!-- 2D1N -->
                <div v-if="itinerary2d1n.length">
                    <h3 class="font-display text-xl font-bold text-navy-500 mb-6 bg-gold-50 inline-block px-4 py-2 rounded-lg">
                        {{ isVi ? 'Lich trinh 2 Ngay 1 Dem' : '2 Days 1 Night Itinerary' }}
                    </h3>
                    <div class="space-y-8 mb-12">
                        <div v-for="item in itinerary2d1n" :key="item.id">
                            <!-- Day Header -->
                            <div class="flex items-center gap-4 mb-4">
                                <div class="w-12 h-12 rounded-full bg-gold-500 flex items-center justify-center shrink-0">
                                    <span class="font-display text-lg font-bold text-white">{{ item.day_number }}</span>
                                </div>
                                <h4 class="font-display text-lg font-bold text-navy-600">{{ getItineraryTitle(item) }}</h4>
                            </div>
                            <!-- Activities -->
                            <div class="ml-6 border-l-2 border-gold-200 pl-6 space-y-3">
                                <div
                                    v-for="(activity, idx) in getItineraryItems(item)"
                                    :key="idx"
                                    class="relative flex items-start gap-3"
                                >
                                    <div class="absolute -left-[29px] top-1.5 w-3 h-3 rounded-full bg-white border-2 border-gold-400"></div>
                                    <p class="text-navy-500 text-sm leading-relaxed">{{ activity }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3D2N extra days -->
                <div v-if="itinerary3d2n.length">
                    <h3 class="font-display text-xl font-bold text-navy-500 mb-6 bg-sea-50 inline-block px-4 py-2 rounded-lg">
                        {{ isVi ? 'Lich trinh 3 Ngay 2 Dem (them)' : '3 Days 2 Nights (additional)' }}
                    </h3>
                    <p class="text-navy-400 text-sm mb-6">
                        {{ isVi ? 'Ngay 1 giong 2N1D. Cac ngay duoi day la phan bo sung cua chuong trinh 3N2D.' : 'Day 1 is the same as 2D1N. Below are the additional days for the 3D2N program.' }}
                    </p>
                    <div class="space-y-8 mb-12">
                        <div v-for="item in itinerary3d2n" :key="item.id">
                            <div class="flex items-center gap-4 mb-4">
                                <div class="w-12 h-12 rounded-full bg-sea-500 flex items-center justify-center shrink-0">
                                    <span class="font-display text-lg font-bold text-white">{{ item.day_number - 10 }}</span>
                                </div>
                                <h4 class="font-display text-lg font-bold text-navy-600">{{ getItineraryTitle(item) }}</h4>
                            </div>
                            <div class="ml-6 border-l-2 border-sea-200 pl-6 space-y-3">
                                <div
                                    v-for="(activity, idx) in getItineraryItems(item)"
                                    :key="idx"
                                    class="relative flex items-start gap-3"
                                >
                                    <div class="absolute -left-[29px] top-1.5 w-3 h-3 rounded-full bg-white border-2 border-sea-400"></div>
                                    <p class="text-navy-500 text-sm leading-relaxed">{{ activity }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div v-if="!itinerary2d1n.length && !itinerary3d2n.length" class="text-center py-12 bg-cream-50 rounded-2xl">
                    <p class="text-navy-400">{{ t('itinerary_coming_soon') }}</p>
                </div>
            </section>

            <!-- CABINS -->
            <section id="cabins" class="mb-20">
                <h2 class="font-display text-3xl font-bold text-navy-600 mb-8 flex items-center gap-3">
                    <span class="w-8 h-0.5 bg-gold-500"></span>
                    {{ t('cabins') }}
                </h2>

                <div v-if="cabins.length" class="space-y-6">
                    <div
                        v-for="cabin in cabins"
                        :key="cabin.id"
                        class="bg-white rounded-2xl overflow-hidden shadow-luxury hover:shadow-luxury-hover transition-all duration-300 md:flex"
                    >
                        <!-- Cabin Image -->
                        <div class="md:w-72 md:shrink-0 h-48 md:h-auto overflow-hidden">
                            <img
                                :src="cabin.image || 'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=600&q=80'"
                                :alt="(isVi ? cabin.name_vi : cabin.name_en) + ' - ' + getCruiseName()"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                loading="lazy"
                            />
                        </div>

                        <div class="p-5 md:p-6 flex-1">
                            <div class="flex items-start justify-between gap-4 mb-3">
                                <h3 class="font-display text-xl font-bold text-navy-600">
                                    {{ isVi ? (cabin.name_vi || cabin.name_en) : (cabin.name_en || cabin.name_vi) }}
                                </h3>
                                <div v-if="cabin.price && cabin.price !== '0'" class="text-right shrink-0">
                                    <div class="text-xs text-navy-400">{{ isVi ? 'Tu' : 'From' }}</div>
                                    <div class="font-display text-lg font-bold text-gold-600">{{ formatPrice(cabin.price) }}</div>
                                    <div class="text-xs text-navy-400">/ cabin</div>
                                </div>
                                <div v-else class="shrink-0">
                                    <span class="text-sm font-semibold text-gold-600">{{ isVi ? 'Lien he' : 'Contact' }}</span>
                                </div>
                            </div>

                            <div class="flex flex-wrap gap-3 text-sm text-navy-400 mb-3">
                                <span v-if="cabin.size" class="flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-gold-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/></svg>
                                    {{ cabin.size }}m&sup2;
                                </span>
                                <span v-if="cabin.bed_vi || cabin.bed_en" class="flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-gold-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v11a1 1 0 001 1h16a1 1 0 001-1V7M3 7l9-4 9 4M3 7h18"/></svg>
                                    {{ isVi ? (cabin.bed_vi || cabin.bed_en) : (cabin.bed_en || cabin.bed_vi) }}
                                </span>
                            </div>

                            <p class="text-navy-400 text-sm leading-relaxed">
                                {{ isVi ? (cabin.desc_vi || cabin.desc_en) : (cabin.desc_en || cabin.desc_vi) }}
                            </p>
                        </div>
                    </div>
                </div>

                <div v-else class="text-center py-12 bg-cream-50 rounded-2xl">
                    <p class="text-navy-400">{{ t('cabins_coming_soon') }}</p>
                </div>
            </section>

            <!-- AMENITIES -->
            <section id="amenities" class="mb-20">
                <h2 class="font-display text-3xl font-bold text-navy-600 mb-6 flex items-center gap-3">
                    <span class="w-8 h-0.5 bg-gold-500"></span>
                    {{ t('amenities') }}
                </h2>
                <p class="text-navy-400 mb-10 max-w-3xl">
                    {{ isVi
                        ? 'Tran ngap tien nghi dang cap, moi khong gian tren tau deu duoc thiet ke de mang den trai nghiem nghi duong tron ven nhat cho du khach.'
                        : 'Brimming with premium facilities, every space on board is designed to deliver the most complete resort experience for our guests.' }}
                </p>

                <div v-if="getAmenities().length" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    <article
                        v-for="(amenity, i) in getAmenities()"
                        :key="i"
                        class="group relative bg-white rounded-2xl p-6 border border-navy-100 hover:border-gold-300 hover:shadow-luxury-hover transition-all duration-500 overflow-hidden"
                    >
                        <!-- Decorative gradient corner -->
                        <div class="absolute -top-10 -right-10 w-28 h-28 rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-500"
                             :class="[
                                i % 3 === 0 ? 'bg-gradient-to-br from-gold-200/40 to-gold-400/10' :
                                i % 3 === 1 ? 'bg-gradient-to-br from-sea-200/40 to-sea-400/10' :
                                              'bg-gradient-to-br from-emerald-200/40 to-emerald-400/10'
                             ]"
                        ></div>

                        <div class="relative flex items-start gap-4">
                            <!-- Icon -->
                            <div class="w-14 h-14 rounded-xl flex items-center justify-center shrink-0 transition-colors duration-300"
                                 :class="[
                                    i % 3 === 0 ? 'bg-gold-50 group-hover:bg-gold-100' :
                                    i % 3 === 1 ? 'bg-sea-50 group-hover:bg-sea-100' :
                                                  'bg-emerald-50 group-hover:bg-emerald-100'
                                 ]"
                            >
                                <!-- Restaurant / Nha hang -->
                                <svg v-if="amenity.toLowerCase().includes('restaurant') || amenity.toLowerCase().includes('nha hang') || amenity.toLowerCase().includes('dining')"
                                     class="w-7 h-7" :class="i % 3 === 0 ? 'text-gold-600' : i % 3 === 1 ? 'text-sea-600' : 'text-emerald-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-2.21 0-4 1.79-4 4h8c0-2.21-1.79-4-4-4zM3 20h18M5 20v-2a2 2 0 012-2h10a2 2 0 012 2v2M12 4v4"/>
                                </svg>
                                <!-- Piano / Music -->
                                <svg v-else-if="amenity.toLowerCase().includes('piano') || amenity.toLowerCase().includes('music') || amenity.toLowerCase().includes('lounge')"
                                     class="w-7 h-7" :class="i % 3 === 0 ? 'text-gold-600' : i % 3 === 1 ? 'text-sea-600' : 'text-emerald-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2z"/>
                                </svg>
                                <!-- Bar -->
                                <svg v-else-if="amenity.toLowerCase().includes('bar')"
                                     class="w-7 h-7" :class="i % 3 === 0 ? 'text-gold-600' : i % 3 === 1 ? 'text-sea-600' : 'text-emerald-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 2h8l-4 9v5m-4 0h8M6 21h12"/>
                                </svg>
                                <!-- Sundeck / Panoramic -->
                                <svg v-else-if="amenity.toLowerCase().includes('sundeck') || amenity.toLowerCase().includes('panoram')"
                                     class="w-7 h-7" :class="i % 3 === 0 ? 'text-gold-600' : i % 3 === 1 ? 'text-sea-600' : 'text-emerald-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                                </svg>
                                <!-- Jacuzzi / Pool / Ho boi -->
                                <svg v-else-if="amenity.toLowerCase().includes('jacuzzi') || amenity.toLowerCase().includes('pool') || amenity.toLowerCase().includes('ho boi')"
                                     class="w-7 h-7" :class="i % 3 === 0 ? 'text-gold-600' : i % 3 === 1 ? 'text-sea-600' : 'text-emerald-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 17c1.5 0 2.5-1 4-1s2.5 1 4 1 2.5-1 4-1 2.5 1 4 1M3 21c1.5 0 2.5-1 4-1s2.5 1 4 1 2.5-1 4-1 2.5 1 4 1M5 14V7a2 2 0 012-2h2m4 9V4a1 1 0 011-1h1a1 1 0 011 1v1"/>
                                </svg>
                                <!-- Spa / Massage -->
                                <svg v-else-if="amenity.toLowerCase().includes('spa') || amenity.toLowerCase().includes('massage') || amenity.toLowerCase().includes('beaute')"
                                     class="w-7 h-7" :class="i % 3 === 0 ? 'text-gold-600' : i % 3 === 1 ? 'text-sea-600' : 'text-emerald-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 21c-4-4-8-6.5-8-10.5a4 4 0 018 0 4 4 0 018 0c0 4-4 6.5-8 10.5z"/>
                                </svg>
                                <!-- Glass Bridge -->
                                <svg v-else-if="amenity.toLowerCase().includes('bridge') || amenity.toLowerCase().includes('glass')"
                                     class="w-7 h-7" :class="i % 3 === 0 ? 'text-gold-600' : i % 3 === 1 ? 'text-sea-600' : 'text-emerald-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 22V12h6v10"/>
                                </svg>
                                <!-- Wi-Fi -->
                                <svg v-else-if="amenity.toLowerCase().includes('wi-fi') || amenity.toLowerCase().includes('wifi') || amenity.toLowerCase().includes('internet')"
                                     class="w-7 h-7" :class="i % 3 === 0 ? 'text-gold-600' : i % 3 === 1 ? 'text-sea-600' : 'text-emerald-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.14 0M1.394 9.393c5.857-5.858 15.355-5.858 21.213 0"/>
                                </svg>
                                <!-- Butler / Concierge -->
                                <svg v-else-if="amenity.toLowerCase().includes('butler') || amenity.toLowerCase().includes('concierge')"
                                     class="w-7 h-7" :class="i % 3 === 0 ? 'text-gold-600' : i % 3 === 1 ? 'text-sea-600' : 'text-emerald-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                <!-- Kayak -->
                                <svg v-else-if="amenity.toLowerCase().includes('kayak')"
                                     class="w-7 h-7" :class="i % 3 === 0 ? 'text-gold-600' : i % 3 === 1 ? 'text-sea-600' : 'text-emerald-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 17c1.5 0 2.5-1 4-1s2.5 1 4 1 2.5-1 4-1 2.5 1 4 1M5 12l7-8 7 8"/>
                                </svg>
                                <!-- Gym -->
                                <svg v-else-if="amenity.toLowerCase().includes('gym') || amenity.toLowerCase().includes('fitness')"
                                     class="w-7 h-7" :class="i % 3 === 0 ? 'text-gold-600' : i % 3 === 1 ? 'text-sea-600' : 'text-emerald-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12h1m16 0h1M5.5 8.5l1 1m10 2l1 1M12 6v1m0 10v1M7.5 12H6m12 0h-1.5m-9 0h9M5.5 15.5l1-1m10-2l1-1"/>
                                </svg>
                                <!-- Karaoke -->
                                <svg v-else-if="amenity.toLowerCase().includes('karaoke')"
                                     class="w-7 h-7" :class="i % 3 === 0 ? 'text-gold-600' : i % 3 === 1 ? 'text-sea-600' : 'text-emerald-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4M12 15a3 3 0 003-3V5a3 3 0 00-6 0v7a3 3 0 003 3z"/>
                                </svg>
                                <!-- Library / Thu vien -->
                                <svg v-else-if="amenity.toLowerCase().includes('library') || amenity.toLowerCase().includes('thu vien')"
                                     class="w-7 h-7" :class="i % 3 === 0 ? 'text-gold-600' : i % 3 === 1 ? 'text-sea-600' : 'text-emerald-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                                <!-- Wine / Ruou / Ham ruou -->
                                <svg v-else-if="amenity.toLowerCase().includes('wine') || amenity.toLowerCase().includes('ruou') || amenity.toLowerCase().includes('ham')"
                                     class="w-7 h-7" :class="i % 3 === 0 ? 'text-gold-600' : i % 3 === 1 ? 'text-sea-600' : 'text-emerald-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 2h8l-1 7H9L8 2zM12 9v7m-3 0h6m-3 0v5m-2 0h4"/>
                                </svg>
                                <!-- Art Gallery / Phong tranh -->
                                <svg v-else-if="amenity.toLowerCase().includes('gallery') || amenity.toLowerCase().includes('art') || amenity.toLowerCase().includes('tranh')"
                                     class="w-7 h-7" :class="i % 3 === 0 ? 'text-gold-600' : i % 3 === 1 ? 'text-sea-600' : 'text-emerald-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <!-- Mini-golf / Golf -->
                                <svg v-else-if="amenity.toLowerCase().includes('golf')"
                                     class="w-7 h-7" :class="i % 3 === 0 ? 'text-gold-600' : i % 3 === 1 ? 'text-sea-600' : 'text-emerald-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 21h18M5 21V7l8-4v18"/>
                                </svg>
                                <!-- Kids / Tre em -->
                                <svg v-else-if="amenity.toLowerCase().includes('kid') || amenity.toLowerCase().includes('tre em') || amenity.toLowerCase().includes('children')"
                                     class="w-7 h-7" :class="i % 3 === 0 ? 'text-gold-600' : i % 3 === 1 ? 'text-sea-600' : 'text-emerald-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <!-- Sauna -->
                                <svg v-else-if="amenity.toLowerCase().includes('sauna')"
                                     class="w-7 h-7" :class="i % 3 === 0 ? 'text-gold-600' : i % 3 === 1 ? 'text-sea-600' : 'text-emerald-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.879 16.121A3 3 0 1012.015 11L11 14H9c0 .768.293 1.536.879 2.121z"/>
                                </svg>
                                <!-- Default -->
                                <svg v-else class="w-7 h-7" :class="i % 3 === 0 ? 'text-gold-600' : i % 3 === 1 ? 'text-sea-600' : 'text-emerald-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                                </svg>
                            </div>

                            <!-- Text -->
                            <div class="flex-1 min-w-0">
                                <h3 class="font-display text-base font-bold text-navy-600 mb-1 group-hover:text-gold-600 transition-colors">
                                    {{ amenity }}
                                </h3>
                                <p class="text-navy-400 text-xs leading-relaxed">
                                    {{ getAmenityDesc(amenity) }}
                                </p>
                            </div>
                        </div>
                    </article>
                </div>

                <div v-else class="text-center py-12 bg-cream-50 rounded-2xl">
                    <p class="text-navy-400">{{ t('amenities_coming_soon') }}</p>
                </div>
            </section>

            <!-- INCLUDES / EXCLUDES -->
            <section v-if="getIncludes().length || getExcludes().length" id="includes" class="mb-20">
                <h2 class="font-display text-3xl font-bold text-navy-600 mb-8 flex items-center gap-3">
                    <span class="w-8 h-0.5 bg-gold-500"></span>
                    {{ isVi ? 'Bao gom / Khong bao gom' : 'Includes / Excludes' }}
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Includes -->
                    <div v-if="getIncludes().length" class="bg-emerald-50 rounded-2xl p-6">
                        <h3 class="font-display text-lg font-bold text-emerald-700 mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            {{ isVi ? 'Bao gom' : 'Includes' }}
                        </h3>
                        <ul class="space-y-2.5">
                            <li v-for="(item, i) in getIncludes()" :key="i" class="flex items-start gap-2.5 text-sm text-emerald-800">
                                <svg class="w-4 h-4 text-emerald-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                {{ item }}
                            </li>
                        </ul>
                    </div>

                    <!-- Excludes -->
                    <div v-if="getExcludes().length" class="bg-red-50 rounded-2xl p-6">
                        <h3 class="font-display text-lg font-bold text-red-700 mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            {{ isVi ? 'Khong bao gom' : 'Excludes' }}
                        </h3>
                        <ul class="space-y-2.5">
                            <li v-for="(item, i) in getExcludes()" :key="i" class="flex items-start gap-2.5 text-sm text-red-800">
                                <svg class="w-4 h-4 text-red-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                {{ item }}
                            </li>
                        </ul>
                    </div>
                </div>
            </section>
        </div>

        <!-- CTA -->
        <section class="relative py-24 px-4 overflow-hidden">
            <div class="absolute inset-0">
                <img
                    src="https://images.unsplash.com/photo-1528127269322-539801943592?w=1920&q=80"
                    alt="Ha Long Bay"
                    class="w-full h-full object-cover"
                />
                <div class="absolute inset-0 bg-navy-900/80"></div>
            </div>
            <div class="relative z-10 text-center max-w-3xl mx-auto">
                <h2 class="font-display text-3xl md:text-5xl font-bold text-white mb-4">
                    {{ t('cruise_book_cta_title') }}
                </h2>
                <p class="text-white/60 text-lg mb-10">
                    {{ t('cruise_book_cta_desc') }}
                </p>
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                    <a href="tel:0325992001" class="btn-gold text-sm tracking-widest flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        {{ t('call_now') }} - 0325 992 001
                    </a>
                    <a href="https://zalo.me/0325992001" target="_blank" class="border border-white/30 text-white px-8 py-3 rounded text-sm tracking-widest uppercase font-semibold hover:bg-white/10 transition-all duration-300">
                        Zalo
                    </a>
                </div>
            </div>
        </section>
    </GuestLayout>
</template>
