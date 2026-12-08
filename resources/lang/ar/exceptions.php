<?php

declare(strict_types=1);

return [
    'invalid_input' => 'يجب أن يكون مدخل الفلترة طلبًا أو مصفوفة أو null؛ تم تمرير :type.',
    'class_not_found' => 'كلاس الفلتر [:class] غير موجود.',
    'not_a_filter' => 'يجب أن يكون كلاس الفلتر [:class] كلاسًا قابلًا للإنشاء يرث من :base.',
    'duplicate_class' => 'كلاس الفلتر [:class] مسجّل أكثر من مرة.',
    'duplicate_key' => 'الفلتران :first و :second يقرآن مفتاح الإدخال نفسه [:key]؛ أعطِ أحدهما مفتاحًا آخر باستخدام #[From].',
    'builder_parameter' => 'يجب ألا يستقبل الفلتر :filter منشئ الاستعلام؛ استخدم $this->builder بدلًا من ذلك.',
    'too_many_parameters' => 'يجب أن يستقبل الفلتر :filter معاملًا واحدًا للقيمة على الأكثر؛ تم تعريف :count.',
    'unsupported_type' => 'نوع القيمة [:type] في الفلتر :filter غير مدعوم؛ استخدم string أو int أو float أو bool أو array أو enum مدعومًا بقيمة، أو صيغها التي تقبل null، أو بدون نوع.',
    'empty_key' => 'يجب ألا يستخدم الفلتر :filter مفتاح إدخال فارغًا.',
    'fallback_presence' => 'الفلتر :filter لا يستقبل قيمة، لذلك لا يمكن أن يكون له #[Fallback].',
    'fallback_authorize' => 'لا يمكن أن يجمع الفلتر :filter بين #[Fallback] و#[Authorize]: القيمة الاحتياطية تُطبَّق على الطلبات التي لا ترسل شيئًا.',
    'invalid_fallback' => 'قيمة #[Fallback] في الفلتر :filter غير صالحة: :reason',
    'invalid_value' => 'الفلتر [:key] يتوقع :expected؛ تم تمرير :received.',
    'one_of' => 'إحدى القيم :values',
    'nullable' => ':type أو null',
];
