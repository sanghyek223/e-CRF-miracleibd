<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class BaseENDO extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'Base_endo_tbl';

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
        
        static::saving(function ($BaseENDO) {
            if (!isAdmin()) {
                // 마지막 수정자
                $BaseENDO->last_reg_id = thisUser()->uid;
            }
        });

        static::saved(function ($BaseENDO) {
            // saving 할때 하면 상태값 업데이트 반영안되서 저장 완료후
            $BaseENDO->patient->updateStatusBASE();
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
        $endoConfig = $baseConfig['ENDO'];
        $BaseDX = $this->patient->BaseDX->additionalData(); // 진단 시점 정보


        $b_endo_d = "{$data['b_endo_d_y']}-{$data['b_endo_d_m']}-{$data['b_endo_d_d']}";
        $b_endo_d_replace = str_replace('-', '', $b_endo_d);

        if (empty($b_endo_d_replace)) {
            $b_endo_d = '';
        }

        $this->b_endo_d_NP = $data['b_endo_d_NP'];
        $this->b_endo_d_NA = $data['b_endo_d_NA'];
        $this->b_endo_d_uk = $data['b_endo_d_uk'];
        $this->b_endo_d = (empty($this->b_endo_d_uk) ? $b_endo_d : null);

        $this->b_UC_endo_k = ($BaseDX->is_uc ? $data['b_UC_endo_k'] : null); // MES (UC인 경우)
        $this->b_UC_endo_score = ($BaseDX->is_uc ? $data['b_UC_endo_score'] : null); // SES-CD (CD인 경우)

        $this->b_CD_endo_k = ($BaseDX->is_cd ? $data['b_CD_endo_k'] : null); // SES-CD (CD인 경우)
        $this->b_CD_endo_score = ($BaseDX->is_cd ? $data['b_CD_endo_score'] : null); // SES-CD (CD인 경우)

        $this->b_endo_sev = $data['b_endo_sev'];

        $b_endo_remi_d = "{$data['b_endo_remi_d_y']}-{$data['b_endo_remi_d_m']}-{$data['b_endo_remi_d_d']}";
        $b_endo_remi_d_replace = str_replace('-', '', $b_endo_remi_d);

        if (empty($b_endo_remi_d_replace)) {
            $b_endo_remi_d = '';
        }

        $this->b_endo_remi_d = $b_endo_remi_d ?? null;
        $this->b_endo_remi_sc = $data['b_endo_remi_sc'] ?? null;

        $this->b_endo_inv_seg1 = $data['b_endo_inv_seg1'];
        $this->b_endo_inv_seg2 = $data['b_endo_inv_seg2'];
        $this->b_endo_inv_seg3 = $data['b_endo_inv_seg3'];
        $this->b_endo_inv_seg4 = $data['b_endo_inv_seg4'];
        $this->b_endo_inv_seg5 = $data['b_endo_inv_seg5'];
        $this->b_endo_inv_seg6 = $data['b_endo_inv_seg6'];
        $this->b_endo_inv_seg7 = $data['b_endo_inv_seg7'];
        $this->b_endo_inv_seg8 = $data['b_endo_inv_seg8'];
        $this->b_endo_inv_seg9 = $data['b_endo_inv_seg9'];

        $b_entero_d = "{$data['b_entero_d_y']}-{$data['b_entero_d_m']}-{$data['b_entero_d_d']}";
        $b_entero_d_replace = str_replace('-', '', $b_entero_d);

        if (empty($b_entero_d_replace)) {
            $b_entero_d = '';
        }

        $this->b_entero_d_NP = $data['b_entero_d_NP'];
        $this->b_entero_d_NA = $data['b_entero_d_NA'];
        $this->b_entero_d_uk = $data['b_entero_d_uk'];
        $this->b_entero_d = $b_entero_d;

        $this->b_entero_sev = $data['b_entero_sev'];

        // 입력상태
        if (!$BaseDX->is_uc && !$BaseDX->is_cd) {
            // IBD Type 이 선택 안되어있으면 무조건 I
            $this->status = 'I';
        } else {
            $this->status = empty($data['status']) ? 'I' : 'C';
        }
    }

    public function additionalData() // 노출 정보 추가 가공
    {
        $BaseDX = $this->patient->BaseDX->additionalData(); // 진단 시점 정보

        $this->is_uc = $BaseDX->is_uc; // IBD Type UC
        $this->is_cd = $BaseDX->is_cd; // IBD Type CD
        
        $b_endo_d = empty($this->b_endo_d) ? '' : explode('-', $this->b_endo_d);
        $this->is_endo_uk = (($this->b_endo_d_uk ?? '') == '1'); // 최초 내시경 검사일 Unknown 체크여부

        $this->b_endo_d_y = $b_endo_d[0] ?? '';
        $this->b_endo_d_m = $b_endo_d[1] ?? '';
        $this->b_endo_d_d = $b_endo_d[2] ?? '';

        $b_endo_remi_d = empty($this->b_endo_remi_d) ? '' : explode('-', $this->b_endo_remi_d);
        $this->b_endo_remi_d_y = $b_endo_remi_d[0] ?? '';
        $this->b_endo_remi_d_m = $b_endo_remi_d[1] ?? '';
        $this->b_endo_remi_d_d = $b_endo_remi_d[2] ?? '';

        $b_entero_d = empty($this->b_entero_d) ? '' : explode('-', $this->b_entero_d);
        $this->is_entero_uk = (($this->b_entero_d_uk ?? '') == '1'); // 최초 소장내시경 검사일 Unknown 체크여부

        $this->b_entero_d_y = $b_entero_d[0] ?? '';
        $this->b_entero_d_m = $b_entero_d[1] ?? '';
        $this->b_entero_d_d = $b_entero_d[2] ?? '';

        return $this;
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class, 'regist_num', 'regist_num')->withTrashed();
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
