<?php

return [

    'required'  => ':attribute الزامی است.',
    'email'     => ':attribute وارد شده معتبر نیست.',
    'string'    => ':attribute باید به صورت متن باشد.',
    'confirmed' => 'تکرار :attribute مطابقت ندارد.',
    'unique'    => 'این :attribute قبلاً ثبت شده است.',
    'regex'     => ':attribute باید فقط شامل اعداد باشد.',

    'max' => [
        'string' => ':attribute نباید بیشتر از :max کاراکتر باشد.',
    ],
    'min' => [
        'string' => ':attribute باید حداقل :min کاراکتر باشد.',
    ],
    'size' => [
        'string' => ':attribute باید :size رقم باشد.',
    ],

    'attributes' => [
        'name'                  => 'نام',
        'email'                 => 'ایمیل',
        'password'              => 'رمز عبور',
        'password_confirmation' => 'تکرار رمز عبور',
        'code'                  => 'کد تأیید',
    ],
];