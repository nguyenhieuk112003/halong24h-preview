<script setup>
import { ref, watch } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
    messages: Object,
    filters: {
        type: Object,
        default: () => ({ search: '', status: '' }),
    },
});

const search = ref(props.filters.search || '');
const status = ref(props.filters.status || '');

let debounceTimer = null;

function applyFilters() {
    router.get('/admin/messages', {
        search: search.value || undefined,
        status: status.value || undefined,
    }, { preserveState: true, replace: true });
}

watch(search, () => {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(applyFilters, 400);
});

watch(status, applyFilters);

const expandedId = ref(null);

function toggleExpand(message) {
    if (expandedId.value === message.id) {
        expandedId.value = null;
    } else {
        expandedId.value = message.id;
        if (!message.seen) {
            router.get(`/admin/messages/${message.id}`, {}, { preserveScroll: true });
        }
    }
}

function deleteMessage(message) {
    if (confirm('Xoá tin nhắn này?')) {
        router.delete(`/admin/messages/${message.id}`, { preserveScroll: true });
    }
}

function formatDate(date) {
    if (!date) return '—';
    return new Date(date).toLocaleString('vi-VN');
}
</script>

<template>
    <Head title="Tin nhắn liên hệ" />

    <AdminLayout>
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-2xl font-display font-bold text-navy-700">Tin nhắn liên hệ</h1>
            <p class="text-navy-400 text-sm mt-1">{{ messages.total }} tin nhắn</p>
        </div>

        <!-- Search & Filter -->
        <div class="bg-white rounded-xl shadow-sm p-4 mb-6">
            <div class="flex flex-col sm:flex-row gap-3">
                <div class="flex-1">
                    <input v-model="search" type="text" placeholder="Tìm theo tên, email, tiêu đề..."
                        class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                </div>
                <select v-model="status" class="px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500">
                    <option value="">Tất cả</option>
                    <option value="unseen">Chưa đọc</option>
                    <option value="seen">Đã đọc</option>
                </select>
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
                            <th class="px-6 py-3 text-left text-xs font-semibold text-navy-500 uppercase">Tiêu đề</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-navy-500 uppercase">Ngày gửi</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold text-navy-500 uppercase">Trạng thái</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-navy-500 uppercase">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-navy-50">
                        <template v-for="message in messages.data" :key="message.id">
                            <tr
                                @click="toggleExpand(message)"
                                class="cursor-pointer transition-colors"
                                :class="[
                                    expandedId === message.id ? 'bg-gold-50/50' : 'hover:bg-navy-50/50',
                                    !message.seen ? 'font-semibold' : ''
                                ]"
                            >
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <span v-if="!message.seen" class="w-2 h-2 rounded-full bg-gold-500 flex-shrink-0"></span>
                                        <span class="text-navy-700">{{ message.name }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-navy-500">{{ message.email }}</td>
                                <td class="px-6 py-4 text-navy-700">{{ message.subject || '(Không có tiêu đề)' }}</td>
                                <td class="px-6 py-4 text-navy-500">{{ formatDate(message.created_at) }}</td>
                                <td class="px-6 py-4 text-center">
                                    <span
                                        class="px-2.5 py-1 rounded-full text-xs font-semibold"
                                        :class="message.seen ? 'bg-navy-100 text-navy-500' : 'bg-gold-100 text-gold-700'"
                                    >
                                        {{ message.seen ? 'Đã đọc' : 'Chưa đọc' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right" @click.stop>
                                    <button @click="deleteMessage(message)" class="p-2 rounded-lg text-navy-400 hover:text-red-500 hover:bg-red-50 transition-colors" title="Xoá">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </td>
                            </tr>
                            <!-- Expanded Content -->
                            <tr v-if="expandedId === message.id">
                                <td colspan="6" class="px-6 py-4 bg-navy-50/30">
                                    <div class="max-w-3xl">
                                        <div class="flex items-center gap-4 mb-3 text-xs text-navy-400">
                                            <span>Từ: <strong class="text-navy-600">{{ message.name }}</strong></span>
                                            <span>Email: <strong class="text-navy-600">{{ message.email }}</strong></span>
                                            <span v-if="message.phone">SĐT: <strong class="text-navy-600">{{ message.phone }}</strong></span>
                                        </div>
                                        <div class="bg-white rounded-lg p-4 border border-navy-100">
                                            <p class="text-navy-700 whitespace-pre-wrap text-sm leading-relaxed">{{ message.content || message.message || '(Không có nội dung)' }}</p>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </template>
                        <tr v-if="!messages.data.length">
                            <td colspan="6" class="px-6 py-12 text-center text-navy-400">Chưa có tin nhắn nào</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div v-if="messages.last_page > 1" class="px-6 py-4 border-t border-navy-100 flex items-center justify-between">
                <p class="text-sm text-navy-400">Hiển thị {{ messages.from }}–{{ messages.to }} / {{ messages.total }}</p>
                <div class="flex items-center gap-1">
                    <template v-for="link in messages.links" :key="link.label">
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
