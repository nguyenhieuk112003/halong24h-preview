<script setup>
import { ref, watch } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { usePrice } from '@/Composables/usePrice';

const { formatPrice } = usePrice();

const props = defineProps({
    rooms: Object,
    filters: {
        type: Object,
        default: () => ({ search: '', property_type: '', status: '' }),
    },
    propertyTypes: { type: Array, default: () => [] },
});

const search = ref(props.filters.search || '');
const propertyType = ref(props.filters.property_type || '');
const status = ref(props.filters.status || '');

let debounceTimer = null;

function applyFilters() {
    router.get('/admin/rooms', {
        search: search.value || undefined,
        property_type: propertyType.value || undefined,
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

watch([propertyType, status], applyFilters);

function toggleStatus(room) {
    router.patch(`/admin/rooms/${room.slug}/toggle-status`, {}, {
        preserveScroll: true,
    });
}

function deleteRoom(room) {
    if (confirm(`Xoá phòng "${room.name?.vi || room.name}"? Hành động này không thể hoàn tác.`)) {
        router.delete(`/admin/rooms/${room.slug}`, { preserveScroll: true });
    }
}

</script>

<template>
    <Head title="Quản lý phòng" />

    <AdminLayout>
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8 gap-4">
            <div>
                <h1 class="text-2xl font-display font-bold text-navy-700">Quản lý phòng</h1>
                <p class="text-navy-400 text-sm mt-1">{{ rooms.total }} phòng trong hệ thống</p>
            </div>
            <Link href="/admin/rooms/create" class="btn-gold inline-flex items-center gap-2 px-5 py-2.5 rounded-lg font-semibold text-sm transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Thêm phòng
            </Link>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-xl shadow-sm p-4 mb-6">
            <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                <!-- Search -->
                <div class="relative flex-1 max-w-xs">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-navy-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input
                        v-model="search"
                        type="text"
                        placeholder="Tìm tên phòng..."
                        class="w-full pl-9 pr-4 py-2 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500"
                    />
                </div>

                <div class="h-6 w-px bg-navy-200 hidden sm:block"></div>

                <!-- Property Type chips -->
                <div class="flex items-center gap-1.5">
                    <button
                        @click="propertyType = ''"
                        class="px-3 py-1.5 rounded-full text-xs font-medium transition-all"
                        :class="propertyType === '' ? 'bg-gold-500 text-white shadow-sm' : 'bg-navy-50 text-navy-500 hover:bg-navy-100'"
                    >Tất cả</button>
                    <button
                        v-for="pt in propertyTypes"
                        :key="pt.id"
                        @click="propertyType = propertyType === String(pt.id) ? '' : String(pt.id)"
                        class="px-3 py-1.5 rounded-full text-xs font-medium transition-all"
                        :class="propertyType === String(pt.id) ? 'bg-gold-500 text-white shadow-sm' : 'bg-navy-50 text-navy-500 hover:bg-navy-100'"
                    >{{ pt.name?.vi || pt.name }}</button>
                </div>

                <div class="h-6 w-px bg-navy-200 hidden sm:block"></div>

                <!-- Status chips -->
                <div class="flex items-center gap-1.5">
                    <button
                        @click="status = ''"
                        class="px-3 py-1.5 rounded-full text-xs font-medium transition-all"
                        :class="status === '' ? 'bg-navy-700 text-white shadow-sm' : 'bg-navy-50 text-navy-500 hover:bg-navy-100'"
                    >Tất cả</button>
                    <button
                        @click="status = status === '1' ? '' : '1'"
                        class="px-3 py-1.5 rounded-full text-xs font-medium transition-all inline-flex items-center gap-1"
                        :class="status === '1' ? 'bg-green-500 text-white shadow-sm' : 'bg-navy-50 text-navy-500 hover:bg-navy-100'"
                    >
                        <span class="w-1.5 h-1.5 rounded-full" :class="status === '1' ? 'bg-green-200' : 'bg-green-400'"></span>
                        Hoạt động
                    </button>
                    <button
                        @click="status = status === '0' ? '' : '0'"
                        class="px-3 py-1.5 rounded-full text-xs font-medium transition-all inline-flex items-center gap-1"
                        :class="status === '0' ? 'bg-navy-400 text-white shadow-sm' : 'bg-navy-50 text-navy-500 hover:bg-navy-100'"
                    >
                        <span class="w-1.5 h-1.5 rounded-full" :class="status === '0' ? 'bg-navy-200' : 'bg-navy-300'"></span>
                        Ẩn
                    </button>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-navy-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-navy-500 uppercase">Ảnh</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-navy-500 uppercase">Tên phòng</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-navy-500 uppercase">Toà nhà</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-navy-500 uppercase">Loại</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-navy-500 uppercase">Giá</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold text-navy-500 uppercase">Trạng thái</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold text-navy-500 uppercase">Bookings</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-navy-500 uppercase">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-navy-50">
                        <tr v-for="room in rooms.data" :key="room.id" class="hover:bg-navy-50/50 transition-colors">
                            <td class="px-6 py-4">
                                <img
                                    v-if="room.images && room.images.length"
                                    :src="(room.images.find(i => i.is_thumb) || room.images[0]).image"
                                    :alt="room.name?.vi || room.name"
                                    class="w-16 h-12 rounded-lg object-cover"
                                />
                                <div v-else class="w-16 h-12 rounded-lg bg-navy-100 flex items-center justify-center">
                                    <svg class="w-6 h-6 text-navy-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-semibold text-navy-700">{{ room.name?.vi || room.name }}</div>
                                <div class="text-xs text-navy-400 mt-0.5">{{ room.name?.en }}</div>
                            </td>
                            <td class="px-6 py-4 text-navy-500">{{ room.building?.name?.vi || room.building?.name || '—' }}</td>
                            <td class="px-6 py-4 text-navy-500">{{ room.property_type?.name?.vi || room.property_type?.name || '—' }}</td>
                            <td class="px-6 py-4 font-semibold text-navy-700">{{ formatPrice(room.price) }}</td>
                            <td class="px-6 py-4 text-center">
                                <button @click="toggleStatus(room)" class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors" :class="room.status ? 'bg-green-500' : 'bg-navy-200'">
                                    <span class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform" :class="room.status ? 'translate-x-6' : 'translate-x-1'"></span>
                                </button>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-navy-100 text-navy-600 text-xs font-bold">
                                    {{ room.bookings_count || 0 }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <Link :href="`/admin/rooms/${room.slug}/edit`" class="p-2 rounded-lg text-navy-400 hover:text-gold-500 hover:bg-gold-50 transition-colors" title="Sửa">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </Link>
                                    <button @click="deleteRoom(room)" class="p-2 rounded-lg text-navy-400 hover:text-red-500 hover:bg-red-50 transition-colors" title="Xoá">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!rooms.data.length">
                            <td colspan="8" class="px-6 py-12 text-center text-navy-400">Không tìm thấy phòng nào</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div v-if="rooms.last_page > 1" class="px-6 py-4 border-t border-navy-100 flex items-center justify-between">
                <p class="text-sm text-navy-400">
                    Hiển thị {{ rooms.from }}–{{ rooms.to }} / {{ rooms.total }}
                </p>
                <div class="flex items-center gap-1">
                    <template v-for="link in rooms.links" :key="link.label">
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
