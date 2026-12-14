<script>
import { Button, Ico } from '@components'

export default {
    components: {
        Button,
        Ico
    },

    props: {
        hasDashboard: {
            type: Boolean,
            default: true,
        },
        hasDivisions: {
            type: Boolean,
            default: false,
        },
        hasCities: {
            type: Boolean,
            default: false,
        },
        hasLogout: {
            type: Boolean,
            default: true,
        },
    },

    computed: {
        buttons() {
            return [
                {
                    type: 'main',
                    icon: 'user',
                    label: 'Личный кабинет',
                    visible: this.hasDashboard,
                    handler: () => router.get(route('dashboard.index'))
                },
                {
                    type: 'main',
                    icon: 'building2',
                    label: 'Организации',
                    visible: this.hasDivisions,
                    handler: () => router.get(route('administrate.divisions.index'))
                },
                {
                    type: 'main',
                    icon: 'building',
                    label: 'Города',
                    visible: this.hasCities,
                    handler: () => router.get(route('administrate.cities.index'))
                },
                {
                    type: 'red',
                    icon: 'logout',
                    label: 'Выйти',
                    visible: this.hasLogout,
                    handler: () => router.post(route('auth.user.logout'))
                },
            ].filter(button => button.visible);
        },
    },
}
</script>

<template>
    <div class="auth-header">
        <Button
            v-for="(button, index) in buttons"
            :key="index"
            :type="button.type"
            class="auth-header-item"
            :class="{ 'auth-header-logout': button.icon === 'logout' }"
            @click="button.handler"
        >
            <Ico :type="button.icon" />
            <div class="auth-header-item-tooltip">
                <span> {{ button.label }} </span>
            </div>
        </Button>
    </div>
</template>

<style lang="sass">
.auth-header
    position: relative
    display: flex
    flex-direction: column
    gap: 15px
    align-items: center

    padding: 10px
    width: 4rem

    background: var(--background-menu)

    z-index: 10000

    .auth-header-logout
        margin-top: auto

    .auth-header-item-tooltip
        position: absolute
        background: var(--button-background)
        left: calc(100% + 0.4rem)
        border-radius: $border-radius
        padding: 0.2rem 0.6rem
        color: var(--button-text)
        opacity: 0
        pointer-events: none
        white-space: nowrap

    .auth-header-item
        &:hover
            .auth-header-item-tooltip
                opacity: 1
                transform: translateX(0.4rem)
</style>
