<div class="sub-tab-wrap sticky">
    <div class="sub-tab-cont-bg">
        <ul class="sub-tab-menu col5">
            @foreach($registerConfig['type'] as $key => $val)
                <li @class([$patient->getRegStatusClass($key), 'on' => $type === $key])>
                    <a href="{{ route($val['route'], ['tab' => array_key_first($registerConfig['tab'][$key]), 'regist_num' => $patient->regist_num]) }}" @class(['tooltip' => 'BASE' === $key])>
                        {{ $val['name'] }}
                        @if($key === 'BASE')
                            <span class="tooltip-con" style="opacity: 1; display: none;">
                                해당 데이터 입력 기관의 첫 내원을 기준으로 작성
                            </span>
                        @endif
                    </a>
                </li>
            @endforeach
        </ul>

        @if($type !== 'FASTQ')
            <ul class="con-menu">
                @foreach($registerConfig['tab'][$type] as $key => $val)
                    <li @class(['on' => ($tab === $key)])>
                        <a href="{{ route("register.{$type}.upsert", ['tab' => $key, 'regist_num' => $patient->regist_num]) }}">
                            <span class="state {{ $patient->getRegTabStatusClass($type, $key) }}"><b class="mark"></b></span> {{ $val }}
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</div>