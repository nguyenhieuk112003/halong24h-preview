<script setup>
import { ref, watch } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
    users: Object,
    filters: {
        type: Object,
        default: () => ({ search: '', status: '' }),
    },
});

const search = ref(props.filters.search || '');
const status = ref(props.filters.status || '');

let debounceTimer = null;

function applyFilters() {
    router.get('/admin/users', {
        search: search.value || undefined,
        status: status.value || undefined,
    }, {
        preserveState: true,
        replace: true,
    });
}

watch(search, () => {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(applyFilters, 400);
});

watch(status, applyFilters);

function toggleStatus(user) {
    router.patch(`/admin/users/${user.id}/toggle-status`, {}, {
        preserveScroll: true,
    });
}

function formatDate(date) {
    if (!date) return '—';
    return new Date(date).toLocaleDateString('vi-VN');
}
</script>

<template>
    <Head title="Quản lý người dùng" />

    <AdminLayout>
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-2xl font-display font-bold text-navy-700">Quản lý người dùng</h1>
            <p class="text-navy-400 text-sm mt-1">{{ users.total }} người dùng</p>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-xl shadow-sm p-4 mb-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <input
                        v-model="search"
                        type="text"
                        placeholder="Tìm tên, email, số điện thoại..."
                        class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500"
                    />
                </div>
                <div>
                    <select
                        v-model="status"
                        class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500"
                    >
                        <option value="">Tất cả trạng thái</option>
                        <option value="active">Hoạt động</option>
                        <option value="inactive">Khoá</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-navy-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-navy-500 uppercase">Tên</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-navy-500 uppercase">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-navy-500 uppercase">Điện thoại</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold text-navy-500 uppercase">Bookings</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold text-navy-500 uppercase">Trạng thái</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-navy-500 uppercase">Ngày tạo</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-navy-50">
                        <tr v-for="user in users.data" :key="user.id" class="hover:bg-navy-50/50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-navy-100 flex items-center justify-center text-navy-500 text-xs font-bold">
                                        {{ (user.name || '?').charAt(0).toUpperCase() }}
                                    </div>
                                    <span class="font-semibold text-navy-700">{{ user.name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-navy-500">{{ user.email }}</td>
                            <td class="px-6 py-4 text-navy-500">{{ user.phone || '—' }}</td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-navy-100 text-navy-600 text-xs font-bold">
                                    {{ user.bookings_count || 0 }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <button @click="toggleStatus(user)" class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors" :class="user.is_active ? 'bg-green-500' : 'bg-navy-200'">
                                    <span class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform" :class="user.is_active ? 'translate-x-6' : 'translate-x-1'"></span>
                                </button>
                            </td>
                            <td class="px-6 py-4 text-navy-500">{{ formatDate(user.created_at) }}</td>
                        </tr>
                        <tr v-if="!users.data.length">
                            <td colspan="6" class="px-6 py-12 text-center text-navy-400">Không tìm thấy người dùng nào</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div v-if="users.last_page > 1" class="px-6 py-4 border-t border-navy-100 flex items-center justify-between">
                <p class="text-sm text-navy-400">Hiển thị {{ users.from }}–{{ users.to }} / {{ users.total }}</p>
                <div class="flex items-center gap-1">
                    <template v-for="link in users.links" :key="link.label">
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
