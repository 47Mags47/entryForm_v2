<script>
import { Header } from '@includes'
export default {
    components: {
        Header
    }
}
</script>

<template>
    <div class="auth-layout">
        <Header
            :has-dashboard="true"
            :has-divisions="true"
            :has-cities="true"
            :has-logout="true"
            :has-alerts="true"
        />

        <div class="auth-layout-content">
            <slot />
        </div>
    </div>
</template>

<style lang="sass" scoped>
.auth-layout
    height: 100dvh
    width: 100dvw

    .auth-layout-content
        position: relative
        height: 100dvh
        margin-left: 56px
        padding: 20px 0 20px 30px
        overflow-y: auto
        @include scroll()
</style>
