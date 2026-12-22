<script>
import { usePage } from '@inertiajs/vue3';
import { Table }   from '@components'

export default {
    components: {
        Table
    },

    computed: {
        divisions: () => usePage().props.divisions
    }
}
</script>

<template>
    <Table
        type="main"
        header="Организации"
        hasCreateButton
        hasEditButton
        hasDeleteButton
        :data="divisions?.data"
        :meta="divisions?.meta"
        :links="divisions?.links"
        :columns="[
            {
                title: 'Город',
                dataIndex: 'city.name',
                width: '200px',
                hasSort:    true,
                sortName:   'city.name',
                filterName: 'city.id',
                rowspan: (row, index, data) => {
                    const cityName = row.city?.name;

                    if (index > 0 && data[index - 1]?.city?.name === cityName) {
                        return 0;
                    }

                    let count = 1;

                    for (let i = index + 1; i < data.length; i++) {
                        if (data[i].city?.name !== cityName) break;
                        count++;
                    }

                    return count;
                }
            },
            {
                title:      'ID',
                dataIndex:  'id',
                width:      '100px',
                hasSort:    true,
                sortName:   'id',
            },
            {
                title:      'Наименование',
                dataIndex:  'name',
                hasSort:    true,
                sortName:   'name'
            }
        ]"
        :filters="[
            {
                type: 'multiSelectPopupFilter',
                url: route('administrate.cities.index'),
                header: 'Города',
                name: 'city.id',
                columns: [
                    {
                        title: 'ID',
                        dataIndex: 'id',
                        width: '100px'
                    },
                    {
                        title: 'Наименование',
                        dataIndex: 'name'
                    }
                ]
            }
        ]"
    />
</template>

<style lang="sass">
</style>
