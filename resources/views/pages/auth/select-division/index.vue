<script>
import { usePage } from '@inertiajs/vue3';
import { ResourceForm, Ico, Button } from '@components';

export default {
    components: {
        ResourceForm,
        Ico,
        Button
    },

    methods: {
        logoutClickHandler(e) {
            router.post(route('auth.user.logout'))
        },
        divisionClickHandler(division) {
            router.post(route('auth.select-division.store'), {
                division_id: division.id
            })
        }
    },

    computed: {
        currentUser: () => usePage().props.current_user.data,
    },
}
</script>

<template>
    <ResourceForm>
        <template #header>
            <div class="form-header-wrapper">
                <div></div>
                <h3> Выбор организации </h3>
                <Button type="red" text="выход" @click="logoutClickHandler">
                    <Ico type="logout" />
                </Button>
            </div>
        </template>

        <template #content>
            <div class="form-content-wrapper">
                <div
                    class="division-item"
                    v-for="division in currentUser.divisions"
                    :key="division.id"
                    @click="divisionClickHandler(division)"
                >
                    <div class="building-ico-wrapper">
                        <Ico type="building2" />
                    </div>
                    <span>{{ division.name }}</span>
                    <div class="button-go-wrapper">
                        <Ico type="play" fill/>
                    </div>
                </div>
            </div>
        </template>
    </ResourceForm>
</template>

<style lang="sass" scoped>
.form-header-wrapper
    display: grid
    grid-template-columns: 1fr 3fr 1fr
    align-items: center
    padding-bottom: 15px
    border-bottom: 1px solid #ccc

    button
        width: 7rem
        .ico-container
            width: fit-content
            flex-shrink: 0


.form-content-wrapper
    display: flex
    flex-direction: column
    gap: 10px

    .division-item
        display: flex
        align-items: center
        justify-content: flex-start
        gap: 15px

        height: 110px
        padding: 10px

        border: var(--border)
        border-radius: $border-radius

        cursor: pointer

        background-color: var(--item-background)
        transition: background-color .5s ease

        &:hover
            background-color: var(--item-background-hover)
            .building-ico-wrapper
                background-color: var(--item-ico-background-hover)
            .button-go-wrapper
                opacity: 1

        span
            font-size: 1.2rem

        .building-ico-wrapper
            border-radius: 100%
            border: var(--border)
            background-color: var(--item-ico-background)
            overflow: hidden

            height: 100%
            padding: 10px

            .ico-container
                width: fit-content
                flex-shrink: 0
                color: var(--item-ico)

        .button-go-wrapper
            margin-left: auto
            opacity: 0
            height: 100%
            transition: opacity .5s ease
            .ico-container
                width: 30px
                flex-shrink: 0
                color: var(--item-ico)
</style>
