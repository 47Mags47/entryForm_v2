<script>
import { usePage } from '@inertiajs/vue3';
import { ResourceForm, Ico } from '@components'

export default {
    components: {
        ResourceForm,
        Ico
    },

    data() { return {} },
    methods: {

    },

    computed: {
        current_user: () => usePage().props.current_user.data,
    },
    watch: {},
}
</script>

<template>
    <ResourceForm
        :inputs="[
            {
                type: 'string',
                name: 'first_name',
                label: '* Имя',
                value: this.current_user.first_name,
            },
            {
                type: 'string',
                name: 'last_name',
                label: 'Фамилия',
                value: this.current_user.last_name,
            },
            {
                type: 'string',
                name: 'middle_name',
                label: 'Отчество',
                value: this.current_user.middle_name,
            },
            {
                type: 'string',
                name: 'full_name',
                label: '* Отображаемое имя',
                value: this.current_user.full_name,
                readonly: true
            },
            {
                type: 'string',
                name: 'email',
                label: 'почта',
                value: this.current_user.email,
                readonly: true
            },
            {
                type: 'string',
                name: 'division',
                label: 'организация',
                value: this.current_user.current_division?.name,
                readonly: true
            },
        ]"
    >
        <template #header>
            <section class="header-wrapper">
                <div class="avatar">
                    <Ico type="user" />
                </div>
                <div class="header">
                    <span>
                        Личный кабинет
                    </span>
                </div>
            </section>
        </template>
    </ResourceForm>
</template>

<style lang="sass" scoped>
.header-wrapper
    display: grid
    grid-template-columns: 150px minmax(0, 1fr)
    align-items: center

    .avatar, .header
        padding: 5px

    .avatar
        position: realtive
        border: var(--border)
        border-radius: 100%
        overflow: hidden

    .header
        white-space: nowrap

</style>
