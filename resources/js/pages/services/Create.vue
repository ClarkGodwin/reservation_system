<script setup lang="ts">
import { index, store } from '@/routes/service';
import { User } from '@/types';
import { InputItem } from '@/types/input';
import { Head } from '@inertiajs/vue3';
import Form from '../components/Form.vue';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Services',
                href: index(),
            },
        ],
    },
});

const props = defineProps<{
    auth: {
        user: User
    }
}>()

const items : InputItem[] = [
    {
        id: 1,
        label: 'Name',
        type: {
            kind: 'InputType',
            type: 'text',
        },
        name: 'name',
        required: true,
    },

    {
        id: 2,
        label: 'Description',
        type: {
            kind: 'TextareaType',
        },
        name: 'description',
        required: true,
    },

    {
        id: 3,
        label: 'Duration per session (in minutes)',
        type: {
            kind: 'InputNumberType',
            min: 5,
            max: 240,
        },
        name: 'session_duration_minutes',
        required: true,
    },

    {
        id: 4,
        label: 'Price per session',
        type: {
            kind: 'InputNumberType',
            min: 0.1,
        },
        name: 'price_per_session',
        required: true,
    },
]

</script>

<template>
    <Head title="Create a service"/>
    <Form formTitle="Create a service" :action="store()" :input-items="items" submit-text="Create"/>
</template>
