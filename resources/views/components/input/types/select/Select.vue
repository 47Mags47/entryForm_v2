<script>
import { defineAsyncComponent } from 'vue';

export default {
    inheritAttrs: false,
    components: {
        MultiSelect:  defineAsyncComponent(()    => import('./types/MultiSelect.vue')),
        SingleSelect: defineAsyncComponent(()    => import('./types/SingleSelect.vue')),
        MonthSelect:  defineAsyncComponent(()    => import('./types/MonthSelect.vue')),
        YearSelect:   defineAsyncComponent(()    => import('./types/YearSelect.vue'))
    },

    props: {
        type: {
            type: String,
            default: 'singleSelect',
            validator(value) {
                const validTypes = [
                    'singleSelect', 'multiSelect',
                    'monthSelect', 'yearSelect',
                ];

                if (!validTypes.includes(value)) {
                    console.error(`Недействительный тип "${value}"!`);
                    return false;
                }

                return true;
            },
        },

        hidden: {
            type: Boolean,
            default: false,
        }
    }
}
</script>

<template>
    <SingleSelect v-if="type === 'singleSelect' && !hidden" v-bind="$attrs" />
    <MultiSelect  v-if="type === 'multiSelect'  && !hidden" v-bind="$attrs" />
    <MonthSelect  v-if="type === 'monthSelect'  && !hidden" v-bind="$attrs" />
    <YearSelect   v-if="type === 'yearSelect'   && !hidden" v-bind="$attrs" />
</template>
