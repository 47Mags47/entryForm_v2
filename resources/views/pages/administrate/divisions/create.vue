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
        header="Новая запись (организация)"
        :action="route('administrate.divisions.store')"
        :inputs="[
            {
                type:       'singleSelectPopup',
                name:       'city_id',
                label:      'Город',
                header:     'Города',
                url:        route('administrate.cities.index'),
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
            }
        ]"
    />
</template>

<style lang="sass" scoped>
</style>
