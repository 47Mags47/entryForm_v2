<script>
import { ResourceTable } from '@components'
import { route } from 'ziggy-js';

export default {
    components: {
        ResourceTable
    },
}
</script>

<template>
    <ResourceTable
        caption="Города"
        hasCreateButton
        hasEditButton
        hasDeleteButton
        :url="route('administrate.cities.index')"
        :columns="[
            {
                title:      'ID',
                dataIndex:  'id',
                width:      '100px'
            },
            {
                title: 'Наименование',
                dataIndex: 'name',
            },
        ]"
    />
</template>

<style lang="sass">
</style>
