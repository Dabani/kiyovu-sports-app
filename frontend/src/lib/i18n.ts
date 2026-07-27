import i18n from 'i18next';
import { initReactI18next } from 'react-i18next';
import HttpBackend from 'i18next-http-backend';

// Translation strings are served from the backend `translations` table via
// GET /api/translations/{lang} (added in Bundle 1), keeping every dropdown
// and label DB-driven and editable by Super Admin without a redeploy.
i18n
  .use(HttpBackend)
  .use(initReactI18next)
  .init({
    fallbackLng: 'en',
    supportedLngs: ['en', 'fr', 'rw'],
    backend: {
      loadPath: '/api/translations/{{lng}}',
    },
    interpolation: {
      escapeValue: false,
    },
  });

export default i18n;
