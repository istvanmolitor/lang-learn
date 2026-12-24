import { usePage } from '@inertiajs/vue3';
import type { ComputedRef } from 'vue';
import { computed } from 'vue';
import type { User } from '@/types';

export type UseAuthReturn = {
    user: ComputedRef<User>;
    isAdmin: ComputedRef<boolean>;
};

export function useAuth(): UseAuthReturn {
    const page = usePage();

    return {
        user: computed(() => page.props.auth.user),
        isAdmin: computed(() => page.props.auth.user.is_admin),
    };
}
