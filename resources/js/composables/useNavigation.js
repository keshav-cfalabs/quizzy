import { router } from '@inertiajs/vue3';

export function useNavigation() {
    const goBack = () => {
        if (window.history.length > 1) {
            window.history.back();
        } else {
            router.visit('/admin/dashboard');
        }
    };

    const navigateTo = (url) => {
        router.visit(url);
    };

    return {
        goBack,
        navigateTo
    };
}