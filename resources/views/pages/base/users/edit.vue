<script>
import { usePage }           from '@inertiajs/vue3';
import { ResourceForm, Ico } from '@components'

export default {
    components: {
        ResourceForm,
        Ico
    },

    data() {
        return {
            last_name:   usePage().props.current_user.data.last_name   ?? '',
            first_name:  usePage().props.current_user.data.first_name  ?? '',
            middle_name: usePage().props.current_user.data.middle_name ?? '',
        }
    },

    computed: {
        current_user: () => usePage().props.current_user.data,
        fullName() {
            const firstInitial = this.first_name
                ? this.first_name[0].toUpperCase() + '.'
                : ''
            const middleInitial = this.middle_name
                ? this.middle_name[0].toUpperCase() + '.'
                : ''

            return `${this.last_name} ${firstInitial}${middleInitial}`.trim();
        },
    },

    methods: {
        lastNameInputHandler(e, v) {
            this.last_name = v
        },
        firstNameInputHandler(e, v) {
            this.first_name = v
        },
        middleNameInputHandler(e, v) {
            this.middle_name = v
        },
    },
}
</script>

<template>
    <ResourceForm
        method="put"
        :action="route('users.update', { user: current_user.id })"
        :inputs="[
            {
                type: 'string',
                name: 'first_name',
                label: '* Имя',
                value: this.current_user.first_name,
                onInput: firstNameInputHandler
            },
            {
                type: 'string',
                name: 'last_name',
                label: 'Фамилия',
                value: this.current_user.last_name,
                onInput: lastNameInputHandler
            },
            {
                type: 'string',
                name: 'middle_name',
                label: 'Отчество',
                value: this.current_user.middle_name,
                onInput: middleNameInputHandler
            },
            {
                type: 'string',
                name: 'full_name',
                label: '* ФИО',
                value: fullName,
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
                        Редактирование данных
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
        position: relative
        border: var(--border)
        border-radius: 100%
        overflow: hidden

    .header
        white-space: nowrap

</style>
