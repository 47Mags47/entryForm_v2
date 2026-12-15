<script>
import { ResourceForm } from '@components'
import { usePage } from '@inertiajs/vue3';

export default {
    components: {
        ResourceForm
    },

    computed: {
        city: () => usePage().props.city.data
    }
}
</script>

<template>
    <ResourceForm
        header="Новая запись (организация)"
        method="put"
        :action="route('administrate.cities.update', { city: city.id })"
        :inputs="[
            {
                type:       'string',
                name:       'name',
                label:      'Наименование',
                value:      city?.name
            }
        ]"
    />
</template>

<style lang="sass" scoped>
</style>
