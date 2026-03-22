import { ref } from 'vue';
import { router } from '@inertiajs/vue3';

export function useTranslate() {
    const translating = ref(false);

    /**
     * Translate multiple fields at once from one locale to another.
     * @param {Object} form - Inertia useForm instance
     * @param {string[]} fieldKeys - Array of field names (e.g., ['name', 'description'])
     * @param {string} from - Source locale ('vi' or 'en')
     * @param {string} to - Target locale ('vi' or 'en')
     */
    async function translateFields(form, fieldKeys, from, to) {
        const fields = [];
        for (const key of fieldKeys) {
            const text = form[key]?.[from];
            if (text && text.trim()) {
                fields.push({ key, text });
            }
        }

        if (fields.length === 0) return;

        translating.value = true;

        try {
            const response = await fetch('/admin/translate/batch', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                },
                body: JSON.stringify({ fields, from, to }),
            });

            if (response.ok) {
                const data = await response.json();
                if (data.translations) {
                    for (const [key, translated] of Object.entries(data.translations)) {
                        if (form[key] && typeof form[key] === 'object') {
                            form[key][to] = translated;
                        }
                    }
                }
            }
        } catch (e) {
            console.error('Translation error:', e);
        } finally {
            translating.value = false;
        }
    }

    return { translating, translateFields };
}
