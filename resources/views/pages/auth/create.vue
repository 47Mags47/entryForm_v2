<script>
import { ResourceForm } from "@components";
import { Link, usePage } from "@inertiajs/vue3";

export default {
    components: {
        ResourceForm,
        Link,
    },

    data() {
        return {
            firstName: '',
            lastName: '',
            middleName: '',
        }
    },

    computed: {
        fullName() {
            return `${this.lastName?.trim()} ${this.firstName?.trim()} ${this.middleName?.trim()}`.trim();
        },

        divisions: () => usePage().props.divisions?.data ?? []
    },
};
</script>

<template>
    <ResourceForm
        header="Регистрация"
        sbm="Зарегистрироваться"
        :action="route('auth.user.store')"
        :inputs="[
            {
                type: 'string',
                name: 'last_name',
                label: 'Фамилия',
                onInput: (e, v) => { lastName = v },
                value: lastName,
                autocomplete: true,
            },
            {
                type: 'string',
                name: 'first_name',
                label: 'Имя',
                onInput: (e, v) => { firstName = v },
                value: firstName,
                autocomplete: true,
            },
            {
                type: 'string',
                name: 'middle_name',
                label: 'Отчество',
                onInput: (e, v) => { middleName = v },
                value: middleName,
                autocomplete: true,
            },
            {
                type: 'string',
                name: 'full_name',
                label: 'ФИО',
                value: fullName,
                readonly: true,
                autocomplete: true,
            },
            {
                type: 'singleSelect',
                label: 'Подразделение',
                name: 'division_id',
                required: true,
                options: divisions,
            },
            {
                type: 'string',
                name: 'email',
                label: 'Почта',
                autocomplete: true,
            },
            {
                type: 'password',
                name: 'password',
                label: 'Пароль',
                autocomplete: true,
            },
            {
                type: 'password',
                name: 'password_confirmation',
                label: 'Подтвердите пароль',
                autocomplete: true,
            },
        ]"
    >
        <template #footer>
            <Link :href="route('auth.user.create')"> Зарегистрироваться </Link>
        </template>
    </ResourceForm>
</template>
