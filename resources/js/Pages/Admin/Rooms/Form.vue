<script setup>
import { ref, computed } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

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

const tabs = [
    { key: 'basic', label: 'Thông tin cơ bản' },
    { key: 'pricing', label: 'Giá phòng' },
    { key: 'description', label: 'Mô tả' },
    { key: 'amenities', label: 'Tiện nghi' },
    { key: 'images', label: 'Hình ảnh' },
];

const form = useForm({
    name_vi: props.room?.name_vi || '',
    name_en: props.room?.name_en || '',
    property_type_id: props.room?.property_type_id || '',
    room_type_id: props.room?.room_type_id || '',
    view_type_id: props.room?.view_type_id || '',
    building_id: props.room?.building_id || '',
    floor: props.room?.floor || '',
    area: props.room?.area || '',
    bedroom_count: props.room?.bedroom_count || 1,
    bathroom_count: props.room?.bathroom_count || 1,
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
    description_vi: props.room?.description_vi || '',
    description_en: props.room?.description_en || '',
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
                    {{ isEdit ? `Sửa: ${room.name_vi}` : 'Thêm phòng mới' }}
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
            <!-- Tab: Basic Info -->
            <div v-show="activeTab === 'basic'" class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-display font-bold text-navy-700 mb-6">Thông tin cơ bản</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Tên phòng (Tiếng Việt) <span class="text-red-500">*</span></label>
                        <input v-model="form.name_vi" type="text" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                        <p v-if="form.errors.name_vi" class="mt-1 text-xs text-red-500">{{ form.errors.name_vi }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Tên phòng (English)</label>
                        <input v-model="form.name_en" type="text" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                        <p v-if="form.errors.name_en" class="mt-1 text-xs text-red-500">{{ form.errors.name_en }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Loại hình</label>
                        <select v-model="form.property_type_id" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500">
                            <option value="">Chọn loại hình</option>
                            <option v-for="pt in propertyTypes" :key="pt.id" :value="pt.id">{{ pt.name_vi }}</option>
                        </select>
                        <p v-if="form.errors.property_type_id" class="mt-1 text-xs text-red-500">{{ form.errors.property_type_id }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Loại phòng</label>
                        <select v-model="form.room_type_id" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500">
                            <option value="">Chọn loại phòng</option>
                            <option v-for="rt in roomTypes" :key="rt.id" :value="rt.id">{{ rt.name_vi }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Hướng view</label>
                        <select v-model="form.view_type_id" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500">
                            <option value="">Chọn hướng view</option>
                            <option v-for="vt in viewTypes" :key="vt.id" :value="vt.id">{{ vt.name_vi }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Toà nhà</label>
                        <select v-model="form.building_id" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500">
                            <option value="">Chọn toà nhà</option>
                            <option v-for="b in buildings" :key="b.id" :value="b.id">{{ b.name_vi }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Tầng</label>
                        <input v-model="form.floor" type="number" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Diện tích (m&sup2;)</label>
                        <input v-model="form.area" type="number" step="0.1" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Phòng ngủ</label>
                        <input v-model="form.bedroom_count" type="number" min="0" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Phòng tắm</label>
                        <input v-model="form.bathroom_count" type="number" min="0" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Người lớn tối đa</label>
                        <input v-model="form.adult" type="number" min="1" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Trẻ em tối đa</label>
                        <input v-model="form.children" type="number" min="0" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                    </div>
                </div>

                <div class="mt-6 flex items-center gap-3">
                    <label class="text-sm font-medium text-navy-600">Trạng thái:</label>
                    <button type="button" @click="form.status = !form.status" class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors" :class="form.status ? 'bg-green-500' : 'bg-navy-200'">
                        <span class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform" :class="form.status ? 'translate-x-6' : 'translate-x-1'"></span>
                    </button>
                    <span class="text-sm text-navy-500">{{ form.status ? 'Hoạt động' : 'Ẩn' }}</span>
                </div>
            </div>

            <!-- Tab: Pricing -->
            <div v-show="activeTab === 'pricing'" class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-display font-bold text-navy-700 mb-6">Giá phòng</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Giá thường (VNĐ) <span class="text-red-500">*</span></label>
                        <input v-model="form.price" type="number" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                        <p v-if="form.errors.price" class="mt-1 text-xs text-red-500">{{ form.errors.price }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Giá cuối tuần (VNĐ)</label>
                        <input v-model="form.price_weekend" type="number" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Giá ngày lễ (VNĐ)</label>
                        <input v-model="form.price_holiday" type="number" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Phụ thu người lớn</label>
                        <input v-model="form.surcharge_adult_price" type="number" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Phụ thu trẻ em</label>
                        <input v-model="form.surcharge_child_price" type="number" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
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

            <!-- Tab: Description -->
            <div v-show="activeTab === 'description'" class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-display font-bold text-navy-700 mb-6">Mô tả</h3>

                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Mô tả (Tiếng Việt)</label>
                        <textarea v-model="form.description_vi" rows="5" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Mô tả (English)</label>
                        <textarea v-model="form.description_en" rows="5" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Chính sách (Tiếng Việt)</label>
                        <textarea v-model="form.tagline_vi" rows="2" placeholder="Tagline tiếng Việt (tuỳ chọn)" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Chính sách (English)</label>
                        <textarea v-model="form.tagline_en" rows="2" placeholder="Tagline English (optional)" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500"></textarea>
                    </div>
                </div>
            </div>

            <!-- Tab: Amenities -->
            <div v-show="activeTab === 'amenities'" class="space-y-6">
                <!-- Facilities by category -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-display font-bold text-navy-700 mb-6">Tiện nghi phòng</h3>

                    <div v-for="category in amenityCategories" :key="category.id" class="mb-6 last:mb-0">
                        <h4 class="text-sm font-semibold text-navy-600 mb-3 pb-2 border-b border-navy-100">{{ category.name_vi }}</h4>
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
                                <span class="text-sm">{{ facility.name_vi }}</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Features -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-display font-bold text-navy-700 mb-6">Đặc điểm nổi bật</h3>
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
                            <span class="text-sm">{{ feature.name_vi }}</span>
                        </label>
                    </div>
                </div>

                <!-- Paid Services -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-display font-bold text-navy-700 mb-6">Dịch vụ có phí</h3>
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
                            <span class="text-sm font-medium text-navy-700 flex-1">{{ service.name_vi }}</span>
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
                <div class="border-2 border-dashed border-navy-200 rounded-xl p-12 text-center">
                    <svg class="w-12 h-12 text-navy-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <p class="text-navy-400 text-sm">Chức năng upload hình ảnh sẽ được cập nhật</p>
                    <p class="text-navy-300 text-xs mt-1">TODO: Implement image upload</p>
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
