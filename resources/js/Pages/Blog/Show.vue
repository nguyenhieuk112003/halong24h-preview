<script setup>
import { ref, computed, onMounted } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { useLocale } from '@/Composables/useLocale';
import { usePrice } from '@/Composables/usePrice';
import { useImage } from '@/Composables/useImage';

const { t } = useLocale();
const { formatPrice } = usePrice();
const { getRoomThumb, resolveImage, placeholder } = useImage();

const props = defineProps({
    post: Object,
    relatedPosts: { type: Array, default: () => [] },
    suggestedRooms: { type: Array, default: () => [] },
    suggestedCruises: { type: Array, default: () => [] },
    suggestedServices: { type: Array, default: () => [] },
});

const currentUrl = ref('');
onMounted(() => {
    currentUrl.value = window.location.href;
});

function tl(field) {
    if (!field) return '';
    if (typeof field === 'string') return field;
    if (typeof field === 'object') return field.vi || field.en || '';
    return String(field);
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

function roomImage(room) {
    return getRoomThumb(room);
}

function roomName(room) {
    return room.name_vi || tl(room.name) || 'Phòng';
}

function cruiseName(cruise) {
    return tl(cruise.name) || cruise.name_vi || 'Du thuyền';
}

function serviceName(service) {
    return tl(service.name) || service.name_vi || 'Dịch vụ';
}

const postTitle = computed(() => tl(props.post?.title) || '');
const postExcerpt = computed(() => tl(props.post?.excerpt) || '');
const postContent = computed(() => tl(props.post?.content) || '');
const postSeoTitle = computed(() => tl(props.post?.seo_title) || postTitle.value);
const postSeoDesc = computed(() => tl(props.post?.seo_description) || postExcerpt.value);
const postViews = computed(() => (props.post?.views || 0).toLocaleString());
</script>

<template>
    <Head>
        <title>{{ postSeoTitle }} - HaLong24h</title>
        <meta name="description" :content="postSeoDesc" />
        <meta name="keywords" :content="tl(post?.seo_keywords)" />
        <meta property="og:title" :content="postSeoTitle" />
        <meta property="og:description" :content="postSeoDesc" />
        <meta property="og:image" :content="post?.featured_image" />
        <meta property="og:type" content="article" />
    </Head>

    <GuestLayout>
        <!-- ========================================
             HERO BANNER
             ======================================== -->
        <section class="relative h-72 md:h-[420px] flex items-end overflow-hidden">
            <div class="absolute inset-0">
                <img
                    :src="post?.featured_image || 'https://images.unsplash.com/photo-1573790387438-4da905039392?w=1920&q=80'"
                    :alt="postTitle"
                    class="w-full h-full object-cover"
                />
                <div class="absolute inset-0 bg-gradient-to-t from-navy-900/90 via-navy-900/50 to-navy-900/10"></div>
            </div>
            <div class="relative z-10 max-w-4xl mx-auto px-4 pb-10 md:pb-14 w-full">
                <!-- Breadcrumb -->
                <div class="flex items-center gap-3 mb-5">
                    <Link href="/blog" class="text-white/60 hover:text-white text-sm flex items-center gap-1 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        Blog
                    </Link>
                    <span class="text-white/30">/</span>
                    <span v-if="post?.category" class="px-3 py-1 rounded-full bg-gold-500 text-white text-xs font-semibold">
                        {{ tl(post.category.name) }}
                    </span>
                </div>

                <!-- Title -->
                <h1 class="font-display text-3xl md:text-4xl lg:text-5xl font-bold text-white leading-tight mb-5">
                    {{ postTitle }}
                </h1>

                <!-- Meta info -->
                <div class="flex flex-wrap items-center gap-x-5 gap-y-2 text-white/60 text-sm">
                    <span v-if="post?.author_name" class="flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        {{ post.author_name }}
                    </span>
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        {{ formatDate(post?.published_at) }}
                    </span>
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ readingTime(post?.content) }} {{ t('min_read') }}
                    </span>
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        {{ postViews }} {{ t('views') }}
                    </span>
                </div>
            </div>
        </section>

        <!-- ========================================
             TABLE OF CONTENTS (auto generated from h2)
             ======================================== -->

        <!-- ========================================
             ARTICLE CONTENT
             ======================================== -->
        <article class="py-12 md:py-16 px-4">
            <div class="max-w-4xl mx-auto">
                <!-- Excerpt -->
                <div v-if="postExcerpt" class="text-lg md:text-xl text-navy-500 leading-relaxed mb-10 pb-10 border-b border-navy-100 italic">
                    {{ postExcerpt }}
                </div>

                <!-- Content -->
                <div
                    class="prose prose-lg prose-navy max-w-none
                        prose-headings:font-display prose-headings:text-navy-700
                        prose-h2:text-2xl prose-h2:mt-12 prose-h2:mb-5 prose-h2:pb-3 prose-h2:border-b prose-h2:border-navy-100
                        prose-h3:text-xl prose-h3:mt-8 prose-h3:mb-3
                        prose-p:text-navy-500 prose-p:leading-relaxed prose-p:mb-4
                        prose-a:text-gold-600 prose-a:no-underline hover:prose-a:underline
                        prose-img:rounded-xl prose-img:shadow-lg
                        prose-blockquote:border-l-4 prose-blockquote:border-gold-500 prose-blockquote:bg-gold-50/50 prose-blockquote:rounded-r-xl prose-blockquote:py-3 prose-blockquote:px-6 prose-blockquote:not-italic prose-blockquote:text-navy-600
                        prose-strong:text-navy-700
                        prose-ul:text-navy-500 prose-ol:text-navy-500
                        prose-li:marker:text-gold-500 prose-li:mb-2"
                    v-html="postContent"
                ></div>

                <!-- Tags -->
                <div v-if="post?.tags?.length" class="mt-12 pt-8 border-t border-navy-100">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-sm text-navy-500 font-semibold mr-1">Tags:</span>
                        <Link
                            v-for="tag in post.tags"
                            :key="tag.id"
                            :href="`/blog?tag=${tag.slug}`"
                            class="px-4 py-1.5 rounded-full bg-navy-50 text-navy-600 text-sm font-medium hover:bg-gold-50 hover:text-gold-600 transition-colors"
                        >
                            #{{ tl(tag.name) }}
                        </Link>
                    </div>
                </div>

                <!-- Share Buttons -->
                <div class="mt-8 pt-8 border-t border-navy-100">
                    <div class="flex items-center gap-4">
                        <span class="text-sm text-navy-500 font-semibold">{{ t('share') }}:</span>
                        <a
                            v-if="currentUrl"
                            :href="`https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(currentUrl)}`"
                            target="_blank"
                            rel="noopener"
                            class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 hover:bg-blue-600 hover:text-white transition-all"
                            title="Facebook"
                        >
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                        <a
                            v-if="currentUrl"
                            :href="`https://twitter.com/intent/tweet?url=${encodeURIComponent(currentUrl)}&text=${encodeURIComponent(postTitle)}`"
                            target="_blank"
                            rel="noopener"
                            class="w-10 h-10 rounded-full bg-sky-100 flex items-center justify-center text-sky-600 hover:bg-sky-600 hover:text-white transition-all"
                            title="Twitter"
                        >
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                        </a>
                        <a
                            href="https://zalo.me/0325992001"
                            target="_blank"
                            rel="noopener"
                            class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-blue-500 hover:bg-blue-500 hover:text-white transition-all"
                            title="Zalo"
                        >
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm5.894 8.221l-1.97 6.53c-.145.489-.523.6-.907.373l-2.836-2.09-1.37 1.316c-.15.15-.278.278-.57.278l.204-2.89 5.263-4.756c.228-.204-.05-.318-.356-.114l-6.505 4.098-2.8-.876c-.607-.19-.618-.607.128-.9l10.937-4.217c.505-.19.95.114.782.848z"/></svg>
                        </a>
                    </div>
                </div>
            </div>
        </article>

        <!-- ========================================
             SUGGESTED ROOMS
             ======================================== -->
        <section v-if="suggestedRooms && suggestedRooms.length" class="py-16 px-4 bg-cream-50">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-10">
                    <div class="divider-diamond mb-4">
                        <span class="text-gold-500 text-2xl">&#9830;</span>
                    </div>
                    <h2 class="font-display text-2xl md:text-3xl font-bold text-navy-600">{{ t('suggested_rooms') }}</h2>
                    <p class="text-navy-400 mt-2 max-w-xl mx-auto">{{ t('suggested_rooms_desc') }}</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <Link
                        v-for="room in suggestedRooms"
                        :key="room.id"
                        :href="`/rooms/${room.slug}`"
                        class="group bg-white rounded-2xl overflow-hidden shadow-luxury hover:shadow-luxury-hover hover:-translate-y-1 transition-all duration-500"
                    >
                        <div class="h-48 overflow-hidden">
                            <img
                                :src="roomImage(room)"
                                :alt="roomName(room)"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                            />
                        </div>
                        <div class="p-5">
                            <h3 class="font-display text-lg font-bold text-navy-700 group-hover:text-gold-600 transition-colors mb-2">
                                {{ roomName(room) }}
                            </h3>
                            <div class="flex items-center justify-between">
                                <span class="text-gold-600 font-bold text-lg">{{ formatPrice(room.price_per_night) }}</span>
                                <span class="text-navy-400 text-xs">/{{ t('night') }}</span>
                            </div>
                        </div>
                    </Link>
                </div>
                <div class="text-center mt-8">
                    <Link href="/rooms" class="btn-navy text-sm tracking-widest">
                        {{ t('view_all_rooms') }}
                    </Link>
                </div>
            </div>
        </section>

        <!-- ========================================
             SUGGESTED CRUISES
             ======================================== -->
        <section v-if="suggestedCruises && suggestedCruises.length" class="py-16 px-4">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-10">
                    <div class="divider-diamond mb-4">
                        <span class="text-gold-500 text-2xl">&#9830;</span>
                    </div>
                    <h2 class="font-display text-2xl md:text-3xl font-bold text-navy-600">{{ t('suggested_cruises') }}</h2>
                    <p class="text-navy-400 mt-2 max-w-xl mx-auto">{{ t('suggested_cruises_desc') }}</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <Link
                        v-for="cruise in suggestedCruises"
                        :key="cruise.id"
                        :href="`/cruises/${cruise.slug}`"
                        class="group bg-white rounded-2xl overflow-hidden shadow-luxury hover:shadow-luxury-hover hover:-translate-y-1 transition-all duration-500"
                    >
                        <div class="h-48 overflow-hidden">
                            <img
                                :src="cruise.featured_image || 'https://images.unsplash.com/photo-1569263979104-865ab7cd8d13?w=400&q=80'"
                                :alt="cruiseName(cruise)"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                            />
                        </div>
                        <div class="p-5">
                            <h3 class="font-display text-lg font-bold text-navy-700 group-hover:text-gold-600 transition-colors mb-2">
                                {{ cruiseName(cruise) }}
                            </h3>
                            <div class="flex items-center justify-between">
                                <span class="text-gold-600 font-bold text-lg">{{ formatPrice(cruise.price_per_person) }}</span>
                                <span class="text-navy-400 text-xs">/{{ t('person') }}</span>
                            </div>
                        </div>
                    </Link>
                </div>
                <div class="text-center mt-8">
                    <Link href="/cruises" class="btn-navy text-sm tracking-widest">
                        {{ t('view_all_cruises') }}
                    </Link>
                </div>
            </div>
        </section>

        <!-- ========================================
             SUGGESTED SERVICES / COMBOS
             ======================================== -->
        <section v-if="suggestedServices && suggestedServices.length" class="py-16 px-4 bg-navy-500">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-10">
                    <div class="divider-diamond mb-4">
                        <span class="text-gold-400 text-2xl">&#9830;</span>
                    </div>
                    <h2 class="font-display text-2xl md:text-3xl font-bold text-white">{{ t('suggested_combos') }}</h2>
                    <p class="text-white/60 mt-2 max-w-xl mx-auto">{{ t('suggested_combos_desc') }}</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <Link
                        v-for="svc in suggestedServices"
                        :key="svc.id"
                        href="/services"
                        class="group bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-6 hover:bg-white/10 transition-all duration-300"
                    >
                        <h3 class="font-display text-lg font-bold text-white group-hover:text-gold-400 transition-colors mb-2">
                            {{ serviceName(svc) }}
                        </h3>
                        <p class="text-white/50 text-sm line-clamp-2 mb-4">{{ tl(svc.desc) }}</p>
                        <div class="flex items-center justify-between">
                            <span class="text-gold-400 font-bold text-lg">{{ formatPrice(svc.price_adult) }}</span>
                            <span class="text-white/40 text-xs">{{ t('per_person') }}</span>
                        </div>
                    </Link>
                </div>
                <div class="text-center mt-8">
                    <Link href="/services" class="btn-gold text-sm tracking-widest">
                        {{ t('view_all_services') }}
                    </Link>
                </div>
            </div>
        </section>

        <!-- ========================================
             RELATED POSTS
             ======================================== -->
        <section v-if="relatedPosts && relatedPosts.length" class="py-16 px-4 bg-cream-50">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-10">
                    <div class="divider-diamond mb-4">
                        <span class="text-gold-500 text-2xl">&#9830;</span>
                    </div>
                    <h2 class="font-display text-2xl md:text-3xl font-bold text-navy-600">{{ t('related_posts') }}</h2>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <Link
                        v-for="rp in relatedPosts"
                        :key="rp.id"
                        :href="`/blog/${rp.slug}`"
                        class="group"
                    >
                        <div class="bg-white rounded-2xl overflow-hidden shadow-luxury hover:shadow-luxury-hover hover:-translate-y-1 transition-all duration-500">
                            <div class="h-48 overflow-hidden">
                                <img
                                    :src="rp.featured_image || 'https://images.unsplash.com/photo-1573790387438-4da905039392?w=600&q=80'"
                                    :alt="tl(rp.title)"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                                />
                            </div>
                            <div class="p-5">
                                <div class="flex items-center gap-2 mb-2">
                                    <span v-if="rp.category" class="px-2.5 py-0.5 rounded-full bg-gold-100 text-gold-700 text-xs font-medium">
                                        {{ tl(rp.category.name) }}
                                    </span>
                                    <span class="text-xs text-navy-400">{{ formatDate(rp.published_at) }}</span>
                                </div>
                                <h3 class="font-display text-base font-bold text-navy-700 group-hover:text-gold-600 transition-colors line-clamp-2">
                                    {{ tl(rp.title) }}
                                </h3>
                            </div>
                        </div>
                    </Link>
                </div>
            </div>
        </section>

        <!-- ========================================
             CTA — CONTACT
             ======================================== -->
        <section class="py-16 px-4 bg-navy-700">
            <div class="max-w-4xl mx-auto text-center">
                <h2 class="font-display text-2xl md:text-3xl font-bold text-white mb-4">
                    {{ t('about_cta_title') }}
                </h2>
                <p class="text-white/60 mb-8 max-w-2xl mx-auto">
                    {{ t('about_cta_desc') }}
                </p>
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                    <Link href="/rooms" class="btn-gold text-sm tracking-widest">
                        {{ t('explore_rooms') }}
                    </Link>
                    <a href="tel:0325992001" class="border border-white/30 text-white px-8 py-3 rounded text-sm tracking-widest uppercase font-semibold hover:bg-white/10 transition-all duration-300 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        0325 992 001
                    </a>
                </div>
            </div>
        </section>
    </GuestLayout>
</template>
