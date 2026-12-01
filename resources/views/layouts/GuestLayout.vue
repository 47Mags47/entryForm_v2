<script>
export default {}
</script>

<template>
    <div class="guest-layout">
        <div class="guest-layout-content">
            <slot />
        </div>
    </div>
</template>

<style lang="sass" scoped>
.guest-layout
    .guest-layout-content
        height: 100dvh
        width: 100dvw
</style>
