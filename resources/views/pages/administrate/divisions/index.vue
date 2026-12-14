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
        caption="Организации"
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
                caption: 'Города',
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
