<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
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

function confirmBooking(id) {
    if (confirm('Xác nhận booking này?')) {
        router.patch(`/admin/bookings/${id}/confirm`, {}, { preserveScroll: true });
    }
}

function cancelBooking(id) {
    if (confirm('Huỷ booking này?')) {
        router.patch(`/admin/bookings/${id}/cancel`, {}, { preserveScroll: true });
    }
}
</script>

<template>
    <Head title="Booking mới / chờ xử lý" />

    <AdminLayout>
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center gap-2 text-sm text-navy-400 mb-1">
                <Link href="/admin/bookings" class="hover:text-gold-500 transition-colors">Booking</Link>
                <span>/</span>
                <span class="text-navy-600">Mới / Chờ xử lý</span>
            </div>
            <h1 class="text-2xl font-display font-bold text-navy-700">Booking mới / chờ xử lý</h1>
            <p class="text-navy-400 text-sm mt-1">{{ bookings.total }} booking đang chờ xử lý</p>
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
                            <th class="px-6 py-3 text-right text-xs font-semibold text-navy-500 uppercase">Tổng tiền</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-navy-500 uppercase">Thao tác</th>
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
                            <td class="px-6 py-4 text-navy-500">{{ booking.check_in }}</td>
                            <td class="px-6 py-4 text-navy-500">{{ booking.check_out }}</td>
                            <td class="px-6 py-4 text-right font-semibold text-navy-700">{{ formatPrice(booking.detail?.total_pay) }}</td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button
                                        @click="confirmBooking(booking.id)"
                                        class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-semibold rounded-lg bg-green-100 text-green-700 hover:bg-green-200 transition-colors"
                                    >
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        Xác nhận
                                    </button>
                                    <button
                                        @click="cancelBooking(booking.id)"
                                        class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-semibold rounded-lg bg-red-100 text-red-700 hover:bg-red-200 transition-colors"
                                    >
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        Huỷ
                                    </button>
                                    <Link :href="`/admin/bookings/${booking.id}`" class="p-2 rounded-lg text-navy-400 hover:text-gold-500 hover:bg-gold-50 transition-colors inline-block" title="Xem chi tiết">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </Link>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!bookings.data.length">
                            <td colspan="7" class="px-6 py-12 text-center text-navy-400">Không có booking mới nào</td>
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
