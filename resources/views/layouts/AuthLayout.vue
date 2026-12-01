<script>
export default {

}
</script>

<template>
    <div class="auth-layout">
        <div class="w-full h-[36px] bg-green-400">auth header</div>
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
