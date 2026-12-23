<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class BaseMEMO extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'Base_memo';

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
        static::saving(function ($BaseMemo) {
            if (!isAdmin()) {
                // 마지막 수정자
                $BaseMemo->last_reg_id = thisUser()->uid;
            }
        });

        static::saved(function ($BaseMemo) {
            // saving 할때 하면 상태값 업데이트 반영안되서 저장 완료후
            $BaseMemo->patient->updateStatusBASE();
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
        $memoConfig = $baseConfig['MEMO'];

        $this->b_memo_k1 = $data['b_memo_k1'];
        $this->b_memo_k2 = $data['b_memo_k2'];
        $this->b_memo_k3 = $data['b_memo_k3'];
        $this->b_memo_k4 = $data['b_memo_k4'];
        $this->b_memo_k5 = $data['b_memo_k5'];
        $this->b_memo_ow = $data['b_memo_ow'];

        $this->b_memo = $data['b_memo'];

        // 입력상태
        $this->status = empty($data['status']) ? 'I' : 'C';
    }

    public function additionalData() // 노출 정보 추가 가공
    {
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
