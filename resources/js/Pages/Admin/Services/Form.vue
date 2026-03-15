<script setup>
import { computed } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
    service: { type: Object, default: null },
});

const isEdit = computed(() => !!props.service);

const form = useForm({
    name_vi: props.service?.name_vi || '',
    name_en: props.service?.name_en || '',
    slug: props.service?.slug || '',
    desc_vi: props.service?.desc_vi || '',
    desc_en: props.service?.desc_en || '',
    price_adult: props.service?.price_adult || '',
    price_child: props.service?.price_child || '',
    image: props.service?.image || '',
    icon: props.service?.icon || '',
    highlights_vi: props.service?.highlights_vi || '',
    highlights_en: props.service?.highlights_en || '',
    category_vi: props.service?.category_vi || '',
    category_en: props.service?.category_en || '',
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
                    {{ isEdit ? `Sửa: ${service.name_vi}` : 'Thêm dịch vụ mới' }}
                </h1>
            </div>
        </div>

        <form @submit.prevent="submit">
            <!-- Basic Info -->
            <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                <h3 class="text-lg font-display font-bold text-navy-700 mb-6">Thông tin cơ bản</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Tên dịch vụ (Tiếng Việt) <span class="text-red-500">*</span></label>
                        <input v-model="form.name_vi" type="text" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                        <p v-if="form.errors.name_vi" class="mt-1 text-xs text-red-500">{{ form.errors.name_vi }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Tên dịch vụ (English)</label>
                        <input v-model="form.name_en" type="text" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                        <p v-if="form.errors.name_en" class="mt-1 text-xs text-red-500">{{ form.errors.name_en }}</p>
                    </div>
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
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Danh mục (Tiếng Việt)</label>
                        <input v-model="form.category_vi" type="text" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                        <p v-if="form.errors.category_vi" class="mt-1 text-xs text-red-500">{{ form.errors.category_vi }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Danh mục (English)</label>
                        <input v-model="form.category_en" type="text" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500" />
                        <p v-if="form.errors.category_en" class="mt-1 text-xs text-red-500">{{ form.errors.category_en }}</p>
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

            <!-- Description -->
            <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                <h3 class="text-lg font-display font-bold text-navy-700 mb-6">Mô tả</h3>

                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Mô tả (Tiếng Việt)</label>
                        <textarea v-model="form.desc_vi" rows="4" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500"></textarea>
                        <p v-if="form.errors.desc_vi" class="mt-1 text-xs text-red-500">{{ form.errors.desc_vi }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Mô tả (English)</label>
                        <textarea v-model="form.desc_en" rows="4" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500"></textarea>
                        <p v-if="form.errors.desc_en" class="mt-1 text-xs text-red-500">{{ form.errors.desc_en }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Điểm nổi bật (Tiếng Việt)</label>
                        <textarea v-model="form.highlights_vi" rows="3" placeholder="Mỗi dòng một điểm nổi bật" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500"></textarea>
                        <p v-if="form.errors.highlights_vi" class="mt-1 text-xs text-red-500">{{ form.errors.highlights_vi }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-navy-600 mb-1">Điểm nổi bật (English)</label>
                        <textarea v-model="form.highlights_en" rows="3" placeholder="One highlight per line" class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500"></textarea>
                        <p v-if="form.errors.highlights_en" class="mt-1 text-xs text-red-500">{{ form.errors.highlights_en }}</p>
                    </div>
                </div>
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
