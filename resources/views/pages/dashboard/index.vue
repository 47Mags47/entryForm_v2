<script>
import { usePage }                   from '@inertiajs/vue3';
import { ResourceForm, Button, Ico } from '@components'

export default {
    components: {
        ResourceForm,
        Button,
        Ico
    },

    computed: {
        current_user: () => usePage().props.current_user.data,
    },

    methods: {
        editDataClickHandler(e) {
            router.get(route('users.edit', { user: this.current_user.id }))
        },
        changeDivisionClickHandler(e) {
            router.get(route('auth.select-division.index'))
        }
    }
}
</script>

<template>
    <ResourceForm header="Личный кабинет">
        <template #content>
            <Button type="main" text="Редактировать данные" ico="pen"        @click="editDataClickHandler"/>
            <Button type="main" text="Сменить почту"        ico="at-sign"    @click=""/>
            <Button type="main" text="Сменить пароль"       ico="lock"       @click=""/>
            <Button type="main" text="Сменить организацию"  ico="building2"  @click="changeDivisionClickHandler"/>
            <Button type="main" text="Сменить тему"         ico="palette"    @click=""/>
        </template>
    </ResourceForm>
</template>

<style lang="sass" scoped>
:deep(.slot-form-content-container button)
    width: 100%
</style>

