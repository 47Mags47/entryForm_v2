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
        :inputs="[
            {
                type:       'singleSelectPopup',
                name:       'city',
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
            }
        ]"
    />
</template>

<style lang="sass" scoped>
</style>
