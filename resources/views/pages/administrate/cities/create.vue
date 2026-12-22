<script>
import { ResourceForm } from '@components'

export default {
    components: {
        ResourceForm
    },
}
</script>

<template>
    <ResourceForm
        header="Новая запись (город)"
        :action="route('administrate.cities.store')"
        :inputs="[
            {
                type:       'string',
                name:       'name',
                label:      'Наименование',
            },
        ]"
    />
</template>

<style lang="sass" scoped>
</style>
