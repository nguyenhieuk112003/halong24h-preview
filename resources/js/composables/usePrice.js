import { useLocale } from './useLocale';

export function usePrice() {
    const { isVi } = useLocale();

    function formatPrice(amount) {
        if (!amount && amount !== 0) return '';

        // Handle VND string format like "3.375.000"
        const num = typeof amount === 'string' ? Number(amount.replace(/\./g, '')) : Number(amount);
        if (isVi.value) {
            return new Intl.NumberFormat('vi-VN').format(num) + 'đ';
        }
        return new Intl.NumberFormat('en-US', {
            style: 'currency',
            currency: 'VND',
            maximumFractionDigits: 0,
        }).format(num);
    }

    function formatPriceShort(amount) {
        const num = Number(amount);
        if (num >= 1000000) {
            return (num / 1000000).toFixed(1).replace('.0', '') + 'tr';
        }
        if (num >= 1000) {
            return (num / 1000).toFixed(0) + 'k';
        }
        return formatPrice(num);
    }

    return { formatPrice, formatPriceShort };
}
