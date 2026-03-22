<script setup>
import { ref } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { useTranslate } from '@/Composables/useTranslate';

const { translating, translateFields } = useTranslate();

const locales = [
    { key: 'vi', label: 'Tiếng Việt', flag: 'VI' },
    { key: 'en', label: 'English', flag: 'EN' },
];
const activeLang = ref('vi');

const props = defineProps({
    settings: {
        type: Object,
        default: () => ({}),
    },
});

const form = useForm({
    site_title: props.settings.site_title || '',
    site_about: { vi: props.settings.site_about?.vi || '', en: props.settings.site_about?.en || '' },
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
                    <!-- Language Tabs for site_about -->
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-2">Giới thiệu website</label>
                        <div class="flex gap-1 mb-3 border-b border-navy-100">
                            <button
                                v-for="locale in locales"
                                :key="locale.key"
                                type="button"
                                @click="activeLang = locale.key"
                                class="px-4 py-2 text-sm font-medium rounded-t-lg transition-colors -mb-px border-b-2"
                                :class="activeLang === locale.key
                                    ? 'border-gold-500 text-gold-600 bg-gold-50/50'
                                    : 'border-transparent text-navy-400 hover:text-navy-600'"
                            >
                                <span class="mr-1.5 text-xs font-bold">{{ locale.flag }}</span>
                                {{ locale.label }}
                            </button>
                            <button
                                v-if="activeLang !== 'vi'"
                                type="button"
                                @click="translateFields(form, ['site_about'], 'vi', activeLang)"
                                :disabled="translating"
                                class="ml-auto px-3 py-1.5 text-xs font-medium rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 transition-colors disabled:opacity-50 inline-flex items-center gap-1.5"
                            >
                                <svg v-if="translating" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                                <svg v-else class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/></svg>
                                {{ translating ? 'Đang dịch...' : 'Dịch tự động từ TV' }}
                            </button>
                        </div>
                        <template v-for="locale in locales" :key="locale.key">
                            <textarea v-show="activeLang === locale.key" v-model="form.site_about[locale.key]" rows="4" :placeholder="`Giới thiệu (${locale.label})`" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500"></textarea>
                        </template>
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
