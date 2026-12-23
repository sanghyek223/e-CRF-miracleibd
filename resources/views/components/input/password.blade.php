@php
    /*
        기본 사용법 Components 호출시
        : 없으면 → 문자열
        : 있으면 → PHP 표현식

        field => 필드명 (필수)
        :data => value (PHP 데이터)
    */

    $data = $data ?? '';
    $exceptAttributes = ['data', 'field'];
@endphp

<input
        type="password" id="{{ $field }}" name="{{ $field }}" value="{{ $data }}"
        {{ $attributes->except($exceptAttributes) }}
>