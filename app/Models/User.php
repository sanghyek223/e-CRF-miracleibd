<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    const PASSWORD_CHANGE_PERIOD_DAYS = 180; // 비밀번호 변경주기 (일)

    const PASSWORD_CHANGE_GRACE_MONTHS = 1; // 비밀번호 다음에 변경하기 (유예기간)
    
    protected $primaryKey = 'sid';

    protected $guarded = [];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'login_at' => 'datetime',
        'password_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    protected static function booted()
    {
        parent::boot();
    }

    private function userConfig()
    {
        return getConfig('user');
    }

    public function setByAdminData($data)
    {
        if (empty($this->sid)) { /* 최초등록 */
            $first_pw = 'miracleibd';

            $this->org_code = trim($data['org_code']);
            $this->uid = trim($data['uid']);
            $this->name_kr = trim($data['name_kr']);

            $this->passwordChange($first_pw);
            $this->initial_password = 'Y';
        }

        $this->email = trim($data['email']);
        $this->level = trim($data['level']);
    }

    public function setByData($data)
    {
        $this->email = trim($data['email']);
        
        if (!empty($data['new_pwd'])) {
            $this->passwordChange($data['new_pwd']);
            $this->initial_password = null; // 회원정보 비밀번호 수정시 초기화 
        }
    }

    public function hospital()
    {
        return $this->belongsTo(Hospital::class, 'org_code', 'org_code');
    }

    public function patients() // 같은 기관에 속환 환자들
    {
        return $this->hasMany(Patient::class, 'org_code', 'org_code');
    }

    public function myPatients() // 내가 등록한 환자들
    {
        return $this->hasMany(Patient::class, 'reg_id', 'uid');
    }

    public function approvals() // 다른 기관에서 데이터 열람 요청 정보
    {
        return $this->hasMany(Application::class, 'application_org_code', 'org_code');
    }

    public function applications() // 같은 기관에서 요청한 타 기관 데이터 요청 정보
    {
        return $this->hasMany(Application::class, 'org_code', 'org_code');
    }

    public function myApplications() // 내가 요청한 타 기관 데이터 요청 정보
    {
        return $this->hasMany(Application::class, 'u_sid');
    }

    public function passwordHash($password)
    {
        return Hash::check(trim($password), $this->password);
    }

    public function passwordChange($password)
    {
        $password = trim($password);

        $this->password = Hash::make($password);
        $this->password_at = now();
    }

    public function passwordExpired()
    {
        // 비밀번호 변경 주기 체크
        return $this->password_at
            ?->addDays(self::PASSWORD_CHANGE_PERIOD_DAYS)
            ?->isPast() ?? false;
    }

    public function passwordExtend()
    {
        // 비밀번호 다음에 변경 유예기간
        // 만료일 = (오늘 + PASSWORD_CHANGE_GRACE_MONTHS) - PASSWORD_CHANGE_PERIOD_DAYS
        $this->password_at = now()
            ->addMonths(self::PASSWORD_CHANGE_GRACE_MONTHS)
            ->subDays(self::PASSWORD_CHANGE_PERIOD_DAYS);
    }

    public function hospitalName()
    {
        return $this->hospital->org_name ?? '';
    }

    public function getLevel()
    {
        return $this->userConfig()['level'][$this->level] ?? '';
    }
}
