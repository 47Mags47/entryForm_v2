<script>
import { ResourceForm } from '@components'
import { usePage } from '@inertiajs/vue3';

export default {
    components: {
        ResourceForm
    },

    computed: {
        division: () => usePage().props.division.data
    }
}
</script>

<template>
    <ResourceForm
        header="Новая запись (организация)"
        method="put"
        :action="route('administrate.divisions.update', { division: division.id })"
        :inputs="[
            {
                type:       'singleSelectPopup',
                name:       'city_id',
                label:      'Город',
                header:     'Города',
                url:        route('administrate.cities.index'),
                value:      {
                    id: division?.city?.id,
                    name: division?.city?.name
                },
                columns: [
                    {
                        title: 'ID',
                        dataIndex: 'id'
                    },
                    {
                        title: 'name',
                        dataIndex: 'name'
                    }
                ]
            },
            {
                type:       'string',
                name:       'name',
                label:      'Наименование',
                value:      division?.name
            }
        ]"
    />
</template>

<style lang="sass" scoped>
</style>
