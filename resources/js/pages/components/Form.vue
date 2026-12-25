<script setup lang="ts">
import { InputItem } from '@/types/input';
import { Form } from '@inertiajs/vue3';
import Input from './Input.vue';
import { RouteDefinition } from '@/wayfinder/index.js';
import Button from '@/components/ui/button/Button.vue';

defineProps<{
    formTitle: string
    inputItems: InputItem[]
    submitText?: string
    action: RouteDefinition<'post'> | RouteDefinition<'put'>
    errors?: Record<string, string>
}>()
</script>

<template>
    <Form
    :action="action"
    method="post"
    #default="{ errors: formErrors }"
    class="flex flex-col justify-center gap-6.25 min-h-[70%] w-form mx-auto relative">
        <h2 class="text-center font-bold text-form-h2 text-dark-surface-300 dark:text-surface-200">
            {{ formTitle }}
        </h2>

        <div v-for="inputItem in inputItems" :key="inputItem.id" :class="{'hidden' : inputItem.type.kind == 'InputType' && inputItem.type.type == 'hidden'}">
            <Input :inputItem="inputItem"
            :error="formErrors[inputItem.name]" />
        </div>

        <Button type="submit" class="font-bold cursor-pointer">{{ submitText ? submitText : 'Submit' }}</Button>
    </Form>
</template>
