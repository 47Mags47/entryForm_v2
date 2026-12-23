<script>
import Ico from '../other/Ico.vue'

export default {
    components: {
        Ico
    },

    props: {
        color: {
            type: String,
            default: null,
        },
        text: {
            type: String,
            default: null
        },
        ico: {
            type: String,
            default: null
        },
        active: {
            type: Boolean,
            default: false,
        },
        disabled: {
            type: Boolean,
            default: false
        },
        // IS
        isSubmit: {
            type: Boolean,
            default: false
        },

        // Actions
        onClick: {
            type: Function,
            default: () => { }
        },
    },
    slots: ["default"],
};
</script>

<template>
    <button
        :type="isSubmit ? 'submit' : 'button'"
        :disabled @click="onClick"
    >
        <span v-if="text"> {{ text }} </span>
        <slot name="default"/>
        <div class="ico-wrapper">
            <Ico v-if="ico" :type="ico" />
            <slot name="ico"    />
        </div>
    </button>
</template>

<style lang="sass" scoped>
button
    position: relative
    display: flex
    justify-content: center
    align-items: center
    gap: 5px
    width: fit-content

    border: none
    background: none

    padding: 5px

    border-radius: $border-radius

    font-size: 1rem
    font-weight: 600
    color: white

    &.disabled
        cursor: not-allowed
        background: #ccc !important
        &:hover, &.active
            background: #ccc !important
            box-shadow: none !important

    .ico-wrapper
        position: absolute
        width: fit-content

        right: 1rem
        top: 50%
        transform: translateY(-50%)

        :deep(.ico-container)
            width: fit-content
            height: 1.5rem
</style>
