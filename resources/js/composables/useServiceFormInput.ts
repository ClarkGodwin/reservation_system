/**
 * This is the form input that'll be used in the update and create forms for services.
 * Why have a file for that? Well, if we change anything (like a label or adding another input for the service), we would've to make the modifications in the create and the update form but thanks to this composable, we make changements once and  for all
 */

import { InputItem } from "@/types/input";
import { Service } from "@/types/service";

export function getServiceFormInputItem(isUpdate?: boolean, service?: Service): InputItem[] {
    const inputItems: InputItem[] = [
        {
            id: 1,
            label: 'Name',
            type: {
                kind: 'InputType',
                type: 'text',
            },
            name: 'name',
            required: true,
            ...(isUpdate ? { value: service!.name } : {})
        },

        {
            id: 2,
            label: 'Description',
            type: {
                kind: 'TextareaType',
            },
            name: 'description',
            required: true,
            ...(isUpdate ? { value: service!.description } : {})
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
            ...(isUpdate ? { value: service!.session_duration_minutes } : {})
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
            ...(isUpdate ? { value: service!.price_per_session } : {})
        },
    ]

    return inputItems

}
