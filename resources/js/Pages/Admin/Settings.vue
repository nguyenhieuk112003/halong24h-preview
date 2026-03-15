<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
    settings: {
        type: Object,
        default: () => ({}),
    },
});

const form = useForm({
    site_title: props.settings.site_title || '',
    site_about_vi: props.settings.site_about_vi || '',
    site_about_en: props.settings.site_about_en || '',
    phone: props.settings.phone || '',
    email: props.settings.email || '',
    address: props.settings.address || '',
    zalo_link: props.settings.zalo_link || '',
});

function submit() {
    form.put('/admin/settings');
}
</script>

<template>
    <Head title="Cài đặt hệ thống" />

    <AdminLayout>
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-2xl font-display font-bold text-navy-700">Cài đặt hệ thống</h1>
            <p class="text-navy-400 text-sm mt-1">Cấu hình thông tin website</p>
        </div>

        <form @submit.prevent="submit" class="max-w-3xl">
            <!-- General -->
            <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                <h3 class="text-lg font-display font-bold text-navy-700 mb-6">Thông tin chung</h3>

                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Tiêu đề website</label>
                        <input v-model="form.site_title" type="text" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                        <p v-if="form.errors.site_title" class="mt-1 text-xs text-red-500">{{ form.errors.site_title }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Giới thiệu website (Tiếng Việt)</label>
                        <textarea v-model="form.site_about_vi" rows="4" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Giới thiệu website (English)</label>
                        <textarea v-model="form.site_about_en" rows="4" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500"></textarea>
                    </div>
                </div>
            </div>

            <!-- Contact -->
            <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                <h3 class="text-lg font-display font-bold text-navy-700 mb-6">Thông tin liên hệ</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Số điện thoại</label>
                        <input v-model="form.phone" type="text" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Email</label>
                        <input v-model="form.email" type="email" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-navy-600 mb-1">Địa chỉ</label>
                        <input v-model="form.address" type="text" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-navy-600 mb-1">Zalo Link</label>
                        <input v-model="form.zalo_link" type="text" placeholder="https://zalo.me/..." class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                    </div>
                </div>
            </div>

            <!-- Submit -->
            <div class="flex items-center justify-between">
                <div>
                    <p v-if="form.recentlySuccessful" class="text-sm text-green-600 font-medium">Đã lưu thành công!</p>
                </div>
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="btn-gold px-8 py-2.5 rounded-lg font-semibold text-sm transition-all disabled:opacity-50"
                >
                    {{ form.processing ? 'Đang lưu...' : 'Lưu cài đặt' }}
                </button>
            </div>
        </form>
    </AdminLayout>
</template>
