<?php

return [
    'required' => ':attribute ဖြည့်ရန် လိုအပ်ပါသည်။',
    'string' => ':attribute သည် စာသားဖြစ်ရပါမည်။',
    'integer' => ':attribute သည် ကိန်းပြည့်ဖြစ်ရပါမည်။',
    'numeric' => ':attribute သည် နံပါတ်ဖြစ်ရပါမည်။',
    'min' => [
        'numeric' => ':attribute သည် အနည်းဆုံး :min ဖြစ်ရပါမည်။',
        'string' => ':attribute သည် အနည်းဆုံး အက္ခရာ :min လုံး ဖြစ်ရပါမည်။',
    ],
    'max' => [
        'numeric' => ':attribute သည် အများဆုံး :max ထက် မကျော်ရပါ။',
        'string' => ':attribute သည် အများဆုံး အက္ခရာ :max လုံး ထက် မကျော်ရပါ။',
    ],
    'confirmed' => ':attribute အတည်ပြုချက် မကိုက်ညီပါ။',
    'unique' => ':attribute ကို အသုံးပြုပြီးဖြစ်သည်။',
    'attributes' => [
        'username' => 'အသုံးပြုသူအမည်',
        'password' => 'စကားဝှက်',
        'title' => 'ခေါင်းစဉ်',
        'description' => 'ဖော်ပြချက်',
        'role' => 'အခန်းကဏ္ဍ',
        'week_number' => 'အပတ်နံပါတ်',
        'unlock_after_days' => 'ဖွင့်ရန် ရက်',
        'sort_order' => 'အစဉ်လိုက်နံပါတ်',
        'total_marks' => 'စုစုပေါင်းအမှတ်',
        'mark_per_question' => 'မေးခွန်းတစ်ခုလျှင် အမှတ်',
        'time_limit_seconds' => 'အချိန်ကန့်သတ်',
    ],
];
