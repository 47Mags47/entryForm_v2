<script>
import Button from '../button/Button.vue';
import Ico from '../other/Ico.vue';

export default {
    components: {
        Button,
        Ico
    },

    props: {
        onClose: {
            type: Function,
            default: () => {}
        },
        onFullScreen: {
            type: Function,
            default: () => {}
        },

        isDragging: {
            type: Boolean,
            default: false
        },
        isFullScreen: {
            type: Boolean,
            default: false
        },

        hasResize: {
            type: Boolean,
            default: true
        }
    },
}
</script>

<template>
    <div
        ref="popupHeader"
        class="popup-header w-full h-[40px] cursor-grab bg-(--popup-header-background) flex gap-3 items-center justify-end"
        :class="{ 'cursor-grabbing': isDragging }"
        @dblclick="onFullScreen"
    >
        <Button
            v-if="hasResize"
            type="main"
            @mousedown.stop
            @click.stop="onFullScreen"
        >
                <Ico :type=" isFullScreen ? 'minimize' : 'maximize'"/>
        </Button>

        <Button
            type="red"
            @mousedown.stop
            @click.stop="onClose"
        >
            <span class="text-white! font-bold! select-none"> X </span>
        </Button>
    </div>
</template>

<style lang="sass" scoped>
.popup-header
    padding: 1rem 0.8rem
    :deep(button)
        width: 25px
        height: 25px
</style>
