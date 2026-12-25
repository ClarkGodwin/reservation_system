<?php

namespace App\Http\Requests\Service;

use Illuminate\Validation\Rule;

class ServiceRules
{
    public static function get(): array
    {
        $rules = [
            "name" => [
                "required",
                "string",
                "min:5",
                "max:50",
            ],

            "description" => [
                "required",
                "string",
                "min:20",
                "max:500",
            ],

            "session_duration_minutes" => [
                'required',
                'integer',
                'min:5',
                'max:240',
                'multiple_of:5'
            ],

            "price_per_session" => [
                'required',
                'decimal:0,2',
                'min:0.1',
            ],
        ];

        return $rules;
    }
}
