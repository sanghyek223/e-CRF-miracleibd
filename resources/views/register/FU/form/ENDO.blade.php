@php
    $endoConfig = $registerConfig['FU']['ENDO'];

    $register = $register->additionalData(); // 데이터 가공 & 추가
@endphp

@include('register.include.status')

<div class="table-wrap">
    <table class="cst-table">
        <caption class="hide">Follow-up | 검체 획득 시점 검사</caption>
        <colgroup>
            <col style="width: 20%;">
            <col>
            <col style="width: 20%;">
            <col>
        </colgroup>

        <thead>
        <tr>
            <th scope="col" colspan="4">검체 획득 시점 검사</th>
        </tr>
        </thead>

        <tbody>
        <tr>
            <th scope="row">
                대장내시경 검사일
            </th>
            <td colspan="3" class="text-left ESS-CHK">
                <div class="form-group date">
                    <x-input.text field="FU_colon_d_y" :data="$register->FU_colon_d_y" class="form-item line small text-center dateY" maxlength="4" onlynumber/> /
                    <x-input.text field="FU_colon_d_m" :data="$register->FU_colon_d_m" class="form-item line small text-center dateM" maxlength="2" onlynumber/> /
                    <x-input.text field="FU_colon_d_d" :data="$register->FU_colon_d_d" class="form-item line small text-center dateD" maxlength="2" onlynumber/>
                    <img src="/assets/image/icon/ic_cal.png" alt="" class="target-replace-datepicker" data-target="FU_colon_d" data-maxdate="{{ now()->format('Y-m-d') }}">
                </div>
            </td>
        </tr>

        <tr>
            <th scope="row">
                대장내시경 Severity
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
                    @foreach($endoConfig['FU_colon_sev'] as $key => $val)
                        <x-input.radio field="FU_colon_sev" value="{{ $key }}" :text="$val" :data="$register->FU_colon_sev" class="NONE-CLICK"/>
                    @endforeach
                </div>
            </td>
        </tr>

        <tr style="display: {{ $register->FU_colon_sev != '0' ? 'none' : '' }} ">
            <th scope="row">
                Remission 발생일
            </th>

            <td colspan="3" class="text-left ESS-CHK">
                <div class="form-group date">
                    <x-input.text field="FU_colon_remi_d_y" :data="$register->FU_colon_remi_d_y" class="form-item line small text-center dateY" maxlength="4" onlynumber/> /
                    <x-input.text field="FU_colon_remi_d_m" :data="$register->FU_colon_remi_d_m" class="form-item line small text-center dateM" maxlength="2" onlynumber/> /
                    <x-input.text field="FU_colon_remi_d_d" :data="$register->FU_colon_remi_d_d" class="form-item line small text-center dateD" maxlength="2" onlynumber/>
                    <img src="/assets/image/icon/ic_cal.png" alt="" class="target-replace-datepicker" data-target="FU_colon_remi_d" data-maxdate="{{ now()->format('Y-m-d') }}">
                </div>
            </td>
        </tr>

        <tr>
            <th scope="row">
                소장내시경 검사일
            </th>
            <td colspan="3" class="text-left ESS-CHK">
                <div class="form-group date">
                    <x-input.text field="FU_entero_d_y" :data="$register->FU_entero_d_y" class="form-item line small text-center dateY" maxlength="4" onlynumber/> /
                    <x-input.text field="FU_entero_d_m" :data="$register->FU_entero_d_m" class="form-item line small text-center dateM" maxlength="2" onlynumber/> /
                    <x-input.text field="FU_entero_d_d" :data="$register->FU_entero_d_d" class="form-item line small text-center dateD" maxlength="2" onlynumber/>
                    <img src="/assets/image/icon/ic_cal.png" alt="" class="target-replace-datepicker" data-target="FU_entero_d" data-maxdate="{{ now()->format('Y-m-d') }}">
                </div>
            </td>
        </tr>

        <tr>
            <th scope="row">
                소장내시경 Severity
            </th>
            <td colspan="3" class="text-left ESS-CHK">
                <div class="radio-wrap">
                    @foreach($endoConfig['FU_entero_sev'] as $key => $val)
                        <x-input.radio field="FU_entero_sev" value="{{ $key }}" :text="$val" :data="$register->FU_entero_sev"/>
                    @endforeach
                </div>
            </td>
        </tr>

        <tr class="FU_entero_sev-tr" style="display: {{ $register->FU_entero_sev != '0' ? 'none' : '' }} ">
            <th scope="row">
                Remission 발생일 / 점수
            </th>

            <td colspan="3" class="text-left ESS-CHK">
                <div class="form-group date">
                    <x-input.text field="FU_entero_remi_d_y" :data="$register->FU_entero_remi_d_y" class="form-item line small text-center dateY" maxlength="4" onlynumber/> /
                    <x-input.text field="FU_entero_remi_d_m" :data="$register->FU_entero_remi_d_m" class="form-item line small text-center dateM" maxlength="2" onlynumber/> /
                    <x-input.text field="FU_entero_remi_d_d" :data="$register->FU_entero_remi_d_d" class="form-item line small text-center dateD" maxlength="2" onlynumber/>
                    <img src="/assets/image/icon/ic_cal.png" alt="" class="target-replace-datepicker" data-target="FU_entero_remi_d" data-maxdate="{{ now()->format('Y-m-d') }}">

                    <span class="text">점수 :</span>
                    <x-input.text field="FU_entero_remi_sc" :data="$register->FU_entero_remi_sc" class="form-item line small text-center" maxlength="2" onlynumber/> 점
                </div>
            </td>
        </tr>

        <tr>
            <th scope="row">
                위내시경 검사일
            </th>
            <td colspan="3" class="text-left ESS-CHK">
                <div class="form-group date">
                    <x-input.text field="FU_gastro_d_y" :data="$register->FU_gastro_d_y" class="form-item line small text-center dateY" maxlength="4" onlynumber/> /
                    <x-input.text field="FU_gastro_d_m" :data="$register->FU_gastro_d_m" class="form-item line small text-center dateM" maxlength="2" onlynumber/> /
                    <x-input.text field="FU_gastro_d_d" :data="$register->FU_gastro_d_d" class="form-item line small text-center dateD" maxlength="2" onlynumber/>
                    <img src="/assets/image/icon/ic_cal.png" alt="" class="target-replace-datepicker" data-target="FU_gastro_d" data-maxdate="{{ now()->format('Y-m-d') }}">
                </div>
            </td>
        </tr>

        <tr>
            <th scope="row">
                위내시경 Severity
            </th>
            <td colspan="3" class="text-left ESS-CHK">
                <div class="radio-wrap">
                    @foreach($endoConfig['FU_gastro_sev'] as $key => $val)
                        <x-input.radio field="FU_gastro_sev" value="{{ $key }}" :text="$val" :data="$register->FU_gastro_sev"/>
                    @endforeach
                </div>
            </td>
        </tr>

        <tr class="FU_gastro_sev-tr" style="display: {{ $register->FU_gastro_sev != '0' ? 'none' : '' }} ">
            <th scope="row">
                Remission 발생일 / 점수
            </th>

            <td colspan="3" class="text-left ESS-CHK">
                <div class="form-group date">
                    <x-input.text field="FU_gastro_remi_d_y" :data="$register->FU_gastro_remi_d_y" class="form-item line small text-center dateY" maxlength="4" onlynumber/> /
                    <x-input.text field="FU_gastro_remi_d_m" :data="$register->FU_gastro_remi_d_m" class="form-item line small text-center dateM" maxlength="2" onlynumber/> /
                    <x-input.text field="FU_gastro_remi_d_d" :data="$register->FU_gastro_remi_d_d" class="form-item line small text-center dateD" maxlength="2" onlynumber/>
                    <img src="/assets/image/icon/ic_cal.png" alt="" class="target-replace-datepicker" data-target="FU_gastro_remi_d" data-maxdate="{{ now()->format('Y-m-d') }}">

                    <span class="text">점수 :</span>
                    <x-input.text field="FU_gastro_remi_sc" :data="$register->FU_gastro_remi_sc" class="form-item line small text-center" maxlength="2" onlynumber/> 점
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
        });

        function submitAction(next = false) {
            let ajaxData = newFormData(form);

            if (next) {
                ajaxData.append('next', true);
            }

            callMultiAjax(dataUrl, ajaxData);
        }

        $(document).on('change', 'input[name=FU_entero_sev]', function () {
            const value = $('input[name=FU_entero_sev]:checked').val() || '';
            const remi_target = $(form).find('.FU_entero_sev-tr');

            if (value == '0') {
                remi_target.show();
            } else {
                remi_target.hide();
                remi_target.find('input[type=text]').val('');
            }

            validateEssChk();
        });

        $(document).on('change', 'input[name=FU_gastro_sev]', function () {
            const value = $('input[name=FU_gastro_sev]:checked').val() || '';
            const remi_target = $(form).find('.FU_gastro_sev-tr');

            if (value == '0') {
                remi_target.show();
            } else {
                remi_target.hide();
                remi_target.find('input[type=text]').val('');
            }

            validateEssChk();
        });
    </script>
@endpush