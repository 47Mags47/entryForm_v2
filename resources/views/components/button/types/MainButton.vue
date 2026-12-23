<script>
import BaseButton from "../BaseButton.vue";

export default {
    components: {
        BaseButton,
    },
};
</script>

<template>
    <BaseButton color="main">
        <template v-if="'default' in $slots">
            <slot name="default" />
        </template>
    </BaseButton>
</template>

<style lang="sass" scoped>
.button.main-button
    background: var(--button-background)
    color:      var(--button-text)
    &:hover, &.active
        background: var(--button-background-hover)
        box-shadow: var(--button-shadow)
</style>
