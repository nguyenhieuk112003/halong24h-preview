<script setup>
import { ref, watch } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { usePrice } from '@/Composables/usePrice';

const { formatPrice } = usePrice();

const props = defineProps({
    cruises: Object,
    filters: {
        type: Object,
        default: () => ({ search: '', status: '' }),
    },
});

const search = ref(props.filters.search || '');
const status = ref(props.filters.status || '');

let debounceTimer = null;

function applyFilters() {
    router.get('/admin/cruises', {
        search: search.value || undefined,
        status: status.value !== '' ? status.value : undefined,
    }, { preserveState: true, replace: true });
}

watch(search, () => {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(applyFilters, 400);
});

watch(status, applyFilters);

function deleteCruise(cruise) {
    if (confirm(`Xoá du thuyền "${cruise.name}"? Hành động này không thể hoàn tác.`)) {
        router.delete(`/admin/cruises/${cruise.slug}`, { preserveScroll: true });
    }
}

function toggleStatus(cruise) {
    router.patch(`/admin/cruises/${cruise.slug}/toggle-status`, {}, { preserveScroll: true });
}

function renderStars(count) {
    const n = count || 0;
    return '★'.repeat(n) + '☆'.repeat(Math.max(0, 10 - n));
}
</script>

<template>
    <Head title="Quản lý du thuyền" />

    <AdminLayout>
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8 gap-4">
            <div>
                <h1 class="text-2xl font-display font-bold text-navy-700">Quản lý du thuyền</h1>
                <p class="text-navy-400 text-sm mt-1">{{ cruises.total || 0 }} du thuyền</p>
            </div>
            <Link href="/admin/cruises/create" class="btn-gold inline-flex items-center gap-2 px-5 py-2.5 rounded-lg font-semibold text-sm transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Thêm du thuyền
            </Link>
        </div>

        <!-- Search & Filter -->
        <div class="bg-white rounded-xl shadow-sm p-4 mb-6">
            <div class="flex flex-col sm:flex-row gap-3">
                <div class="flex-1">
                    <input v-model="search" type="text" placeholder="Tìm theo tên du thuyền..."
                        class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                </div>
                <select v-model="status" class="px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500">
                    <option value="">Tất cả trạng thái</option>
                    <option value="1">Hoạt động</option>
                    <option value="0">Ẩn</option>
                </select>
            </div>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-navy-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-navy-500 uppercase">Ảnh</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-navy-500 uppercase">Tên du thuyền</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-navy-500 uppercase">Hạng sao</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-navy-500 uppercase">Giá từ</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold text-navy-500 uppercase">Cabin</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold text-navy-500 uppercase">Trạng thái</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-navy-500 uppercase">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-navy-50">
                        <tr v-for="cruise in cruises.data" :key="cruise.id" class="hover:bg-navy-50/50 transition-colors">
                            <td class="px-6 py-4">
                                <img v-if="cruise.image" :src="cruise.image" :alt="cruise.name" class="w-16 h-12 rounded-lg object-cover" />
                                <div v-else class="w-16 h-12 rounded-lg bg-navy-100 flex items-center justify-center">
                                    <svg class="w-6 h-6 text-navy-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-semibold text-navy-700">{{ cruise.name }}</div>
                                <div class="text-xs text-navy-400 mt-0.5">{{ cruise.slug }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-gold-500 text-xs tracking-wide">{{ renderStars(cruise.star_class) }}</span>
                            </td>
                            <td class="px-6 py-4 text-navy-700 font-medium">
                                <span v-if="cruise.price_from">{{ formatPrice(cruise.price_from) }}</span>
                                <span v-else class="text-navy-400">—</span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-navy-100 text-navy-600 text-xs font-bold">
                                    {{ cruise.cabins_count || 0 }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <button @click="toggleStatus(cruise)" class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors" :class="cruise.is_active ? 'bg-green-500' : 'bg-navy-200'">
                                    <span class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform" :class="cruise.is_active ? 'translate-x-6' : 'translate-x-1'"></span>
                                </button>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <Link :href="`/admin/cruises/${cruise.slug}/edit`" class="p-2 rounded-lg text-navy-400 hover:text-gold-500 hover:bg-gold-50 transition-colors" title="Sửa">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </Link>
                                    <button @click="deleteCruise(cruise)" class="p-2 rounded-lg text-navy-400 hover:text-red-500 hover:bg-red-50 transition-colors" title="Xoá">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!cruises.data?.length">
                            <td colspan="7" class="px-6 py-12 text-center text-navy-400">Chưa có du thuyền nào</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div v-if="cruises.last_page > 1" class="px-6 py-4 border-t border-navy-100 flex items-center justify-between">
                <p class="text-sm text-navy-400">Hiển thị {{ cruises.from }}–{{ cruises.to }} / {{ cruises.total }}</p>
                <div class="flex items-center gap-1">
                    <template v-for="link in cruises.links" :key="link.label">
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
    </AdminLayout>
</template>
