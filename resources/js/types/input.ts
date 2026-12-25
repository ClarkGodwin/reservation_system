export type InputItem = {
    id : number
    label? : string
    type : InputType | InputNumberType | TextareaType | SelectType
    name : string
    value? : string | number
    required? : boolean
    autocomplete? : 'on' | 'off'
}

export type InputType = {
    kind : 'InputType'
    type : 'text' | 'email' | 'password' | 'hidden' | 'number'
}
export type InputNumberType = {
    kind : 'InputNumberType'
    max? : number
    min? : number
}

export type TextareaType = {
    kind : 'TextareaType'
}

export type SelectType = {
    kind : 'SelectType'
    options : string[]
}
