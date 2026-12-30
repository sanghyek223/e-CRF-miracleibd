@php
    $dxConfig = $registerConfig['BASE']['DX'];
    $b_bio_max = $dxConfig['b_bio_max'];

    $register = $register->additionalData(); // 데이터 가공 & 추가

    $uc_display = $register->is_uc ? '' : 'none';
    $cd_display = $register->is_cd ? '' : 'none';

    $eim_display = $register->is_eim ? '' : 'none';
    $med_display = $register->is_med ? '' : 'none';
    $bio_display = $register->is_bio ? '' : 'none';
    $steroid_display = $register->is_steroid ? '' : 'none';
@endphp

@include('register.include.status')

<div class="table-wrap">
    <table class="cst-table">
        <caption class="hide">Baseline | 진단 시점 정보</caption>
        <colgroup>
            <col style="width: 20%;">
            <col>
            <col style="width: 20%;">
            <col>
        </colgroup>

        <thead>
        <tr>
            <th scope="col" colspan="4">진단 시점 정보</th>
        </tr>
        </thead>

        <tbody>
        <tr>
            <th scope="row">진단일</th>
            <td class="text-left ESS-CHK">
                <div class="form-group date">
                    <x-input.text field="IBD_d_y" :data="$register->IBD_d_y" :disabled="$register->is_IBD_d_unknown" class="form-item line small text-center dateY IBD-date date-calc" maxlength="4" onlynumber/> /
                    <x-input.text field="IBD_d_m" :data="$register->IBD_d_m" :disabled="$register->is_IBD_d_unknown" class="form-item line small text-center dateM IBD-date date-calc" maxlength="2" onlynumber/> /
                    <x-input.text field="IBD_d_d" :data="$register->IBD_d_d" :disabled="$register->is_IBD_d_unknown" class="form-item line small text-center dateD IBD-date date-calc" maxlength="2" onlynumber/>
                    <img src="/assets/image/icon/ic_cal.png" alt="" class="target-replace-datepicker date-calc" data-target="IBD_d" data-maxdate="{{ now()->format('Y-m-d') }}">

                    <div class="checkbox-wrap inline ml-10">
                        <x-input.checkbox field="IBD_d_unknown" value="1" text="Unknown" :data="[$register->IBD_d_unknown]" class="ESS-CHK-NONE"/>
                    </div>
                </div>
            </td>

            <th scope="row">진단 시 나이</th>
            <td class="text-left ESS-CHK">
                만 <x-input.text field="IBD_age" :data="$register->IBD_age" :disabled="$register->is_IBD_d_unknown" class="form-item small text-center" readonly style="background-color: #ffffff"/> 세
            </td>
        </tr>

        <tr>
            <th scope="row">초기 IBD Type</th>
            <td colspan="3" class="text-left ESS-CHK">
                <div class="radio-wrap">
                    @foreach($dxConfig['IBD_type'] as $key => $val)
                        <x-input.radio field="IBD_type" value="{{ $key }}" :text="$val" :data="$register->IBD_type" class="{{ !empty($register->IBD_type) ? 'NONE-CLICK' : '' }}"/>
                    @endforeach
                </div>
            </td>
        </tr>

        <tr>
            <th scope="row">
                키
                <a href="javascript:void(0);" class="tooltip"><!-- 26.10.07 -->
                    <img src="/assets/image/icon/ic_tooltip.png" alt="information">
                    <span class="tooltip-con" style="opacity: 1; display: none;">
                        예시: 163cm – 소수점 첫째 자리에서 반올림하여 정수로 입력
                    </span>
                </a>
            </th>
            <td class="text-left ESS-CHK">
                <x-input.text field="b_HT" :data="$register->b_HT" class="form-item small text-center" onlynumber/> cm
            </td>

            <th scope="row">
                체중
                <a href="javascript:void(0);" class="tooltip"><!-- 26.10.07 -->
                    <img src="/assets/image/icon/ic_tooltip.png" alt="information">
                    <span class="tooltip-con" style="opacity: 1; display: none;">
                        예시: 53kg – 소수점 첫째 자리에서 반올림하여 정수로 입력
                    </span>
                </a>
            </th>
            <td class="text-left ESS-CHK">
                <x-input.text field="b_WT" :data="$register->b_WT" class="form-item small text-center" onlynumber/> kg
            </td>
        </tr>

        <tr>
            <th scope="row">BMI</th>
            <td colspan="3" class="text-left ESS-CHK">
                <x-input.text field="b_BMI" :data="$register->b_BMI" class="form-item small text-center" readonly style="background-color: #ffffff"/> ㎏/㎡
            </td>
        </tr>

        <tr>
            <th scope="row">
                NUDT
            </th>
            <td class="text-left ESS-CHK">
                <div class="radio-wrap">
                    @foreach($dxConfig['b_NUDT'] as $key => $val)
                        <x-input.radio field="b_NUDT" value="{{ $key }}" :text="$val" :data="$register->b_NUDT"/>
                    @endforeach

                    <div>
                        유전자형: <x-input.text field="b_NUDT_type" :data="$register->b_NUDT_type" class="form-item small text-center"/>
                    </div>
                </div>
            </td>

            <th scope="row">
                TPMT
            </th>
            <td class="text-left ESS-CHK">
                <div class="radio-wrap">
                    @foreach($dxConfig['b_TPMT'] as $key => $val)
                        <x-input.radio field="b_TPMT" value="{{ $key }}" :text="$val" :data="$register->b_TPMT"/>
                    @endforeach

                    <div>
                        유전자형: <x-input.text field="b_TPMT_type" :data="$register->b_TPMT_type" class="form-item small text-center"/>
                    </div>
                </div>
            </td>
        </tr>

        <tr class="uc-tr" style="display: {{ $uc_display }}">
            <th colspan="4" class="active">UC</th>
        </tr>

        <tr class="uc-tr" style="display: {{ $uc_display }}">
            <th scope="row">Location</th>
            <td class="text-left ESS-CHK">
                <div class="radio-wrap">
                    @foreach($dxConfig['uc_location'] as $key => $val)
                        <x-input.radio field="b_UC_l" value="{{ $key }}" :text="$val" :data="$register->b_UC_l"/>
                    @endforeach
                </div>

                <div class="checkbox-wrap">
                    <x-input.checkbox field="b_UC_atypical" value="1" text="Atypical feature" class="ESS-CHK-NONE" :data="[$register->b_UC_atypical]"/>
                </div>
            </td>

            <th scope="row">Severity</th>
            <td class="text-left ESS-CHK">
                <div class="radio-wrap">
                    @foreach($dxConfig['uc_severity'] as $key => $val)
                        <x-input.radio field="b_UC_sev" value="{{ $key }}" :text="$val" :data="$register->b_UC_sev"/>
                    @endforeach
                </div>
            </td>
        </tr>

        <tr class="atypical-tr" style="display: {{ $register->b_UC_atypical != '1' ? 'none' : '' }}">
            <th scope="row">Atypical feature</th>
            <td colspan="3" class="text-left ESS-CHK">
                <div class="radio-wrap">
                    @foreach($dxConfig['b_UC_atypical_k'] as $key => $val)
                        @if($key != '4')
                            <x-input.radio field="b_UC_atypical_k" value="{{ $key }}" :text="$val" :data="$register->b_UC_atypical_k"/>
                        @else
                            <div class="inWrap">
                                <x-input.radio2 field="b_UC_atypical_k" value="{{ $key }}" :text="$val" :data="$register->b_UC_atypical_k"/>
                                ( <x-input.text field="b_UC_atypical_ow" :data="$register->b_UC_atypical_ow" :disabled="$register->b_UC_atypical_k != '4'" class="form-item large"/> )
                            </div>
                        @endif
                    @endforeach
                </div>
            </td>
        </tr>

        <tr class="cd-tr" style="display: {{ $cd_display }}">
            <th colspan="4" class="active">CD</th>
        </tr>

        <tr class="cd-tr" style="display: {{ $cd_display }}">
            <th scope="row">Location</th>
            <td class="text-left ESS-CHK">
                <div class="radio-wrap">
                    @foreach($dxConfig['cd_location'] as $key => $val)
                        <x-input.radio field="b_CD_l" value="{{ $key }}" :text="$val" :data="$register->b_CD_l"/>
                    @endforeach
                </div>
            </td>

            <th scope="row">L4 (Upper GI)</th>
            <td class="text-left ESS-CHK">
                <div class="radio-wrap">
                    @foreach($registerConfig['yn'] as $key => $val)
                        <x-input.radio field="b_CD_L4" value="{{ $key }}" :text="$val" :data="$register->b_CD_L4"/>
                    @endforeach
                </div>
            </td>
        </tr>

        <tr class="cd-tr" style="display: {{ $cd_display }}">
            <th scope="row">Severity</th>
            <td class="text-left ESS-CHK">
                <div class="radio-wrap">
                    @foreach($dxConfig['cd_severity'] as $key => $val)
                        <x-input.radio field="b_CD_sev" value="{{ $key }}" :text="$val" :data="$register->b_CD_sev"/>
                    @endforeach
                </div>
            </td>

            <th scope="row">Behavior</th>
            <td class="text-left ESS-CHK">
                <div class="radio-wrap">
                    @foreach($dxConfig['behavior'] as $key => $val)
                        <x-input.radio field="b_CD_behav" value="{{ $key }}" :text="$val" :data="$register->b_CD_behav"/>
                    @endforeach
                </div>
            </td>
        </tr>

        <tr class="cd-tr" style="display: {{ $cd_display }}">
            <th scope="row">Perianal Modifier</th>
            <td colspan="3" class="text-left ESS-CHK">
                <div class="radio-wrap">
                    @foreach($registerConfig['yn'] as $key => $val)
                        <x-input.radio field="b_CD_PA_modi" value="{{ $key }}" :text="$val" :data="$register->b_CD_PA_modi"/>
                    @endforeach
                </div>
            </td>
        </tr>

        <tr>
            <th colspan="4" class="active">장외증상 (EIM)</th>
        </tr>

        <tr>
            <th scope="row">장외증상 유무</th>
            <td colspan="3" class="text-left ESS-CHK">
                <div class="radio-wrap">
                    @foreach($registerConfig['yn'] as $key => $val)
                        <x-input.radio field="b_EIM" value="{{ $key }}" :text="$val" :data="$register->b_EIM"/>
                    @endforeach
                </div>
            </td>
        </tr>

        <tr class="eim-tr" style="display: {{ $eim_display }}">
            <th scope="row">장외증상</th>
            <td colspan="3" class="text-left ESS-CHK">
                <div class="checkbox-wrap n4">
                    @foreach($dxConfig['b_EIM_k'] as $key => $val)
                        @break($key == 'b_EIM_other')
                        <x-input.checkbox field="{{ $key }}" value="1" :text="$val" :data="[$register->{$key}]"/>
                    @endforeach
                </div>

                <div class="checkbox-wrap">
                    @foreach($dxConfig['b_EIM_k'] as $key => $val)
                        @continue($key != 'b_EIM_other')
                        <x-input.checkbox field="{{ $key }}" value="1" :text="$val" :data="[$register->{$key}]"/>
                        <x-input.text field="b_EIM_k_ow" :data="$register->b_EIM_k_ow" :disabled="$register->{$key} != '1'" class="form-item large"/>
                    @endforeach
                </div>
            </td>
        </tr>

        <tr>
            <th colspan="4" class="active">약물</th>
        </tr>

        <tr>
            <th scope="row">약물 투약 여부</th>
            <td colspan="3" class="text-left ESS-CHK">
                <div class="radio-wrap">
                    @foreach($registerConfig['yn'] as $key => $val)
                        <x-input.radio field="b_med" value="{{ $key }}" :text="$val" :data="$register->b_med"/>
                    @endforeach
                </div>
            </td>
        </tr>

        <tr class="med-tr" style="display: {{ $med_display }}">
            <th scope="row">5-ASA</th>
            <td class="text-left ESS-CHK">
                <div class="radio-wrap">
                    @foreach($registerConfig['yn'] as $key => $val)
                        <x-input.radio field="b_5ASA" value="{{ $key }}" :text="$val" :data="$register->b_5ASA"/>
                    @endforeach

                    (<x-input.checkbox field="b_5ASA_PO" value="{{ $key }}" text="경구약" :data="[$register->b_5ASA_PO]" class="b_5ASA-check" :disabled="!$register->is_b_5ASA"/>
                    <x-input.checkbox field="b_5ASA_PR" value="{{ $key }}" text="좌약" :data="[$register->b_5ASA_PR]"  class="b_5ASA-check" :disabled="!$register->is_b_5ASA"/>)
                </div>
            </td>

            <th scope="row">Azathioprine</th>
            <td class="text-left ESS-CHK">
                <div class="radio-wrap">
                    @foreach($registerConfig['yn'] as $key => $val)
                        <x-input.radio field="b_aza" value="{{ $key }}" :text="$val" :data="$register->b_aza"/>
                    @endforeach
                </div>
            </td>
        </tr>

        <tr class="med-tr" style="display: {{ $med_display }}">
            <th scope="row">Methotrexate</th>
            <td class="text-left ESS-CHK">
                <div class="radio-wrap">
                    @foreach($registerConfig['yn'] as $key => $val)
                        <x-input.radio field="b_MTX" value="{{ $key }}" :text="$val" :data="$register->b_MTX"/>
                    @endforeach

                    (<x-input.checkbox field="b_MTX_IV" value="{{ $key }}" text="IV/SQ" :data="[$register->b_MTX_IV]" class="b_MTX-check" :disabled="!$register->is_b_MTX"/>
                    <x-input.checkbox field="b_MTX_PO" value="{{ $key }}" text="PO" :data="[$register->b_MTX_PO]"  class="b_MTX-check" :disabled="!$register->is_b_MTX"/>)
                </div>
            </td>

            <th scope="row">
                Steroid
                <button type="button" class="btn btn-small color-type3 st-high-tag add-steroid-date" title="추가" style="margin-top: -5px;margin-left: 5px; display: {{  $steroid_display }}">
                    투여일 추가
                </button>
            </th>
            <td class="text-left ESS-CHK">
                <div class="radio-wrap">
                    @foreach($registerConfig['yn'] as $key => $val)
                        <x-input.radio field="b_st" value="{{ $key }}" :text="$val" :data="$register->b_st"/>
                    @endforeach
                </div>

                <div class="checkbox-wrap mt-10 st-high-tag" style="display: {{ $steroid_display }}">
                    <x-input.checkbox field="b_st_high" value="1" text="고용량 투여" class="ESS-CHK-NONE" :data="[$register->b_st_high]"/>
                </div>

                <div class="form-group mt-5 st-high-tag" style="display: {{ $steroid_display }}">
                    - 투여 횟수: <x-input.text field="b_st_high_cnt" value="1" class="form-item line small text-center" :data="$register->b_st_high_cnt"/> 회
                </div>

                @for($i = 1; $i <= $dxConfig['st_high_max']; $i++)
                    @continue($i != 1 && $register->b_st_d_cnt < $i)
                    @php
                        $field_b_st_target = "b_st_high_d{$i}";
                        $field_b_st_high_y = "b_st_high_d{$i}_y";
                        $field_b_st_high_m = "b_st_high_d{$i}_m";
                        $field_b_st_high_d = "b_st_high_d{$i}_d";
                    @endphp
                    <div @class(['form-group date mt-5 st-high-date', 'st-high-tag' => $i == 1]) style="display: {{ $steroid_display }}">
                        - 투여일:
                        <x-input.text field="{{ $field_b_st_high_y }}" :data="$register->{$field_b_st_high_y}" class="form-item line small text-center dateY" maxlength="4" onlynumber/> /
                        <x-input.text field="{{ $field_b_st_high_m }}" :data="$register->{$field_b_st_high_m}" class="form-item line small text-center dateM" maxlength="2" onlynumber/> /
                        <x-input.text field="{{ $field_b_st_high_d }}" :data="$register->{$field_b_st_high_d}" class="form-item line small text-center dateD" maxlength="2" onlynumber/>
                        <img src="/assets/image/icon/ic_cal.png" alt="" class="target-replace-datepicker" data-target="{{ $field_b_st_target }}" data-maxdate="{{ now()->format('Y-m-d') }}">

                        @if($i !== 1)
                            <a href="javascript:void(0);" class="btn btn-detail-del del-steroid-date" title="삭제">−</a>
                        @endif
                    </div>
                @endfor
            </td>
        </tr>

        <tr class="med-tr" style="display: {{ $med_display }}">
            <th scope="row">상급치료제(advanced therapy) 투약 여부</th>
            <td colspan="3" class="text-left ESS-CHK">
                <div class="radio-wrap">
                    @foreach($registerConfig['yn'] as $key => $val)
                        <x-input.radio field="b_bio" value="{{ $key }}" :text="$val" :data="$register->b_bio"/>
                    @endforeach
                </div>
            </td>
        </tr>

        <tr class="bio-tr" style="display: {{ $bio_display }}">
            <th colspan="4" class="active has-btn nbdb">
                상급치료제(advanced therapy) 상세 현황
                <a href="javascript:void(0);"  class="btn btn-small color-type3 bio-detail-add" title="추가">Biologics 추가</a>
            </th>
        </tr>

        <tr class="bio-tr" style="display: {{ $bio_display }}">
            <td colspan="4" class="has-tbl nobd">
                <table class="inner-tbl">
                    <colgroup>
                        <col style="width: 12%;">
                        <col style="width: auto;">
                        <col style="width: 21%;">
                        <col style="width: 21%;">
                        <col style="width: 10%;">
                        <col style="width: 10%;">
                    </colgroup>

                    <thead>
                    <tr>
                        <th scope="col">차수</th>
                        <th scope="col">Name</th>
                        <th scope="col">투약 시작일</th>
                        <th scope="col">투약 종료일</th>
                        <th scope="col">용량</th>
                        <th scope="col">투여주기</th>
                    </tr>
                    </thead>

                    <tbody id="bio-detail-tbody">
                    @for($i = 1; $i <= $b_bio_max; $i++)
                        @if($i !== 1 && $i > $register->b_bio_cnt) @continue @endif
                        @include('register.BASE.include.DX-bio-detail', [ 'eq' => $i, 'register' => $register ])
                    @endfor
                    </tbody>
                </table>
            </td>
        </tr>
        </tbody>
    </table>
</div>

@push('register-script')
    <script>
        const birth = '{{ $patient->birth_d }}';
        const b_bio_max = @json($b_bio_max);

        $(function () {
            validateEssChk();
        });

        function submitAction(next = false) {
            let ajaxData = newFormData(form);

            const b_st_d_cnt = $(form).find('input[name=b_st]:checked').val() == '1'
                ? $(form).find('.st-high-date').length
                : 0;

            ajaxData.append('b_st_d_cnt', b_st_d_cnt);
            ajaxData.append('b_bio_cnt', $(form).find('.bio-detail-tr').length);

            if (next) {
                ajaxData.append('next', true);
            }

            callMultiAjax(dataUrl, ajaxData);
        }

        function dateCalc() {
            let calc = true;
            let age = '';

            $('input[type=text].date-calc').each(function (index, item) {
                if (isEmpty($(item).val())) {
                    calc = false;
                    return false;
                }
            });

            if (calc) {
                const IBD_STR   = $('#IBD_d_y').val() + "-" + $('#IBD_d_m').val() + '-' + $('#IBD_d_d').val();

                // 엄격 모드 + 포맷 지정
                const BIRTH_FORMAT = moment(birth, 'YYYY-MM-DD', true);
                const IBD_FORMAT   = moment(IBD_STR, 'YYYY-MM-DD', true);

                // 유효성 체크
                if (!BIRTH_FORMAT.isValid() || !IBD_FORMAT.isValid()) {
                    console.warn('날짜 형식 불일치');
                    return;
                }

                // 미래 날짜 방지 (옵션)
                if (IBD_FORMAT.isBefore(BIRTH_FORMAT)) {
                    console.warn('진단일이 생년월일보다 빠름');
                    alert("진단일이 생년월일보다 이전 날짜로 입력되었습니다.\n생년월일과 진단일을 다시 확인해 주십시오.");

                    $(`#IBD_d_y`).val('');
                    $(`#IBD_d_m`).val('');
                    $(`#IBD_d_d`).val('');
                    return;
                }

                age = IBD_FORMAT.diff(BIRTH_FORMAT, 'years');
            }

            $(form).find('#IBD_age').val(age);
            validateEssChk();
        }

        $(document).on('change', `${form} input[name=IBD_d_unknown]`, function () {
            const checked = $(this).is(':checked');
            const target_date = $(form).find('.IBD-date');
            const target_age = $(form).find('#IBD_age');

            if (checked) {
                target_date.val('');
                target_age.val('');
            }

            target_date.prop('disabled', checked);
            target_age.prop('disabled', checked);

            validateEssChk();
        });

        $(document).on('change', `${form} input[name=IBD_type]`, function () {
            const type = $(form).find('input[name=IBD_type]:checked').val() || '';
            const type1_target = $(form).find('.uc-tr');
            const type2_target = $(form).find('.cd-tr');

            switch (type) {
                case '1':
                    type1_target.show();

                    type2_target.hide();
                    type2_target.find('input[type=radio]').prop('checked', false).change();
                    break;

                case '2':
                    type2_target.show();

                    type1_target.hide();
                    type1_target.find('input[type=radio]').prop('checked', false).change();
                    type1_target.find('input[type=checkbox]').prop('checked', false).change();
                    break;

                default:
                    type1_target.hide();
                    type1_target.find('input[type=radio]').prop('checked', false).change();
                    type1_target.find('input[type=checkbox]').prop('checked', false).change();

                    type2_target.hide();
                    type2_target.find('input[type=radio]').prop('checked', false);
                    break;
            }

            validateEssChk();
        });

        $(document).on('keyup', `${form} input[name=b_HT], ${form} input[name=b_WT]`, function () {
            const b_HT = $(form).find('input[name=b_HT]').val() || '';
            const b_WT = $(form).find('input[name=b_WT]').val() || '';
            let bmi = '';

            if (!isEmpty(b_HT) && !isEmpty(b_WT)) {
                const height_m = parseFloat(b_HT) / 100; // cm -> m
                const weight_kg = parseFloat(b_WT);

                if (height_m > 0 && !isNaN(weight_kg)) {
                    bmi = (weight_kg / (height_m * height_m)).toFixed(2); // 소수점 2자리
                }
            }

            $(form).find('#b_BMI').val(bmi);
        });

        $(document).on('change', `${form} input[name=b_UC_atypical]`, function () {
            const checked = $(this).is(':checked');
            const target = $(form).find('.atypical-tr');

            if (checked) {
                target.show();
            } else {
                target.hide();
                target.find('input[type=text]').val('');
                target.find('input[type=radio]').prop('checked', false).change();
            }

            validateEssChk();
        });

        $(document).on('change', `${form} input[name=b_UC_atypical_k]`, function () {
            const checked = $(this).is(':checked');
            const value = $(this).val();
            const target = $(form).find('#b_UC_atypical_ow');

            if (checked && value == '4') {
                target.removeAttr('disabled');
            } else {
                target.val('');
                target.attr('disabled', true);
            }

            validateEssChk();
        });

        $(document).on('change', `${form} input[name=b_EIM]`, function () {
            const value = $(form).find('input[name=b_EIM]:checked').val() || '';
            const target = $(form).find('.eim-tr');

            if (parseInt(value) === 1) {
                target.show();
            } else {
                target.hide();
                target.find('input[type=text]').val('');
                target.find('input[type=radio]').prop('checked', false).change();
            }

            validateEssChk();
        });

        $(document).on('change', `${form} input[name=b_EIM_other]`, function () {
            const checked = $(form).find('input[name=b_EIM_other]').is(':checked');
            const target = $(form).find('#b_EIM_k_ow');

            if (checked) {
                target.removeAttr('disabled');
            } else {
                target.attr('disabled', true).val('');
            }

            validateEssChk();
        });

        $(document).on('change', `${form} input[name=b_med]`, function () {
            const value = $(form).find('input[name=b_med]:checked').val() || '';
            const target = $(form).find('.med-tr');

            if (parseInt(value) === 1) {
                target.show();
            } else {
                target.hide();
                target.find('input[type=radio]').prop('checked', false);
            }

            validateEssChk();
        });

        $(document).on('change', `${form} input[name=b_5ASA]`, function () {
            const value = $(form).find('input[name=b_5ASA]:checked').val() || '';
            const target = $(form).find('.b_5ASA-check');

            if (parseInt(value) === 1) {
                target.removeAttr('disabled');
            } else {
                target.prop('checked', false);
                target.attr('disabled', true);
            }

            validateEssChk();
        });

        $(document).on('change', `${form} input[name=b_MTX]`, function () {
            const value = $(form).find('input[name=b_MTX]:checked').val() || '';
            const target = $(form).find('.b_MTX-check');

            if (parseInt(value) === 1) {
                target.removeAttr('disabled');
            } else {
                target.prop('checked', false);
                target.attr('disabled', true);
            }

            validateEssChk();
        });

        $(document).on('change', `${form} input[name=b_bio]`, function () {
            const value = $(form).find('input[name=b_bio]:checked').val() || '';
            const target = $(form).find('.bio-tr');

            if (parseInt(value) === 1) {
                target.show();
            } else {
                target.hide();
                target.find('input[type=text]').val('');
            }

            validateEssChk();
        });

        $(document).on('change', `${form} input[name=b_st]`, function () {
            const value = $(form).find('input[name=b_st]:checked').val() || '';
            const target = $(form).find('.st-high-tag');
            const target2 = $(form).find('.st-high-date:not(.st-high-tag)');

            if (parseInt(value) === 1) {
                target.show();
            } else {
                target.hide();
                target.find('input[type=text]').val('');
                target.find('input[type=checkbox]').prop('checked', false);

                target2.remove();
            }

            resetSteroidDateIndex();
        });

        function resetSteroidDateIndex() {

            $(form).find('.st-high-date').each(function (index) {
                const target = `b_st_high_d${index + 1}`;
                const $this = $(this);

                $this.find('.dateY').attr({
                    id: `${target}_y`,
                    name: `${target}_y`
                });

                $this.find('.dateM').attr({
                    id: `${target}_m`,
                    name: `${target}_m`
                });

                $this.find('.dateD').attr({
                    id: `${target}_d`,
                    name: `${target}_d`
                });

                $this.find('.target-replace-datepicker').data('target', target);
            });

            callTargetReplaceDatePicker();
            validateEssChk();
        }

        $(document).on('click', `${form} .add-steroid-date`, function () {
            const $form = $(form);

            // 최대 5개까지만 노출
            if ($form.find('.st-high-date:visible').length >= {{ $dxConfig['st_high_max'] }}) {
                alert('투여일은 최대 {{ $dxConfig['st_high_max'] }}개까지 추가 가능합니다.');
                return;
            }

            const $target = $form.find('.st-high-date');
            const $clone = $target.first().clone();

            $clone.removeClass('st-high-tag').removeAttr('style');
            $clone.find('input[type=text]').val('');

            if (!$clone.find('.del-steroid-date').length) {
                $clone.append(`
                    <a href="javascript:void(0);"
                       class="btn btn-detail-del del-steroid-date"
                       title="삭제">−</a>
                `);
            }

            $clone.insertAfter($target.last());

            resetSteroidDateIndex();
        });

        $(document).on('click', `${form} .del-steroid-date`, function () {
            $(this).closest('.st-high-date').remove();
            resetSteroidDateIndex();
        });

        $(document).on('click', `${form} .bio-detail-add`, function () {
            const length = $(form).find('.bio-detail-tr').length;

            if (b_bio_max <= length) {
                alert(`최대 ${b_bio_max}까지 추가 가능합니다.`);
                return false;
            }

            callbackAjax(dataUrl, {
                'case': 'DX-bio-detail-add',
                'eq': (length + 1),
            }, function (data, error) {
                if (error) {
                    ajaxErrorData(error);
                    return false;
                }

                ajaxSuccessData(data);
                callTargetReplaceDatePicker();
                validateEssChk();
            });
        });

        $(document).on('click', `${form} .bio-detail-del`, function () {
            const _this = $(this);

            if (confirm('삭제 하시겠습니까?')) {
                _this.closest('tr').remove();

                $(form).find('.bio-detail-tr').each(function (index, item) {
                    const eq = (index + 1);

                    $(item).find('.bio-detail-eq').html(`${eq}차`)

                    const bio_n = `b_bio${eq}_n`;
                    $(item).find('.bio-detail-select')
                        .attr('name', bio_n)
                        .attr('id', bio_n);

                    const bio_y = `b_bio${eq}_d_y`;
                    $(item).find('.bio-detail-y')
                        .attr('name', bio_y)
                        .attr('id', bio_y);

                    const bio_m = `b_bio${eq}_d_m`;
                    $(item).find('.bio-detail-m')
                        .attr('name', bio_m)
                        .attr('id', bio_m);

                    const bio_d = `b_bio${eq}_d_d`;
                    $(item).find('.bio-detail-d')
                        .attr('name', bio_d)
                        .attr('id', bio_d);

                    const bio_end_y = `b_bio${eq}_end_d_y`;
                    $(item).find('.bio-detail-end-y')
                        .attr('name', bio_end_y)
                        .attr('id', bio_end_y);

                    const bio_end_m = `b_bio${eq}_end_d_m`;
                    $(item).find('.bio-detail-end-m')
                        .attr('name', bio_end_m)
                        .attr('id', bio_end_m);

                    const bio_end_d = `b_bio${eq}_end_d_d`;
                    $(item).find('.bio-detail-end-d')
                        .attr('name', bio_end_d)
                        .attr('id', bio_end_d);

                    const bio_load = `b_bio${eq}_load`;
                    $(item).find('.bio-detail-load')
                        .attr('name', bio_load)
                        .attr('id', bio_load);

                    const bio_freq = `b_bio${eq}_freq`;
                    $(item).find('.bio-detail-freq')
                        .attr('name', bio_freq)
                        .attr('id', bio_freq);
                });

                validateEssChk();
            }
        });
    </script>
@endpush