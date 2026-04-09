<script setup>
import { ref, computed } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { useTranslate } from '@/Composables/useTranslate';

const { translating, translateFields } = useTranslate();

const props = defineProps({
    cruise: { type: Object, default: null },
});

const isEdit = computed(() => !!props.cruise);
const activeTab = ref('basic');
const imageMode = ref('url');
const imagePreview = ref(null);
const cruiseFileInput = ref(null);

const tabs = [
    { key: 'basic', label: 'Thông tin cơ bản' },
    { key: 'content', label: 'Nội dung' },
    { key: 'cabins', label: 'Cabin' },
    { key: 'itinerary', label: 'Lịch trình' },
];

const locales = [
    { key: 'vi', label: 'Tiếng Việt', flag: 'VI' },
    { key: 'en', label: 'English', flag: 'EN' },
];
const activeLang = ref('vi');

// Convert arrays to newline-separated strings for textarea binding
function arrToText(arr) {
    return Array.isArray(arr) ? arr.join('\n') : (arr || '');
}

const form = useForm({
    name: props.cruise?.name || '',
    slug: props.cruise?.slug || '',
    star_class: props.cruise?.star_class || 5,
    desc: { vi: props.cruise?.desc?.vi || '', en: props.cruise?.desc?.en || '' },
    long_desc: { vi: props.cruise?.long_desc?.vi || '', en: props.cruise?.long_desc?.en || '' },
    price_from: props.cruise?.price_from || '',
    price_2d1n: props.cruise?.price_2d1n || '',
    price_3d2n: props.cruise?.price_3d2n || '',
    cabin_count: props.cruise?.cabin_count || null,
    year_launched: props.cruise?.year_launched || null,
    route: { vi: props.cruise?.route?.vi || '', en: props.cruise?.route?.en || '' },
    highlights: { vi: arrToText(props.cruise?.highlights?.vi), en: arrToText(props.cruise?.highlights?.en) },
    amenities: { vi: arrToText(props.cruise?.amenities?.vi), en: arrToText(props.cruise?.amenities?.en) },
    image: props.cruise?.image || '',
    image_file: null,
    theme_color: props.cruise?.theme_color || '',
    sort_order: props.cruise?.sort_order || 0,
    is_active: props.cruise?.is_active ?? true,
    cabins: props.cruise?.cabins || [],
    itineraries: props.cruise?.itineraries || [],
});

function addCabin() {
    form.cabins.push({
        name: { vi: '', en: '' }, area: '', max_guests: 2,
        price: '', price_weekend: '', description: { vi: '', en: '' },
    });
}

function removeCabin(index) {
    form.cabins.splice(index, 1);
}

function addItinerary() {
    form.itineraries.push({
        day: form.itineraries.length + 1, time: '',
        title: { vi: '', en: '' }, description: { vi: '', en: '' },
    });
}

function removeItinerary(index) {
    form.itineraries.splice(index, 1);
}

function onFileSelect(e) {
    const file = e.target.files[0];
    if (!file) return;
    form.image_file = file;
    imagePreview.value = URL.createObjectURL(file);
}

function removeUploadedFile() {
    form.image_file = null;
    imagePreview.value = null;
    if (cruiseFileInput.value) cruiseFileInput.value.value = '';
}

// Convert newline-separated text back to arrays before submit
function textToArr(text) {
    if (!text) return [];
    return text.split('\n').map(s => s.trim()).filter(Boolean);
}

function submit() {
    if (imageMode.value === 'upload' && form.image_file) {
        form.image = '';
    }
    if (imageMode.value === 'url') {
        form.image_file = null;
    }

    // Transform text fields to arrays for backend
    form.transform((data) => ({
        ...data,
        highlights: { vi: textToArr(data.highlights.vi), en: textToArr(data.highlights.en) },
        amenities: { vi: textToArr(data.amenities.vi), en: textToArr(data.amenities.en) },
    }));

    if (isEdit.value) {
        form.post(`/admin/cruises/${props.cruise.slug}`, {
            forceFormData: true,
            headers: { 'X-HTTP-Method-Override': 'PUT' },
            _method: 'put',
        });
    } else {
        form.post('/admin/cruises', {
            forceFormData: true,
        });
    }
}
</script>

<template>
    <Head :title="isEdit ? 'Sửa du thuyền' : 'Thêm du thuyền'" />

    <AdminLayout>
        <!-- Header -->
        <div class="flex items-center justify-between mb-8">
            <div>
                <div class="flex items-center gap-2 text-sm text-navy-400 mb-1">
                    <Link href="/admin/cruises" class="hover:text-gold-500 transition-colors">Du thuyền</Link>
                    <span>/</span>
                    <span class="text-navy-600">{{ isEdit ? 'Sửa' : 'Thêm mới' }}</span>
                </div>
                <h1 class="text-2xl font-display font-bold text-navy-700">
                    {{ isEdit ? `Sửa: ${cruise.name}` : 'Thêm du thuyền mới' }}
                </h1>
            </div>
        </div>

        <!-- Tabs -->
        <div class="bg-white rounded-xl shadow-sm mb-6">
            <div class="border-b border-navy-100 px-6">
                <nav class="flex gap-1 -mb-px overflow-x-auto">
                    <button
                        v-for="tab in tabs"
                        :key="tab.key"
                        type="button"
                        @click="activeTab = tab.key"
                        class="px-4 py-3 text-sm font-medium border-b-2 transition-colors whitespace-nowrap"
                        :class="activeTab === tab.key
                            ? 'border-gold-500 text-gold-600'
                            : 'border-transparent text-navy-400 hover:text-navy-600 hover:border-navy-200'"
                    >
                        {{ tab.label }}
                    </button>
                </nav>
            </div>
        </div>

        <form @submit.prevent="submit">
            <!-- Tab: Basic Info -->
            <div v-show="activeTab === 'basic'" class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-display font-bold text-navy-700 mb-6">Thông tin cơ bản</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Tên du thuyền <span class="text-red-500">*</span></label>
                        <input v-model="form.name" type="text" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                        <p v-if="form.errors.name" class="mt-1 text-xs text-red-500">{{ form.errors.name }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Slug <span class="text-red-500">*</span></label>
                        <input v-model="form.slug" type="text" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                        <p v-if="form.errors.slug" class="mt-1 text-xs text-red-500">{{ form.errors.slug }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Hạng sao</label>
                        <div class="flex items-center gap-0.5 mt-1">
                            <button
                                v-for="star in 10"
                                :key="star"
                                type="button"
                                @click="form.star_class = star"
                                class="text-xl transition-colors"
                                :class="star <= form.star_class ? 'text-gold-500' : 'text-navy-200'"
                            >
                                ★
                            </button>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Màu chủ đề</label>
                        <input v-model="form.theme_color" type="text" placeholder="#1B365D" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                    </div>

                    <!-- Image section -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-navy-600 mb-2">Ảnh đại diện</label>
                        <div class="flex gap-2 mb-3">
                            <button type="button" @click="imageMode = 'url'"
                                class="px-3 py-1.5 text-xs font-medium rounded-lg transition-colors"
                                :class="imageMode === 'url' ? 'bg-gold-500 text-white' : 'bg-navy-100 text-navy-500 hover:bg-navy-200'">
                                Nhập URL
                            </button>
                            <button type="button" @click="imageMode = 'upload'"
                                class="px-3 py-1.5 text-xs font-medium rounded-lg transition-colors"
                                :class="imageMode === 'upload' ? 'bg-gold-500 text-white' : 'bg-navy-100 text-navy-500 hover:bg-navy-200'">
                                Tải ảnh lên
                            </button>
                        </div>
                        <div v-if="imageMode === 'url'">
                            <input v-model="form.image" type="text" placeholder="https://..." class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                            <div v-if="form.image" class="mt-2">
                                <img :src="form.image" alt="Preview" class="w-40 h-28 rounded-lg object-cover border border-navy-100" @error="$event.target.style.display='none'" />
                            </div>
                        </div>
                        <div v-else>
                            <div
                                @click="cruiseFileInput.click()"
                                class="border-2 border-dashed border-navy-200 hover:border-gold-400 hover:bg-navy-50 rounded-xl p-6 text-center cursor-pointer transition-all"
                            >
                                <input ref="cruiseFileInput" type="file" accept="image/jpeg,image/png,image/webp" class="hidden" @change="onFileSelect" />
                                <svg class="w-8 h-8 mx-auto mb-2 text-navy-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                </svg>
                                <p class="text-sm text-navy-500 font-medium">Click để chọn ảnh</p>
                                <p class="text-xs text-navy-400 mt-1">JPG, PNG, WEBP - Tối đa 25MB (tự động nén)</p>
                            </div>
                            <div v-if="imagePreview || (!form.image_file && form.image)" class="mt-3 flex items-center gap-3">
                                <img :src="imagePreview || form.image" alt="Preview" class="w-40 h-28 rounded-lg object-cover border border-navy-100" />
                                <button v-if="form.image_file" type="button" @click="removeUploadedFile" class="p-1.5 rounded-lg text-navy-400 hover:text-red-500 hover:bg-red-50 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </div>
                        <p v-if="form.errors.image || form.errors.image_file" class="mt-1 text-xs text-red-500">{{ form.errors.image || form.errors.image_file }}</p>
                    </div>

                    <!-- Prices -->
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Giá từ (VNĐ)</label>
                        <input v-model="form.price_from" type="text" placeholder="3.800.000" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Giá 2N1Đ (VNĐ)</label>
                        <input v-model="form.price_2d1n" type="text" placeholder="3.375.000" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Giá 3N2Đ (VNĐ)</label>
                        <input v-model="form.price_3d2n" type="text" placeholder="5.800.000" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                    </div>

                    <!-- Specs -->
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Số cabin</label>
                        <input v-model="form.cabin_count" type="number" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Năm hạ thủy</label>
                        <input v-model="form.year_launched" type="number" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Tuyến (VI)</label>
                        <input v-model="form.route.vi" type="text" placeholder="Vịnh Hạ Long" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Tuyến (EN)</label>
                        <input v-model="form.route.en" type="text" placeholder="Ha Long Bay" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                    </div>
                </div>

                <div class="mt-6 flex items-center gap-3">
                    <label class="text-sm font-medium text-navy-600">Trạng thái:</label>
                    <button type="button" @click="form.is_active = !form.is_active" class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors" :class="form.is_active ? 'bg-green-500' : 'bg-navy-200'">
                        <span class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform" :class="form.is_active ? 'translate-x-6' : 'translate-x-1'"></span>
                    </button>
                    <span class="text-sm text-navy-500">{{ form.is_active ? 'Hoạt động' : 'Ẩn' }}</span>
                </div>
            </div>

            <!-- Tab: Content (multilingual) -->
            <div v-show="activeTab === 'content'" class="bg-white rounded-xl shadow-sm p-6">
                <!-- Language sub-tabs -->
                <div class="flex items-center gap-2 mb-6 border-b border-navy-100 pb-3">
                    <button
                        v-for="locale in locales"
                        :key="locale.key"
                        type="button"
                        @click="activeLang = locale.key"
                        class="px-4 py-2 text-sm font-medium rounded-lg transition-colors"
                        :class="activeLang === locale.key
                            ? 'bg-navy-700 text-white'
                            : 'bg-navy-50 text-navy-500 hover:bg-navy-100'"
                    >
                        {{ locale.flag }} — {{ locale.label }}
                    </button>
                    <button
                        v-if="activeLang !== 'vi'"
                        type="button"
                        @click="translateFields(form, ['desc', 'long_desc', 'route', 'highlights', 'amenities'], 'vi', activeLang)"
                        :disabled="translating"
                        class="ml-auto px-3 py-1.5 text-xs font-medium rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 transition-colors disabled:opacity-50 inline-flex items-center gap-1.5"
                    >
                        <svg v-if="translating" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                        <svg v-else class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/></svg>
                        {{ translating ? 'Đang dịch...' : 'Dịch tự động từ TV' }}
                    </button>
                </div>

                <!-- VI content -->
                <div v-show="activeLang === 'vi'" class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Mô tả ngắn</label>
                        <textarea v-model="form.desc.vi" rows="4" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Mô tả chi tiết</label>
                        <textarea v-model="form.long_desc.vi" rows="6" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Điểm nổi bật</label>
                        <textarea v-model="form.highlights.vi" rows="4" placeholder="Mỗi dòng một điểm nổi bật" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500"></textarea>
                        <p class="text-xs text-navy-400 mt-1">Nhập mỗi dòng một mục</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Tiện ích</label>
                        <textarea v-model="form.amenities.vi" rows="4" placeholder="Mỗi dòng một tiện ích" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500"></textarea>
                        <p class="text-xs text-navy-400 mt-1">Nhập mỗi dòng một mục</p>
                    </div>
                </div>

                <!-- EN content -->
                <div v-show="activeLang === 'en'" class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Short Description</label>
                        <textarea v-model="form.desc.en" rows="4" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Long Description</label>
                        <textarea v-model="form.long_desc.en" rows="6" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Highlights</label>
                        <textarea v-model="form.highlights.en" rows="4" placeholder="One highlight per line" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500"></textarea>
                        <p class="text-xs text-navy-400 mt-1">One item per line</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Amenities</label>
                        <textarea v-model="form.amenities.en" rows="4" placeholder="One amenity per line" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500"></textarea>
                        <p class="text-xs text-navy-400 mt-1">One item per line</p>
                    </div>
                </div>
            </div>

            <!-- Tab: Cabins -->
            <div v-show="activeTab === 'cabins'" class="space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-display font-bold text-navy-700">Danh sách cabin</h3>
                    <button type="button" @click="addCabin" class="btn-gold inline-flex items-center gap-2 px-4 py-2 rounded-lg font-semibold text-sm transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Thêm cabin
                    </button>
                </div>

                <div v-if="!form.cabins.length" class="bg-white rounded-xl shadow-sm p-12 text-center">
                    <p class="text-navy-400 text-sm">Chưa có cabin nào. Bấm "Thêm cabin" để bắt đầu.</p>
                </div>

                <div v-for="(cabin, index) in form.cabins" :key="index" class="bg-white rounded-xl shadow-sm p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="font-semibold text-navy-700">Cabin #{{ index + 1 }}</h4>
                        <button type="button" @click="removeCabin(index)" class="p-1.5 rounded-lg text-navy-400 hover:text-red-500 hover:bg-red-50 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-navy-600 mb-1">Tên cabin (VI)</label>
                            <input v-model="cabin.name.vi" type="text" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-navy-600 mb-1">Tên cabin (EN)</label>
                            <input v-model="cabin.name.en" type="text" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-navy-600 mb-1">Diện tích (m²)</label>
                            <input v-model="cabin.area" type="number" step="0.1" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-navy-600 mb-1">Số khách tối đa</label>
                            <input v-model="cabin.max_guests" type="number" min="1" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-navy-600 mb-1">Giá (VNĐ)</label>
                            <input v-model="cabin.price" type="number" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-navy-600 mb-1">Giá cuối tuần (VNĐ)</label>
                            <input v-model="cabin.price_weekend" type="number" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                        </div>
                        <div class="md:col-span-3">
                            <label class="block text-sm font-medium text-navy-600 mb-1">Mô tả (VI)</label>
                            <textarea v-model="cabin.description.vi" rows="2" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500"></textarea>
                        </div>
                        <div class="md:col-span-3">
                            <label class="block text-sm font-medium text-navy-600 mb-1">Mô tả (EN)</label>
                            <textarea v-model="cabin.description.en" rows="2" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500"></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tab: Itinerary -->
            <div v-show="activeTab === 'itinerary'" class="space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-display font-bold text-navy-700">Lịch trình</h3>
                    <button type="button" @click="addItinerary" class="btn-gold inline-flex items-center gap-2 px-4 py-2 rounded-lg font-semibold text-sm transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Thêm mục
                    </button>
                </div>

                <div v-if="!form.itineraries.length" class="bg-white rounded-xl shadow-sm p-12 text-center">
                    <p class="text-navy-400 text-sm">Chưa có lịch trình. Bấm "Thêm mục" để bắt đầu.</p>
                </div>

                <div v-for="(item, index) in form.itineraries" :key="index" class="bg-white rounded-xl shadow-sm p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="font-semibold text-navy-700">Mục #{{ index + 1 }}</h4>
                        <button type="button" @click="removeItinerary(index)" class="p-1.5 rounded-lg text-navy-400 hover:text-red-500 hover:bg-red-50 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-navy-600 mb-1">Ngày</label>
                            <input v-model="item.day" type="number" min="1" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-navy-600 mb-1">Thời gian</label>
                            <input v-model="item.time" type="text" placeholder="08:00 - 09:00" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-navy-600 mb-1">Tiêu đề (VI)</label>
                            <input v-model="item.title.vi" type="text" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-navy-600 mb-1">Tiêu đề (EN)</label>
                            <input v-model="item.title.en" type="text" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-navy-600 mb-1">Mô tả (VI)</label>
                            <textarea v-model="item.description.vi" rows="2" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500"></textarea>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-navy-600 mb-1">Mô tả (EN)</label>
                            <textarea v-model="item.description.en" rows="2" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500"></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit -->
            <div class="mt-6 flex items-center justify-between">
                <Link href="/admin/cruises" class="px-5 py-2.5 text-sm font-medium text-navy-500 hover:text-navy-700 transition-colors">
                    Huỷ bỏ
                </Link>
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="btn-gold px-8 py-2.5 rounded-lg font-semibold text-sm transition-all disabled:opacity-50"
                >
                    <span v-if="form.processing">Đang lưu...</span>
                    <span v-else>{{ isEdit ? 'Cập nhật' : 'Tạo du thuyền' }}</span>
                </button>
            </div>
        </form>
    </AdminLayout>
</template>
