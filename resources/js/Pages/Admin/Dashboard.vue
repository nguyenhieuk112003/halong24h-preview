<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { usePrice } from '@/Composables/usePrice';

const { formatPrice } = usePrice();

const props = defineProps({
    stats: {
        type: Object,
        default: () => ({
            total_rooms: 0,
            total_bookings: 0,
            total_revenue: 0,
            total_users: 0,
            new_bookings: 0,
            pending_refunds: 0,
            unread_messages: 0,
            new_reviews: 0,
        }),
    },
    recentBookings: { type: Array, default: () => [] },
});

const statCards = [
    { label: 'Tổng phòng', value: props.stats.total_rooms, icon: 'home', color: 'bg-navy-500' },
    { label: 'Tổng booking', value: props.stats.total_bookings, icon: 'calendar', color: 'bg-gold-500' },
    { label: 'Doanh thu', value: formatPrice(props.stats.total_revenue), icon: 'money', color: 'bg-green-500' },
    { label: 'Người dùng', value: props.stats.total_users, icon: 'users', color: 'bg-sea-500' },
];

const alertCards = [
    { label: 'Booking mới', value: props.stats.new_bookings, href: '/admin/bookings/new', color: 'text-orange-500', bg: 'bg-orange-50' },
    { label: 'Chờ hoàn tiền', value: props.stats.pending_refunds, href: '/admin/bookings/refunds', color: 'text-red-500', bg: 'bg-red-50' },
    { label: 'Tin nhắn chưa đọc', value: props.stats.unread_messages, href: '/admin/messages', color: 'text-blue-500', bg: 'bg-blue-50' },
    { label: 'Đánh giá mới', value: props.stats.new_reviews, href: '/admin/reviews', color: 'text-gold-600', bg: 'bg-gold-50' },
];

const statusMap = {
    pending: 'Chờ xử lý',
    confirmed: 'Đã xác nhận',
    cancelled: 'Đã huỷ',
    completed: 'Hoàn thành',
};
</script>

<template>
    <Head title="Admin Dashboard" />

    <AdminLayout>
        <div class="mb-8">
            <h1 class="text-2xl font-display font-bold text-navy-700">Dashboard</h1>
            <p class="text-navy-400 text-sm mt-1">Tổng quan hệ thống HaLong24h</p>
        </div>

        <!-- Stat Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div
                v-for="stat in statCards"
                :key="stat.label"
                class="bg-white rounded-xl p-6 shadow-sm hover:shadow-md transition-shadow"
            >
                <div class="flex items-center justify-between mb-4">
                    <div :class="stat.color" class="w-10 h-10 rounded-lg flex items-center justify-center text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path v-if="stat.icon === 'home'" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            <path v-else-if="stat.icon === 'calendar'" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            <path v-else-if="stat.icon === 'money'" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </div>
                </div>
                <div class="text-2xl font-bold text-navy-700">{{ stat.value }}</div>
                <div class="text-sm text-navy-400 mt-1">{{ stat.label }}</div>
            </div>
        </div>

        <!-- Alert Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <Link
                v-for="alert in alertCards"
                :key="alert.label"
                :href="alert.href"
                class="flex items-center gap-3 p-4 rounded-xl transition-all hover:shadow-md"
                :class="alert.bg"
            >
                <span class="text-2xl font-bold" :class="alert.color">{{ alert.value }}</span>
                <span class="text-xs font-medium text-navy-600">{{ alert.label }}</span>
            </Link>
        </div>

        <!-- Recent Bookings -->
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-navy-100">
                <h3 class="font-display text-lg font-bold text-navy-700">Booking gần đây</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-navy-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-navy-500 uppercase">Mã</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-navy-500 uppercase">Khách</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-navy-500 uppercase">Phòng</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-navy-500 uppercase">Check-in</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-navy-500 uppercase">Trạng thái</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-navy-500 uppercase">Tổng tiền</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-navy-50">
                        <tr v-for="booking in recentBookings" :key="booking.id" class="hover:bg-navy-50/50 transition-colors">
                            <td class="px-6 py-4 font-mono font-bold text-navy-600">{{ booking.booking_code }}</td>
                            <td class="px-6 py-4 text-navy-700">{{ booking.guest_name }}</td>
                            <td class="px-6 py-4 text-navy-500">{{ booking.room?.name?.vi || booking.room?.name }}</td>
                            <td class="px-6 py-4 text-navy-500">{{ booking.check_in }}</td>
                            <td class="px-6 py-4">
                                <span
                                    class="px-2.5 py-1 rounded-full text-xs font-semibold"
                                    :class="{
                                        'bg-yellow-100 text-yellow-700': booking.booking_status === 'pending',
                                        'bg-green-100 text-green-700': booking.booking_status === 'confirmed',
                                        'bg-red-100 text-red-700': booking.booking_status === 'cancelled',
                                        'bg-blue-100 text-blue-700': booking.booking_status === 'completed',
                                    }"
                                >
                                    {{ statusMap[booking.booking_status] || booking.booking_status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 font-semibold text-navy-700">{{ formatPrice(booking.detail?.total_pay) }}</td>
                        </tr>
                        <tr v-if="!recentBookings.length">
                            <td colspan="6" class="px-6 py-12 text-center text-navy-400">Chưa có booking nào</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AdminLayout>
</template>
