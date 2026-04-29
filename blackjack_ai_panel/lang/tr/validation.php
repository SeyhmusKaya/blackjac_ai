<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Doğrulama Metinleri
    |--------------------------------------------------------------------------
    |
    | Aşağıdaki metinler, doğrulama sınıfı tarafından kullanılan varsayılan hata
    | mesajlarını içerir. Bu kuralların bazıları, boyut kuralları gibi birden
    | fazla sürüme sahiptir. Bu mesajları buradan düzenleyebilirsiniz.
    |
    */

    'accepted' => ':attribute kabul edilmelidir.',
    'active_url' => ':attribute geçerli bir URL olmalıdır.',
    'after' => ':attribute değeri :date tarihinden sonra olmalıdır.',
    'after_or_equal' => ':attribute değeri :date tarihinden sonra veya aynı tarihte olmalıdır.',
    'alpha' => ':attribute sadece harflerden oluşmalıdır.',
    'alpha_dash' => ':attribute sadece harfler, rakamlar ve tirelerden oluşmalıdır.',
    'alpha_num' => ':attribute sadece harfler ve rakamlar içermelidir.',
    'array' => ':attribute dizi olmalıdır.',
    'before' => ':attribute değeri :date tarihinden önce olmalıdır.',
    'before_or_equal' => ':attribute değeri :date tarihinden önce veya aynı tarihte olmalıdır.',
    'between' => [
        'numeric' => ':attribute değeri :min - :max arasında olmalıdır.',
        'file' => ':attribute değeri :min - :max kilobayt arasında olmalıdır.',
        'string' => ':attribute değeri :min - :max karakter arasında olmalıdır.',
        'array' => ':attribute değeri :min - :max arasında öğe içermelidir.',
    ],
    'boolean' => ':attribute alanı sadece doğru veya yanlış olabilir.',
    'confirmed' => ':attribute tekrarı eşleşmiyor.',
    'date' => ':attribute geçerli bir tarih olmalıdır.',
    'date_equals' => ':attribute ile :date aynı tarihler olmalıdır.',
    'date_format' => ':attribute :format biçimi ile eşleşmiyor.',
    'different' => ':attribute ile :other birbirinden farklı olmalıdır.',
    'digits' => ':attribute :digits haneli olmalıdır.',
    'digits_between' => ':attribute :min ile :max arasında haneli olmalıdır.',
    'dimensions' => ':attribute görseli geçersiz boyutlara sahiptir.',
    'distinct' => ':attribute alanı yinelenen bir değere sahiptir.',
    'email' => ':attribute formatı geçersiz.',
    'ends_with' => ':attribute aşağıdakilerden biriyle bitmelidir: :values',
    'exists' => 'Seçili :attribute geçersiz.',
    'file' => ':attribute dosya olmalıdır.',
    'filled' => ':attribute alanı gereklidir.',
    'gt' => [
        'numeric' => ':attribute değeri :value değerinden büyük olmalıdır.',
        'file' => ':attribute değeri :value kilobayttan büyük olmalıdır.',
        'string' => ':attribute değeri :value karakterden büyük olmalıdır.',
        'array' => ':attribute değeri :value adedinden fazla öğe içermelidir.',
    ],
    'gte' => [
        'numeric' => ':attribute değeri :value değerinden büyük veya eşit olmalıdır.',
        'file' => ':attribute değeri :value kilobayttan büyük veya eşit olmalıdır.',
        'string' => ':attribute değeri :value karakterden büyük veya eşit olmalıdır.',
        'array' => ':attribute değeri :value adedinden fazla veya eşit öğe içermelidir.',
    ],
    'image' => ':attribute alanı resim dosyası olmalıdır.',
    'in' => ':attribute değeri geçersiz.',
    'in_array' => ':attribute alanı :other içinde mevcut değil.',
    'integer' => ':attribute tamsayı olmalıdır.',
    'ip' => ':attribute geçerli bir IP adresi olmalıdır.',
    'ipv4' => ':attribute geçerli bir IPv4 adresi olmalıdır.',
    'ipv6' => ':attribute geçerli bir IPv6 adresi olmalıdır.',
    'json' => ':attribute geçerli bir JSON dizesi olmalıdır.',
    'lt' => [
        'numeric' => ':attribute değeri :value değerinden küçük olmalıdır.',
        'file' => ':attribute değeri :value kilobayttan küçük olmalıdır.',
        'string' => ':attribute değeri :value karakterden küçük olmalıdır.',
        'array' => ':attribute değeri :value adedinden az öğe içermelidir.',
    ],
    'lte' => [
        'numeric' => ':attribute değeri :value değerinden küçük veya eşit olmalıdır.',
        'file' => ':attribute değeri :value kilobayttan küçük veya eşit olmalıdır.',
        'string' => ':attribute değeri :value karakterden küçük veya eşit olmalıdır.',
        'array' => ':attribute değeri :value adedinden az veya eşit öğe içermelidir.',
    ],
    'max' => [
        'numeric' => ':attribute değeri :max değerinden küçük olmalıdır.',
        'file' => ':attribute değeri :max kilobayttan küçük olmalıdır.',
        'string' => ':attribute değeri :max karakterden küçük olmalıdır.',
        'array' => ':attribute değeri :max adedinden az öğe içermelidir.',
    ],
    'mimes' => ':attribute dosya biçimi :values olmalıdır.',
    'mimetypes' => ':attribute dosya biçimi :values olmalıdır.',
    'min' => [
        'numeric' => ':attribute değeri en az :min olmalıdır.',
        'file' => ':attribute değeri en az :min kilobayt olmalıdır.',
        'string' => ':attribute değeri en az :min karakter olmalıdır.',
        'array' => ':attribute değeri en az :min öğe içermelidir.',
    ],
    'not_in' => 'Seçili :attribute geçersiz.',
    'not_regex' => ':attribute biçimi geçersiz.',
    'numeric' => ':attribute sayı olmalıdır.',
    'password' => 'Parola geçersiz.',
    'present' => ':attribute alanı mevcut olmalıdır.',
    'regex' => ':attribute biçimi geçersiz.',
    'required' => ':attribute alanı gereklidir.',
    'required_if' => ':attribute alanı, :other :value değerine sahip olduğunda zorunludur.',
    'required_unless' => ':attribute alanı, :other :values değerine sahip olmadığında zorunludur.',
    'required_with' => ':attribute alanı :values varken zorunludur.',
    'required_with_all' => ':attribute alanı herhangi bir :values değeri varken zorunludur.',
    'required_without' => ':attribute alanı :values yokken zorunludur.',
    'required_without_all' => ':attribute alanı :values değerlerinden herhangi biri yokken zorunludur.',
    'same' => ':attribute ile :other eşleşmelidir.',
    'size' => [
        'numeric' => ':attribute :size olmalıdır.',
        'file' => ':attribute :size kilobayt olmalıdır.',
        'string' => ':attribute :size karakter olmalıdır.',
        'array' => ':attribute :size nesneye sahip olmalıdır.',
    ],
    'starts_with' => ':attribute şunlardan biri ile başlamalıdır: :values',
    'string' => ':attribute dizgi olmalıdır.',
    'timezone' => ':attribute geçerli bir saat dilimi olmalıdır.',
    'unique' => ':attribute zaten alınmış.',
    'uploaded' => ':attribute yüklemesi başarısız.',
    'url' => ':attribute biçimi geçersiz.',
    'uuid' => ':attribute geçerli bir UUID olmalıdır.',

    /*
    |--------------------------------------------------------------------------
    | Özelleştirilmiş Doğrulama Metinleri
    |--------------------------------------------------------------------------
    |
    | Bu alanda her nitelik için özel hata mesajları tanımlayabilirsiniz.
    |
    */

    'custom' => [
        'attribute-name' => [
            'rule-name' => 'custom-message',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Özelleştirilmiş Nitelik İsimleri
    |--------------------------------------------------------------------------
    |
    | Bu alanda, "email" yerine "E-Posta Adresi" gibi daha okunabilir
    | nitelik isimleri tanımlayabilirsiniz. Bu, mesajların daha temiz
    | görünmesini sağlar.
    |
    */

    'attributes' => [
        'name' => 'İsim',
        'email' => 'E-Posta Adresi',
        'password' => 'Şifre',
        'created_at' => 'Oluşturulma Tarihi',
        // Diğer nitelikler...
    ],

];
