<script setup>
import { ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { usePrice } from '@/Composables/usePrice';

const { formatPrice } = usePrice();

const props = defineProps({
    booking: Object,
});

const showCancelConfirm = ref(false);

const statusMap = {
    pending: { label: 'Chờ xử lý', class: 'bg-yellow-100 text-yellow-700' },
    confirmed: { label: 'Đã xác nhận', class: 'bg-green-100 text-green-700' },
    cancelled: { label: 'Đã huỷ', class: 'bg-red-100 text-red-700' },
    completed: { label: 'Hoàn thành', class: 'bg-blue-100 text-blue-700' },
};

function getStatusInfo(s) {
    return statusMap[s] || { label: s, class: 'bg-gray-100 text-gray-700' };
}

function confirmBooking() {
    router.patch(`/admin/bookings/${props.booking.id}/confirm`, {}, {
        preserveScroll: true,
    });
}

function cancelBooking() {
    router.patch(`/admin/bookings/${props.booking.id}/cancel`, {}, {
        preserveScroll: true,
        onSuccess: () => { showCancelConfirm.value = false; },
    });
}

const paymentStatusMap = {
    pending: { label: 'Chờ thanh toán', class: 'text-yellow-600' },
    paid: { label: 'Đã thanh toán', class: 'text-green-600' },
    refunded: { label: 'Đã hoàn tiền', class: 'text-red-600' },
    failed: { label: 'Thất bại', class: 'text-red-600' },
};
</script>

<template>
    <Head :title="`Booking #${booking.booking_code}`" />

    <AdminLayout>
        <!-- Header -->
        <div class="flex items-center justify-between mb-8">
            <div>
                <div class="flex items-center gap-2 text-sm text-navy-400 mb-1">
                    <Link href="/admin/bookings" class="hover:text-gold-500 transition-colors">Booking</Link>
                    <span>/</span>
                    <span class="text-navy-600">#{{ booking.booking_code }}</span>
                </div>
                <div class="flex items-center gap-3">
                    <h1 class="text-2xl font-display font-bold text-navy-700">Booking #{{ booking.booking_code }}</h1>
                    <span
                        class="px-3 py-1 rounded-full text-xs font-semibold"
                        :class="getStatusInfo(booking.booking_status).class"
                    >
                        {{ getStatusInfo(booking.booking_status).label }}
                    </span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left: Booking Info -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Guest Info -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-display font-bold text-navy-700 mb-4">Thông tin khách hàng</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="text-xs text-navy-400 uppercase font-semibold">Họ tên</label>
                            <p class="text-navy-700 font-medium mt-0.5">{{ booking.guest_name }}</p>
                        </div>
                        <div>
                            <label class="text-xs text-navy-400 uppercase font-semibold">Số điện thoại</label>
                            <p class="text-navy-700 font-medium mt-0.5">{{ booking.guest_phone || '—' }}</p>
                        </div>
                        <div>
                            <label class="text-xs text-navy-400 uppercase font-semibold">Email</label>
                            <p class="text-navy-700 font-medium mt-0.5">{{ booking.guest_email || '—' }}</p>
                        </div>
                        <div>
                            <label class="text-xs text-navy-400 uppercase font-semibold">Ghi chú</label>
                            <p class="text-navy-700 font-medium mt-0.5">{{ booking.note || '—' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Room Info -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-display font-bold text-navy-700 mb-4">Thông tin phòng</h3>
                    <div class="flex items-start gap-4">
                        <img
                            v-if="booking.room?.thumbnail"
                            :src="booking.room.thumbnail"
                            class="w-24 h-18 rounded-lg object-cover flex-shrink-0"
                        />
                        <div class="flex-1">
                            <h4 class="font-semibold text-navy-700">{{ booking.room?.name?.vi || booking.room?.name }}</h4>
                            <p class="text-sm text-navy-400 mt-1">{{ booking.room?.property_type?.name?.vi || booking.room?.property_type?.name }}</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-4 pt-4 border-t border-navy-100">
                        <div>
                            <label class="text-xs text-navy-400 uppercase font-semibold">Check-in</label>
                            <p class="text-navy-700 font-medium mt-0.5">{{ booking.check_in }}</p>
                        </div>
                        <div>
                            <label class="text-xs text-navy-400 uppercase font-semibold">Check-out</label>
                            <p class="text-navy-700 font-medium mt-0.5">{{ booking.check_out }}</p>
                        </div>
                        <div>
                            <label class="text-xs text-navy-400 uppercase font-semibold">Số đêm</label>
                            <p class="text-navy-700 font-medium mt-0.5">{{ booking.detail?.nights || '—' }}</p>
                        </div>
                        <div>
                            <label class="text-xs text-navy-400 uppercase font-semibold">Số khách</label>
                            <p class="text-navy-700 font-medium mt-0.5">{{ booking.detail?.adults || 0 }} NL, {{ booking.detail?.children || 0 }} TE</p>
                        </div>
                    </div>
                </div>

                <!-- Pricing Breakdown -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-display font-bold text-navy-700 mb-4">Chi tiết thanh toán</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between text-sm">
                            <span class="text-navy-500">Giá phòng / đêm</span>
                            <span class="text-navy-700 font-medium">{{ formatPrice(booking.detail?.room_price) }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-navy-500">Số đêm</span>
                            <span class="text-navy-700 font-medium">x {{ booking.detail?.nights || 0 }}</span>
                        </div>
                        <div v-if="booking.detail?.extra_fee" class="flex justify-between text-sm">
                            <span class="text-navy-500">Phụ thu</span>
                            <span class="text-navy-700 font-medium">{{ formatPrice(booking.detail.extra_fee) }}</span>
                        </div>
                        <div v-if="booking.detail?.service_fee" class="flex justify-between text-sm">
                            <span class="text-navy-500">Dịch vụ thêm</span>
                            <span class="text-navy-700 font-medium">{{ formatPrice(booking.detail.service_fee) }}</span>
                        </div>
                        <div v-if="booking.detail?.discount" class="flex justify-between text-sm">
                            <span class="text-navy-500">Giảm giá</span>
                            <span class="text-green-600 font-medium">-{{ formatPrice(booking.detail.discount) }}</span>
                        </div>
                        <div class="border-t border-navy-100 pt-3 flex justify-between">
                            <span class="font-semibold text-navy-700">Tổng cộng</span>
                            <span class="text-lg font-bold text-gold-600">{{ formatPrice(booking.detail?.total_pay) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Payment History -->
                <div v-if="booking.payments?.length" class="bg-white rounded-xl shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-navy-100">
                        <h3 class="font-display text-lg font-bold text-navy-700">Lịch sử thanh toán</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-navy-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-navy-500 uppercase">Phương thức</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-navy-500 uppercase">Mã giao dịch</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-navy-500 uppercase">Số tiền</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-navy-500 uppercase">Trạng thái</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-navy-500 uppercase">Ngày</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-navy-50">
                                <tr v-for="payment in booking.payments" :key="payment.id" class="hover:bg-navy-50/50">
                                    <td class="px-6 py-4 text-navy-700 font-medium">{{ payment.method }}</td>
                                    <td class="px-6 py-4 font-mono text-navy-500 text-xs">{{ payment.transaction_id || '—' }}</td>
                                    <td class="px-6 py-4 font-semibold text-navy-700">{{ formatPrice(payment.amount) }}</td>
                                    <td class="px-6 py-4">
                                        <span :class="paymentStatusMap[payment.status]?.class || 'text-gray-600'" class="text-xs font-semibold">
                                            {{ paymentStatusMap[payment.status]?.label || payment.status }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-navy-500">{{ payment.created_at }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Right: Actions -->
            <div class="space-y-6">
                <!-- Actions Card -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-display font-bold text-navy-700 mb-4">Thao tác</h3>
                    <div class="space-y-3">
                        <button
                            v-if="booking.booking_status === 'pending'"
                            @click="confirmBooking"
                            class="w-full btn-gold px-4 py-2.5 rounded-lg font-semibold text-sm transition-all flex items-center justify-center gap-2"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Xác nhận booking
                        </button>
                        <button
                            v-if="booking.booking_status === 'pending' || booking.booking_status === 'confirmed'"
                            @click="showCancelConfirm = true"
                            class="w-full px-4 py-2.5 rounded-lg font-semibold text-sm transition-all border border-red-200 text-red-600 hover:bg-red-50 flex items-center justify-center gap-2"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            Huỷ booking
                        </button>
                        <Link
                            href="/admin/bookings"
                            class="w-full px-4 py-2.5 rounded-lg font-semibold text-sm transition-all border border-navy-200 text-navy-600 hover:bg-navy-50 flex items-center justify-center gap-2"
                        >
                            Quay lại danh sách
                        </Link>
                    </div>
                </div>

                <!-- Timeline -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-display font-bold text-navy-700 mb-4">Thông tin thêm</h3>
                    <div class="space-y-3 text-sm">
                        <div>
                            <label class="text-xs text-navy-400 uppercase font-semibold">Ngày tạo</label>
                            <p class="text-navy-700 mt-0.5">{{ booking.created_at }}</p>
                        </div>
                        <div>
                            <label class="text-xs text-navy-400 uppercase font-semibold">Cập nhật lần cuối</label>
                            <p class="text-navy-700 mt-0.5">{{ booking.updated_at }}</p>
                        </div>
                        <div v-if="booking.user">
                            <label class="text-xs text-navy-400 uppercase font-semibold">Tài khoản</label>
                            <p class="text-navy-700 mt-0.5">{{ booking.user.name }} ({{ booking.user.email }})</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cancel Confirmation Modal -->
        <div v-if="showCancelConfirm" class="fixed inset-0 z-50 flex items-center justify-center">
            <div class="absolute inset-0 bg-black/50" @click="showCancelConfirm = false"></div>
            <div class="relative bg-white rounded-xl shadow-xl p-6 max-w-md w-full mx-4">
                <h3 class="text-lg font-display font-bold text-navy-700 mb-2">Xác nhận huỷ booking</h3>
                <p class="text-sm text-navy-500 mb-6">
                    Bạn có chắc muốn huỷ booking <strong>#{{ booking.booking_code }}</strong>?
                    Hành động này không thể hoàn tác.
                </p>
                <div class="flex items-center justify-end gap-3">
                    <button @click="showCancelConfirm = false" class="px-4 py-2 text-sm font-medium text-navy-500 hover:text-navy-700 transition-colors">
                        Đóng
                    </button>
                    <button @click="cancelBooking" class="px-4 py-2 bg-red-600 text-white rounded-lg text-sm font-semibold hover:bg-red-700 transition-colors">
                        Huỷ booking
                    </button>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
