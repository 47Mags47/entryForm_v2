<script>
import { usePage }  from '@inertiajs/vue3';
import { Table }    from '@components'

export default {
    components: {
        Table
    },

    computed: {
        cities: () => usePage().props.cities
    }
}
</script>

<template>
    <Table
        type="main"
        header="Города"
        hasCreateButton
        hasEditButton
        hasDeleteButton
        :data="cities?.data"
        :meta="cities?.meta"
        :links="cities?.links"
        :columns="[
            {
                title:      'ID',
                dataIndex:  'id',
                width:      '100px',
                hasSort:    true,
                sortName:   'id'
            },
            {
                title: 'Наименование',
                dataIndex: 'name',
                hasSort:    true,
                sortName:   'name'
            },
        ]"
    />
</template>

<style lang="sass">
</style>
