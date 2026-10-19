@php
    $endoConfig = $registerConfig['BASE']['ENDO'];
    
    $register = $register->additionalData(); // 데이터 가공 & 추가
@endphp

@include('register.include.status')

<div class="table-wrap">
    <table class="cst-table">
        <caption class="hide">Baseline | 진단 시점 검사</caption>
        <colgroup>
            <col style="width: 20%;">
            <col>
            <col style="width: 20%;">
            <col>
        </colgroup>

        <thead>
        <tr>
            <th scope="col" colspan="4">진단 시점 검사</th>
        </tr>
        </thead>

        <tbody>
        <tr>
            <th scope="row">최초 내시경 검사일</th>
            <td colspan="3" class="text-left ESS-CHK">
                <div class="form-group date">
                    <x-input.text field="b_endo_d_y" :data="$register->b_endo_d_y" :disabled="$register->is_endo_uk" class="form-item line small text-center dateY b_endo_d-input" maxlength="4" onlynumber/> /
                    <x-input.text field="b_endo_d_m" :data="$register->b_endo_d_m" :disabled="$register->is_endo_uk" class="form-item line small text-center dateM b_endo_d-input" maxlength="2" onlynumber/> /
                    <x-input.text field="b_endo_d_d" :data="$register->b_endo_d_d" :disabled="$register->is_endo_uk" class="form-item line small text-center dateD b_endo_d-input" maxlength="2" onlynumber/>
                    <img src="/assets/image/icon/ic_cal.png" alt="" class="target-replace-datepicker b_endo_d_calendar" data-target="b_endo_d" data-maxdate="{{ now()->format('Y-m-d') }}">

                    <div class="checkbox-wrap inline ml-10">
                        <x-input.checkbox field="b_endo_d_NP" value="1" text="Not performed" :data="$register->b_endo_d_NP" :active="true" class="ESS-CHK-NONE"/>
                        <x-input.checkbox field="b_endo_d_NA" value="1" text="Not applicable" :data="$register->b_endo_d_NA" :active="true" class="ESS-CHK-NONE"/>
                        <x-input.checkbox field="b_endo_d_uk" value="1" text="Unknown" :data="$register->b_endo_d_uk" :active="true" class="ESS-CHK-NONE"/>
                    </div>
                </div>
            </td>
        </tr>

        @if(!$register->is_uc && !$register->is_cd)
            @include('register.include.none-ibd')
        @else
            @if($register->is_uc)
                <tr>
                    <th scope="row">평가도구 종류 및 점수</th>
                    <td colspan="3" class="text-left ESS-CHK">
                        <div class="radio-wrap">
                            @foreach($endoConfig['b_UC_endo_k'] as $key => $val)
                                <x-input.radio field="b_UC_endo_k" value="{{ $key }}" :text="$val" :data="$register->b_UC_endo_k"/>
                            @endforeach

                            <span class="text ml-10">점수 :</span>
                            <x-input.text field="b_UC_endo_score" :data="$register->b_UC_endo_score" class="form-item line small" maxlength="2" onlynumber/> 점
                        </div>
                    </td>
                </tr>
            @endif

            @if($register->is_cd)
                <tr>
                    <th scope="row">평가도구 종류 및 점수</th>
                    <td colspan="3" class="text-left ESS-CHK">
                        <div class="radio-wrap">
                            @foreach($endoConfig['b_CD_endo_k'] as $key => $val)
                                <x-input.radio field="b_CD_endo_k" value="{{ $key }}" :text="$val" :data="$register->b_CD_endo_k"/>
                            @endforeach

                            <span class="text ml-10">점수 :</span>
                            <x-input.text field="b_CD_endo_score" :data="$register->b_CD_endo_score" class="form-item line small" maxlength="2" onlynumber/> 점
                        </div>
                    </td>
                </tr>
            @endif
        @endif

        <tr>
            <th scope="row">
                내시경 Severity
                <a href="javascript:void(0);" class="tooltip">
                    <img src="/assets/image/icon/ic_tooltip.png" alt="information">
                    <span class="tooltip-con" style="opacity: 1; display: none;">
                        UC MES 0, 1, 2, 3  <br>
                        UCEIS : 0~1, 2~4, 5~6, 7~8 <br>
                        SES-CD : 0~2, 3~6, 7~9, 10~12  <br>
                        CDEIS : 0~2, 3~8, 9~11, 12~
                    </span>
                </a>
            </th>

            <td colspan="3" class="text-left ESS-CHK">
                <div class="radio-wrap">
                    @foreach($endoConfig['b_endo_sev'] as $key => $val)
                        <x-input.radio field="b_endo_sev" value="{{ $key }}" :text="$val" :data="$register->b_endo_sev" class="NONE-CLICK"/>
                    @endforeach
                </div>
            </td>
        </tr>

        <tr class="b_endo_remi-tr" style="display: {{ $register->b_endo_sev != '0' ? 'none' : '' }} ">
            <th scope="row">
                Remission 발생일 / 점수
            </th>

            <td colspan="3" class="text-left ESS-CHK">
                <div class="form-group date">
                    <x-input.text field="b_endo_remi_d_y" :data="$register->b_endo_remi_d_y" class="form-item line small text-center dateY" maxlength="4" onlynumber/> /
                    <x-input.text field="b_endo_remi_d_m" :data="$register->b_endo_remi_d_m" class="form-item line small text-center dateM" maxlength="2" onlynumber/> /
                    <x-input.text field="b_endo_remi_d_d" :data="$register->b_endo_remi_d_d" class="form-item line small text-center dateD" maxlength="2" onlynumber/>
                    <img src="/assets/image/icon/ic_cal.png" alt="" class="target-replace-datepicker" data-target="b_endo_remi_d" data-maxdate="{{ now()->format('Y-m-d') }}">

                    <span class="text">점수 :</span>
                    <x-input.text field="b_endo_remi_sc" :data="$register->b_endo_remi_sc" class="form-item line small text-center dateD chk-active" maxlength="2" onlynumber/> 점
                </div>
            </td>
        </tr>

        <tr>
            <th scope="row">
                Involved segment
            </th>
            <td colspan="3" class="text-left ESS-CHK">
                <div class="checkbox-wrap">
                    @foreach($endoConfig['b_endo_inv_seg'] as $key => $val)
                        <x-input.checkbox field="{{ $key }}" value="1" :text="$val" class="b_endo_inv_seg-chk" :data="$register->{$key}"/>
                    @endforeach
                </div>
            </td>
        </tr>

        <tr>
            <th scope="row">최초 소장내시경 검사일</th>
            <td colspan="3" class="text-left ESS-CHK">
                <div class="form-group date">
                    <x-input.text field="b_entero_d_y" :data="$register->b_entero_d_y" :disabled="$register->is_entero_uk" class="form-item line small text-center dateY b_entero_d-input" maxlength="4" onlynumber/> /
                    <x-input.text field="b_entero_d_m" :data="$register->b_entero_d_m" :disabled="$register->is_entero_uk" class="form-item line small text-center dateM b_entero_d-input" maxlength="2" onlynumber/> /
                    <x-input.text field="b_entero_d_d" :data="$register->b_entero_d_d" :disabled="$register->is_entero_uk" class="form-item line small text-center dateD b_entero_d-input" maxlength="2" onlynumber/>
                    <img src="/assets/image/icon/ic_cal.png" alt="" class="target-replace-datepicker b_entero_d_calendar" data-target="b_entero_d" data-maxdate="{{ now()->format('Y-m-d') }}">

                    <div class="checkbox-wrap inline ml-10">
                        <x-input.checkbox field="b_entero_d_NP" value="1" text="Not performed" :data="$register->b_entero_d_NP" :active="true" class="ESS-CHK-NONE"/>
                        <x-input.checkbox field="b_entero_d_NA" value="1" text="Not applicable" :data="$register->b_entero_d_NA" :active="true" class="ESS-CHK-NONE"/>
                        <x-input.checkbox field="b_entero_d_uk" value="1" text="Unknown" :data="$register->b_entero_d_uk" :active="true" class="ESS-CHK-NONE"/>
                    </div>
                </div>
            </td>
        </tr>

        <tr>
            <th scope="row">소장내시경 Severity</th>
            <td colspan="3" class="text-left ESS-CHK">
                <div class="radio-wrap">
                    @foreach($endoConfig['b_entero_sev'] as $key => $val)
                        <x-input.radio field="b_entero_sev" value="{{ $key }}" :text="$val" :data="$register->b_entero_sev"/>
                    @endforeach
                </div>
            </td>
        </tr>
        </tbody>
    </table>
</div>

@push('register-script')
    <script>
        $(function () {
            validateEssChk();

            @if($register->is_uc)
                UC_action();
            @endif

            @if($register->is_cd)
                CD_action();
            @endif

            entro_sev();
        });

        function UC_score() {
            const $form = $(form);
            const b_UC_endo_k = $form.find('input[name=b_UC_endo_k]:checked').val() || '';
            const score = $form.find('#b_UC_endo_score').val();

            const target = 'input[name=b_endo_sev]';

            // 초기화
            $form.find(target).prop('checked', false).change();

            if (!isEmpty(b_UC_endo_k) && !isEmpty(score)) {

                if (b_UC_endo_k == '1') {
                    // MES
                    $form.find(`${target}:[value=${score}]`).prop('checked', true).change();
                } else {
                    // UCEIS
                    if (score == '0' || score == '1') {
                        $form.find(`${target}[value=0]`).prop('checked', true).change();
                    } else if (score == '2' || score == '3' || score == '4') {
                        $form.find(`${target}[value=1]`).prop('checked', true).change();
                    } else if (score == '5' || score == '6') {
                        $form.find(`${target}[value=2]`).prop('checked', true).change();
                    } else if (score == '7' || score == '8') {
                        $form.find(`${target}[value=3]`).prop('checked', true).change();
                    }
                }
            }

            validateEssChk();
        }

        function CD_score() {
            const $form = $(form);
            const b_CD_endo_k = $form.find('input[name=b_CD_endo_k]:checked').val() || '';
            const score = $form.find('#b_CD_endo_score').val();

            const target = 'input[name=b_endo_sev]';

            // 초기화
            $form.find(target).prop('checked', false).change();

            if (!isEmpty(b_CD_endo_k) && !isEmpty(score)) {

                if (b_CD_endo_k == '1') {
                    // SES-CD
                    if (score == '0' || score == '1' || score == '2') {
                        $form.find(`${target}[value=0]`).prop('checked', true).change();
                    } else if (score == '3' || score == '4' || score == '5' || score == '6') {
                        $form.find(`${target}[value=1]`).prop('checked', true).change();
                    } else if (score == '7' || score == '8' || score == '9') {
                        $form.find(`${target}[value=2]`).prop('checked', true).change();
                    } else if (score == '10' || score == '11' || score == '12') {
                        $form.find(`${target}[value=3]`).prop('checked', true).change();
                    }
                } else {
                    // CDEIS
                    if (score == '0' || score == '1' || score == '2') {
                        $form.find(`${target}[value=0]`).prop('checked', true).change();
                    } else if (score == '3' || score == '4' || score == '5' || score == '6' || score == '7' || score == '8') {
                        $form.find(`${target}[value=1]`).prop('checked', true).change();
                    } else if (score == '9' || score == '10' || score == '11') {
                        $form.find(`${target}[value=2]`).prop('checked', true).change();
                    } else if (score >= '12') {
                        $form.find(`${target}[value=3]`).prop('checked', true).change();
                    }
                }
            }

            validateEssChk();
        }

        function UC_action() {
            const $form = $(form);
            const is_b_endo_d_NP = $form.find('#b_endo_d_NP').is(':checked');
            const is_b_endo_d_NA = $form.find('#b_endo_d_NA').is(':checked');
            const is_b_endo_d_uk = $form.find('#b_endo_d_uk').is(':checked');

            const b_endo_d = $form.find('.b_endo_d-input');

            const b_UC_endo_k = $form.find('input[name=b_UC_endo_k]');
            const b_UC_endo_score = $form.find('#b_UC_endo_score');

            const b_endo_sev = $form.find('input[name=b_endo_sev]');
            const b_endo_inv_seg = $form.find('.b_endo_inv_seg-chk');

            const calendar = $form.find('.b_endo_d_calendar');

            if (is_b_endo_d_NP || is_b_endo_d_NA || is_b_endo_d_uk) {
                calendar.hide()

                b_endo_d.attr('disabled', true).val('');

                b_UC_endo_k.attr('disabled', true).prop('checked', false).change();
                b_UC_endo_score.attr('disabled', true).val('');

                b_endo_sev.attr('disabled', true).prop('checked', false).change();
                b_endo_inv_seg.attr('disabled', true).prop('checked', false).change();
            } else {
                calendar.show();

                b_endo_d.removeAttr('disabled');

                b_UC_endo_k.removeAttr('disabled');
                b_UC_endo_score.removeAttr('disabled');

                b_endo_sev.removeAttr('disabled');
                b_endo_inv_seg.removeAttr('disabled');
            }

            validateEssChk();
        }

        function CD_action() {
            const $form = $(form);
            const is_b_endo_d_NP = $form.find('#b_endo_d_NP').is(':checked');
            const is_b_endo_d_NA = $form.find('#b_endo_d_NA').is(':checked');
            const is_b_endo_d_uk = $form.find('#b_endo_d_uk').is(':checked');

            const b_endo_d = $form.find('.b_endo_d-input');

            const b_CD_endo_k = $form.find('input[name=b_CD_endo_k]');
            const b_CD_endo_score = $form.find('#b_CD_endo_score');

            const b_endo_sev = $form.find('input[name=b_endo_sev]');
            const b_endo_inv_seg = $form.find('.b_endo_inv_seg-chk');

            const calendar = $form.find('.b_endo_d_calendar');

            if (is_b_endo_d_NP || is_b_endo_d_NA || is_b_endo_d_uk) {
                calendar.hide()

                b_endo_d.attr('disabled', true).val('');

                b_CD_endo_k.attr('disabled', true).prop('checked', false).change();
                b_CD_endo_score.attr('disabled', true).val('');

                b_endo_sev.attr('disabled', true).prop('checked', false).change();
                b_endo_inv_seg.attr('disabled', true).prop('checked', false).change();
            } else {
                calendar.show();

                b_endo_d.removeAttr('disabled');

                b_CD_endo_k.removeAttr('disabled');
                b_CD_endo_score.removeAttr('disabled');

                b_endo_sev.removeAttr('disabled');
                b_endo_inv_seg.removeAttr('disabled');
            }

            validateEssChk();
        }

        function entro_sev() {
            const $form = $(form);
            const is_b_entero_d_NP = $form.find('#b_entero_d_NP').is(':checked');
            const is_b_entero_d_NA = $form.find('#b_entero_d_NA').is(':checked');
            const is_b_entero_d_uk = $form.find('#b_entero_d_uk').is(':checked');

            const b_entero_d = $form.find('.b_entero_d-input');
            const b_entero_sev = $form.find('input[name=b_entero_sev]');

            const calendar = $form.find('.b_entero_d_calendar');

            if (is_b_entero_d_NP || is_b_entero_d_NA || is_b_entero_d_uk) {
                calendar.hide()

                b_entero_d.attr('disabled', true).val('');

                b_entero_sev.attr('disabled', true).prop('checked', false).change();
            } else {
                calendar.show();

                b_entero_d.removeAttr('disabled');

                b_entero_sev.removeAttr('disabled');
            }

            validateEssChk();
        }

        function submitAction(next = false) {
            let ajaxData = newFormData(form);

            if (next) {
                ajaxData.append('next', true);
            }

            callMultiAjax(dataUrl, ajaxData);
        }


        $(document).on('change', '#b_endo_d_NP, #b_endo_d_NA, #b_endo_d_uk', function () {
            @if($register->is_uc)
                UC_action();
            @else
                CD_action();
            @endif
        });
        
        $(document).on('change', '#b_entero_d_NP, #b_entero_d_NA, #b_entero_d_uk', function () {
            entro_sev();
        });

        $(document).on('change', 'input[name=b_UC_endo_k]', function () {
            UC_score();
        });

        $(document).on('keyup', '#b_UC_endo_score', function () {
            UC_score();
        });

        $(document).on('change', 'input[name=b_CD_endo_k]', function () {
            CD_score();
        });

        $(document).on('keyup', '#b_CD_endo_score', function () {
            CD_score();
        });

        $(document).on('change', 'input[name=b_endo_sev]', function () {
            const value = $('input[name=b_endo_sev]:checked').val() || '';
            const remi_target = $(form).find('.b_endo_remi-tr');

            if (value == '0') {
                remi_target.show();
            } else {
                remi_target.hide();
                remi_target.find('input[type=text]').val('');
            }

            validateEssChk();
        });

        $(document).on('change', '#b_CD_endo_k', function () {
            const value = $(this).val();
            const target = 'input[name=b_endo_sev]';

            if (isEmpty(value)) {
                $(form).find(`${target}`).prop('checked', false);
            } else {

                switch (value) {
                    case '0':
                    case '1':
                    case '2':
                        $(form).find(`${target}[value=0]`).prop('checked', true);
                        break;

                    case '3':
                    case '4':
                    case '5':
                    case '6':
                        $(form).find(`${target}[value=1]`).prop('checked', true);
                        break;

                    case '7':
                    case '8':
                    case '9':
                        $(form).find(`${target}[value=2]`).prop('checked', true);
                        break;

                    default:
                        $(form).find(`${target}[value=3]`).prop('checked', true);
                        break;
                }
            }

            validateEssChk();
        });
    </script>
@endpush