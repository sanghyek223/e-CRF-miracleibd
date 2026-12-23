@php
    /*
        기본 사용법 Components 호출시
        : 없으면 → 문자열
        : 있으면 → PHP 표현식

        field => 필드명 (필수)
        value => value 값 (필수)
        text => 노출 명 (필수)
        data => 데이터
        active => .target-active 클래스 사용시
        active2 => .target-text 클래스 사용시
    */

    $data ??= null;
    $value ??= null;
    $exceptAttributes = ['text', 'data', 'field', 'active', 'active2'];
@endphp

<div>
    <label class="checkbox-group">
        <input
                type="checkbox" id="{{ $id ?? $field . $value }}" name="{{ $field }}" value="{{ $value }}"
                {{ $attributes->except($exceptAttributes) }}
                @checked(!is_null($data) && in_array($value, $data))
                @isset($active) data-active="{{ $active ? 'true' : 'false' }}" @endisset
                @isset($active2) data-active2="{{ $active2 ? 'true' : 'false' }}" @endisset
        >
        {!! $text ?? '' !!}
    </label>
</div>
