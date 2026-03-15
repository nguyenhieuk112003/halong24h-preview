import { usePage, router } from '@inertiajs/vue3';
import { computed } from 'vue';

export function useLocale() {
    const page = usePage();

    const locale = computed(() => page.props.locale);
    const translations = computed(() => page.props.translations || {});

    function t(key, replacements = {}) {
        let translation = translations.value[key] || key;

        Object.keys(replacements).forEach((k) => {
            translation = translation.replace(`:${k}`, replacements[k]);
        });

        return translation;
    }

    function switchLocale(newLocale) {
        const url = new URL(window.location.href);
        url.searchParams.set('lang', newLocale);
        router.get(url.pathname + url.search, {}, { preserveState: true });
    }

    const isVi = computed(() => locale.value === 'vi');

    return { locale, t, switchLocale, isVi };
}
