<script setup>
import { ref, watch } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
    posts: Object,
    categories: Array,
    filters: Object,
});

const searchQuery = ref(props.filters?.search || '');
const filterCategory = ref(props.filters?.category || '');
const filterStatus = ref(props.filters?.status || '');
let debounceTimer;

function applyFilters() {
    router.get('/admin/blog', {
        search: searchQuery.value || undefined,
        category: filterCategory.value || undefined,
        status: filterStatus.value || undefined,
    }, { preserveState: true, replace: true });
}

watch(searchQuery, () => {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(applyFilters, 400);
});

watch([filterCategory, filterStatus], applyFilters);

function togglePublish(post) {
    router.patch(`/admin/blog/${post.slug}/toggle-publish`, {}, { preserveState: true });
}

function deletePost(post) {
    if (!confirm('Bạn có chắc chắn muốn xoá bài viết này?')) return;
    router.delete(`/admin/blog/${post.slug}`);
}

function formatDate(date) {
    if (!date) return '—';
    return new Date(date).toLocaleDateString('vi-VN', { day: '2-digit', month: '2-digit', year: 'numeric' });
}

function getTranslation(field) {
    if (!field) return '';
    if (typeof field === 'string') return field;
    return field.vi || field.en || '';
}
</script>

<template>
    <Head title="Quản lý Blog" />
    <AdminLayout>
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-navy-700">Quản lý Blog</h1>
                    <p class="text-navy-400 text-sm mt-1">Quản lý bài viết SEO cho website</p>
                </div>
                <Link href="/admin/blog/create" class="btn-gold text-sm tracking-wider">
                    + Bài viết mới
                </Link>
            </div>

            <!-- Filters -->
            <div class="bg-white rounded-xl shadow-sm p-4">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="md:col-span-2">
                        <input
                            v-model="searchQuery"
                            type="text"
                            placeholder="Tìm kiếm bài viết..."
                            class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500"
                        />
                    </div>
                    <select
                        v-model="filterCategory"
                        class="px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500"
                    >
                        <option value="">Tất cả danh mục</option>
                        <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                            {{ getTranslation(cat.name) }}
                        </option>
                    </select>
                    <select
                        v-model="filterStatus"
                        class="px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500"
                    >
                        <option value="">Tất cả trạng thái</option>
                        <option value="published">Đã xuất bản</option>
                        <option value="draft">Bản nháp</option>
                        <option value="featured">Nổi bật</option>
                    </select>
                </div>
            </div>

            <!-- Posts Table -->
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-navy-50 text-navy-600">
                        <tr>
                            <th class="px-4 py-3 text-left font-semibold">Bài viết</th>
                            <th class="px-4 py-3 text-left font-semibold hidden md:table-cell">Danh mục</th>
                            <th class="px-4 py-3 text-center font-semibold hidden lg:table-cell">Lượt xem</th>
                            <th class="px-4 py-3 text-center font-semibold">Trạng thái</th>
                            <th class="px-4 py-3 text-center font-semibold hidden md:table-cell">Ngày tạo</th>
                            <th class="px-4 py-3 text-right font-semibold">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-navy-100">
                        <tr v-for="post in posts.data" :key="post.id" class="hover:bg-navy-50/50 transition-colors">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-16 h-12 rounded-lg overflow-hidden bg-navy-100 shrink-0">
                                        <img
                                            v-if="post.featured_image"
                                            :src="post.featured_image"
                                            :alt="getTranslation(post.title)"
                                            class="w-full h-full object-cover"
                                        />
                                        <div v-else class="w-full h-full flex items-center justify-center text-navy-300">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                                        </div>
                                    </div>
                                    <div class="min-w-0">
                                        <div class="font-semibold text-navy-700 truncate max-w-xs">{{ getTranslation(post.title) }}</div>
                                        <div class="text-navy-400 text-xs truncate max-w-xs mt-0.5">{{ post.slug }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 hidden md:table-cell">
                                <span v-if="post.category" class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-navy-100 text-navy-600">
                                    {{ getTranslation(post.category.name) }}
                                </span>
                                <span v-else class="text-navy-300 text-xs">—</span>
                            </td>
                            <td class="px-4 py-3 text-center hidden lg:table-cell">
                                <span class="text-navy-500 font-medium">{{ post.views.toLocaleString() }}</span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex flex-col items-center gap-1">
                                    <button
                                        @click="togglePublish(post)"
                                        class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium transition-colors"
                                        :class="post.is_published
                                            ? 'bg-green-100 text-green-700 hover:bg-green-200'
                                            : 'bg-yellow-100 text-yellow-700 hover:bg-yellow-200'"
                                    >
                                        {{ post.is_published ? 'Đã xuất bản' : 'Bản nháp' }}
                                    </button>
                                    <span v-if="post.is_featured" class="inline-flex items-center px-2 py-0.5 rounded-full text-xs bg-gold-100 text-gold-700">
                                        ★ Nổi bật
                                    </span>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-center text-navy-400 text-xs hidden md:table-cell">
                                {{ formatDate(post.created_at) }}
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a
                                        :href="`/blog/${post.slug}`"
                                        target="_blank"
                                        class="p-1.5 rounded-lg text-navy-400 hover:text-blue-600 hover:bg-blue-50 transition-colors"
                                        title="Xem"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                    </a>
                                    <Link
                                        :href="`/admin/blog/${post.slug}/edit`"
                                        class="p-1.5 rounded-lg text-navy-400 hover:text-gold-600 hover:bg-gold-50 transition-colors"
                                        title="Sửa"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </Link>
                                    <button
                                        @click="deletePost(post)"
                                        class="p-1.5 rounded-lg text-navy-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                                        title="Xoá"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!posts.data.length">
                            <td colspan="6" class="px-4 py-12 text-center text-navy-400">
                                Chưa có bài viết nào.
                            </td>
                        </tr>
                    </tbody>
                </table>

                <!-- Pagination -->
                <div v-if="posts.last_page > 1" class="flex items-center justify-between px-4 py-3 border-t border-navy-100">
                    <span class="text-sm text-navy-400">
                        Trang {{ posts.current_page }} / {{ posts.last_page }} ({{ posts.total }} bài viết)
                    </span>
                    <div class="flex gap-1">
                        <Link
                            v-for="link in posts.links"
                            :key="link.label"
                            :href="link.url || '#'"
                            class="px-3 py-1.5 rounded text-xs font-medium transition-colors"
                            :class="link.active
                                ? 'bg-gold-500 text-white'
                                : link.url
                                    ? 'text-navy-500 hover:bg-navy-100'
                                    : 'text-navy-300 cursor-not-allowed'"
                            v-html="link.label"
                        />
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
