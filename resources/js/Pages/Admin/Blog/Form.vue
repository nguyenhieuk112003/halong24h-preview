<script setup>
import { ref, computed, watch } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { useTranslate } from '@/Composables/useTranslate';

const props = defineProps({
    post: Object,
    categories: Array,
});

const isEdit = computed(() => !!props.post);
const { translating, translateFields } = useTranslate();

const locales = [
    { key: 'vi', label: 'Tiếng Việt' },
    { key: 'en', label: 'English' },
];
const activeLang = ref('vi');
const showSeo = ref(false);
const tagInput = ref('');

function tr(field, fallback = '') {
    const val = props.post?.[field];
    if (!val) return { vi: fallback, en: fallback };
    if (typeof val === 'object') return { vi: val.vi || fallback, en: val.en || fallback };
    return { vi: val, en: fallback };
}

const form = useForm({
    title: tr('title'),
    slug: props.post?.slug || '',
    blog_category_id: props.post?.blog_category_id || '',
    excerpt: tr('excerpt'),
    content: tr('content'),
    featured_image: props.post?.featured_image || '',
    seo_title: tr('seo_title'),
    seo_description: tr('seo_description'),
    seo_keywords: tr('seo_keywords'),
    is_featured: props.post?.is_featured || false,
    is_published: props.post?.is_published || false,
    published_at: props.post?.published_at ? props.post.published_at.substring(0, 16) : '',
    author_name: props.post?.author_name || '',
    tags: props.post?.tags?.map(t => {
        const n = t.name;
        return typeof n === 'object' ? (n.vi || n.en || '') : n;
    }) || [],
});

// Auto-generate slug from title
watch(() => form.title.vi, (val) => {
    if (!isEdit.value && val) {
        form.slug = val
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/đ/g, 'd').replace(/Đ/g, 'D')
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-')
            .trim();
    }
});

function addTag() {
    const tag = tagInput.value.trim();
    if (tag && !form.tags.includes(tag)) {
        form.tags.push(tag);
    }
    tagInput.value = '';
}

function removeTag(index) {
    form.tags.splice(index, 1);
}

function submit() {
    if (isEdit.value) {
        form.put(`/admin/blog/${props.post.slug}`);
    } else {
        form.post('/admin/blog');
    }
}

function getTranslation(field) {
    if (!field) return '';
    if (typeof field === 'string') return field;
    return field.vi || field.en || '';
}
</script>

<template>
    <Head :title="isEdit ? 'Sửa bài viết' : 'Tạo bài viết mới'" />
    <AdminLayout>
        <div class="max-w-5xl mx-auto space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <Link href="/admin/blog" class="text-navy-400 hover:text-navy-600 text-sm flex items-center gap-1 mb-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        Quay lại
                    </Link>
                    <h1 class="text-2xl font-bold text-navy-700">
                        {{ isEdit ? 'Sửa bài viết' : 'Tạo bài viết mới' }}
                    </h1>
                </div>
                <div class="flex gap-3">
                    <button
                        @click="form.is_published = false; submit()"
                        :disabled="form.processing"
                        class="px-4 py-2 text-sm font-medium text-navy-600 bg-white border border-navy-200 rounded-lg hover:bg-navy-50 transition-colors disabled:opacity-50"
                    >
                        Lưu nháp
                    </button>
                    <button
                        @click="form.is_published = true; form.published_at = form.published_at || new Date().toISOString().substring(0,16); submit()"
                        :disabled="form.processing"
                        class="btn-gold text-sm"
                    >
                        {{ isEdit ? 'Cập nhật & Xuất bản' : 'Xuất bản' }}
                    </button>
                </div>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <!-- Language Tabs -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex gap-2">
                            <button
                                v-for="locale in locales"
                                :key="locale.key"
                                type="button"
                                @click="activeLang = locale.key"
                                class="px-4 py-2 rounded-lg text-sm font-medium transition-colors"
                                :class="activeLang === locale.key
                                    ? 'bg-gold-500 text-white'
                                    : 'bg-navy-100 text-navy-500 hover:bg-navy-200'"
                            >
                                {{ locale.label }}
                            </button>
                        </div>
                        <button
                            type="button"
                            @click="translateFields(form, ['title', 'excerpt', 'content', 'seo_title', 'seo_description', 'seo_keywords'], 'vi', activeLang)"
                            :disabled="translating || activeLang === 'vi'"
                            class="text-xs text-gold-600 hover:text-gold-700 disabled:opacity-40 flex items-center gap-1"
                        >
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/></svg>
                            {{ translating ? 'Đang dịch...' : 'Tự động dịch' }}
                        </button>
                    </div>

                    <!-- Title -->
                    <div class="mb-4">
                        <label class="block text-xs font-semibold text-navy-500 uppercase tracking-wider mb-2">
                            Tiêu đề bài viết *
                        </label>
                        <input
                            v-for="locale in locales"
                            :key="'title-' + locale.key"
                            v-show="activeLang === locale.key"
                            v-model="form.title[locale.key]"
                            type="text"
                            :placeholder="`Tiêu đề (${locale.label})`"
                            class="w-full px-4 py-3 rounded-lg border border-navy-200 text-base focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500"
                        />
                        <div v-if="form.errors['title.vi']" class="text-red-500 text-xs mt-1">{{ form.errors['title.vi'] }}</div>
                    </div>

                    <!-- Slug -->
                    <div class="mb-4">
                        <label class="block text-xs font-semibold text-navy-500 uppercase tracking-wider mb-2">Slug (URL)</label>
                        <div class="flex items-center gap-2">
                            <span class="text-navy-400 text-sm">/blog/</span>
                            <input
                                v-model="form.slug"
                                type="text"
                                placeholder="tieu-de-bai-viet"
                                class="flex-1 px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500"
                            />
                        </div>
                        <div v-if="form.errors.slug" class="text-red-500 text-xs mt-1">{{ form.errors.slug }}</div>
                    </div>

                    <!-- Excerpt -->
                    <div class="mb-4">
                        <label class="block text-xs font-semibold text-navy-500 uppercase tracking-wider mb-2">Mô tả ngắn</label>
                        <textarea
                            v-for="locale in locales"
                            :key="'excerpt-' + locale.key"
                            v-show="activeLang === locale.key"
                            v-model="form.excerpt[locale.key]"
                            rows="3"
                            :placeholder="`Mô tả ngắn cho bài viết (${locale.label})`"
                            class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500 resize-none"
                        ></textarea>
                    </div>

                    <!-- Content -->
                    <div>
                        <label class="block text-xs font-semibold text-navy-500 uppercase tracking-wider mb-2">
                            Nội dung bài viết *
                        </label>
                        <textarea
                            v-for="locale in locales"
                            :key="'content-' + locale.key"
                            v-show="activeLang === locale.key"
                            v-model="form.content[locale.key]"
                            rows="20"
                            :placeholder="`Viết nội dung bài viết ở đây... Hỗ trợ HTML (${locale.label})`"
                            class="w-full px-4 py-3 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500 resize-y font-mono"
                        ></textarea>
                        <p class="text-navy-400 text-xs mt-1">Hỗ trợ HTML: &lt;h2&gt;, &lt;h3&gt;, &lt;p&gt;, &lt;ul&gt;, &lt;ol&gt;, &lt;img&gt;, &lt;a&gt;, &lt;blockquote&gt;, &lt;strong&gt;, &lt;em&gt;</p>
                        <div v-if="form.errors['content.vi']" class="text-red-500 text-xs mt-1">{{ form.errors['content.vi'] }}</div>
                    </div>
                </div>

                <!-- Settings -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Left Column -->
                    <div class="space-y-6">
                        <!-- Category & Meta -->
                        <div class="bg-white rounded-xl shadow-sm p-6">
                            <h3 class="text-sm font-bold text-navy-700 uppercase tracking-wider mb-4">Phân loại</h3>

                            <div class="mb-4">
                                <label class="block text-xs font-semibold text-navy-500 uppercase tracking-wider mb-2">Danh mục</label>
                                <select
                                    v-model="form.blog_category_id"
                                    class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500"
                                >
                                    <option value="">Không có danh mục</option>
                                    <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                                        {{ getTranslation(cat.name) }}
                                    </option>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="block text-xs font-semibold text-navy-500 uppercase tracking-wider mb-2">Tags</label>
                                <div class="flex flex-wrap gap-2 mb-2">
                                    <span
                                        v-for="(tag, i) in form.tags"
                                        :key="i"
                                        class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-navy-100 text-navy-600 text-xs font-medium"
                                    >
                                        {{ tag }}
                                        <button type="button" @click="removeTag(i)" class="text-navy-400 hover:text-red-500">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        </button>
                                    </span>
                                </div>
                                <div class="flex gap-2">
                                    <input
                                        v-model="tagInput"
                                        @keydown.enter.prevent="addTag"
                                        type="text"
                                        placeholder="Nhập tag rồi nhấn Enter"
                                        class="flex-1 px-3 py-2 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500"
                                    />
                                    <button type="button" @click="addTag" class="px-3 py-2 bg-navy-100 text-navy-600 rounded-lg text-sm hover:bg-navy-200">Thêm</button>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="block text-xs font-semibold text-navy-500 uppercase tracking-wider mb-2">Tác giả</label>
                                <input
                                    v-model="form.author_name"
                                    type="text"
                                    placeholder="Tên tác giả"
                                    class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500"
                                />
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-navy-500 uppercase tracking-wider mb-2">Ngày xuất bản</label>
                                <input
                                    v-model="form.published_at"
                                    type="datetime-local"
                                    class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500"
                                />
                            </div>
                        </div>

                        <!-- Featured Image -->
                        <div class="bg-white rounded-xl shadow-sm p-6">
                            <h3 class="text-sm font-bold text-navy-700 uppercase tracking-wider mb-4">Ảnh đại diện</h3>
                            <input
                                v-model="form.featured_image"
                                type="text"
                                placeholder="URL ảnh đại diện"
                                class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500"
                            />
                            <div v-if="form.featured_image" class="mt-3 rounded-lg overflow-hidden">
                                <img :src="form.featured_image" class="w-full h-48 object-cover rounded-lg" />
                            </div>
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="space-y-6">
                        <!-- Publish Settings -->
                        <div class="bg-white rounded-xl shadow-sm p-6">
                            <h3 class="text-sm font-bold text-navy-700 uppercase tracking-wider mb-4">Cài đặt</h3>

                            <label class="flex items-center gap-3 mb-4 cursor-pointer">
                                <input type="checkbox" v-model="form.is_featured" class="w-4 h-4 text-gold-500 rounded border-navy-300 focus:ring-gold-500" />
                                <span class="text-sm text-navy-600">Bài viết nổi bật</span>
                            </label>

                            <label class="flex items-center gap-3 cursor-pointer">
                                <input type="checkbox" v-model="form.is_published" class="w-4 h-4 text-gold-500 rounded border-navy-300 focus:ring-gold-500" />
                                <span class="text-sm text-navy-600">Xuất bản ngay</span>
                            </label>
                        </div>

                        <!-- SEO Settings -->
                        <div class="bg-white rounded-xl shadow-sm p-6">
                            <button
                                type="button"
                                @click="showSeo = !showSeo"
                                class="flex items-center justify-between w-full"
                            >
                                <h3 class="text-sm font-bold text-navy-700 uppercase tracking-wider">SEO Settings</h3>
                                <svg
                                    class="w-4 h-4 text-navy-400 transition-transform"
                                    :class="showSeo && 'rotate-180'"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                >
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>

                            <div v-show="showSeo" class="mt-4 space-y-4">
                                <div>
                                    <label class="block text-xs font-semibold text-navy-500 uppercase tracking-wider mb-2">SEO Title</label>
                                    <input
                                        v-for="locale in locales"
                                        :key="'seo-title-' + locale.key"
                                        v-show="activeLang === locale.key"
                                        v-model="form.seo_title[locale.key]"
                                        type="text"
                                        :placeholder="`SEO Title (${locale.label})`"
                                        class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500"
                                    />
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-navy-500 uppercase tracking-wider mb-2">SEO Description</label>
                                    <textarea
                                        v-for="locale in locales"
                                        :key="'seo-desc-' + locale.key"
                                        v-show="activeLang === locale.key"
                                        v-model="form.seo_description[locale.key]"
                                        rows="3"
                                        :placeholder="`Meta description (${locale.label})`"
                                        class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500 resize-none"
                                    ></textarea>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-navy-500 uppercase tracking-wider mb-2">SEO Keywords</label>
                                    <input
                                        v-for="locale in locales"
                                        :key="'seo-kw-' + locale.key"
                                        v-show="activeLang === locale.key"
                                        v-model="form.seo_keywords[locale.key]"
                                        type="text"
                                        :placeholder="`Keywords phân cách bằng dấu phẩy (${locale.label})`"
                                        class="w-full px-4 py-2.5 rounded-lg border border-navy-200 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500"
                                    />
                                </div>

                                <!-- SEO Preview -->
                                <div class="border border-navy-100 rounded-lg p-4 bg-navy-50/50">
                                    <p class="text-xs text-navy-400 uppercase tracking-wider mb-2">Preview Google</p>
                                    <div class="text-blue-700 text-base font-medium truncate">
                                        {{ form.seo_title[activeLang] || form.title[activeLang] || 'Tiêu đề bài viết' }}
                                    </div>
                                    <div class="text-green-700 text-xs mt-0.5">
                                        halong24h.com/blog/{{ form.slug || 'tieu-de-bai-viet' }}
                                    </div>
                                    <div class="text-navy-500 text-xs mt-1 line-clamp-2">
                                        {{ form.seo_description[activeLang] || form.excerpt[activeLang] || 'Mô tả bài viết sẽ hiển thị ở đây...' }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bottom Actions -->
                <div class="flex justify-end gap-3 pb-6">
                    <Link href="/admin/blog" class="px-6 py-2.5 text-sm font-medium text-navy-600 bg-white border border-navy-200 rounded-lg hover:bg-navy-50">
                        Huỷ
                    </Link>
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="btn-gold text-sm disabled:opacity-50"
                    >
                        {{ isEdit ? 'Cập nhật' : 'Tạo bài viết' }}
                    </button>
                </div>
            </form>
        </div>
    </AdminLayout>
</template>
