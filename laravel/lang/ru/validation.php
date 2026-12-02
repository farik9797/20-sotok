<?php

// Тексты ошибок проверки для админки (правила, которые в ней используются); остальные — по-английски.
return [
    'required' => 'Заполните поле «:attribute».',
    'email' => 'В поле «:attribute» нужен адрес электронной почты.',
    'url' => 'В поле «:attribute» нужна ссылка, начиная с https://.',
    'unique' => 'Такое значение поля «:attribute» уже есть.',
    'regex' => 'Поле «:attribute» заполнено в неверном формате.',
    'date' => 'В поле «:attribute» нужна дата.',
    'numeric' => 'В поле «:attribute» нужно число.',
    'integer' => 'В поле «:attribute» нужно целое число.',
    'image' => 'В поле «:attribute» можно загрузить только изображение.',
    'mimes' => 'В поле «:attribute» допустимы файлы: :values.',
    'mimetypes' => 'В поле «:attribute» допустимы файлы: :values.',
    'uploaded' => 'Не удалось загрузить файл в поле «:attribute».',
    'array' => 'Поле «:attribute» заполнено неверно.',
    'min' => [
        'string' => 'В поле «:attribute» не меньше :min символов.',
        'numeric' => 'В поле «:attribute» не меньше :min.',
        'array' => 'В поле «:attribute» не меньше :min элементов.',
        'file' => 'Файл в поле «:attribute» — не меньше :min КБ.',
    ],
    'max' => [
        'string' => 'В поле «:attribute» не больше :max символов.',
        'numeric' => 'В поле «:attribute» не больше :max.',
        'array' => 'В поле «:attribute» не больше :max файлов.',
        'file' => 'Файл в поле «:attribute» — не больше :max КБ.',
    ],
];
