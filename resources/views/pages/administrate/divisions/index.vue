<script>
import { ResourceTable } from '@components'
import { usePage } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

export default {
    components: {
        ResourceTable
    },
    props: {
    },

    data() {
        return {}
    },
    methods: {
    },

    computed: {
        divisions: () => usePage().props.divisions
    },
    watch: {},
}
</script>

<template>
    <ResourceTable
        :data="divisions.data"
        :meta="divisions.meta"
        :links="divisions.links"
    />
</template>

<style lang="sass">
</style>
