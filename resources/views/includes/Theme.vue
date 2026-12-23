<script>
import { toggleTheme } from '../../js/other/theme';
import { Ico, Button } from '@components'

export default {
    components: {
        Button,
        Ico
    },

    props: {
        onClick: {
            type: Function,
            default: () => {}
        }
    },

    data() {
        return {
            isOpen: false,
            colors: [
                'emerald', 'blue', 'sky'
            ]
        }
    },

    methods: {
        themeClickHandler(e) {
            this.isOpen = !this.isOpen
        },
        closeHandler(e) {
            this.isOpen = false
        }
    }
}
</script>

<template>
    <Button type="main" @click="themeClickHandler" v-outsideClick="closeHandler">
        <slot />
        <div class="colors-wrapper" :class="{ 'open': isOpen }">

        </div>
    </Button>
</template>

<style lang="sass" scoped>
.colors-wrapper
    position: absolute
    left: 100%
    background: red
    height: 5rem
    width: 8rem
    border-radius: $border-radius

    transition: .5s

    opacity: 0

    pointer-events: none

    background-color: var(--menu-background)

    &.open
        transform: translateX(0.4rem)
        opacity: 1

</style>
