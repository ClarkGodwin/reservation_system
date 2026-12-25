<script setup lang="ts">
import { Input } from '@/components/ui/input';
import Label from '@/components/ui/label/Label.vue';

import {
    Select,
    SelectContent,
    SelectGroup,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select'
import { Textarea } from '@/components/ui/textarea';

import { InputItem } from '@/types/input';

defineProps<{
    inputItem: InputItem
    error?: string
}>()

</script>

<template>
    <Label v-if="!(inputItem.type.kind == 'InputType' && inputItem.type.type == 'hidden')" :for="inputItem.name" class="mb-1">{{ inputItem.label }}</Label>

    <Input v-if="inputItem.type.kind == 'InputType'" :type="inputItem.type.type" :name="inputItem.name" :required="inputItem.required" :model-value="inputItem.value"/>

    <Input v-else-if="inputItem.type.kind == 'InputNumberType'" type="number" :name="inputItem.name" :required="inputItem.required" :model-value="inputItem.value" :max="inputItem.type.max" :min="inputItem.type.min" step="any"/>


    <Select v-else-if="inputItem.type.kind == 'SelectType'" :name="inputItem.name"  :required="inputItem.required" class="w-full h-full absolute inset-0" :model-value="inputItem.value">
        <SelectTrigger class="w-full">
            <SelectValue />
        </SelectTrigger>
        <SelectContent>
            <SelectGroup>
                <SelectItem v-for="option in inputItem.type.options" :value="option">
                    {{ option.charAt(0).toUpperCase() + option.slice(1) }}
                </SelectItem>
            </SelectGroup>
        </SelectContent>
    </Select>

    <Textarea v-else :name="inputItem.name" :required="inputItem.required" :model-value="inputItem.value"/>

    <div v-if="error" class="text-red-500">{{ error }}</div>

</template>
