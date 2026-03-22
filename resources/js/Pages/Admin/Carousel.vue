<script setup>
import { ref } from 'vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { useTranslate } from '@/Composables/useTranslate';

const { translating, translateFields } = useTranslate();

const props = defineProps({
    carousels: { type: Array, default: () => [] },
});

const locales = [
    { key: 'vi', label: 'Tiếng Việt', flag: 'VI' },
    { key: 'en', label: 'English', flag: 'EN' },
];
const activeLang = ref('vi');

const showModal = ref(false);
const editingItem = ref(null);

const form = useForm({
    title: { vi: '', en: '' },
    subtitle: { vi: '', en: '' },
    image: '',
    link: '',
    sort_order: 0,
    is_active: true,
});

function openCreate() {
    editingItem.value = null;
    form.reset();
    form.sort_order = props.carousels.length;
    form.clearErrors();
    showModal.value = true;
}

function openEdit(item) {
    editingItem.value = item;
    form.title = { vi: item.title?.vi || '', en: item.title?.en || '' };
    form.subtitle = { vi: item.subtitle?.vi || '', en: item.subtitle?.en || '' };
    form.image = item.image || '';
    form.link = item.link || '';
    form.sort_order = item.sort_order ?? 0;
    form.is_active = item.is_active ?? true;
    form.clearErrors();
    showModal.value = true;
}

function submitForm() {
    if (editingItem.value) {
        form.put(`/admin/carousels/${editingItem.value.id}`, {
            onSuccess: () => { showModal.value = false; },
        });
    } else {
        form.post('/admin/carousels', {
            onSuccess: () => { showModal.value = false; },
        });
    }
}

function deleteItem(item) {
    if (confirm(`Xoá carousel "${item.title?.vi || 'Untitled'}"?`)) {
        router.delete(`/admin/carousels/${item.id}`, { preserveScroll: true });
    }
}

function swapAndSave(indexA, indexB) {
    const items = props.carousels.map((c, i) => ({ id: c.id, sort_order: c.sort_order }));
    const tmp = items[indexA].sort_order;
    items[indexA].sort_order = items[indexB].sort_order;
    items[indexB].sort_order = tmp;
    router.patch('/admin/carousels/update-order', { items }, { preserveScroll: true });
}

function moveUp(index) {
    if (index === 0) return;
    swapAndSave(index, index - 1);
}

function moveDown(index) {
    if (index >= props.carousels.length - 1) return;
    swapAndSave(index, index + 1);
}
</script>

<template>
    <Head title="Quản lý Carousel" />

    <AdminLayout>
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8 gap-4">
            <div>
                <h1 class="text-2xl font-display font-bold text-navy-700">Carousel trang chủ</h1>
                <p class="text-navy-400 text-sm mt-1">{{ carousels.length }} mục</p>
            </div>
            <button @click="openCreate" class="btn-gold inline-flex items-center gap-2 px-5 py-2.5 rounded-lg font-semibold text-sm transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Thêm slide
            </button>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-navy-50">
                        <tr>
                            <th class="px-6 py-3 text-center text-xs font-semibold text-navy-500 uppercase w-20">Thứ tự</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-navy-500 uppercase">Ảnh</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-navy-500 uppercase">Tiêu đề</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-navy-500 uppercase">Phụ đề</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold text-navy-500 uppercase">Trạng thái</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-navy-500 uppercase">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-navy-50">
                        <tr v-for="(item, index) in carousels" :key="item.id" class="hover:bg-navy-50/50 transition-colors">
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-1">
                                    <button @click="moveUp(index)" :disabled="index === 0" class="p-1 rounded text-navy-400 hover:text-navy-600 disabled:opacity-30 disabled:cursor-not-allowed transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/></svg>
                                    </button>
                                    <span class="text-navy-500 font-mono text-xs w-6 text-center">{{ item.sort_order }}</span>
                                    <button @click="moveDown(index)" :disabled="index >= carousels.length - 1" class="p-1 rounded text-navy-400 hover:text-navy-600 disabled:opacity-30 disabled:cursor-not-allowed transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                    </button>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <img
                                    v-if="item.image"
                                    :src="item.image"
                                    class="w-24 h-14 rounded-lg object-cover"
                                />
                                <div v-else class="w-24 h-14 rounded-lg bg-navy-100 flex items-center justify-center">
                                    <svg class="w-6 h-6 text-navy-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </div>
                            </td>
                            <td class="px-6 py-4 font-semibold text-navy-700">{{ item.title?.vi || '—' }}</td>
                            <td class="px-6 py-4 text-navy-500">{{ item.subtitle?.vi || '—' }}</td>
                            <td class="px-6 py-4 text-center">
                                <span
                                    class="px-2.5 py-1 rounded-full text-xs font-semibold"
                                    :class="item.is_active ? 'bg-green-100 text-green-700' : 'bg-navy-100 text-navy-500'"
                                >
                                    {{ item.is_active ? 'Hiện' : 'Ẩn' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button @click="openEdit(item)" class="p-2 rounded-lg text-navy-400 hover:text-gold-500 hover:bg-gold-50 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </button>
                                    <button @click="deleteItem(item)" class="p-2 rounded-lg text-navy-400 hover:text-red-500 hover:bg-red-50 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!carousels.length">
                            <td colspan="6" class="px-6 py-12 text-center text-navy-400">Chưa có slide nào</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal -->
        <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center">
            <div class="absolute inset-0 bg-black/50" @click="showModal = false"></div>
            <div class="relative bg-white rounded-xl shadow-xl p-6 max-w-lg w-full mx-4 max-h-[90vh] overflow-y-auto">
                <h3 class="text-lg font-display font-bold text-navy-700 mb-6">
                    {{ editingItem ? 'Sửa slide' : 'Thêm slide' }}
                </h3>

                <form @submit.prevent="submitForm" class="space-y-4">
                    <!-- Language Tabs -->
                    <div class="flex gap-1 mb-2 border-b border-navy-100">
                        <button
                            v-for="locale in locales"
                            :key="locale.key"
                            type="button"
                            @click="activeLang = locale.key"
                            class="px-4 py-2 text-sm font-medium rounded-t-lg transition-colors -mb-px border-b-2"
                            :class="activeLang === locale.key
                                ? 'border-gold-500 text-gold-600 bg-gold-50/50'
                                : 'border-transparent text-navy-400 hover:text-navy-600'"
                        >
                            <span class="mr-1.5 text-xs font-bold">{{ locale.flag }}</span>
                            {{ locale.label }}
                        </button>
                        <button
                            v-if="activeLang !== 'vi'"
                            type="button"
                            @click="translateFields(form, ['title', 'subtitle'], 'vi', activeLang)"
                            :disabled="translating"
                            class="ml-auto px-3 py-1.5 text-xs font-medium rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 transition-colors disabled:opacity-50 inline-flex items-center gap-1.5"
                        >
                            <svg v-if="translating" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                            <svg v-else class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/></svg>
                            {{ translating ? 'Đang dịch...' : 'Dịch tự động từ TV' }}
                        </button>
                    </div>
                    <template v-for="locale in locales" :key="locale.key">
                        <div v-show="activeLang === locale.key" class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-navy-600 mb-1">Tiêu đề ({{ locale.label }})</label>
                                <input v-model="form.title[locale.key]" type="text" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                                <p v-if="form.errors[`title.${locale.key}`]" class="mt-1 text-xs text-red-500">{{ form.errors[`title.${locale.key}`] }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-navy-600 mb-1">Phụ đề ({{ locale.label }})</label>
                                <input v-model="form.subtitle[locale.key]" type="text" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                                <p v-if="form.errors[`subtitle.${locale.key}`]" class="mt-1 text-xs text-red-500">{{ form.errors[`subtitle.${locale.key}`] }}</p>
                            </div>
                        </div>
                    </template>
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">URL ảnh</label>
                        <input v-model="form.image" type="text" placeholder="https://..." class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                        <div v-if="form.image" class="mt-2">
                            <img :src="form.image" class="w-full h-32 rounded-lg object-cover" />
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-navy-600 mb-1">Link</label>
                            <input v-model="form.link" type="text" placeholder="/rooms" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-navy-600 mb-1">Thứ tự</label>
                            <input v-model="form.sort_order" type="number" min="0" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <label class="text-sm font-medium text-navy-600">Hiển thị:</label>
                        <button type="button" @click="form.is_active = !form.is_active" class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors" :class="form.is_active ? 'bg-green-500' : 'bg-navy-200'">
                            <span class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform" :class="form.is_active ? 'translate-x-6' : 'translate-x-1'"></span>
                        </button>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-navy-100">
                        <button type="button" @click="showModal = false" class="px-4 py-2 text-sm font-medium text-navy-500 hover:text-navy-700 transition-colors">
                            Huỷ
                        </button>
                        <button type="submit" :disabled="form.processing" class="btn-gold px-6 py-2 rounded-lg font-semibold text-sm transition-all disabled:opacity-50">
                            {{ form.processing ? 'Đang lưu...' : (editingItem ? 'Cập nhật' : 'Tạo mới') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>
