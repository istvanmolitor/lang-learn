import { createI18n } from 'vue-i18n';
import hu from '@/lang/hu.json';

export const i18n = createI18n({
    legacy: false,
    locale: 'en',
    fallbackLocale: 'en',
    missingWarn: false,
    fallbackWarn: false,
    messages: {
        en: {},
        hu,
    },
});
