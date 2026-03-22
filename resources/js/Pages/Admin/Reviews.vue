<script setup>
import { ref, watch } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
    reviews: Object,
    filters: {
        type: Object,
        default: () => ({ search: '', status: '' }),
    },
});

const search = ref(props.filters.search || '');
const status = ref(props.filters.status || '');

let debounceTimer = null;

function applyFilters() {
    router.get('/admin/reviews', {
        search: search.value || undefined,
        status: status.value || undefined,
    }, { preserveState: true, replace: true });
}

watch(search, () => {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(applyFilters, 400);
});

watch(status, applyFilters);

function approveReview(review) {
    router.patch(`/admin/reviews/${review.id}/approve`, {}, { preserveScroll: true });
}

function deleteReview(review) {
    if (confirm('Xoá đánh giá này?')) {
        router.delete(`/admin/reviews/${review.id}`, { preserveScroll: true });
    }
}

function renderStars(rating) {
    return '★'.repeat(rating || 0) + '☆'.repeat(5 - (rating || 0));
}

function truncate(text, length = 80) {
    if (!text) return '—';
    return text.length > length ? text.substring(0, length) + '...' : text;
}

function formatDate(date) {
    if (!date) return '—';
    return new Date(date).toLocaleDateString('vi-VN');
}
</script>

<template>
    <Head title="Quản lý đánh giá" />

    <AdminLayout>
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-2xl font-display font-bold text-navy-700">Quản lý đánh giá</h1>
            <p class="text-navy-400 text-sm mt-1">{{ reviews.total }} đánh giá</p>
        </div>

        <!-- Search & Filter -->
        <div class="bg-white rounded-xl shadow-sm p-4 mb-6">
            <div class="flex flex-col sm:flex-row gap-3">
                <div class="flex-1">
                    <input v-model="search" type="text" placeholder="Tìm theo tên khách..."
                        class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                </div>
                <select v-model="status" class="px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500">
                    <option value="">Tất cả</option>
                    <option value="unseen">Chờ duyệt</option>
                    <option value="seen">Đã duyệt</option>
                </select>
            </div>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-navy-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-navy-500 uppercase">Phòng</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-navy-500 uppercase">Khách</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-navy-500 uppercase">Đánh giá</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-navy-500 uppercase">Bình luận</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold text-navy-500 uppercase">Trạng thái</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-navy-500 uppercase">Ngày</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-navy-500 uppercase">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-navy-50">
                        <tr v-for="review in reviews.data" :key="review.id" class="hover:bg-navy-50/50 transition-colors">
                            <td class="px-6 py-4 text-navy-700 font-medium">{{ review.room?.name?.vi || review.room?.name || '—' }}</td>
                            <td class="px-6 py-4">
                                <div class="font-medium text-navy-700">{{ review.user?.name || review.guest_name || '—' }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-gold-500 tracking-wide text-base">{{ renderStars(review.rating) }}</span>
                            </td>
                            <td class="px-6 py-4 text-navy-500 max-w-xs">{{ truncate(review.comment) }}</td>
                            <td class="px-6 py-4 text-center">
                                <span
                                    class="px-2.5 py-1 rounded-full text-xs font-semibold"
                                    :class="review.is_approved ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700'"
                                >
                                    {{ review.is_approved ? 'Đã duyệt' : 'Chờ duyệt' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-navy-500">{{ formatDate(review.created_at) }}</td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button
                                        v-if="!review.is_approved"
                                        @click="approveReview(review)"
                                        class="p-2 rounded-lg text-navy-400 hover:text-green-500 hover:bg-green-50 transition-colors"
                                        title="Duyệt"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    </button>
                                    <button @click="deleteReview(review)" class="p-2 rounded-lg text-navy-400 hover:text-red-500 hover:bg-red-50 transition-colors" title="Xoá">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!reviews.data.length">
                            <td colspan="7" class="px-6 py-12 text-center text-navy-400">Chưa có đánh giá nào</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div v-if="reviews.last_page > 1" class="px-6 py-4 border-t border-navy-100 flex items-center justify-between">
                <p class="text-sm text-navy-400">Hiển thị {{ reviews.from }}–{{ reviews.to }} / {{ reviews.total }}</p>
                <div class="flex items-center gap-1">
                    <template v-for="link in reviews.links" :key="link.label">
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
