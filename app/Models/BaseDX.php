<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class BaseDX extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'Base_Dx_tbl';

    protected $primaryKey = 'sid';

    protected $guarded = [];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    protected ?array $registerConfig = null;

    protected ?array $baseConfig = null;

    protected static function booted()
    {
        parent::boot();

        static::updated(function ($BaseDX) {
            if ($BaseDX->isDirty('b_BMI')) {
                // b_BMI가 변경된 경우만 실행 (영양 인자 설문 BMI 업데이트)
                $BaseNTR = $BaseDX->patient->BaseNTR;
                $BaseNTR->b_BMI = $BaseDX->b_BMI;
                $BaseNTR->saveQuietly();
            }
        });

        static::saving(function ($BaseDX) {
            if (!isAdmin()) {
                // 마지막 수정자
                $BaseDX->last_reg_id = thisUser()->uid;
            }
        });

        static::saved(function ($BaseDX) {
            // saving 할때 하면 상태값 업데이트 반영안되서 저장 완료후
            $BaseDX->patient->updateStatusBASE();

            // IBD_type 이 변경되었고, 이전 값이 null 이 아닐 때만 실행
            if ($BaseDX->wasChanged('IBD_type') && !is_null($BaseDX->getOriginal('IBD_type'))) {
                $BaseDX->changeIBDType();
            }
        });
    }

    private function registerConfig()
    {
        if (is_null($this->registerConfig)) {
            $this->registerConfig = config("site.register");
        }

        return $this->registerConfig;
    }

    private function baseConfig()
    {
        if (is_null($this->baseConfig)) {
            $this->baseConfig = $this->registerConfig()['BASE'];
        }

        return $this->baseConfig;
    }

    public function getExcelField()
    {
        $except = ['sid', 'last_reg_id', 'regist_num', 'status', 'created_at', 'updated_at', 'deleted_at'];
        $columns = \Illuminate\Support\Facades\Schema::getColumnListing($this->getTable());

        return array_values(array_diff($columns, $except));
    }

    public function setByData($data)
    {
        $baseConfig = $this->baseConfig();
        $dxConfig = $baseConfig['DX'];

        $IBD_d = "{$data['IBD_d_y']}-{$data['IBD_d_m']}-{$data['IBD_d_d']}";
        $IBD_d_replace = str_replace('-', '', $IBD_d);

        if (empty($IBD_d_replace)) {
            $IBD_d = '';
        }

        $this->IBD_d = $IBD_d;
        $this->IBD_age = $data['IBD_age'];
        $this->IBD_type = $data['IBD_type'];

        $this->b_HT = $data['b_HT'];
        $this->b_WT = $data['b_WT'];
        $this->b_BMI = $data['b_BMI'];

        // IBD Type 별 데이터 구분용
        $is_uc = ($this->IBD_type == '1');
        $is_cd = ($this->IBD_type == '2');

        $this->b_UC_l = $is_uc ? $data['b_UC_l'] : null;
        $this->b_UC_atypical = $is_uc ? $data['b_UC_atypical'] : null;
        $this->b_UC_atypical_k = ($this->b_UC_atypical == '1') ? $data['b_UC_atypical_k'] : null;
        $this->b_UC_atypical_ow = ($this->b_UC_atypical == '1') ? $data['b_UC_atypical_ow'] : null;
        $this->b_UC_sev = $is_uc ? $data['b_UC_sev'] : null;

        $this->b_CD_l = $is_cd ? $data['b_CD_l'] : null;
        $this->b_CD_L4 = $is_cd ? $data['b_CD_L4'] : null;
        $this->b_CD_sev = $is_cd ? $data['b_CD_sev'] : null;
        $this->b_CD_behav = $is_cd ? $data['b_CD_behav'] : null;
        $this->b_CD_PA_modi = $is_cd ? $data['b_CD_PA_modi'] : null;


        $this->b_EIM = $data['b_EIM'];
        $this->b_EIM_k = $data['b_EIM_k'];
        $this->b_EIM_k_ow = $data['b_EIM_k_ow'];

        $this->b_med = $data['b_med'];

        $this->b_5ASA = $data['b_5ASA'] ?? null;
        $this->b_5ASA_PO = $data['b_5ASA_PO'] ?? null;
        $this->b_5ASA_PR = $data['b_5ASA_PR'] ?? null;

        $this->b_aza = $data['b_aza'] ?? null;
        $this->b_MTX = $data['b_MTX'] ?? null;
        $this->b_tofa = $data['b_tofa'] ?? null;
        $this->b_oza = $data['b_oza'] ?? null;

        $this->b_st = $data['b_st'] ?? null;
        $this->b_st_high = $data['b_st_high'] ?? null;
        $this->b_st_high_cnt = $data['b_st_high_cnt'] ?? null;

        $b_st_high_d = "{$data['b_st_high_d_y']}-{$data['b_st_high_d_m']}-{$data['b_st_high_d_d']}";
        $b_st_high_d_replace = str_replace('-', '', $b_st_high_d);

        if (empty($b_st_high_d_replace)) {
            $b_st_high_d = '';
        }

        $this->b_st_high_d = $b_st_high_d;


        $this->b_bio = $data['b_bio'] ?? null;
        $this->b_bio_cnt = $data['b_bio_cnt'] ?? '0';

        // 생물학적제제 상세 현황
        for ($i = 1; $i <= $dxConfig['b_bio_max']; $i++) {
            $select_field = "b_bio{$i}_n";
            $date_field = "b_bio{$i}_d";
            $date_end_field = "b_bio{$i}_end_d";
            $text_load = "b_bio{$i}_load";
            $text_freq = "b_bio{$i}_freq";

            $b_bio_n = $data[$select_field] ?? '';

            $b_bio_d_y = $data["b_bio{$i}_d_y"] ?? '';
            $b_bio_d_m = $data["b_bio{$i}_d_m"] ?? '';
            $b_bio_d_d = $data["b_bio{$i}_d_d"] ?? '';

            $b_bio_d = "{$b_bio_d_y}-{$b_bio_d_m}-{$b_bio_d_d}";
            $b_bio_d_replace = str_replace('-', '', $b_bio_d);

            if (empty($b_bio_d_replace)) {
                $b_bio_d = '';
            }

            $b_bio_end_d_y = $data["b_bio{$i}_end_d_y"] ?? '';
            $b_bio_end_d_m = $data["b_bio{$i}_end_d_m"] ?? '';
            $b_bio_end_d_d = $data["b_bio{$i}_end_d_d"] ?? '';

            $b_bio_end_d = "{$b_bio_end_d_y}-{$b_bio_end_d_m}-{$b_bio_end_d_d}";
            $b_bio_end_d_replace = str_replace('-', '', $b_bio_end_d);

            if (empty($b_bio_end_d_replace)) {
                $b_bio_end_d = '';
            }

            $b_bio_load = $data[$text_load] ?? '';
            $b_bio_freq = $data[$text_freq] ?? '';

            $this->{$select_field} = $b_bio_n ?? null;
            $this->{$date_field} = $b_bio_d ?? null;
            $this->{$date_end_field} = $b_bio_end_d ?? null;
            $this->{$text_load} = $b_bio_load ?? null;
            $this->{$text_freq} = $b_bio_freq ?? null;
        }

        // 입력상태
        $this->status = empty($data['status']) ? 'I' : 'C';
    }

    public function additionalData() // 노출 정보 추가 가공
    {
        $IBD_d = empty($this->IBD_d) ? '' : explode('-', $this->IBD_d);

        $this->IBD_d_y = $IBD_d[0] ?? '';
        $this->IBD_d_m = $IBD_d[1] ?? '';
        $this->IBD_d_d = $IBD_d[2] ?? '';

        $this->b_bio_cnt = (int)($this->b_bio_cnt ?? 0);

        $this->is_uc = (($this->IBD_type ?? '') == '1');
        $this->is_cd = (($this->IBD_type ?? '') == '2');

        $this->is_eim = (($this->b_EIM ?? '') == '1');
        $this->is_med = (($this->b_med ?? '') == '1');

        $this->is_b_5ASA = ($this->b_5ASA == '1');

        $this->is_bio = (($this->b_bio ?? '') == '1' && $this->is_med);

        $b_st_high_d = empty($this->b_st_high_d) ? '' : explode('-', $this->b_st_high_d);

        $this->b_st_high_d_y = $b_st_high_d[0] ?? '';
        $this->b_st_high_d_m = $b_st_high_d[1] ?? '';
        $this->b_st_high_d_d = $b_st_high_d[2] ?? '';
        
        return $this;
    }

    public function changeIBDType()
    {
        // IBD_type 이 변경되면 영향 받는 데이터 초긱화
        $patient = $this->patient;

        // BaseENDO
        $baseENDO = $patient->BaseENDO;

        if ($baseENDO && $baseENDO->status !== 'N') {
            $baseENDO->fill([
                'b_MES' => null,
                'b_SES_CD' => null,
                'status' => 'I',
            ]);

            $baseENDO->save();
        }

        // EndENDO
        $endENDO = $patient->EndENDO;

        if ($endENDO && $endENDO->status !== 'N') {
            $endENDO->fill([
                'end_UC_l' => null,
                'end_UC_sens' => null,
                'end_CD_l' => null,
                'end_CD_L4' => null,
                'end_CD_sens' => null,
                'end_CD_behav' => null,
                'end_CD_PA_modi' => null,
                'status' => 'I',
            ]);

            $endENDO->save();
        }
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class, 'regist_num', 'regist_num')->withTrashed();
    }

    public function getIBD()
    {
        return $this->baseConfig()['DX']['IBD_type'][$this->IBD_type ?? ''] ?? '';
    }

    public function getRegStatusName()
    {
        return $this->registerConfig()['status'][$this->status ?? '']['name'] ?? '';
    }

    public function getRegStatusClass()
    {
        $status = $this->getRegStatus();
        return $this->registerConfig()['status'][$this->status ?? '']['class'] ?? '';
    }
}
