<script setup>
import { ref, computed } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { useTranslate } from '@/Composables/useTranslate';

const { translating, translateFields } = useTranslate();

const props = defineProps({
    service: { type: Object, default: null },
});

const isEdit = computed(() => !!props.service);

const locales = [
    { key: 'vi', label: 'Tiếng Việt', flag: 'VI' },
    { key: 'en', label: 'English', flag: 'EN' },
];
const activeLang = ref('vi');

// Helper: extract translation object from service prop
function tr(field, fallback = '') {
    const val = props.service?.[field];
    if (!val) return { vi: fallback, en: fallback };
    if (typeof val === 'object') return { vi: val.vi || fallback, en: val.en || fallback };
    return { vi: val, en: fallback };
}

const form = useForm({
    name: tr('name'),
    slug: props.service?.slug || '',
    desc: tr('desc'),
    highlights: { vi: props.service?.highlights?.vi || '', en: props.service?.highlights?.en || '' },
    category: tr('category'),
    price_adult: props.service?.price_adult || '',
    price_child: props.service?.price_child || '',
    image: props.service?.image || '',
    icon: props.service?.icon || '',
    rating: props.service?.rating || '',
    review_count: props.service?.review_count || 0,
    is_combo: props.service?.is_combo ?? false,
    is_active: props.service?.is_active ?? true,
    sort_order: props.service?.sort_order || 0,
});

function submit() {
    if (isEdit.value) {
        form.put(`/admin/services/${props.service.slug}`);
    } else {
        form.post('/admin/services');
    }
}
</script>

<template>
    <Head :title="isEdit ? 'Sửa dịch vụ' : 'Thêm dịch vụ'" />

    <AdminLayout>
        <!-- Header -->
        <div class="flex items-center justify-between mb-8">
            <div>
                <div class="flex items-center gap-2 text-sm text-navy-400 mb-1">
                    <Link href="/admin/services" class="hover:text-gold-500 transition-colors">Dịch vụ</Link>
                    <span>/</span>
                    <span class="text-navy-600">{{ isEdit ? 'Sửa' : 'Thêm mới' }}</span>
                </div>
                <h1 class="text-2xl font-display font-bold text-navy-700">
                    {{ isEdit ? `Sửa: ${service.name?.vi || service.name}` : 'Thêm dịch vụ mới' }}
                </h1>
            </div>
        </div>

        <form @submit.prevent="submit">
            <!-- Basic Info -->
            <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                <h3 class="text-lg font-display font-bold text-navy-700 mb-6">Thông tin cơ bản</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Slug</label>
                        <input v-model="form.slug" type="text" placeholder="tu-dong-tao-neu-de-trong" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                        <p v-if="form.errors.slug" class="mt-1 text-xs text-red-500">{{ form.errors.slug }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Icon (emoji)</label>
                        <input v-model="form.icon" type="text" placeholder="🚢" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                        <p v-if="form.errors.icon" class="mt-1 text-xs text-red-500">{{ form.errors.icon }}</p>
                    </div>
                </div>
            </div>

            <!-- Pricing -->
            <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                <h3 class="text-lg font-display font-bold text-navy-700 mb-6">Giá dịch vụ</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Giá người lớn (VNĐ)</label>
                        <input v-model="form.price_adult" type="number" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                        <p v-if="form.errors.price_adult" class="mt-1 text-xs text-red-500">{{ form.errors.price_adult }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Giá trẻ em (VNĐ)</label>
                        <input v-model="form.price_child" type="number" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                        <p v-if="form.errors.price_child" class="mt-1 text-xs text-red-500">{{ form.errors.price_child }}</p>
                    </div>
                </div>
            </div>

            <!-- Multilingual Content (Language Tabs) -->
            <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                <h3 class="text-lg font-display font-bold text-navy-700 mb-6">Nội dung đa ngôn ngữ</h3>

                <!-- Language Tabs -->
                <div class="flex gap-1 mb-6 border-b border-navy-100">
                    <button
                        v-for="locale in locales"
                        :key="locale.key"
                        type="button"
                        @click="activeLang = locale.key"
                        class="px-4 py-2.5 text-sm font-medium rounded-t-lg transition-colors -mb-px border-b-2"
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
                        @click="translateFields(form, ['name', 'category', 'desc', 'highlights'], 'vi', activeLang)"
                        :disabled="translating"
                        class="ml-auto px-3 py-1.5 text-xs font-medium rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 transition-colors disabled:opacity-50 inline-flex items-center gap-1.5"
                    >
                        <svg v-if="translating" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                        <svg v-else class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/></svg>
                        {{ translating ? 'Đang dịch...' : 'Dịch tự động từ TV' }}
                    </button>
                </div>

                <!-- Tab Content -->
                <template v-for="locale in locales" :key="locale.key">
                    <div v-show="activeLang === locale.key" class="space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-navy-600 mb-1">Tên dịch vụ ({{ locale.label }})</label>
                            <input v-model="form.name[locale.key]" type="text" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                            <p v-if="form.errors[`name.${locale.key}`]" class="mt-1 text-xs text-red-500">{{ form.errors[`name.${locale.key}`] }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-navy-600 mb-1">Danh mục ({{ locale.label }})</label>
                            <input v-model="form.category[locale.key]" type="text" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                            <p v-if="form.errors[`category.${locale.key}`]" class="mt-1 text-xs text-red-500">{{ form.errors[`category.${locale.key}`] }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-navy-600 mb-1">Mô tả ({{ locale.label }})</label>
                            <textarea v-model="form.desc[locale.key]" rows="4" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500"></textarea>
                            <p v-if="form.errors[`desc.${locale.key}`]" class="mt-1 text-xs text-red-500">{{ form.errors[`desc.${locale.key}`] }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-navy-600 mb-1">Điểm nổi bật ({{ locale.label }})</label>
                            <textarea v-model="form.highlights[locale.key]" rows="3" :placeholder="locale.key === 'vi' ? 'Mỗi dòng một điểm nổi bật' : 'One highlight per line'" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500"></textarea>
                            <p v-if="form.errors[`highlights.${locale.key}`]" class="mt-1 text-xs text-red-500">{{ form.errors[`highlights.${locale.key}`] }}</p>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Image & Rating -->
            <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                <h3 class="text-lg font-display font-bold text-navy-700 mb-6">Hình ảnh & Đánh giá</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-navy-600 mb-1">URL hình ảnh</label>
                        <input v-model="form.image" type="text" placeholder="https://..." class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                        <p v-if="form.errors.image" class="mt-1 text-xs text-red-500">{{ form.errors.image }}</p>
                        <div v-if="form.image" class="mt-3">
                            <img :src="form.image" alt="Preview" class="w-40 h-28 object-cover rounded-lg border border-navy-200" />
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Đánh giá (0-5)</label>
                        <input v-model="form.rating" type="number" step="0.1" min="0" max="5" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                        <p v-if="form.errors.rating" class="mt-1 text-xs text-red-500">{{ form.errors.rating }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Số lượt đánh giá</label>
                        <input v-model="form.review_count" type="number" min="0" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                        <p v-if="form.errors.review_count" class="mt-1 text-xs text-red-500">{{ form.errors.review_count }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Thứ tự sắp xếp</label>
                        <input v-model="form.sort_order" type="number" min="0" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                        <p v-if="form.errors.sort_order" class="mt-1 text-xs text-red-500">{{ form.errors.sort_order }}</p>
                    </div>
                </div>
            </div>

            <!-- Toggles -->
            <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                <h3 class="text-lg font-display font-bold text-navy-700 mb-6">Tuỳ chọn</h3>

                <div class="flex flex-wrap gap-8">
                    <div class="flex items-center gap-3">
                        <label class="text-sm font-medium text-navy-600">Combo:</label>
                        <button type="button" @click="form.is_combo = !form.is_combo" class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors" :class="form.is_combo ? 'bg-gold-500' : 'bg-navy-200'">
                            <span class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform" :class="form.is_combo ? 'translate-x-6' : 'translate-x-1'"></span>
                        </button>
                        <span class="text-sm text-navy-500">{{ form.is_combo ? 'Là combo' : 'Không phải combo' }}</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <label class="text-sm font-medium text-navy-600">Trạng thái:</label>
                        <button type="button" @click="form.is_active = !form.is_active" class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors" :class="form.is_active ? 'bg-green-500' : 'bg-navy-200'">
                            <span class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform" :class="form.is_active ? 'translate-x-6' : 'translate-x-1'"></span>
                        </button>
                        <span class="text-sm text-navy-500">{{ form.is_active ? 'Hoạt động' : 'Ẩn' }}</span>
                    </div>
                </div>
            </div>

            <!-- Submit -->
            <div class="flex items-center justify-between">
                <Link href="/admin/services" class="px-5 py-2.5 text-sm font-medium text-navy-500 hover:text-navy-700 transition-colors">
                    Huỷ bỏ
                </Link>
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="btn-gold px-8 py-2.5 rounded-lg font-semibold text-sm transition-all disabled:opacity-50"
                >
                    <span v-if="form.processing">Đang lưu...</span>
                    <span v-else>{{ isEdit ? 'Cập nhật' : 'Tạo dịch vụ' }}</span>
                </button>
            </div>
        </form>
    </AdminLayout>
</template>
