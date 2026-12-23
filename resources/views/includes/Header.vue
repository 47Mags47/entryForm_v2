<script>
import { Button, Ico } from '@components'
import AlertsPopup from './AlertsPopup/AlertsPopup.vue';
import Theme from './Theme.vue';

export default {
    components: {
        Button,
        Ico,
        AlertsPopup,
        Theme,
    },

    props: {
        // BUTTONS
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
        hasTheme: {
            type: Boolean,
            default: true
        },
        hasLogout: {
            type: Boolean,
            default: true,
        },

        // OTHER
        hasAlerts: {
            type: Boolean,
            default: true,
        },
    },

    computed: {
        items() {
            return [
                {
                    component: 'Button',
                    props: {
                        type: 'main',
                        icon: 'user',
                    },
                    label: 'Личный кабинет',
                    visible: this.hasDashboard,
                    handler: () => router.get(route('dashboard.index'))
                },
                {
                    component: 'Button',
                    props: {
                        type: 'main',
                        icon: 'building2',
                    },
                    label: 'Организации',
                    visible: this.hasDivisions,
                    handler: () => router.get(route('administrate.divisions.index'))
                },
                {
                    component: 'Button',
                    props: {
                        type: 'main',
                        icon: 'building',
                    },
                    label: 'Города',
                    visible: this.hasCities,
                    handler: () => router.get(route('administrate.cities.index'))
                },
                {
                    component: 'Theme',
                    props: {
                        icon: 'sun'
                    },
                    label:     'Тема',
                    position:  'bottom',
                    visible:    this.hasTheme,
                    handler:    () => {}
                },
                {
                    component: 'Button',
                    props: {
                        type: 'red',
                        icon: 'logout',
                    },
                    label: 'Выйти',
                    position: 'bottom',
                    visible: this.hasLogout,
                    handler: () => router.post(route('auth.user.logout'))
                },
                {
                    component: 'AlertsPopup',
                    visible: this.hasAlerts,
                    handler: () => {}
                }
            ].filter(item => item.visible);
        },
    },
}
</script>

<template>
    <div class="auth-header">
        <component
            :is="item.component"
            v-for="(item, index) in items"
            :key="index"
            @click="item.handler"
            class="auth-header-item"
            :class="{ 'auth-header-theme': item.component === 'Theme'}"
            v-bind="item.props"
        >
            <template v-if="item.component !== 'AlertsPopup'">
                <Ico :type="item.props.icon" />
                <div class="auth-header-item-tooltip">
                    <span>{{ item.label }}</span>
                </div>
            </template>
        </component>
    </div>
</template>

<style lang="sass">
.auth-header
    position: fixed
    display: flex
    flex-direction: column
    gap: 25px
    align-items: center

    padding: 10px
    width: 4rem
    height: 100dvh

    background: var(--menu-background)

    z-index: 10000

    .auth-header-theme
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
