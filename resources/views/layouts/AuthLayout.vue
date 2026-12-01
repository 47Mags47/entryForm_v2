<script>
import { Button, Ico } from '@components'
export default {
    components: {
        Button,
        Ico
    },

    methods: {
        logoutClickHandler(e) {
            router.post(route('auth.user.logout'))
        },
    }
}
</script>

<template>
    <div class="auth-layout">
        <div class="w-full h-[36px] bg-green-400 flex justify-between p-2!">
            auth header
            <Button type="red" text="выход" class="w-fit! h-full!" @click="logoutClickHandler">
                <Ico type="logout" class="h-full!"/>
            </Button>
        </div>
        <div class="auth-layout-content">
            <slot />
        </div>
    </div>
</template>

<style lang="sass" scoped>
.auth-layout
    .auth-layout-content
        height: 100dvh
        width: 100dvw
</style>
