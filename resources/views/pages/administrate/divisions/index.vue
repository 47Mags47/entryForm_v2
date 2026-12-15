<script>
import { ResourceTable } from '@components'
import { usePage } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

export default {
    components: {
        ResourceTable
    },

    computed: {
        divisions: () => usePage().props.divisions
    }
}
</script>

<template>
    <ResourceTable
        header="Организации"
        hasCreateButton
        hasEditButton
        hasDeleteButton
        :url="route('administrate.divisions.index')"
        :columns="[
            {
                title: 'Город',
                dataIndex: 'city.name',
                width: '200px',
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
                width:      '100px'
            },
            {
                title:      'Наименование',
                dataIndex:  'name'
            }
        ]"
        :filters="[
            {
                type: 'multiSelectPopupFilter',
                url: route('administrate.cities.index'),
                header: 'Города',
                name: 'city.id',
                filterName: 'city',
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
