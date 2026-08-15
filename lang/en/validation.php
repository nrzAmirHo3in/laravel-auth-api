<?php

return [

    'required'  => 'The :attribute field is required.',
    'email'     => 'The :attribute must be a valid email address.',
    'string'    => 'The :attribute must be a string.',
    'confirmed' => 'The :attribute confirmation does not match.',
    'unique'    => 'The :attribute has already been taken.',
    'regex'     => 'The :attribute must contain only digits.',

    'max' => [
        'string' => 'The :attribute must not exceed :max characters.',
    ],
    'min' => [
        'string' => 'The :attribute must be at least :min characters.',
    ],
    'size' => [
        'string' => 'The :attribute must be :size digits.',
    ],

    'attributes' => [
        'name'                  => 'name',
        'email'                 => 'email',
        'password'              => 'password',
        'password_confirmation' => 'password confirmation',
        'code'                  => 'verification code',
    ],
];