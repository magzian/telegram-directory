import { usePage } from '@inertiajs/vue3';

export const useDirectoryAnalytics = () => {
    const page = usePage();

    const track = (eventType, payload = {}) => {
        if (page.props.directory?.analyticsConsent !== 'granted') return;

        void fetch(route('directory.analytics.store'), {
            method: 'POST', credentials: 'same-origin',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '' },
            body: JSON.stringify({ event_type: eventType, ...payload }),
        });
    };

    return { track };
};
