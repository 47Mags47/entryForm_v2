<script>
import { defineAsyncComponent } from 'vue';

export default {
    inheritAttrs: false,
    components: {
        CheckboxFilter:            defineAsyncComponent(() => import('./types/CheckboxFilter.vue')),
        MultiSelectFilter:         defineAsyncComponent(() => import('./types/MultiSelectFilter.vue')),
        MultiSelectPopupFilter:    defineAsyncComponent(() => import('./types/MultiSelectPopupFilter.vue')),
        DateFilter:                defineAsyncComponent(() => import('./types/DateFilter.vue')),
    },

    props: {
        type: {
            type: String,
            default: 'multiSelectFilter'
        },

        hidden: {
            type: Boolean,
            default: false,
        }
    }

    // HACK перенести валидацию типов с ресурсов (form, table) сюда
}
</script>

<template>
    <CheckboxFilter           v-if="type === 'checkboxFilter'         && !hidden" hasClear v-bind="$attrs" />
    <MultiSelectFilter        v-if="type === 'multiSelectFilter'      && !hidden" hasClear v-bind="$attrs" />
    <MultiSelectPopupFilter   v-if="type === 'multiSelectPopupFilter' && !hidden" hasClear v-bind="$attrs" />
    <DateFilter               v-if="type === 'dateFilter'             && !hidden" hasClear v-bind="$attrs" />
    <DateFilter               v-if="type === 'monthFilter'            && !hidden" hasClear v-bind="$attrs"  mode="month"/>
</template>
