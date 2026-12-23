<?php

namespace App\Http\Middleware\Site;

use Closure;
use Illuminate\Http\Request;

class AuthCheck
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $routeName = $request->route()->getName();
        
        // 로그인 체크
        if (thisAuth()->check()) {

            // 최소 계정 생성후 비밀번호 미변경 상태 ajax 제외 수정페이지 제외
            if (!empty(thisUser()->initial_password) && !$request->ajax() && $routeName !== 'mypage.personal') {
                return errorRedirect('replace', '비밀번호를 변경 하셔야 이용 가능합니다.', url('mypage/personal'));
            }

            return $next($request);
        }

        return authRedirect();
    }
}
