<script setup>
import { ref, watch } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { useLocale } from '@/Composables/useLocale';

const { t } = useLocale();

const props = defineProps({
    posts: Object,
    featuredPosts: Array,
    categories: Array,
    filters: Object,
});

const searchQuery = ref(props.filters?.search || '');
let debounceTimer;

function applySearch() {
    router.get('/blog', {
        search: searchQuery.value || undefined,
        category: props.filters?.category || undefined,
    }, { preserveState: true, replace: true });
}

watch(searchQuery, () => {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(applySearch, 500);
});

function tl(field) {
    if (!field) return '';
    if (typeof field === 'string') return field;
    return field.vi || field.en || '';
}

function formatDate(date) {
    if (!date) return '';
    return new Date(date).toLocaleDateString('vi-VN', { day: '2-digit', month: 'long', year: 'numeric' });
}

function readingTime(content) {
    const text = tl(content) || '';
    const words = text.replace(/<[^>]*>/g, '').split(/\s+/).length;
    return Math.max(1, Math.ceil(words / 200));
}
</script>

<template>
    <Head>
        <title>{{ t('blog_page_title') }} - HaLong24h</title>
        <meta name="description" :content="t('blog_page_desc')" />
    </Head>

    <GuestLayout>
        <!-- ========================================
             HERO
             ======================================== -->
        <section class="relative h-80 md:h-[480px] flex items-center justify-center overflow-hidden">
            <div class="absolute inset-0">
                <img
                    src="https://images.unsplash.com/photo-1528127269322-539801943592?w=1920&q=80"
                    alt="Ha Long Bay Blog"
                    class="w-full h-full object-cover"
                />
                <div class="absolute inset-0 bg-gradient-to-b from-navy-900/50 via-navy-900/40 to-navy-900/70"></div>
            </div>
            <div class="relative z-10 text-center max-w-4xl mx-auto px-4">
                <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm border border-white/20 rounded-full px-5 py-2 mb-6">
                    <span class="w-2 h-2 rounded-full bg-gold-400 animate-pulse"></span>
                    <span class="text-white/90 text-sm tracking-widest uppercase">Blog</span>
                </div>
                <h1 class="font-display text-4xl md:text-6xl lg:text-7xl font-bold text-white leading-tight mb-4">
                    {{ t('blog_hero_title') }}
                </h1>
                <p class="text-white/70 text-lg md:text-xl max-w-2xl mx-auto">
                    {{ t('blog_hero_subtitle') }}
                </p>

                <!-- Search -->
                <div class="mt-8 max-w-xl mx-auto">
                    <div class="relative">
                        <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-navy-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <input
                            v-model="searchQuery"
                            type="text"
                            :placeholder="t('blog_search_placeholder')"
                            class="w-full pl-12 pr-4 py-4 rounded-full bg-white/95 backdrop-blur border-0 text-navy-700 placeholder-navy-400 focus:outline-none focus:ring-2 focus:ring-gold-500 shadow-lg"
                        />
                    </div>
                </div>
            </div>
        </section>

        <!-- ========================================
             FEATURED POSTS
             ======================================== -->
        <section v-if="featuredPosts.length && !filters?.search && !filters?.category" class="py-16 px-4">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-12">
                    <div class="divider-diamond mb-4">
                        <span class="text-gold-500 text-2xl">&#9830;</span>
                    </div>
                    <h2 class="font-display text-3xl font-bold text-navy-600">{{ t('featured_posts') }}</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <Link
                        v-for="post in featuredPosts"
                        :key="post.id"
                        :href="`/blog/${post.slug}`"
                        class="group"
                    >
                        <div class="bg-white rounded-2xl overflow-hidden shadow-luxury hover:shadow-luxury-hover hover:-translate-y-2 transition-all duration-500">
                            <div class="relative h-52 overflow-hidden">
                                <img
                                    :src="post.featured_image || 'https://images.unsplash.com/photo-1573790387438-4da905039392?w=600&q=80'"
                                    :alt="tl(post.title)"
                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                                />
                                <div class="absolute top-3 left-3">
                                    <span v-if="post.category" class="px-3 py-1 rounded-full bg-gold-500 text-white text-xs font-semibold">
                                        {{ tl(post.category.name) }}
                                    </span>
                                </div>
                                <div class="absolute top-3 right-3">
                                    <span class="px-2 py-1 rounded-full bg-white/90 text-navy-600 text-xs font-medium flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        {{ post.views.toLocaleString() }}
                                    </span>
                                </div>
                            </div>
                            <div class="p-6">
                                <div class="flex items-center gap-3 text-xs text-navy-400 mb-3">
                                    <span>{{ formatDate(post.published_at) }}</span>
                                    <span class="w-1 h-1 rounded-full bg-navy-300"></span>
                                    <span>{{ readingTime(post.content) }} {{ t('min_read') }}</span>
                                </div>
                                <h3 class="font-display text-lg font-bold text-navy-700 group-hover:text-gold-600 transition-colors line-clamp-2 mb-2">
                                    {{ tl(post.title) }}
                                </h3>
                                <p class="text-navy-400 text-sm line-clamp-2">
                                    {{ tl(post.excerpt) }}
                                </p>
                            </div>
                        </div>
                    </Link>
                </div>
            </div>
        </section>

        <!-- ========================================
             CATEGORIES + ALL POSTS
             ======================================== -->
        <section class="py-16 px-4 bg-cream-50">
            <div class="max-w-6xl mx-auto">
                <!-- Category Filters -->
                <div class="flex flex-wrap items-center justify-center gap-3 mb-12">
                    <Link
                        href="/blog"
                        class="px-5 py-2 rounded-full text-sm font-medium transition-all"
                        :class="!filters?.category
                            ? 'bg-gold-500 text-white shadow-md'
                            : 'bg-white text-navy-500 hover:bg-gold-50 hover:text-gold-600 shadow-sm'"
                    >
                        {{ t('all_posts') }}
                    </Link>
                    <Link
                        v-for="cat in categories"
                        :key="cat.id"
                        :href="`/blog?category=${cat.slug}`"
                        class="px-5 py-2 rounded-full text-sm font-medium transition-all"
                        :class="filters?.category === cat.slug
                            ? 'bg-gold-500 text-white shadow-md'
                            : 'bg-white text-navy-500 hover:bg-gold-50 hover:text-gold-600 shadow-sm'"
                    >
                        {{ tl(cat.name) }}
                        <span class="ml-1 text-xs opacity-60">({{ cat.posts_count }})</span>
                    </Link>
                </div>

                <!-- Posts Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <Link
                        v-for="post in posts.data"
                        :key="post.id"
                        :href="`/blog/${post.slug}`"
                        class="group"
                    >
                        <article class="bg-white rounded-2xl overflow-hidden shadow-luxury hover:shadow-luxury-hover hover:-translate-y-1 transition-all duration-500 h-full flex flex-col">
                            <div class="relative h-48 overflow-hidden">
                                <img
                                    :src="post.featured_image || 'https://images.unsplash.com/photo-1573790387438-4da905039392?w=600&q=80'"
                                    :alt="tl(post.title)"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                                />
                                <div class="absolute top-3 left-3">
                                    <span v-if="post.category" class="px-3 py-1 rounded-full bg-navy-700/80 text-white text-xs font-medium backdrop-blur-sm">
                                        {{ tl(post.category.name) }}
                                    </span>
                                </div>
                            </div>
                            <div class="p-6 flex-1 flex flex-col">
                                <div class="flex items-center gap-3 text-xs text-navy-400 mb-3">
                                    <span>{{ formatDate(post.published_at) }}</span>
                                    <span class="w-1 h-1 rounded-full bg-navy-300"></span>
                                    <span>{{ readingTime(post.content) }} {{ t('min_read') }}</span>
                                    <span class="w-1 h-1 rounded-full bg-navy-300"></span>
                                    <span class="flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        {{ post.views.toLocaleString() }}
                                    </span>
                                </div>
                                <h3 class="font-display text-lg font-bold text-navy-700 group-hover:text-gold-600 transition-colors line-clamp-2 mb-2">
                                    {{ tl(post.title) }}
                                </h3>
                                <p class="text-navy-400 text-sm line-clamp-3 flex-1">
                                    {{ tl(post.excerpt) }}
                                </p>
                                <!-- Tags -->
                                <div v-if="post.tags?.length" class="flex flex-wrap gap-1.5 mt-4">
                                    <span
                                        v-for="tag in post.tags.slice(0, 3)"
                                        :key="tag.id"
                                        class="px-2 py-0.5 rounded bg-navy-50 text-navy-500 text-xs"
                                    >
                                        #{{ tl(tag.name) }}
                                    </span>
                                </div>
                            </div>
                        </article>
                    </Link>
                </div>

                <!-- Empty State -->
                <div v-if="!posts.data.length" class="text-center py-20">
                    <svg class="w-16 h-16 mx-auto text-navy-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                    <p class="text-navy-400 text-lg">{{ t('no_posts_found') }}</p>
                </div>

                <!-- Pagination -->
                <div v-if="posts.last_page > 1" class="flex justify-center mt-12">
                    <div class="flex gap-2">
                        <Link
                            v-for="link in posts.links"
                            :key="link.label"
                            :href="link.url || '#'"
                            class="px-4 py-2 rounded-lg text-sm font-medium transition-colors"
                            :class="link.active
                                ? 'bg-gold-500 text-white shadow-md'
                                : link.url
                                    ? 'bg-white text-navy-500 hover:bg-gold-50 shadow-sm'
                                    : 'text-navy-300 cursor-not-allowed'"
                            v-html="link.label"
                        />
                    </div>
                </div>
            </div>
        </section>
    </GuestLayout>
</template>
