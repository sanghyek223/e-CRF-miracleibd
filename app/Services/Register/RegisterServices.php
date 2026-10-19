<?php

namespace App\Services\Register;

use App\Models\Patient;
use App\Services\AppServices;
use Illuminate\Http\Request;

/**
 * Class RegisterServices
 * @package App\Services
 */
class RegisterServices extends AppServices
{
    public function getPatient($regist_num)
    {
        return (new \App\Services\Patient\PatientServices())->whenPatient()->where('regist_num', $regist_num)->firstOrFail();
    }

    public function indexService(Request $request)
    {
        $org_code = $request->org_code;
        $regist_num = $request->regist_num;
        $today = now();

        $query = (new \App\Services\Patient\PatientServices())->whenPatient();

        // 만료일 = created_at + 365일 → created_at = 만료일 - 365일
        $from = $today->copy()->subDays(365)->startOfDay();                  // 오늘 만료되는 등록일
        $to = $today->copy()->addMonths(3)->subDays(365)->endOfDay();      // 3개월 뒤 만료되는 등록일

        // 추적 환자
        $trace_list = (clone $query)->whereBetween('created_at', [$from, $to])
            // 1) (등록일 + 365일) - 3개월 <= 오늘
            ->whereRaw(
                "DATE_SUB(DATE_ADD(patient_tbl.created_at, INTERVAL 365 DAY), INTERVAL 3 MONTH) <= ?",
                [$today]
            )

            // 2) (등록일 + 365일) ± 1개월 내 FU 방문일이 있으면 제외
            ->whereDoesntHave('FuLIST', function ($q) {
                $q->whereRaw(
                    "FU_tbl.created_at BETWEEN
                    DATE_SUB(DATE_ADD(patient_tbl.created_at, INTERVAL 365 DAY), INTERVAL 1 MONTH)
                    AND DATE_ADD(DATE_ADD(patient_tbl.created_at, INTERVAL 365 DAY), INTERVAL 1 MONTH)"
                );
            })
            ->orderBy('created_at')->get();

        if ($org_code) {
            $query->where('org_code', $org_code);
        }

        if ($regist_num) {
            $query->where('regist_num', 'like', "%{$regist_num}%");
        }

        $list = $query->orderByDesc('created_at')->paginate(20)->appends($request->query());

        $this->data['list'] = setListSeq($list);
        $this->data['hospitals'] = (new \App\Services\Hospital\HospitalServices())->whenHospitals();

        $this->data['trace_list'] = $trace_list;
        if (isDev()) {
//            dd($trace_list);
        }

        return $this->data;
    }

    public function dataAction(Request $request)
    {
        switch ($request->case) {
            case 'patient-delete':
                return $this->patientDelete($request);

            default:
                return notFoundRedirect();
        }
    }

    private function patientDelete($request)
    {
        $this->transaction();

        try {
            $sid = deCryptString($request->sid);

            $patient = $this->getPatient($request->regist_num)->findOrFail($sid);
            $patient->delete();

            $this->dbCommit('환자 삭제');

            return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => '삭제 되었습니다.',
                'location' => $this->ajaxActionLocation('reload'),
            ]);
        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }
}