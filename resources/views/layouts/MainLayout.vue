<script>
import { usePage } from "@inertiajs/vue3"
import AuthLayout from './AuthLayout.vue'
import GuestLayout from './GuestLayout.vue'

export default {
    components: {
        AuthLayout,
        GuestLayout
    },

    methods: {

    },

    computed: {
        currentUser: () => usePage().props.current_user,
        isAuthenticated() {
            return ![null, undefined].includes(this.currentUser?.data.current_division);
        },
    },
}
</script>

<template>
    <component :is="isAuthenticated ? 'AuthLayout' : 'GuestLayout'">
        <slot />
    </component>
</template>
