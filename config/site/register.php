<?php

return [
    'status' => [ // 등록 상태
        'N' => [
            'class' => 'waiting',
            'name' => '입력전',
        ],

        'I' => [
            'class' => 'ing',
            'name' => '입력중',
        ],

        'C' => [
            'class' => 'complete',
            'name' => '입력완료',
        ],
    ],

    'type' => [ // 등록 타입
        'BASE' => [
            'name' => "Baseline(기관 초진 당시 정보)",
            'thead' => "Baseline",
            'route' => 'register.BASE.upsert',
        ],

        'OUT' => [
            'name' => "Outcome",
            'thead' => "Outcome",
            'route' => 'register.OUT.upsert',
        ],

        'FU' => [
            'name' => "Follow-up",
            'thead' => "Follow-up",
            'route' => 'register.FU',
        ],

        'END' => [
            'name' => "Latest Study (Last F/U)",
            'thead' => "Latest Study<br>(Last F/U)",
            'route' => 'register.END.upsert',
        ],

        'FASTQ' => [
            'name' => "Microbiome Data Upload",
            'thead' => "Microbiome<br>Data Upload",
            'route' => 'register.FASTQ.upsert',
        ],
    ],

    'tab' => [ // 등록 상세
        'BASE' => [
            'DX' => '진단 시점 정보',
            'ENDO' => '진단 시점 검사',
            'IMG' => '진단 시점 영상',
            'LAB' => '진단 시점 Lab',
            'NTR' => '영양 인자 설문',
            'EVN' => '환경 인자 설문',
            'MEMO' => 'Memo',
        ],

        'OUT' => [
            'MED' => 'Medication',
            'OP' => 'Surgery',
            'V' => 'ER/Admission',
        ],

        'FU' => [
            'LIST' => 'Follow-up',
            'BX' => '검체 정보',
            'LAB' => '검체 획득 시점 Lab',
            'ENDO' => '검체 획득 시점 검사',
            'IMG' => '검체 획득 시점 영상',
        ],

        'END' => [
            'ENDO' => '마지막 내시경',
            'MED' => '마지막 F/U 시점의 약제 사용',
        ],

        'FASTQ' => [
            'UPLOAD' => 'Data upload',
        ],
    ],

    'year_start' => 2000,
    'year_end' => now()->year,

    'yn' => [
        '0' => 'No',
        '1' => 'Yes',
    ],

    'yn2' => [
        '0' => '아니오',
        '1' => '예',
    ],

    'BASE' => [
        'DX' => [
            'st_high_max' => 5,
            
            'IBD_type' => [ // IBD Type
                '1' => 'UC',
                '2' => 'CD',
            ],

            'uc_location' => [ // Location
                '1' => 'E1 (proctitis)',
                '2' => 'E2 (left-sided)',
                '3' => 'E3 (extensive)',
                '9' => 'Indeterminate',
            ],

            'uc_severity' => [ // Severity
                '0' => 'remission',
                '1' => 'mild',
                '2' => 'moderate',
                '3' => 'severe',
                '9' => 'Indeterminate',
            ],

            'b_NUDT' => [ // NUDT
                '1' => 'Homo',
                '2' => 'Hetero',
            ],

            'b_TPMT' => [ // TPMT
                '1' => 'Homo',
                '2' => 'Hetero',
            ],

            'b_UC_atypical_k' => [ // Atypical feature
                '1' => 'Appendiceal orifice inflammation',
                '2' => 'Backwash ileitis',
                '3' => 'Reverse gradient',
                '4' => '기타',
            ],

            'cd_location' => [ // Location
                '1' => 'L1 (ileal)',
                '2' => 'L2 (colonic)',
                '3' => 'L3 (ileocolonic)',
                '9' => 'Indeterminate',
            ],

            'cd_severity' => [ // Severity
                '0' => 'remission',
                '1' => 'mild',
                '2' => 'moderate',
                '3' => 'severe',
                '9' => 'Indeterminate',
            ],

            'behavior' => [ // Behavior
                '1' => 'B1',
                '2' => 'B2 (stricturing)',
                '3' => 'B3 (penetrating)',
            ],

            'b_EIM_k' => [ // 장외증상 (checkbox key => 필드명, value => 1 고정)
                'b_EIM_PA' => '말초관절염',
                'b_EIM_AxSpA' => '축성 척추관절염(강직성 척추염·천장관절염 포함)',
                'b_EIM_ent' => '부착부염',
                'b_EIM_dac' => '손발가락염',
                'b_EIM_EN' => '결절홍반',
                'b_EIM_PG' => '괴저성 농피증',
                'b_EIM_sweet' => '스위트 증후군',
                'b_EIM_MCD' => '전이성 피부 크론병',
                'b_EIM_OAU' => '구강 아프타성 궤양',
                'b_EIM_PSV' => '증식성 화농성 구내염',
                'b_EIM_OFG' => '구강안면 육아종증',
                'b_EIM_uve' => '포도막염',
                'b_EIM_epi' => '상공막염',
                'b_EIM_scl' => '공막염',
                'b_EIM_PSC' => '원발성 경화성 담관염',
                'b_EIM_other' => '기타',
            ],

            'b_bio_n' => [
                '1' => 'Infliximab',
                '2' => 'Adalimumab',
                '3' => 'Golimumab',
                '4' => 'Certolizumab pegol',
                '5' => 'Vedolizumab',
                '6' => 'Ustekinumab',
                '7' => 'Risankizumab',
                '8' => 'Mirikizumab',
                '9' => 'Guselkumab',
                '10' => 'Tofacitinib',
                '11' => 'Upadacitinib',
                '12' => 'Filgotinib',
                '13' => 'Ozanimod',
                '14' => 'Etrasimod',
                '15' => 'IFX intensification',
            ],

            'b_bio_max' => 4,
        ],

        'ENDO' => [
            'b_UC_endo_k' => [ // UC MES
                '1' => 'MES',
                '2' => 'UCEIS',
            ],

            'b_CD_endo_k' => [ // SES-CD
                '1' => 'SES-CD',
                '2' => 'CDEIS',
            ],

            'b_endo_sev' => [ // 내시경 Severity
                '0' => 'inactive (remission)',
                '1' => 'mild',
                '2' => 'moderate',
                '3' => 'severe',
            ],

            'b_entero_sev' => [ // 소장내시경 Severity
                '0' => 'inactive (remission)',
                '1' => 'mild',
                '2' => 'moderate',
                '3' => 'severe',
            ],

            'b_endo_inv_seg' => [ // Involved segment
                'b_endo_inv_seg1' => 'ileum',
                'b_endo_inv_seg2' => 'terminal ileum',
                'b_endo_inv_seg3' => 'IC valve',
                'b_endo_inv_seg4' => 'Cecum',
                'b_endo_inv_seg5' => 'A colon',
                'b_endo_inv_seg6' => 'T colon',
                'b_endo_inv_seg7' => 'D colon',
                'b_endo_inv_seg8' => 'S colon',
                'b_endo_inv_seg9' => 'Rectum',
            ],
        ],

        'IMG' => [
            'b_img_k' => [ // 영상의학 검사 종류
                '0' => 'CT',
                '1' => 'MR',
                '2' => 'IUS',
                '3' => 'X-ray',
                '9' => '기타',
            ],

            'b_img_sev' => [ // Severity
                '0' => 'No',
                '1' => 'remission',
                '2' => 'mild',
                '3' => 'moderate',
                '4' => 'severe',
            ],

            'b_img_sev_tool' => [ // Severity 평가도구
                '1' => 'CDAI',
                '2' => 'HBI',
                '3' => 'Mayo score',
            ],

            'b_inv_seg' => [ // Involved segment (checkbox key => 필드명, value => 1 고정)
                'b_inv_seg1' => 'ileum',
                'b_inv_seg2' => 'terminal ileum',
                'b_inv_seg3' => 'IC valve',
                'b_inv_seg4' => 'Cecum',
                'b_inv_seg5' => 'A colon',
                'b_inv_seg6' => 'T colon',
                'b_inv_seg7' => 'D colon',
                'b_inv_seg8' => 'S colon',
                'b_inv_seg9' => 'Rectum',
            ],

            'b_fistula' => [ // Fistula
                '0' => 'No',
                '1' => 'Perianal',
                '2' => 'Enteroenteric',
                '3' => 'Enterocolic',
            ],

            'b_stricture' => [ // Stricture
                '0' => 'No',
                '1' => 'Present',
            ],

            'b_abscess' => [ // Abscess
                '0' => 'No',
                '1' => 'Present',
            ],
        ],

        'LAB' => [
            'b_lab_IgG' => [ // ASCA IgG
                '0' => 'negative (<10)',
                '1' => 'positive',
                '9' => '획득되지 않음',
            ],

            'b_lab_IgA' => [ // ASCA IgA
                '0' => 'negative (<10)',
                '1' => 'positive',
                '9' => '획득되지 않음',
            ],

            'b_lab_IgG_cat' => [ // ASCA IgG 분류
                '0' => '0~4.9',
                '1' => '5~14.9',
                '2' => '15~',
                '9' => '획득되지 않음',
            ],

            'b_lab_IgA_cat' => [ // ASCA IgA 분류
                '0' => '0~4.9',
                '1' => '5~14.9',
                '2' => '15~',
                '9' => '획득되지 않음',
            ],

            'b_lab_ASCA_total' => [ // ASCA Total 분류
                '0' => '0~4.9',
                '1' => '5~14.9',
                '2' => '15~',
                '9' => '획득되지 않음',
            ],

            'b_lab_ANCA' => [ // ANCA
                '0' => 'negative (<3.5)',
                '1' => 'positive (>5)',
                '9' => '획득되지 않음',
            ],

            'b_lab_Cdiff_toxin_a' => [ // C.difficile toxin A
                '0' => 'negative',
                '1' => 'positive',
                '9' => '획득되지 않음',
            ],

            'b_lab_Cdiff_toxin_b' => [ // C.difficile toxin B
                '0' => 'negative',
                '1' => 'positive',
                '9' => '획득되지 않음',
            ],

            'b_lab_Cdiff_CPR' => [ // C.difficile PCR
                '0' => 'negative',
                '1' => 'positive',
                '9' => '획득되지 않음',
            ],

            'b_lab_bi_toxin_a' => [ // binary toxin A
                '0' => 'not detected',
                '1' => 'detected',
                '9' => '획득되지 않음',
            ],

            'b_lab_bi_toxin_b' => [ // binary toxin B
                '0' => 'not detected',
                '1' => 'detected',
                '9' => '획득되지 않음',
            ],

            'b_lab_TcDc_del' => [ // TcDc deletion
                '0' => 'not detected',
                '1' => 'detected',
                '9' => '획득되지 않음',
            ],
        ],

        'NTR' => [
            'b_NTR_survey_k' => [ // 설문지 종류
                '1' => '식품섭취빈도조사',
                '2' => '24시간 식사회상법',
                '3' => '기타',
            ],

            'b_NTR_Tx_k' => [ // 영양 치료 병행 방식
                '0' => '없음 (일반식)',
                '1' => 'EEN (6주 이상)',
                '2' => 'CDED (phase 1 6주 완료 / 12주 완료)',
                '3' => 'CDED + PEN',
                '4' => '기타 식이요법',
            ],

            'b_NTR_Tx_PEN_w' => [ // CDED + PEN 기간
                '1' => '6주',
                '2' => '8주',
                '3' => '12주',
                '4' => '기타',
            ],

            'b_NTR_Tx_stop_k' => [ // 영양 치료 중단 사유
                '1' => '맛 거부감',
                '2' => '위장 증상 악화',
                '3' => '약제 또는 IFX 투여 후 호전되어 EEN / CDED를 중단한 경우',
                '4' => '기타',
            ],

            'b_NTR_PF' => [ // 가공식품 섭취
                '1' => '매일',
                '2' => '주 3~4회',
                '3' => '월 3~4회',
                '4' => '거의 먹지 않음',
            ],
        ],

        'EVN' => [
            'covid_max' => 5,

            'b_EVN_E1q' => [ // 일상 활동 정도
                '1' => '움직임이 극히 적음',
                '2' => '대부분의 시간을 앉아서 하는 정적 활동으로 보냄',
                '3' => '주로 앉아서 보내지만 서서 하는 작업, 통근, 물건구입, 집안일, 가벼운 운동 등',
                '4' => '주로 서서 하는 작업 종사, 또는 운동 등 활발한 여가 활동',
                '5' => '직접 기술',
            ],

            'b_EVN_B2q' => [ // 2. 어머니가 본인을 출산할 때 어떤 방법으로 하셨나요?
                '0' => '질식분만',
                '1' => '제왕절개 (수술)',
            ],

            'b_EVN_PH2q' => [ // 2. 다음 중 염증성장질환 진단 전 경험한 감염증을 모두 선택해 주세요. (checkbox key => 필드명, value => 1 고정)
                'b_EVN_PH2q_1' => '홍역',
                'b_EVN_PH2q_2' => '백일해',
                'b_EVN_PH2q_3' => '풍진',
                'b_EVN_PH2q_4' => '수두',
                'b_EVN_PH2q_5' => '볼거리',
                'b_EVN_PH2q_6' => '소아마비(폴리오)',
                'b_EVN_PH2q_7' => '모름',
            ],

            'b_EVN_PH3q' => [ // 3. 다음 중 어린 시절 접종 받았던 백신을 모두 선택해 주세요. (checkbox key => 필드명, value => 1 고정)
                'b_EVN_PH3q_1' => 'BCG',
                'b_EVN_PH3q_2' => '백일해',
                'b_EVN_PH3q_3' => '홍역',
                'b_EVN_PH3q_4' => '풍진',
                'b_EVN_PH3q_5' => '디프테리아',
                'b_EVN_PH3q_6' => '파상풍',
                'b_EVN_PH3q_7' => '소아마비(폴리오)',
                'b_EVN_PH3q_8' => '모름',
            ],

            'b_EVN_P1q' => [ // 1-1. 현재 기르고 있는 반려 동물을 모두 선택해 주세요. (checkbox key => 필드명, value => 1 고정)
                'b_EVN_P1q_1' => '개',
                'b_EVN_P1q_2' => '고양이',
                'b_EVN_P1q_3' => '설치류',
                'b_EVN_P1q_4' => '새',
                'b_EVN_P1q_5' => '물고기',
                'b_EVN_P1q_6' => '기타',
            ],

            'b_EVN_P2q' => [ // 2-1. 어린 시절 길렀던 반려 동물을 모두 선택해 주세요. (checkbox key => 필드명, value => 1 고정)
                'b_EVN_P2q_1' => '개',
                'b_EVN_P2q_2' => '고양이',
                'b_EVN_P2q_3' => '설치류',
                'b_EVN_P2q_4' => '새',
                'b_EVN_P2q_5' => '물고기',
                'b_EVN_P2q_6' => '기타',
            ],

            'b_EVN_FH5q' => [ // 5. 나의 출생지는 어디인가요?
                '1' => '대도시 (인구 50만명 이상)',
                '2' => '중·소도시',
                '3' => '농촌, 도서지역',
            ],

            'b_EVN_M2q_1' => [ // 2-1. 진단 시점 이전 항생제 치료 횟수는 얼마입니까?
                '1' => '1-3회',
                '2' => '4-5회',
                '3' => '6회 이상',
            ],

            'b_EVN_S2q' => [ // 2. 현재 주/야간 교대 근무를 하고 있습니까?
                '0' => '아니오',
                '1' => '예',
                '2' => '3교대 이상',
            ],

            'b_EVN_C2q' => [ // 2. COVID 19 백신 접종 횟수는?
                '0' => '미접종',
                '1' => '1회',
                '2' => '2회',
                '3' => '3회',
                '4' => '4회',
                '5' => '5회 이상',
            ],
        ],

        'MEMO' => [

            'b_memo_k' => [ // 구분 (checkbox key => 필드명, value => 1 고정)
                'b_memo_k1' => '임상시험 등록',
                'b_memo_k2' => '환자 사망',
                'b_memo_k3' => 'FMT',
                'b_memo_k4' => '전원',
                'b_memo_k5' => '기타',
            ],
        ],
    ],

    'OUT' => [
        'MED' => [
            'out_bio1_cat' => [ // 추가 투약 - 생물학적제제 – 1차 약제 종류
                '1' => 'Infliximab',
                '2' => 'Adalimumab',
                '3' => 'Golimumab',
                '4' => 'Certolizumab pegol',
                '5' => 'Vedolizumab',
                '6' => 'Ustekinumab',
                '7' => 'Risankizumab',
                '8' => 'Mirikizumab',
                '9' => 'Guselkumab',
                '10' => 'Tofacitinib',
                '11' => 'Upadacitinib',
                '12' => 'Filgotinib',
                '13' => 'Ozanimod',
                '14' => 'Etrasimod',
            ],

            'out_bio2_cat' => [ // 추가 투약 - 생물학적제제 – 2차 약제 종류
                '1' => 'Infliximab',
                '2' => 'Adalimumab',
                '3' => 'Golimumab',
                '4' => 'Certolizumab pegol',
                '5' => 'Vedolizumab',
                '6' => 'Ustekinumab',
                '7' => 'Risankizumab',
                '8' => 'Mirikizumab',
                '9' => 'Guselkumab',
                '10' => 'Tofacitinib',
                '11' => 'Upadacitinib',
                '12' => 'Filgotinib',
                '13' => 'Ozanimod',
                '14' => 'Etrasimod',
            ],

            'out_bio3_cat' => [ // 추가 투약 - 생물학적제제 – 3차 약제 종류
                '1' => 'Infliximab',
                '2' => 'Adalimumab',
                '3' => 'Golimumab',
                '4' => 'Certolizumab pegol',
                '5' => 'Vedolizumab',
                '6' => 'Ustekinumab',
                '7' => 'Risankizumab',
                '8' => 'Mirikizumab',
                '9' => 'Guselkumab',
                '10' => 'Tofacitinib',
                '11' => 'Upadacitinib',
                '12' => 'Filgotinib',
                '13' => 'Ozanimod',
                '14' => 'Etrasimod',
            ],

            'out_bio4_cat' => [ // 추가 투약 - 생물학적제제 – 4차 약제 종류
                '1' => 'Infliximab',
                '2' => 'Adalimumab',
                '3' => 'Golimumab',
                '4' => 'Certolizumab pegol',
                '5' => 'Vedolizumab',
                '6' => 'Ustekinumab',
                '7' => 'Risankizumab',
                '8' => 'Mirikizumab',
                '9' => 'Guselkumab',
                '10' => 'Tofacitinib',
                '11' => 'Upadacitinib',
                '12' => 'Filgotinib',
                '13' => 'Ozanimod',
                '14' => 'Etrasimod',
            ],
        ],

        'OP' => [
            'out_OP' => [
                '1' => 'Total proctocolectomy with ileal pouch–anal anastomosis',
                '2' => 'Subtotal colectomy',
                '3' => 'Total abdominal colectomy',
                '4' => 'Total colectomy with ileorectal anastomosis',
                '5' => 'Completion proctectomy',
                '6' => 'Ileocecal resection',
                '7' => 'Ileocolic resection',
                '8' => 'Small bowel resection',
                '9' => 'Strictureplasty',
                '10' => 'Segmental colectomy',
                '11' => 'Incision and drainage (I&D)',
                '12' => 'Seton placement and drainage',
                '13' => 'Fistulotomy',
                '14' => 'Fistulectomy',
                '15' => '기타',
            ],

            'op_list_max' => 10,
        ],

        'V' => [
            'v_list_max' => 10,

            'out_visit_k' => [ // ER/Admission 구분
                '1' => 'ER',
                '2' => 'Admission',
            ],
        ],
    ],

    'FU' => [
        'BX' => [
            'FU_Bx' => [ // 조직 채취 부위 (checkbox key => 필드명, value => 1 고정)
                'FU_Bx_Rectum' => 'Rectum',
                'FU_Bx_Scolon' => 'S colon',
                'FU_Bx_Dcolon' => 'D colon',
                'FU_Bx_Tcolon' => 'T colon',
                'FU_Bx_Acolon' => 'A colon',
                'FU_Bx_cecum' => 'Cecum',
                'FU_Bx_Terminal' => 'Terminal ileum',
            ],

            'FU_Bx_rec' => [ // Rectum 병리 결과 - 염증 여부 (내시경)
                '0' => 'not inflammed',
                '1' => 'inflammed',
            ],

            'FU_Bx_rec_r1' => [ // Rectum 병리 결과 - 병리결과1
                '0' => 'inactive',
                '1' => 'active',
            ],

            'FU_Bx_rec_r2' => [ // Rectum 병리 결과 - 병리결과2
                '0' => 'no cryptitis',
                '1' => 'cryptitis',
            ],

            'FU_Bx_rec_r3' => [ // Rectum 병리 결과 - 병리결과3
                '0' => 'no crypt atrophy/architectural distortion',
                '1' => 'crypt atrophy/architectural distortion',
            ],

            'FU_Bx_rec_r4' => [ // Rectum 병리 결과 - 병리결과4
                '0' => 'no granuloma',
                '1' => 'granuloma',
            ],

            'FU_Bx_SC' => [ // S colon - 염증 여부 (내시경)
                '0' => 'not inflammed',
                '1' => 'inflammed',
            ],

            'FU_Bx_SC_r1' => [ // S colon - 병리결과1
                '0' => 'inactive',
                '1' => 'active',
            ],

            'FU_Bx_SC_r2' => [ // S colon - 병리결과2
                '0' => 'no cryptitis',
                '1' => 'cryptitis',
            ],

            'FU_Bx_SC_r3' => [ // S colon - 병리결과3
                '0' => 'no crypt atrophy/architectural distortion',
                '1' => 'crypt atrophy/architectural distortion',
            ],

            'FU_Bx_SC_r4' => [ // S colon - 병리결과4
                '0' => 'no granuloma',
                '1' => 'granuloma',
            ],

            'FU_Bx_DC' => [ // D colon - 염증 여부 (내시경)
                '0' => 'not inflammed',
                '1' => 'inflammed',
            ],

            'FU_Bx_DC_r1' => [ // D colon - 병리결과1
                '0' => 'inactive',
                '1' => 'active',
            ],

            'FU_Bx_DC_r2' => [ // D colon - 병리결과2
                '0' => 'no cryptitis',
                '1' => 'cryptitis',
            ],

            'FU_Bx_DC_r3' => [ // D colon - 병리결과3
                '0' => 'no crypt atrophy/architectural distortion',
                '1' => 'crypt atrophy/architectural distortion',
            ],

            'FU_Bx_DC_r4' => [ // D colon - 병리결과4
                '0' => 'no granuloma',
                '1' => 'granuloma',
            ],

            'FU_Bx_TC' => [ // T colon - 염증 여부 (내시경)
                '0' => 'not inflammed',
                '1' => 'inflammed',
            ],

            'FU_Bx_TC_r1' => [ // T colon - 병리결과1
                '0' => 'inactive',
                '1' => 'active',
            ],

            'FU_Bx_TC_r2' => [ // T colon - 병리결과2
                '0' => 'no cryptitis',
                '1' => 'cryptitis',
            ],

            'FU_Bx_TC_r3' => [ // T colon - 병리결과3
                '0' => 'no crypt atrophy/architectural distortion',
                '1' => 'crypt atrophy/architectural distortion',
            ],

            'FU_Bx_TC_r4' => [ // T colon - 병리결과4
                '0' => 'no granuloma',
                '1' => 'granuloma',
            ],

            'FU_Bx_AC' => [ // A colon - 염증 여부 (내시경)
                '0' => 'not inflammed',
                '1' => 'inflammed',
            ],

            'FU_Bx_AC_r1' => [ // A colon - 병리결과1
                '0' => 'inactive',
                '1' => 'active',
            ],

            'FU_Bx_AC_r2' => [ // A colon - 병리결과2
                '0' => 'no cryptitis',
                '1' => 'cryptitis',
            ],

            'FU_Bx_AC_r3' => [ // A colon - 병리결과3
                '0' => 'no crypt atrophy/architectural distortion',
                '1' => 'crypt atrophy/architectural distortion',
            ],

            'FU_Bx_AC_r4' => [ // A colon - 병리결과4
                '0' => 'no granuloma',
                '1' => 'granuloma',
            ],

            'FU_Bx_cec' => [ // Cecum - 염증 여부 (내시경)
                '0' => 'not inflammed',
                '1' => 'inflammed',
            ],

            'FU_Bx_cec_r1' => [ // Cecum - 병리결과1
                '0' => 'inactive',
                '1' => 'active',
            ],

            'FU_Bx_cec_r2' => [ // Cecum - 병리결과2
                '0' => 'no cryptitis',
                '1' => 'cryptitis',
            ],

            'FU_Bx_cec_r3' => [ // Cecum - 병리결과3
                '0' => 'no crypt atrophy/architectural distortion',
                '1' => 'crypt atrophy/architectural distortion',
            ],

            'FU_Bx_cec_r4' => [ // Cecum - 병리결과4
                '0' => 'no granuloma',
                '1' => 'granuloma',
            ],

            'FU_Bx_TI' => [ // Terminal ileum - 염증 여부 (내시경)
                '0' => 'not inflammed',
                '1' => 'inflammed',
            ],

            'FU_Bx_TI_r1' => [ // Terminal ileum - 병리결과1
                '0' => 'inactive',
                '1' => 'active',
            ],

            'FU_Bx_TI_r2' => [ // Terminal ileum - 병리결과2
                '0' => 'no cryptitis',
                '1' => 'cryptitis',
            ],

            'FU_Bx_TI_r3' => [ // Terminal ileum - 병리결과3
                '0' => 'no crypt atrophy/architectural distortion',
                '1' => 'crypt atrophy/architectural distortion',
            ],

            'FU_Bx_TI_r4' => [ // Terminal ileum - 병리결과4
                '0' => 'no granuloma',
                '1' => 'granuloma',
            ],


            'FU_MES' => [ // Terminal ileum - 병리결과4
                '0' => 'no granuloma',
                '1' => 'granuloma',
            ],


            'FU_UCEIS' => [ // Terminal ileum - 병리결과4
                '0' => 'no granuloma',
                '1' => 'granuloma',
            ],

            'FU_UC_endo_k' => [
                '1' => 'MES',
                '2' => 'UCEIS',
            ],

            'FU_CD_endo_k' => [
                '1' => 'SES-CD',
                '2' => 'CDEIS',
            ],
        ],

        'LAB' => [
            'FU_lab_CRP_cat' => [
                '0' => '< 0.1',
                '1' => '0.1 ~ 0.49',
                '2' => '0.5 ~',
                '9' => '획득되지 않음',
            ],

            'FU_lab_FC_cat' => [
                '0' => '< 100',
                '1' => '100 ~ 249',
                '2' => '>= 250',
                '9' => '획득되지 않음',
            ],

            'FU_lab_IgG_cat1' => [
                '0' => '0 ~ 4.9',
                '1' => '5 ~ 14.9',
                '2' => '15 ~',
                '9' => '획득되지 않음',
            ],

            'FU_lab_IgG_cat2' => [
                '0' => '0 ~ 9.9',
                '1' => '10 ~',
                '9' => '획득되지 않음',
            ],

            'FU_lab_IgA_cat1' => [
                '0' => '0 ~ 4.9',
                '1' => '5 ~ 14.9',
                '2' => '15 ~',
                '9' => '획득되지 않음',
            ],

            'FU_lab_IgA_cat2' => [
                '0' => '0 ~ 9.9',
                '1' => '10 ~',
//                '2' => '15 ~',
                '9' => '획득되지 않음',
            ],

            'FU_lab_ANCA' => [
                '0' => '< 3.5, negative',
                '1' => '> 5, positive',
                '9' => '획득되지 않음',
            ],

            'FU_lab_Cdiff_total' => [
                '0' => 'negative',
                '1' => 'positive',
                '9' => '획득되지 않음',
            ],

            'FU_lab_Cdiff_toxinA' => [
                '0' => 'negative',
                '1' => 'positive',
                '9' => '획득되지 않음',
            ],

            'FU_lab_Cdiff_toxinB' => [
                '0' => 'negative',
                '1' => 'positive',
                '9' => '획득되지 않음',
            ],

            'FU_lab_Cdiff_PCR' => [
                '0' => 'negative',
                '1' => 'positive',
                '9' => '획득되지 않음',
            ],

            'FU_lab_bi_Atoxin' => [
                '0' => 'negative',
                '1' => 'positive',
                '9' => '획득되지 않음',
            ],

            'FU_lab_bi_Btoxin' => [
                '0' => 'negative',
                '1' => 'positive',
                '9' => '획득되지 않음',
            ],

            'FU_bio_cat' => [
                '1' => 'Infliximab',
                '2' => 'Adalimumab',
                '3' => 'Golimumab',
                '4' => 'Certolizumab pegol',
                '5' => 'Vedolizumab',
                '6' => 'Ustekinumab',
                '7' => 'Risankizumab',
                '8' => 'Mirikizumab',
                '9' => 'Guselkumab',
                '10' => 'Tofacitinib',
                '11' => 'Upadacitinib',
                '12' => 'Filgotinib',
                '13' => 'Ozanimod',
                '14' => 'Etrasimod',
            ],
        ],

        'ENDO' => [
            'FU_colon_sev' => [
                '0' => 'inactive (remission)',
                '1' => 'mild',
                '2' => 'moderate',
                '3' => 'severe',
            ],

            'FU_entero_sev' => [
                '0' => 'inactive (remission)',
                '1' => 'mild',
                '2' => 'moderate',
                '3' => 'severe',
            ],

            'FU_gastro_sev' => [
                '0' => 'inactive (remission)',
                '1' => 'mild',
                '2' => 'moderate',
                '3' => 'severe',
            ],
        ],

        'IMG' => [
            'FU_img_sev' => [
                '0' => 'No',
                '1' => 'remission',
                '2' => 'mild',
                '3' => 'moderate',
                '4' => 'severe',
            ],

            'FU_img_sev_tool' => [ // Severity 평가도구
                '1' => 'CDAI',
                '2' => 'HBI',
                '3' => 'Mayo score',
            ],

            'FU_inv_seg' => [ // Involved segment (checkbox key => 필드명, value => 1 고정)
                'FU_inv_seg1' => 'ileum',
                'FU_inv_seg2' => 'terminal ileum',
                'FU_inv_seg3' => 'IC valve',
                'FU_inv_seg4' => 'Cecum',
                'FU_inv_seg5' => 'A colon',
                'FU_inv_seg6' => 'T colon',
                'FU_inv_seg7' => 'D colon',
                'FU_inv_seg8' => 'S colon',
                'FU_inv_seg9' => 'Rectum',
            ],

            'FU_fistula' => [
                '0' => 'No',
                '1' => 'Perianal',
                '2' => 'Enteroenteric',
                '3' => 'Enterocolic',
            ],

            'FU_stricture' => [
                '0' => 'No',
                '1' => 'Present',
            ],

            'FU_abscess' => [
                '0' => 'No',
                '1' => 'Present',
            ],
        ],
    ],

    'END' => [
        'ENDO' => [
            'end_UC_l' => [ // UC - Location
                '1' => 'E1 (proctitis)',
                '2' => 'E2 (left-sided)',
                '3' => 'E3 (extensive)',
                '9' => 'Indeterminate',
            ],

            'end_UC_sev' => [ // UC - Severity
                '0' => 'remission',
                '1' => 'mild',
                '2' => 'moderate',
                '3' => 'severe',
                '9' => 'Indeterminate',
            ],

            'end_UC_atypical_k' => [
                '1' => 'Appendiceal orifice inflammation',
                '2' => 'Backwash ileitis',
                '3' => 'Reverse gradient',
                '4' => '기타',
            ],

            'end_CD_l' => [ // CD - Location
                '1' => 'L1 (ileal)',
                '2' => 'L2 (colonic)',
                '3' => 'L3 (ileocolonic)',
                '9' => 'Indeterminate',
            ],

            'end_CD_sev' => [ // CD - Severity
                '0' => 'remission',
                '1' => 'mild',
                '2' => 'moderate',
                '3' => 'severe',
                '9' => 'Indeterminate',
            ],

            'end_CD_behav' => [ // CD - Behavior
                '1' => 'B1',
                '2' => 'B2 (stricturing)',
                '3' => 'B3 (penetrating)',
            ],
        ],

        'MED' => [
            'end_bio_cat' => [ // 생물학제제 약제 종류
                '1' => 'Infliximab',
                '2' => 'Adalimumab',
                '3' => 'Golimumab',
                '4' => 'Certolizumab pegol',
                '5' => 'Vedolizumab',
                '6' => 'Ustekinumab',
                '7' => 'Risankizumab',
                '8' => 'Mirikizumab',
                '9' => 'Guselkumab',
                '10' => 'Tofacitinib',
                '11' => 'Upadacitinib',
                '12' => 'Filgotinib',
                '13' => 'Ozanimod',
                '14' => 'Etrasimod',
            ],
        ],
    ],

    'FASTQ' => [
        'UPLOAD' => [
            'directory' => "/FASTQ", // 업로드 경로

            'file' => [
                'FASTQ_f1' => [
                    'name' => 'FASTQ 파일 업로드 (1)',
                    'file_size' => 'FASTQ_f1_size',
                    'origin_name' => 'FASTQ_f1_name',
                    'upload_name' => 'FASTQ_f1_name_real',
                ],

                'FASTQ_f2' => [
                    'name' => 'FASTQ 파일 업로드 (2)',
                    'file_size' => 'FASTQ_f2_size',
                    'origin_name' => 'FASTQ_f2_name',
                    'upload_name' => 'FASTQ_f2_name_real',
                ],
            ],
        ],
    ],
];