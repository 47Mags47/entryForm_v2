<script>
import { ResourceForm } from "@components";
import { Link } from "@inertiajs/vue3";

export default {
    components: {
        ResourceForm,
        Link,
    },
};
</script>

<template>
    <ResourceForm
        header="Вход"
        sbm="Войти"
        :action="route('auth.user.login')"
        :inputs="[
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
                type: 'checkbox',
                name: 'remember',
                label: 'Запомнить меня',
            },
        ]"
    >
        <template #footer>
            <Link :href="route('auth.user.create')"> Зарегистрироваться </Link>
        </template>
    </ResourceForm>
</template>
