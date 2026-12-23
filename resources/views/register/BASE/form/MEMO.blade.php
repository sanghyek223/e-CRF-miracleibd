@php
    $memoConfig = $registerConfig['BASE']['MEMO'];

    $register = $register->additionalData(); // 데이터 가공 & 추가
@endphp

@include('register.include.status')

<div class="table-wrap">
    <table class="cst-table">
        <caption class="hide">Memo</caption>
        <colgroup>
            <col style="width: 20%;">
            <col>
        </colgroup>
        <thead>
        <tr>
            <th scope="col" colspan=2">Memo</th>
        </tr>
        </thead>
        <tbody>
        <tr>
            <th scope="row">구분</th>
            <td class="text-left ESS-CHK">
                <div class="checkbox-wrap n4">
                    @foreach($memoConfig['b_memo_k'] as $key => $val)
                        @continue($key == 'b_memo_k5')
                        <x-input.checkbox field="{{ $key }}" value="1" :text="$val" :data="[$register->{$key}]"/>
                    @endforeach
                </div>

                <div class="checkbox-wrap">
                    @foreach($memoConfig['b_memo_k'] as $key => $val)
                        @continue($key != 'b_memo_k5')
                        <x-input.checkbox field="{{ $key }}" value="1" :text="$val" :data="[$register->{$key}]"/>
                        <x-input.text field="b_memo_ow" :data="$register->b_memo_ow" :disabled="$register->{$key} != '1'" class="form-item large"/>
                    @endforeach
                </div>
            </td>
        </tr>

        <tr>
            <th scope="row">메모</th>
            <td class="text-left  ESS-CHK">
                <textarea name="b_memo" id="b_memo" cols="30" rows="10" class="form-item">{{ $register?->b_memo }}</textarea>
            </td>
        </tr>
        </tbody>
    </table>
</div>

@push('register-script')
    <script>
        $(function () {
            validateEssChk();
        });

        function submitAction(next = false) {
            let ajaxData = newFormData(form);

            if (next) {
                ajaxData.append('next', true);
            }

            callMultiAjax(dataUrl, ajaxData);
        }

        $(document).on('change', `${form} input[name=b_memo_k5]`, function () {
            const checked = $(form).find('input[name=b_memo_k5]').is(':checked');
            const target = $(form).find('#b_memo_ow');

            if (checked) {
                target.prop('disabled', false);
            } else {
                target.prop('disabled', true).val('');
            }

            validateEssChk();
        });
    </script>
@endpush