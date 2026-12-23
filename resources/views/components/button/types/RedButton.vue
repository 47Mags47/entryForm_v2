<script>
import BaseButton from "../BaseButton.vue";

export default {
    components: {
        BaseButton,
    },
};
</script>

<template>
    <BaseButton class="red">
        <template v-if="'default' in $slots">
            <slot name="default" />
        </template>
    </BaseButton>
</template>

<style lang="sass" scoped>
button.red
    background: var(--red-button-background)
    color:      var(--red-button-text)
    &:hover, &.active
        background: var(--red-button-background-hover)
        box-shadow: var(--red-button-shadow)
</style>
