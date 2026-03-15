<script setup>
import { ref, watch } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
    bookings: Object,
    filters: {
        type: Object,
        default: () => ({ search: '', status: '', date_from: '', date_to: '' }),
    },
});

const search = ref(props.filters.search || '');
const status = ref(props.filters.status || '');
const dateFrom = ref(props.filters.date_from || '');
const dateTo = ref(props.filters.date_to || '');

let debounceTimer = null;

function applyFilters() {
    router.get('/admin/bookings', {
        search: search.value || undefined,
        status: status.value || undefined,
        date_from: dateFrom.value || undefined,
        date_to: dateTo.value || undefined,
    }, {
        preserveState: true,
        replace: true,
    });
}

watch(search, () => {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(applyFilters, 400);
});

watch([status, dateFrom, dateTo], applyFilters);

function formatPrice(price) {
    if (!price) return '0đ';
    return new Intl.NumberFormat('vi-VN').format(price) + 'đ';
}

const statusMap = {
    pending: { label: 'Chờ xử lý', class: 'bg-yellow-100 text-yellow-700' },
    confirmed: { label: 'Đã xác nhận', class: 'bg-green-100 text-green-700' },
    cancelled: { label: 'Đã huỷ', class: 'bg-red-100 text-red-700' },
    completed: { label: 'Hoàn thành', class: 'bg-blue-100 text-blue-700' },
};

function getStatusInfo(s) {
    return statusMap[s] || { label: s, class: 'bg-gray-100 text-gray-700' };
}
</script>

<template>
    <Head title="Quản lý booking" />

    <AdminLayout>
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-2xl font-display font-bold text-navy-700">Quản lý booking</h1>
            <p class="text-navy-400 text-sm mt-1">{{ bookings.total }} booking trong hệ thống</p>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-xl shadow-sm p-4 mb-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <input
                        v-model="search"
                        type="text"
                        placeholder="Tìm mã booking, tên khách..."
                        class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500"
                    />
                </div>
                <div>
                    <select
                        v-model="status"
                        class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500"
                    >
                        <option value="">Tất cả trạng thái</option>
                        <option value="pending">Chờ xử lý</option>
                        <option value="confirmed">Đã xác nhận</option>
                        <option value="cancelled">Đã huỷ</option>
                        <option value="completed">Hoàn thành</option>
                    </select>
                </div>
                <div>
                    <input
                        v-model="dateFrom"
                        type="date"
                        class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500"
                        placeholder="Từ ngày"
                    />
                </div>
                <div>
                    <input
                        v-model="dateTo"
                        type="date"
                        class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500"
                        placeholder="Đến ngày"
                    />
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-navy-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-navy-500 uppercase">Mã booking</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-navy-500 uppercase">Khách hàng</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-navy-500 uppercase">Phòng</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-navy-500 uppercase">Check-in</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-navy-500 uppercase">Check-out</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-navy-500 uppercase">Trạng thái</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-navy-500 uppercase">Tổng tiền</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-navy-500 uppercase">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-navy-50">
                        <tr v-for="booking in bookings.data" :key="booking.id" class="hover:bg-navy-50/50 transition-colors">
                            <td class="px-6 py-4 font-mono font-bold text-navy-600">{{ booking.booking_code }}</td>
                            <td class="px-6 py-4">
                                <div class="font-medium text-navy-700">{{ booking.guest_name }}</div>
                                <div class="text-xs text-navy-400">{{ booking.guest_phone }}</div>
                            </td>
                            <td class="px-6 py-4 text-navy-500">{{ booking.room?.name_vi || '—' }}</td>
                            <td class="px-6 py-4 text-navy-500">{{ booking.check_in }}</td>
                            <td class="px-6 py-4 text-navy-500">{{ booking.check_out }}</td>
                            <td class="px-6 py-4">
                                <span
                                    class="px-2.5 py-1 rounded-full text-xs font-semibold"
                                    :class="getStatusInfo(booking.booking_status).class"
                                >
                                    {{ getStatusInfo(booking.booking_status).label }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right font-semibold text-navy-700">{{ formatPrice(booking.detail?.total_pay) }}</td>
                            <td class="px-6 py-4 text-right">
                                <Link :href="`/admin/bookings/${booking.id}`" class="p-2 rounded-lg text-navy-400 hover:text-gold-500 hover:bg-gold-50 transition-colors inline-block" title="Xem chi tiết">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </Link>
                            </td>
                        </tr>
                        <tr v-if="!bookings.data.length">
                            <td colspan="8" class="px-6 py-12 text-center text-navy-400">Không tìm thấy booking nào</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div v-if="bookings.last_page > 1" class="px-6 py-4 border-t border-navy-100 flex items-center justify-between">
                <p class="text-sm text-navy-400">
                    Hiển thị {{ bookings.from }}–{{ bookings.to }} / {{ bookings.total }}
                </p>
                <div class="flex items-center gap-1">
                    <template v-for="link in bookings.links" :key="link.label">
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
