<script setup>
import { ref } from 'vue';
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
    services: Object,
});

const showModal = ref(false);
const editingService = ref(null);

const form = useForm({
    name_vi: '',
    name_en: '',
    desc_vi: '',
    desc_en: '',
    price_adult: '',
    price_child: '',
    icon: '',
    image: '',
    is_active: true,
});

function openCreate() {
    editingService.value = null;
    form.reset();
    form.clearErrors();
    showModal.value = true;
}

function openEdit(service) {
    editingService.value = service;
    form.name_vi = service.name_vi || '';
    form.name_en = service.name_en || '';
    form.desc_vi = service.desc_vi || '';
    form.desc_en = service.desc_en || '';
    form.price_adult = service.price_adult || '';
    form.price_child = service.price_child || '';
    form.icon = service.icon || '';
    form.image = service.image || '';
    form.is_active = service.is_active ?? true;
    form.clearErrors();
    showModal.value = true;
}

function submitForm() {
    if (editingService.value) {
        form.put(`/admin/services/${editingService.value.slug}`, {
            onSuccess: () => { showModal.value = false; },
        });
    } else {
        form.post('/admin/services', {
            onSuccess: () => { showModal.value = false; },
        });
    }
}

function deleteService(service) {
    if (confirm(`Xoá dịch vụ "${service.name_vi}"?`)) {
        router.delete(`/admin/services/${service.slug}`, { preserveScroll: true });
    }
}

const iconMap = {
    'bi-wind': '🚡',
    'bi-hurricane': '🎢',
    'bi-water': '🌊',
    'bi-ferris-wheel': '🎡',
    'bi-ticket-perforated': '🎫',
    'bi-stars': '✨',
    'bi-umbrella': '⛱️',
    'bi-geo-alt': '📍',
    'bi-sun': '☀️',
    'bi-tsunami': '🏄',
    'bi-moon-stars': '🌙',
    'bi-airplane': '✈️',
};

function getIcon(icon) {
    return iconMap[icon] || icon || '🎯';
}

function formatPrice(price) {
    if (!price) return '—';
    return new Intl.NumberFormat('vi-VN').format(price) + 'đ';
}
</script>

<template>
    <Head title="Quản lý dịch vụ du lịch" />

    <AdminLayout>
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8 gap-4">
            <div>
                <h1 class="text-2xl font-display font-bold text-navy-700">Dịch vụ du lịch</h1>
                <p class="text-navy-400 text-sm mt-1">{{ services.total || 0 }} dịch vụ</p>
            </div>
            <button @click="openCreate" class="btn-gold inline-flex items-center gap-2 px-5 py-2.5 rounded-lg font-semibold text-sm transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Thêm dịch vụ
            </button>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-navy-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-navy-500 uppercase">Hình ảnh</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-navy-500 uppercase">Tên dịch vụ</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-navy-500 uppercase">Mô tả</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-navy-500 uppercase">Giá NL / TE</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold text-navy-500 uppercase">Trạng thái</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-navy-500 uppercase">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-navy-50">
                        <tr v-for="service in services.data" :key="service.id" class="hover:bg-navy-50/50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="w-16 h-12 rounded-lg overflow-hidden bg-navy-100 flex-shrink-0">
                                    <img v-if="service.image" :src="service.image" :alt="service.name_vi" class="w-full h-full object-cover" />
                                    <div v-else class="w-full h-full flex items-center justify-center text-gold-600 text-lg">
                                        {{ getIcon(service.icon) }}
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-semibold text-navy-700">{{ service.name_vi }}</div>
                                <div class="text-xs text-navy-400 mt-0.5">{{ service.name_en }}</div>
                            </td>
                            <td class="px-6 py-4 text-navy-500 max-w-xs truncate">{{ service.desc_vi || '—' }}</td>
                            <td class="px-6 py-4">
                                <div class="font-semibold text-navy-700">{{ formatPrice(service.price_adult) }}</div>
                                <div v-if="service.price_child" class="text-xs text-navy-400">TE: {{ formatPrice(service.price_child) }}</div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span
                                    class="px-2.5 py-1 rounded-full text-xs font-semibold"
                                    :class="service.is_active ? 'bg-green-100 text-green-700' : 'bg-navy-100 text-navy-500'"
                                >
                                    {{ service.is_active ? 'Hoạt động' : 'Ẩn' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button @click="openEdit(service)" class="p-2 rounded-lg text-navy-400 hover:text-gold-500 hover:bg-gold-50 transition-colors" title="Sửa">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </button>
                                    <button @click="deleteService(service)" class="p-2 rounded-lg text-navy-400 hover:text-red-500 hover:bg-red-50 transition-colors" title="Xoá">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!services.data?.length">
                            <td colspan="6" class="px-6 py-12 text-center text-navy-400">Chưa có dịch vụ nào</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div v-if="services.last_page > 1" class="px-6 py-4 border-t border-navy-100 flex items-center justify-between">
                <p class="text-sm text-navy-400">
                    Hiển thị {{ services.from }}–{{ services.to }} / {{ services.total }}
                </p>
                <div class="flex items-center gap-1">
                    <template v-for="link in services.links" :key="link.label">
                        <Link
                            v-if="link.url"
                            :href="link.url"
                            class="px-3 py-1.5 text-sm rounded-lg transition-colors"
                            :class="link.active ? 'bg-gold-500 text-white font-semibold' : 'text-navy-500 hover:bg-navy-100'"
                            v-html="link.label"
                            preserve-state
                        />
                        <span v-else class="px-3 py-1.5 text-sm text-navy-300" v-html="link.label" />
                    </template>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center">
            <div class="absolute inset-0 bg-black/50" @click="showModal = false"></div>
            <div class="relative bg-white rounded-xl shadow-xl p-6 max-w-lg w-full mx-4 max-h-[90vh] overflow-y-auto">
                <h3 class="text-lg font-display font-bold text-navy-700 mb-6">
                    {{ editingService ? 'Sửa dịch vụ' : 'Thêm dịch vụ' }}
                </h3>

                <form @submit.prevent="submitForm" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Tên (Tiếng Việt) <span class="text-red-500">*</span></label>
                        <input v-model="form.name_vi" type="text" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                        <p v-if="form.errors.name_vi" class="mt-1 text-xs text-red-500">{{ form.errors.name_vi }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Tên (English)</label>
                        <input v-model="form.name_en" type="text" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Mô tả (Tiếng Việt)</label>
                        <textarea v-model="form.desc_vi" rows="3" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Mô tả (English)</label>
                        <textarea v-model="form.desc_en" rows="3" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Hình ảnh (URL hoặc đường dẫn)</label>
                        <input v-model="form.image" type="text" placeholder="/storage/services/example.jpg" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                        <div v-if="form.image" class="mt-2 w-full h-32 rounded-lg overflow-hidden bg-navy-50">
                            <img :src="form.image" class="w-full h-full object-cover" />
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-navy-600 mb-1">Giá người lớn (VNĐ)</label>
                            <input v-model="form.price_adult" type="number" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-navy-600 mb-1">Giá trẻ em (VNĐ)</label>
                            <input v-model="form.price_child" type="number" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Icon (Bootstrap class)</label>
                        <input v-model="form.icon" type="text" placeholder="bi-wind" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                    </div>
                    <div class="flex items-center gap-3">
                        <label class="text-sm font-medium text-navy-600">Trạng thái:</label>
                        <button type="button" @click="form.is_active = !form.is_active" class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors" :class="form.is_active ? 'bg-green-500' : 'bg-navy-200'">
                            <span class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform" :class="form.is_active ? 'translate-x-6' : 'translate-x-1'"></span>
                        </button>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-navy-100">
                        <button type="button" @click="showModal = false" class="px-4 py-2 text-sm font-medium text-navy-500 hover:text-navy-700 transition-colors">
                            Huỷ
                        </button>
                        <button type="submit" :disabled="form.processing" class="btn-gold px-6 py-2 rounded-lg font-semibold text-sm transition-all disabled:opacity-50">
                            {{ form.processing ? 'Đang lưu...' : (editingService ? 'Cập nhật' : 'Tạo mới') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>
