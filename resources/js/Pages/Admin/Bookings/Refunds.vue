<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
    bookings: Object,
    filters: {
        type: Object,
        default: () => ({ search: '' }),
    },
});

function formatPrice(price) {
    if (!price) return '0đ';
    return new Intl.NumberFormat('vi-VN').format(price) + 'đ';
}

const statusMap = {
    cancelled: { label: 'Đã huỷ', class: 'bg-red-100 text-red-700' },
    refunded: { label: 'Đã hoàn tiền', class: 'bg-orange-100 text-orange-700' },
    pending_refund: { label: 'Chờ hoàn tiền', class: 'bg-yellow-100 text-yellow-700' },
};

function getStatusInfo(s) {
    return statusMap[s] || { label: s, class: 'bg-gray-100 text-gray-700' };
}
</script>

<template>
    <Head title="Booking huỷ / hoàn tiền" />

    <AdminLayout>
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center gap-2 text-sm text-navy-400 mb-1">
                <Link href="/admin/bookings" class="hover:text-gold-500 transition-colors">Booking</Link>
                <span>/</span>
                <span class="text-navy-600">Huỷ / Hoàn tiền</span>
            </div>
            <h1 class="text-2xl font-display font-bold text-navy-700">Booking huỷ / hoàn tiền</h1>
            <p class="text-navy-400 text-sm mt-1">{{ bookings.total }} booking đã huỷ hoặc hoàn tiền</p>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-navy-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-navy-500 uppercase">Mã booking</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-navy-500 uppercase">Khách</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-navy-500 uppercase">Phòng</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-navy-500 uppercase">Ngày huỷ</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-navy-500 uppercase">Tổng tiền</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold text-navy-500 uppercase">Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-navy-50">
                        <tr v-for="booking in bookings.data" :key="booking.id" class="hover:bg-navy-50/50 transition-colors">
                            <td class="px-6 py-4">
                                <Link :href="`/admin/bookings/${booking.id}`" class="font-mono font-bold text-navy-600 hover:text-gold-500 transition-colors">
                                    {{ booking.booking_code }}
                                </Link>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-medium text-navy-700">{{ booking.guest_name }}</div>
                                <div class="text-xs text-navy-400">{{ booking.guest_phone }}</div>
                            </td>
                            <td class="px-6 py-4 text-navy-500">{{ booking.room?.name_vi || '—' }}</td>
                            <td class="px-6 py-4 text-navy-500">{{ booking.cancelled_at || booking.updated_at }}</td>
                            <td class="px-6 py-4 text-right font-semibold text-navy-700">{{ formatPrice(booking.detail?.total_pay) }}</td>
                            <td class="px-6 py-4 text-center">
                                <span
                                    class="px-2.5 py-1 rounded-full text-xs font-semibold"
                                    :class="getStatusInfo(booking.booking_status).class"
                                >
                                    {{ getStatusInfo(booking.booking_status).label }}
                                </span>
                            </td>
                        </tr>
                        <tr v-if="!bookings.data.length">
                            <td colspan="6" class="px-6 py-12 text-center text-navy-400">Không có booking huỷ / hoàn tiền nào</td>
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
