<script setup>
import { computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    status: Number,
});

const descriptions = {
    403: 'Bạn không có quyền truy cập trang này.',
    404: 'Trang bạn tìm kiếm không tồn tại.',
    500: 'Đã xảy ra lỗi máy chủ.',
    503: 'Hệ thống đang bảo trì, vui lòng quay lại sau.',
};

const title = computed(() => {
    return `${props.status}`;
});

const description = computed(() => {
    return descriptions[props.status] || 'Đã xảy ra lỗi.';
});
</script>

<template>
    <Head>
        <title>{{ title }}</title>
    </Head>

    <div class="min-h-screen bg-gray-50 flex items-center justify-center px-4">
        <div class="text-center">
            <h1 class="text-8xl font-bold text-navy-600 font-display">{{ status }}</h1>
            <p class="mt-4 text-xl text-navy-400">{{ description }}</p>
            <Link href="/" class="mt-8 inline-block btn-gold text-sm tracking-widest">
                Về trang chủ
            </Link>
        </div>
    </div>
</template>
