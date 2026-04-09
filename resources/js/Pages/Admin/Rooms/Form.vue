<script setup>
import { ref, computed } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { useTranslate } from '@/Composables/useTranslate';
import axios from 'axios';
import CKEditor from '@/Components/Shared/CKEditor.vue';

const { translating, translateFields } = useTranslate();

const props = defineProps({
    room: { type: Object, default: null },
    propertyTypes: { type: Array, default: () => [] },
    roomTypes: { type: Array, default: () => [] },
    viewTypes: { type: Array, default: () => [] },
    buildings: { type: Array, default: () => [] },
    facilities: { type: Array, default: () => [] },
    features: { type: Array, default: () => [] },
    paidServices: { type: Array, default: () => [] },
    amenityCategories: { type: Array, default: () => [] },
});

const isEdit = computed(() => !!props.room);
const activeTab = ref('basic');

// Image management
const roomImages = ref(props.room?.images || []);
const uploading = ref(false);
const uploadProgress = ref(0);
const dragOver = ref(false);
const dragIndex = ref(null);

function onFileSelect(event) {
    const files = event.target.files;
    if (files.length) uploadImages(files);
    event.target.value = '';
}

function onDrop(event) {
    dragOver.value = false;
    const files = event.dataTransfer.files;
    if (files.length) uploadImages(files);
}

const uploadTotal = ref(0);
const uploadDone = ref(0);

function compressImage(file, maxWidth = 1920, quality = 0.82) {
    return new Promise((resolve) => {
        if (file.size < 200 * 1024) {
            resolve(file);
            return;
        }

        const img = new Image();
        const url = URL.createObjectURL(file);
        img.onload = () => {
            URL.revokeObjectURL(url);

            let { width, height } = img;
            if (width > maxWidth) {
                height = Math.round((height * maxWidth) / width);
                width = maxWidth;
            }

            const canvas = document.createElement('canvas');
            canvas.width = width;
            canvas.height = height;
            const ctx = canvas.getContext('2d');
            ctx.drawImage(img, 0, 0, width, height);

            canvas.toBlob(
                (blob) => {
                    if (blob && blob.size < file.size) {
                        resolve(new File([blob], file.name.replace(/\.\w+$/, '.webp'), { type: 'image/webp' }));
                    } else {
                        resolve(file);
                    }
                },
                'image/webp',
                quality,
            );
        };
        img.onerror = () => {
            URL.revokeObjectURL(url);
            resolve(file);
        };
        img.src = url;
    });
}

async function uploadSingleImage(file) {
    const compressed = await compressImage(file);
    const formData = new FormData();
    formData.append('image', compressed);

    const response = await axios.post(`/admin/rooms/${props.room.slug}/images`, formData, {
        headers: { 'Content-Type': 'multipart/form-data' },
    });
    return response.data.image;
}

async function uploadImages(files) {
    if (!props.room?.slug) return;

    uploading.value = true;
    uploadTotal.value = files.length;
    uploadDone.value = 0;
    uploadProgress.value = 0;

    const fileArray = Array.from(files);
    const errors = [];
    const concurrency = 3;

    for (let i = 0; i < fileArray.length; i += concurrency) {
        const batch = fileArray.slice(i, i + concurrency);
        const results = await Promise.allSettled(batch.map(f => uploadSingleImage(f)));

        for (const result of results) {
            uploadDone.value++;
            uploadProgress.value = Math.round((uploadDone.value * 100) / uploadTotal.value);

            if (result.status === 'fulfilled' && result.value) {
                roomImages.value.push(result.value);
            } else if (result.status === 'rejected') {
                errors.push(result.reason?.response?.data?.message || 'Upload that bai');
            }
        }
    }

    if (errors.length > 0) {
        alert(`${errors.length}/${fileArray.length} anh upload that bai!`);
    }

    uploading.value = false;
    uploadProgress.value = 0;
}

async function deleteImage(image) {
    if (!confirm('Xoa hinh anh nay?')) return;

    try {
        await axios.delete(`/admin/rooms/${props.room.slug}/images/${image.id}`);
        roomImages.value = roomImages.value.filter(i => i.id !== image.id);
        if (image.is_thumb && roomImages.value.length > 0) {
            roomImages.value[0].is_thumb = true;
        }
    } catch (error) {
        alert('Khong the xoa hinh anh!');
    }
}

async function setThumb(image) {
    try {
        await axios.patch(`/admin/rooms/${props.room.slug}/images/${image.id}/thumb`);
        roomImages.value.forEach(i => i.is_thumb = i.id === image.id);
    } catch (error) {
        alert('Khong the dat lam anh dai dien!');
    }
}

function onDragStart(index) {
    dragIndex.value = index;
}

function onDragOver(index) {
    if (dragIndex.value === null || dragIndex.value === index) return;
    const item = roomImages.value.splice(dragIndex.value, 1)[0];
    roomImages.value.splice(index, 0, item);
    dragIndex.value = index;
}

async function onDragEnd() {
    dragIndex.value = null;
    const order = roomImages.value.map(i => i.id);
    try {
        await axios.patch(`/admin/rooms/${props.room.slug}/images/reorder`, { order });
    } catch (error) {
        // silent fail
    }
}

const locales = [
    { key: 'vi', label: 'Tiếng Việt', flag: 'VI' },
    { key: 'en', label: 'English', flag: 'EN' },
];
const activeLang = ref('vi');

const tabs = [
    { key: 'basic', label: 'Thông tin cơ bản' },
    { key: 'amenities', label: 'Tiện nghi' },
    { key: 'images', label: 'Hình ảnh' },
];

const form = useForm({
    name: { vi: props.room?.name?.vi || '', en: props.room?.name?.en || '' },
    property_type_id: props.room?.property_type_id || '',
    room_type_id: props.room?.room_type_id || '',
    view_type_id: props.room?.view_type_id || '',
    building_id: props.room?.building_id || '',
    floor: props.room?.floor || '',
    area: props.room?.area || '',
    adult: props.room?.adult || 2,
    children: props.room?.children || 0,
    status: props.room?.status ?? true,
    price: props.room?.price || '',
    price_weekend: props.room?.price_weekend || '',
    price_holiday: props.room?.price_holiday || '',
    surcharge_adult_price: props.room?.surcharge_adult_price || '',
    surcharge_child_price: props.room?.surcharge_child_price || '',
    checkin_time: props.room?.checkin_time || '14:00',
    checkout_time: props.room?.checkout_time || '12:00',
    description: { vi: props.room?.description?.vi || '', en: props.room?.description?.en || '' },
    facilities: props.room?.facilities?.map(f => f.id) || [],
    features: props.room?.features?.map(f => f.id) || [],
    paid_services: props.room?.paid_services?.map(s => ({ id: s.id, price: s.pivot?.price || '' })) || [],
});

function toggleFacility(id) {
    const idx = form.facilities.indexOf(id);
    if (idx === -1) form.facilities.push(id);
    else form.facilities.splice(idx, 1);
}

function toggleFeature(id) {
    const idx = form.features.indexOf(id);
    if (idx === -1) form.features.push(id);
    else form.features.splice(idx, 1);
}

function togglePaidService(service) {
    const idx = form.paid_services.findIndex(s => s.id === service.id);
    if (idx === -1) {
        form.paid_services.push({ id: service.id, price: service.default_price || '' });
    } else {
        form.paid_services.splice(idx, 1);
    }
}

function getPaidServicePrice(serviceId) {
    const s = form.paid_services.find(s => s.id === serviceId);
    return s ? s.price : '';
}

function setPaidServicePrice(serviceId, price) {
    const s = form.paid_services.find(s => s.id === serviceId);
    if (s) s.price = price;
}

function isPaidServiceSelected(serviceId) {
    return form.paid_services.some(s => s.id === serviceId);
}

function facilitiesByCategory(categoryId) {
    return props.facilities.filter(f => f.category_id === categoryId);
}

function isAllFacilitiesSelected(categoryId) {
    const ids = facilitiesByCategory(categoryId).map(f => f.id);
    return ids.length > 0 && ids.every(id => form.facilities.includes(id));
}

function toggleAllFacilities(categoryId) {
    const ids = facilitiesByCategory(categoryId).map(f => f.id);
    if (isAllFacilitiesSelected(categoryId)) {
        form.facilities = form.facilities.filter(id => !ids.includes(id));
    } else {
        const toAdd = ids.filter(id => !form.facilities.includes(id));
        form.facilities.push(...toAdd);
    }
}

function isAllFeaturesSelected() {
    return props.features.length > 0 && props.features.every(f => form.features.includes(f.id));
}

function toggleAllFeatures() {
    if (isAllFeaturesSelected()) {
        form.features = [];
    } else {
        form.features = props.features.map(f => f.id);
    }
}

function isAllPaidServicesSelected() {
    return props.paidServices.length > 0 && props.paidServices.every(s => isPaidServiceSelected(s.id));
}

function toggleAllPaidServices() {
    if (isAllPaidServicesSelected()) {
        form.paid_services = [];
    } else {
        form.paid_services = props.paidServices.map(s => ({
            id: s.id,
            price: form.paid_services.find(ps => ps.id === s.id)?.price || s.default_price || '',
        }));
    }
}

const pricePresets = [
    { label: '500K', value: 500000 },
    { label: '1Tr', value: 1000000 },
    { label: '2Tr', value: 2000000 },
    { label: '3Tr', value: 3000000 },
    { label: '5Tr', value: 5000000 },
    { label: '7Tr', value: 7000000 },
];

const surchargeAdultPresets = [
    { label: '150K', value: 150000 },
    { label: '200K', value: 200000 },
    { label: '250K', value: 250000 },
];

const surchargeChildPresets = [
    { label: '75K', value: 75000 },
    { label: '100K', value: 100000 },
    { label: '150K', value: 150000 },
];

function formatVND(value) {
    if (!value) return '';
    return Number(value).toLocaleString('vi-VN') + ' ₫';
}

function submit() {
    if (isEdit.value) {
        form.put(`/admin/rooms/${props.room.slug}`);
    } else {
        form.post('/admin/rooms');
    }
}
</script>

<template>
    <Head :title="isEdit ? 'Sửa phòng' : 'Thêm phòng'" />

    <AdminLayout>
        <!-- Header -->
        <div class="flex items-center justify-between mb-8">
            <div>
                <div class="flex items-center gap-2 text-sm text-navy-400 mb-1">
                    <Link href="/admin/rooms" class="hover:text-gold-500 transition-colors">Phòng</Link>
                    <span>/</span>
                    <span class="text-navy-600">{{ isEdit ? 'Sửa' : 'Thêm mới' }}</span>
                </div>
                <h1 class="text-2xl font-display font-bold text-navy-700">
                    {{ isEdit ? `Sửa: ${room.name?.vi || room.name}` : 'Thêm phòng mới' }}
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
            <!-- Validation Errors -->
            <div v-if="Object.keys(form.errors).length > 0" class="mb-6 bg-red-50 border border-red-200 rounded-xl p-4">
                <div class="flex items-center gap-2 text-red-700 font-medium text-sm mb-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Vui lòng kiểm tra lại các trường bắt buộc
                </div>
                <ul class="list-disc list-inside text-xs text-red-600 space-y-1">
                    <li v-for="(error, key) in form.errors" :key="key">{{ error }}</li>
                </ul>
            </div>

            <!-- Tab: Basic Info -->
            <div v-show="activeTab === 'basic'" class="space-y-6">
                <!-- Name & Description with language toggle -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-display font-bold text-navy-700">Tên & Mô tả</h3>
                        <div class="flex items-center gap-2">
                            <!-- Language toggle -->
                            <div class="flex bg-navy-100 rounded-lg p-0.5">
                                <button
                                    v-for="locale in locales"
                                    :key="locale.key"
                                    type="button"
                                    @click="activeLang = locale.key"
                                    class="px-3 py-1.5 text-xs font-semibold rounded-md transition-all"
                                    :class="activeLang === locale.key
                                        ? 'bg-white text-navy-700 shadow-sm'
                                        : 'text-navy-400 hover:text-navy-600'"
                                >
                                    {{ locale.flag }}
                                </button>
                            </div>
                            <!-- Auto translate button -->
                            <button
                                v-if="activeLang !== 'vi'"
                                type="button"
                                @click="translateFields(form, ['name', 'description'], 'vi', activeLang)"
                                :disabled="translating"
                                class="px-3 py-1.5 text-xs font-medium rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 transition-colors disabled:opacity-50 inline-flex items-center gap-1.5"
                            >
                                <svg v-if="translating" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                                <svg v-else class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/></svg>
                                {{ translating ? 'Đang dịch...' : 'Dịch tự động' }}
                            </button>
                        </div>
                    </div>

                    <template v-for="locale in locales" :key="locale.key">
                        <div v-show="activeLang === locale.key" class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-navy-600 mb-1">
                                    Tên phòng ({{ locale.label }})
                                    <span v-if="locale.key === 'vi'" class="text-red-500">*</span>
                                </label>
                                <input
                                    v-model="form.name[locale.key]"
                                    type="text"
                                    :required="locale.key === 'vi'"
                                    :placeholder="locale.key === 'vi' ? 'VD: Căn hộ Luxury 2PN Hướng Biển' : 'VD: Luxury 2BR Sea View Apartment'"
                                    class="w-full px-4 py-2.5 rounded-lg border text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500"
                                    :class="form.errors[`name.${locale.key}`] ? 'border-red-400' : 'border-navy-200'"
                                />
                                <p v-if="form.errors[`name.${locale.key}`]" class="mt-1 text-xs text-red-500">{{ form.errors[`name.${locale.key}`] }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-navy-600 mb-1">Mô tả ({{ locale.label }})</label>
                                <CKEditor v-model="form.description[locale.key]" />
                                <p v-if="form.errors[`description.${locale.key}`]" class="mt-1 text-xs text-red-500">{{ form.errors[`description.${locale.key}`] }}</p>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Room details -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-display font-bold text-navy-700 mb-6">Thông tin phòng</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-navy-600 mb-1">Loại hình <span class="text-red-500">*</span></label>
                            <select v-model="form.property_type_id" required class="w-full px-4 py-2.5 rounded-lg border text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" :class="form.errors.property_type_id ? 'border-red-400' : 'border-navy-200'">
                                <option value="">Chọn loại hình</option>
                                <option v-for="pt in propertyTypes" :key="pt.id" :value="pt.id">{{ pt.name?.vi || pt.name }}</option>
                            </select>
                            <p v-if="form.errors.property_type_id" class="mt-1 text-xs text-red-500">{{ form.errors.property_type_id }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-navy-600 mb-1">Loại phòng <span class="text-red-500">*</span></label>
                            <select v-model="form.room_type_id" required class="w-full px-4 py-2.5 rounded-lg border text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" :class="form.errors.room_type_id ? 'border-red-400' : 'border-navy-200'">
                                <option value="">Chọn loại phòng</option>
                                <option v-for="rt in roomTypes" :key="rt.id" :value="rt.id">{{ rt.name?.vi || rt.name }}</option>
                            </select>
                            <p v-if="form.errors.room_type_id" class="mt-1 text-xs text-red-500">{{ form.errors.room_type_id }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-navy-600 mb-1">Hướng view</label>
                            <select v-model="form.view_type_id" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500">
                                <option value="">Chọn hướng view</option>
                                <option v-for="vt in viewTypes" :key="vt.id" :value="vt.id">{{ vt.name?.vi || vt.name }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-navy-600 mb-1">Toà nhà</label>
                            <select v-model="form.building_id" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500">
                                <option value="">Chọn toà nhà</option>
                                <option v-for="b in buildings" :key="b.id" :value="b.id">{{ b.name?.vi || b.name }}</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6 pt-6 border-t border-navy-100">
                        <div>
                            <label class="block text-sm font-medium text-navy-600 mb-1">Tầng</label>
                            <input v-model="form.floor" type="text" placeholder="VD: 18-22" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-navy-600 mb-1">Diện tích (m²)</label>
                            <input v-model="form.area" type="number" step="0.1" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                        </div>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mt-6 pt-6 border-t border-navy-100">
                        <div>
                            <label class="block text-sm font-medium text-navy-600 mb-1">Người lớn tối đa</label>
                            <input v-model="form.adult" type="number" min="1" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-navy-600 mb-1">Trẻ em tối đa</label>
                            <input v-model="form.children" type="number" min="0" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                        </div>
                        <div class="col-span-2 flex items-center gap-3 self-end pb-1">
                            <label class="text-sm font-medium text-navy-600">Trạng thái:</label>
                            <button type="button" @click="form.status = !form.status" class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors" :class="form.status ? 'bg-green-500' : 'bg-navy-200'">
                                <span class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform" :class="form.status ? 'translate-x-6' : 'translate-x-1'"></span>
                            </button>
                            <span class="text-sm text-navy-500">{{ form.status ? 'Hoạt động' : 'Ẩn' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Giá phòng & Check-in/out -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-display font-bold text-navy-700 mb-6">Giá phòng</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-navy-600 mb-1">Giá thường (VNĐ) <span class="text-red-500">*</span></label>
                            <input v-model="form.price" type="number" step="1000" required class="w-full px-4 py-2.5 rounded-lg border text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" :class="form.errors.price ? 'border-red-400' : 'border-navy-200'" />
                            <div class="flex items-center justify-between mt-1.5">
                                <span class="text-xs text-navy-400">{{ formatVND(form.price) }}</span>
                                <div class="flex gap-1 flex-wrap">
                                    <button v-for="p in pricePresets" :key="p.value" type="button" @click="form.price = p.value" class="px-1.5 py-0.5 text-[10px] font-medium rounded transition-colors" :class="form.price == p.value ? 'bg-gold-500 text-white' : 'bg-navy-100 text-navy-500 hover:bg-gold-100 hover:text-gold-700'">{{ p.label }}</button>
                                </div>
                            </div>
                            <p v-if="form.errors.price" class="mt-1 text-xs text-red-500">{{ form.errors.price }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-navy-600 mb-1">Giá cuối tuần (VNĐ)</label>
                            <input v-model="form.price_weekend" type="number" step="1000" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                            <div class="flex items-center justify-between mt-1.5">
                                <span class="text-xs text-navy-400">{{ formatVND(form.price_weekend) }}</span>
                                <div class="flex gap-1 flex-wrap">
                                    <button v-for="p in pricePresets" :key="p.value" type="button" @click="form.price_weekend = p.value" class="px-1.5 py-0.5 text-[10px] font-medium rounded transition-colors" :class="form.price_weekend == p.value ? 'bg-gold-500 text-white' : 'bg-navy-100 text-navy-500 hover:bg-gold-100 hover:text-gold-700'">{{ p.label }}</button>
                                </div>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-navy-600 mb-1">Giá ngày lễ (VNĐ)</label>
                            <input v-model="form.price_holiday" type="number" step="1000" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                            <div class="flex items-center justify-between mt-1.5">
                                <span class="text-xs text-navy-400">{{ formatVND(form.price_holiday) }}</span>
                                <div class="flex gap-1 flex-wrap">
                                    <button v-for="p in pricePresets" :key="p.value" type="button" @click="form.price_holiday = p.value" class="px-1.5 py-0.5 text-[10px] font-medium rounded transition-colors" :class="form.price_holiday == p.value ? 'bg-gold-500 text-white' : 'bg-navy-100 text-navy-500 hover:bg-gold-100 hover:text-gold-700'">{{ p.label }}</button>
                                </div>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-navy-600 mb-1">Phụ thu người lớn</label>
                            <input v-model="form.surcharge_adult_price" type="number" step="1000" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                            <div class="flex items-center justify-between mt-1.5">
                                <span class="text-xs text-navy-400">{{ formatVND(form.surcharge_adult_price) }}</span>
                                <div class="flex gap-1">
                                    <button v-for="p in surchargeAdultPresets" :key="p.value" type="button" @click="form.surcharge_adult_price = p.value" class="px-1.5 py-0.5 text-[10px] font-medium rounded transition-colors" :class="form.surcharge_adult_price == p.value ? 'bg-gold-500 text-white' : 'bg-navy-100 text-navy-500 hover:bg-gold-100 hover:text-gold-700'">{{ p.label }}</button>
                                </div>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-navy-600 mb-1">Phụ thu trẻ em</label>
                            <input v-model="form.surcharge_child_price" type="number" step="1000" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                            <div class="flex items-center justify-between mt-1.5">
                                <span class="text-xs text-navy-400">{{ formatVND(form.surcharge_child_price) }}</span>
                                <div class="flex gap-1">
                                    <button v-for="p in surchargeChildPresets" :key="p.value" type="button" @click="form.surcharge_child_price = p.value" class="px-1.5 py-0.5 text-[10px] font-medium rounded transition-colors" :class="form.surcharge_child_price == p.value ? 'bg-gold-500 text-white' : 'bg-navy-100 text-navy-500 hover:bg-gold-100 hover:text-gold-700'">{{ p.label }}</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6 pt-6 border-t border-navy-100">
                        <div>
                            <label class="block text-sm font-medium text-navy-600 mb-1">Giờ check-in</label>
                            <input v-model="form.checkin_time" type="time" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-navy-600 mb-1">Giờ check-out</label>
                            <input v-model="form.checkout_time" type="time" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tab: Amenities -->
            <div v-show="activeTab === 'amenities'" class="space-y-6">
                <!-- Facilities by category -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-display font-bold text-navy-700 mb-6">Tiện nghi phòng</h3>

                    <div v-for="category in amenityCategories" :key="category.id" class="mb-6 last:mb-0">
                        <div class="flex items-center justify-between mb-3 pb-2 border-b border-navy-100">
                            <h4 class="text-sm font-semibold text-navy-600">{{ category.name?.vi || category.name }}</h4>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input
                                    type="checkbox"
                                    :checked="isAllFacilitiesSelected(category.id)"
                                    @change="toggleAllFacilities(category.id)"
                                    class="rounded border-navy-300 text-gold-500 focus:ring-gold-500"
                                />
                                <span class="text-xs font-medium text-navy-500">Chọn tất cả</span>
                            </label>
                        </div>
                        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
                            <label
                                v-for="facility in facilitiesByCategory(category.id)"
                                :key="facility.id"
                                class="flex items-center gap-2 p-2 rounded-lg cursor-pointer transition-colors"
                                :class="form.facilities.includes(facility.id) ? 'bg-gold-50 text-gold-700' : 'hover:bg-navy-50'"
                            >
                                <input
                                    type="checkbox"
                                    :checked="form.facilities.includes(facility.id)"
                                    @change="toggleFacility(facility.id)"
                                    class="rounded border-navy-300 text-gold-500 focus:ring-gold-500"
                                />
                                <span class="text-sm">{{ facility.name?.vi || facility.name }}</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Features -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-display font-bold text-navy-700">Đặc điểm nổi bật</h3>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input
                                type="checkbox"
                                :checked="isAllFeaturesSelected()"
                                @change="toggleAllFeatures()"
                                class="rounded border-navy-300 text-gold-500 focus:ring-gold-500"
                            />
                            <span class="text-xs font-medium text-navy-500">Chọn tất cả</span>
                        </label>
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
                        <label
                            v-for="feature in features"
                            :key="feature.id"
                            class="flex items-center gap-2 p-2 rounded-lg cursor-pointer transition-colors"
                            :class="form.features.includes(feature.id) ? 'bg-gold-50 text-gold-700' : 'hover:bg-navy-50'"
                        >
                            <input
                                type="checkbox"
                                :checked="form.features.includes(feature.id)"
                                @change="toggleFeature(feature.id)"
                                class="rounded border-navy-300 text-gold-500 focus:ring-gold-500"
                            />
                            <span class="text-sm">{{ feature.name?.vi || feature.name }}</span>
                        </label>
                    </div>
                </div>

                <!-- Paid Services -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-display font-bold text-navy-700">Dịch vụ có phí</h3>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input
                                type="checkbox"
                                :checked="isAllPaidServicesSelected()"
                                @change="toggleAllPaidServices()"
                                class="rounded border-navy-300 text-gold-500 focus:ring-gold-500"
                            />
                            <span class="text-xs font-medium text-navy-500">Chọn tất cả</span>
                        </label>
                    </div>
                    <div class="space-y-3">
                        <div
                            v-for="service in paidServices"
                            :key="service.id"
                            class="flex items-center gap-4 p-3 rounded-lg transition-colors"
                            :class="isPaidServiceSelected(service.id) ? 'bg-gold-50' : 'hover:bg-navy-50'"
                        >
                            <input
                                type="checkbox"
                                :checked="isPaidServiceSelected(service.id)"
                                @change="togglePaidService(service)"
                                class="rounded border-navy-300 text-gold-500 focus:ring-gold-500"
                            />
                            <span class="text-sm font-medium text-navy-700 flex-1">{{ service.name?.vi || service.name }}</span>
                            <div v-if="isPaidServiceSelected(service.id)" class="w-40">
                                <input
                                    type="number"
                                    :value="getPaidServicePrice(service.id)"
                                    @input="setPaidServicePrice(service.id, $event.target.value)"
                                    placeholder="Giá (VNĐ)"
                                    class="w-full px-3 py-1.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500"
                                />
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tab: Images -->
            <div v-show="activeTab === 'images'" class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-display font-bold text-navy-700 mb-6">Hình ảnh</h3>

                <!-- Not saved yet -->
                <div v-if="!isEdit" class="border-2 border-dashed border-navy-200 rounded-xl p-12 text-center">
                    <svg class="w-12 h-12 text-navy-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <p class="text-navy-500 text-sm font-medium">Vui lòng lưu phòng trước khi thêm hình ảnh</p>
                    <p class="text-navy-400 text-xs mt-1">Sau khi tạo phòng, bạn sẽ được chuyển sang trang chỉnh sửa để upload ảnh.</p>
                </div>

                <!-- Upload area (edit mode) -->
                <div v-else>
                    <!-- Drop zone -->
                    <div
                        @dragover.prevent="dragOver = true"
                        @dragleave.prevent="dragOver = false"
                        @drop.prevent="onDrop"
                        @click="$refs.fileInput.click()"
                        class="border-2 border-dashed rounded-xl p-8 text-center cursor-pointer transition-all"
                        :class="dragOver ? 'border-gold-500 bg-gold-50' : 'border-navy-200 hover:border-gold-400 hover:bg-navy-50'"
                    >
                        <input ref="fileInput" type="file" multiple accept="image/*" class="hidden" @change="onFileSelect" />

                        <svg class="w-10 h-10 mx-auto mb-3" :class="dragOver ? 'text-gold-500' : 'text-navy-300'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                        </svg>
                        <p class="text-sm font-medium" :class="dragOver ? 'text-gold-600' : 'text-navy-500'">
                            Kéo thả ảnh vào đây hoặc click để chọn
                        </p>
                        <p class="text-xs text-navy-400 mt-1">JPG, PNG, WEBP - Tối đa 25MB mỗi ảnh (tự động nén trước khi upload)</p>
                    </div>

                    <!-- Upload progress -->
                    <div v-if="uploading" class="mt-4">
                        <div class="flex items-center gap-3">
                            <div class="flex-1 bg-navy-100 rounded-full h-2 overflow-hidden">
                                <div class="bg-gold-500 h-full rounded-full transition-all duration-300" :style="{ width: uploadProgress + '%' }"></div>
                            </div>
                            <span class="text-sm text-navy-500 font-medium">{{ uploadProgress }}%</span>
                        </div>
                        <p class="text-xs text-navy-400 mt-1">Đang tải ảnh lên... ({{ uploadDone }}/{{ uploadTotal }})</p>
                    </div>

                    <!-- Image grid -->
                    <div v-if="roomImages.length > 0" class="mt-6 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                        <div
                            v-for="(image, index) in roomImages"
                            :key="image.id"
                            draggable="true"
                            @dragstart="onDragStart(index)"
                            @dragover.prevent="onDragOver(index)"
                            @dragend="onDragEnd"
                            class="relative group rounded-xl overflow-hidden border-2 transition-all cursor-grab active:cursor-grabbing"
                            :class="image.is_thumb ? 'border-gold-500 ring-2 ring-gold-500/20' : 'border-navy-100 hover:border-navy-300'"
                        >
                            <div class="aspect-[4/3] bg-navy-50">
                                <img :src="image.url" :alt="image.caption || 'Room image'" class="w-full h-full object-cover" />
                            </div>

                            <!-- Thumb badge -->
                            <div v-if="image.is_thumb" class="absolute top-2 left-2 bg-gold-500 text-white text-xs font-bold px-2 py-0.5 rounded-full shadow">
                                Ảnh đại diện
                            </div>

                            <!-- Overlay actions -->
                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-2">
                                <button
                                    v-if="!image.is_thumb"
                                    type="button"
                                    @click="setThumb(image)"
                                    class="p-2 bg-white rounded-lg text-navy-700 hover:bg-gold-500 hover:text-white transition-colors"
                                    title="Đặt làm ảnh đại diện"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                                    </svg>
                                </button>
                                <button
                                    type="button"
                                    @click="deleteImage(image)"
                                    class="p-2 bg-white rounded-lg text-red-600 hover:bg-red-500 hover:text-white transition-colors"
                                    title="Xóa ảnh"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </div>

                            <!-- Drag handle hint -->
                            <div class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                <svg class="w-5 h-5 text-white drop-shadow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <p v-if="roomImages.length > 1" class="text-xs text-navy-400 mt-3">
                        Kéo thả để sắp xếp thứ tự ảnh. Hover vào ảnh để xóa hoặc đặt làm ảnh đại diện.
                    </p>
                </div>
            </div>

            <!-- Submit -->
            <div class="mt-6 flex items-center justify-between">
                <Link href="/admin/rooms" class="px-5 py-2.5 text-sm font-medium text-navy-500 hover:text-navy-700 transition-colors">
                    Huỷ bỏ
                </Link>
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="btn-gold px-8 py-2.5 rounded-lg font-semibold text-sm transition-all disabled:opacity-50"
                >
                    <span v-if="form.processing">Đang lưu...</span>
                    <span v-else>{{ isEdit ? 'Cập nhật' : 'Tạo phòng' }}</span>
                </button>
            </div>
        </form>
    </AdminLayout>
</template>
