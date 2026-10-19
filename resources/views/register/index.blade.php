@extends('layouts.web-layout')

@section('addStyle')
@endsection

@section('contents')
    <div class="contents inner-layer">
        @include('layouts.include.sub-tit-wrap')

        <div class="sch-wrap">
            <form id="sch-frm">
                <fieldset>
                    <legend class="hide"></legend>

                    <div class="form-group">
                        <span class="text">기관 :</span>
                        <select name="org_code" id="org_code" class="form-item sch-cate">
                            @if(isAdmin())
                                <option value="">전체 기관</option>
                            @endif

                            @foreach($hospitals as $row)
                                <option value="{{ $row->org_code }}" {{ request()->input('org_code', '') == $row->org_code ? 'selected' : '' }}>
                                    {{ $row->org_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <span class="text">Registration No :</span>
                        <x-input.text field="regist_num" :data="request()?->regist_num" class="form-item"/>
                    </div>

                    <button type="submit" class="btn btn-sch">검색</button>
                    <a href="{{ route('register') }}" class="btn btn-reset"><img src="/assets/image/icon/ic_reset.png" alt=""> 검색초기화</a>
                </fieldset>
            </form>
        </div>

        <p class="info-text text-right">
            * <span class="btn btn-reset"><img src="/assets/image/icon/ic_reset.png" alt=""> 검색초기화</span>
            버튼을 클릭하면 전체 리스트를 보실 수 있습니다.
        </p>

        <div class="table-contop">
            <div>
                @foreach($registerConfig['status'] as $key => $val)
                    <span class="state {{ $val['class'] }}"><b class="mark"></b> {{ $val['name'] }}</span>
                @endforeach
            </div>

            @include('components.list-all-count-box', ['target_name' => '환자가'])
        </div>

        <div class="write-form-wrap">
            <div class="table-wrap">
                <table class="cst-table type-regist">
                    <caption class="hide">목록</caption>
                    <colgroup>
                        <col style="width:12%">
                        <col style="width:8%">
                        <col>
                        <col style="width:6%">
                        <col style="width:6%">
                        <col style="width:8%">
                        <col style="width:8%">
                        <col style="width:8%;">
                        <col style="width:8%;">
                        <col style="width:8%;">
                        <col style="width:8%;">
                    </colgroup>

                    <thead>
                    <tr>
                        <th scope="col">Registration No.</th>
                        <th scope="col">이름 Initial</th>
                        <th scope="col">기관</th>
                        <th scope="col">성별/나이</th>
                        <th scope="col">초기 IBD Type</th>

                        @foreach($registerConfig['type'] as $key => $val)
                            <th scope="col">{!! $val['thead'] !!}</th>
                        @endforeach

                        <th scope="col">대상자 관리<br>(수정/삭제)</th>
                    </tr>
                    </thead>

                    <tbody>
                    @foreach($list as $patient)
                        <tr data-sid="{{ enCryptString($patient->sid) }}" data-regist_num="{{ $patient->regist_num }}">
                            <td>{{ $patient->regist_num }}</td>
                            <td>{{ $patient->initial ?? '' }}</td>
                            <td>{{ $patient->org_name ?? '' }}</td>
                            <td>{{ $patient->getSex() }} / {{ $patient->getAge() }}</td>
                            <td>{{ $patient->getIBD() }}</td>

                            @foreach($registerConfig['type'] as $key => $val)
                                <td>
                                    <a href="{{ route($val['route'], ['tab' => array_key_first($registerConfig['tab'][$key]), 'regist_num' => $patient->regist_num]) }}" class="btn btn-view" title="이동">VIEW</a>
                                    <span class="state {{ $patient->getRegStatusClass($key) }}"><b class="mark"></b></span>
                                </td>
                            @endforeach

                            <td>
                                <div class="btn-wrap">
                                    <a href="{{ route('patient.upsert', ['regist_num' => $patient->regist_num]) }}" class="btn btn-modity" title="수정"><img src="/assets/image/icon/icon_edit.png" alt="수정"></a>
                                    <a href="javascript:void(0);" class="btn btn-del" title="삭제"><img src="/assets/image/icon/ic_delete.png" alt="삭제"></a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            {{ $list->links('pagination::custom') }}
        </div>
    </div>

    @if(empty($_COOKIE['trace-popup']) && $trace_list->count() > 0)
        <div class="popup-wrap" id="trace-popup" style="top: 0; z-index: 11;">
            <div class="popup-contents">
                <div class="popup-tit-wrap">
                    <h3 class="popup-tit">1년 추적검사 대상자</h3>
                </div>
                <div class="popup-conbox">
                    <div class="text-box">
                        <p><strong>대상자 정보</strong></p>

                        @foreach($trace_list as $row)
                            <div class="bg-box type-subject">
                                <ul class="list-type list-type-dot">
                                    <li><strong>등록번호 :</strong> {{ $row->regist_num }}</li>
                                    <li><strong>등록일 :</strong> {{ $row->created_at }}</li>
                                    <li><strong>1년 추적 예정일 :</strong> {{ $row->created_at->copy()->addYear() }}</li>
                                </ul>
                            </div>
                        @endforeach

                        <p class="mt-20 text-center">
                            위 대상자의 1년 추적검사 진행이 필요합니다.
                        </p>
                    </div>
                    <div class="btn-wrap text-center mt-20">
                        <a href="javascript:void(0);" class="btn btn-type1 color-type1 trace-today-close">오늘 그만 보기</a>
                    </div>
                </div>

                <a href="javascript:void(0);" class="btn btn-popup-close layer-close"><span class="hide">팝업 닫기</span></a>
            </div>
        </div>
    @endif
@endsection

@section('addScript')
    <script>
        const dataUrl = '{{ route('register.data') }}';

        $(document).on('click', '.btn-del', function () {
            const data = $(this).closest('tr').data();
            data.case = 'patient-delete';

            if (confirm(`${data.regist_num} 대상자를 삭제 하시겠습니까?`)) {
                callAjax(dataUrl, data);
            }
        });
    </script>
@endsection