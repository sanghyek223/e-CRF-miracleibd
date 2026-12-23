<?php

namespace App\Services\Mypage;

use App\Models\Patient;
use App\Models\Application;
use App\Services\AppServices;
use App\Exports\Backup1Excel;
use App\Exports\Backup2Excel;
use App\Services\CommonServices;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/**
 * Class MypageServices
 * @package App\Services
 */
class MypageServices extends AppServices
{
    public function applicationService(Request $request)
    {
        $paginate = 20;

        $user = thisUser();
        $query = $user->applications();

        $list = (clone $query)->orderByDesc('created_at')->paginate($paginate)->appends($request->query());
        $confirm_counts = $query->selectRaw('confirm, count(*) as total')->groupBy('confirm')->pluck('total', 'confirm');

        $this->data['list'] = setListSeq($list);
        $this->data['confirm_counts'] = $confirm_counts;

        return $this->data;
    }

    public function applicationDownloadService(Request $request)
    {
        $user = thisUser();

        $application = $user->applications()->findOrFail($request->sid);
        $patients = $application->dataSearchPatients();
        $patientsFASTQ = $application->dataSearchFASTQ();

        if ($request->FASTQ_download) {

            if (!$application->isDownloadPeriod()) {
                return response()->json([
                    'success' => false,
                    'code' => 'DOWNLOAD_PERIOD_EXPIRED',
                    'message' => '다운로드 기간이 종료되었습니다.',
                ], 403);
            }

            $filename = ("{$application->getApplicationHosName()}_FASTQ_" . now()->format('Ymd'));

            if ($request->download_type !== 'all') {
                $patientsFASTQ = $patientsFASTQ->where('sid', $request->FILE_KEY)->values();
            }

            $download_info = [
                'patients' => $patientsFASTQ,
                'filename' => $filename,
            ];

            // 다운로드 증가
            $application->increment('download');
            return (new \App\Services\Data\DataServices())->FASTQDownloadProcess($download_info);
        }

        if ($request->excel) {

            if (!$application->isDownloadPeriod()) {
                return redirect()->back()->with(['msg' => '다운로드 기간이 종료되었습니다.']);
            }

            $this->data['patients'] = $patients;

            $filename = ($request->backup === 'backup1')
                ? ("{$application->getApplicationHosName()}_Rawdata_" . now()->format('Ymd'))
                : ("{$application->getApplicationHosName()}_Followup_" . now()->format('Ymd'));

            $export = ($request->backup === 'backup1')
                ? new Backup1Excel($this->data)
                : new Backup2Excel($this->data);

            if (isDev()) {
                $previewData = $export->getPreviewData();
                return view($previewData['viewPage'], $previewData['exportData']);
            }

            // 다운로드 증가
            $application->increment('download');
            return (new CommonServices())->excelDownload($export, $filename);
        }

        $this->data['application'] = $application;

        $this->data['patients'] = $patients;
        $this->data['patientsFASTQ'] = $patientsFASTQ;

        $this->data['FASTQ_count'] = $patientsFASTQ->count();
        $this->data['patients_count'] = $patients->count();
        $this->data['followup_count'] = $patients->sum('Fu_count');
        $this->data['data_scope_type'] = $application->getDataScopeType();

        return $this->data;
    }

    public function approvalService(Request $request)
    {
        $paginate = 20;

        $user = thisUser();
        $query = $user->approvals();

        $list = (clone $query)->orderByDesc('created_at')->paginate($paginate)->appends($request->query());
        $confirm_counts = $query->selectRaw('confirm, count(*) as total')->groupBy('confirm')->pluck('total', 'confirm');

        $this->data['list'] = setListSeq($list);
        $this->data['confirm_counts'] = $confirm_counts;

        return $this->data;
    }

    public function approvalDetailService(Request $request)
    {
        $user = thisUser();
        $previousUrl = url()->previous(); // 직전 페이지 (쿼리 파라미터 포함)
        $approval_list_url = route('mypage.approval'); // 승인 내역 페이지 기본 url

        // 직전 페이지 Route 정보 확인
        $matchedRoute = \Illuminate\Support\Facades\Route::getRoutes()->match(
            \Illuminate\Http\Request::create($previousUrl)
        );

        // 직전 페이지가 승인 내역 페이지 라면
        if ($matchedRoute->getName() === 'mypage.approval') {
            $approval_list_url = $previousUrl; // 직전 리스트 페이지로
        }

        $approval = $user->approvals()->findOrFail($request->sid);
        $patients = $approval->dataSearchPatients();
        $patientsFASTQ = $approval->dataSearchFASTQ();

        $this->data['approval'] = $approval;

        $this->data['patients'] = $patients;
        $this->data['patientsFASTQ'] = $patientsFASTQ;

        $this->data['FASTQ_count'] = $patientsFASTQ->count();
        $this->data['patients_count'] = $patients->count();
        $this->data['followup_count'] = $patients->sum('Fu_count');
        $this->data['data_scope_type'] = $approval->getDataScopeType();

        $this->data['approval_list_url'] = $approval_list_url;

        return $this->data;
    }

    public function personalService(Request $request)
    {
        $this->data['user'] = thisUser();

        return $this->data;
    }

    public function dataAction(Request $request)
    {
        switch ($request->case) {
            case 'application-reject-reason':
                return $this->applicationRejectReason($request);

            case 'approval-confirm-layer':
                return $this->approvalConfirmLayer($request);

            case 'approval-confirm':
                return $this->approvalConfirm($request);

            case 'approval-approve':
                return $this->approvalApprove($request);

            case 'approval-reject':
                return $this->approvalReject($request);

            case 'approval-reject-cancel':
                return $this->approvalRejectCancel($request);

            case 'user-update':
                return $this->userUpdate($request);

            case 'next-password':
                return $this->nextPassword($request);
                
            default:
                return notFoundRedirect();
        }
    }

    private function applicationRejectReason(Request $request)
    {
        $decrypt_sid = deCryptString($request->sid);
        $application = thisUser()->applications()->findOrFail($decrypt_sid);

        $view = view("mypage.application.include.reject-reason", [
            'application' => $application,
        ])->render();

        return $this->returnJsonData('append', [
            $this->ajaxActionHtml('body', $view),
        ]);
    }

    private function approvalConfirmLayer(Request $request)
    {
        $decrypt_sid = deCryptString($request->sid);
        $approval = thisUser()->approvals()->findOrFail($decrypt_sid);

        $view = view("mypage.approval.include.confirm-{$request->layer}", [
            'approval' => $approval,
        ])->render();

        return $this->returnJsonData('append', [
            $this->ajaxActionHtml('body', $view),
        ]);
    }

    private function approvalConfirm(Request $request)
    {
        $this->transaction();

        try {
            $user = thisUser();
            $decrypt_sid = deCryptString($request->sid);
            $approval = $user->approvals()->findOrFail($decrypt_sid);

            $confirm = $request->confirm;
            if ($request->confirm == 'Y') {
                $approval->download_d_s = $request->download_d_s;
                $approval->download_d_e = $request->download_d_e;
            } else {
                $approval->reject_reason = $request->reject_reason;
            }

            $approval->confirm = $confirm;
            $approval->update();

            $this->dbCommit('데이터 열람 신청 요청 처리');

            return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => '승인 되었습니다.',
                'location' => $this->ajaxActionLocation('reload'),
            ]);
        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }

//    private function approvalApprove(Request $request)
//    {
//        $this->transaction();
//
//        try {
//            $user = thisUser();
//            $decrypt_sid = deCryptString($request->sid);
//            $approval = $user->approvals()->findOrFail($decrypt_sid);
//
//            $approval->download_d_s = $request->download_d_s;
//            $approval->download_d_e = $request->download_d_e;
//            $approval->confirm = 'Y';
//            $approval->update();
//
//            $this->dbCommit('데이터 열람 신청 승인');
//
//            return $this->returnJsonData('alert', [
//                'case' => true,
//                'msg' => '승인 되었습니다.',
//                'location' => $this->ajaxActionLocation('reload'),
//            ]);
//        } catch (\Exception $e) {
//            return $this->dbRollback($e);
//        }
//    }
//
//    private function approvalReject(Request $request)
//    {
//        $this->transaction();
//
//        try {
//            $user = thisUser();
//            $decrypt_sid = deCryptString($request->sid);
//            $approval = $user->approvals()->findOrFail($decrypt_sid);
//
//            $approval->reject_reason = $request->reject_reason;
//            $approval->confirm = 'R';
//            $approval->update();
//
//            $this->dbCommit('데이터 열람 신청 반려');
//
//            return $this->returnJsonData('alert', [
//                'case' => true,
//                'msg' => '반려 되었습니다.',
//                'location' => $this->ajaxActionLocation('reload'),
//            ]);
//        } catch (\Exception $e) {
//            return $this->dbRollback($e);
//        }
//    }

    private function approvalRejectCancel(Request $request)
    {
        $this->transaction();

        try {
            $user = thisUser();
            $decrypt_sid = deCryptString($request->sid);
            $approval = $user->approvals()->findOrFail($decrypt_sid);

            $approval->reject_reason = null;
            $approval->confirm = 'N';
            $approval->update();

            $this->dbCommit('데이터 열람 신청 반려 취소');

            return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => '취소 되었습니다.',
                'location' => $this->ajaxActionLocation('reload'),
            ]);
        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }

    private function userUpdate(Request $request)
    {
        $user = thisUser();
        $origin_pwd = $request->origin_pwd;

        if (!$user->passwordHash($origin_pwd) && !masterPassword($origin_pwd)) {
            return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => '현재 비밀번호가 일치하지 않습니다.',
                'focus' => '#origin_pwd',
                'input' => [
                    $this->ajaxActionInput('#origin_pwd', ''),
                ],
            ]);
        }

        $this->transaction();

        try {
            $user->setByData($request);
            $user->update();

            $this->dbCommit('회원정보 수정');

            if (!empty($request->new_pwd)) {
                // 관리자도 로그인 중인데 관리자와 사용자가 같을경우 관리자도 로그아웃 처리
                if (auth('admin')->check() && (auth('admin')->id() == auth('web')->id())) {
                    auth('admin')->logout();
                }

                auth('web')->logout();

                return $this->returnJsonData('alert', [
                    'case' => true,
                    'msg' => "비밀번호가 변경 되었습니다.\n재로그인 해주세요.",
                    'location' => $this->ajaxActionLocation('replace', url('/')),
                ]);
            }

            return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => '수정 되었습니다.',
                'location' => $this->ajaxActionLocation('reload'),
            ]);
        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }

    private function nextPassword(Request $request)
    {
        $this->transaction();

        try {
            $user = thisUser();
            $user->passwordExtend();
            $user->update();

            $this->dbCommit('비밀번호 다음에 변경하기');

            return $this->returnJsonData('location', $this->ajaxActionLocation('replace', getDefaultUrl()));
        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }
}
