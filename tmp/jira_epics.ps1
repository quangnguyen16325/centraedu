# Helper function
$email = "natuan@vku.udn.vn"
$token = "ATATT3xFfGF0albYr-UWigVKTuATpmp3pbvpIaP9Q0rwX8eCmIJqpKEc6rvudfzTezGbJM5ufkB_cPPkXGHqD_wGY-3R4_6pAquUStPJ-pB70th-29hczBLimBNuM3-2qpoqyKSkiJ_LNSCBnsh9VZsmIu3eiSOqO6uffvRam_Y7TUKZtBGgkC4=77C6FEB8"
$base = "https://erp-daotao.atlassian.net"
$b64 = [Convert]::ToBase64String([Text.Encoding]::UTF8.GetBytes("${email}:${token}"))
$headers = @{ Authorization = "Basic $b64" }
$project = "MOB"

function New-Issue($type, $summary, $desc, $epicKey) {
    $paragraphs = @()
    foreach ($line in ($desc -split "`n")) {
        $line = $line.Trim()
        if ($line -ne "") {
            $paragraphs += @{ type = "paragraph"; content = @(@{ type = "text"; text = $line }) }
        }
    }
    $body = @{
        fields = @{
            project = @{ key = $project }
            summary = $summary
            issuetype = @{ name = $type }
            description = @{ type = "doc"; version = 1; content = $paragraphs }
        }
    }
    if ($epicKey -and $type -ne "Epic") { $body.fields["parent"] = @{ key = $epicKey } }
    $json = $body | ConvertTo-Json -Depth 10
    $bytes = [System.Text.Encoding]::UTF8.GetBytes($json)
    try {
        $r = Invoke-RestMethod -Uri "$base/rest/api/3/issue" -Method Post -Headers $headers -ContentType "application/json; charset=utf-8" -Body $bytes
        Write-Host "OK: $($r.key) | $summary"
        return $r.key
    } catch {
        Write-Host "FAIL: $summary | $($_.Exception.Message)"
        return $null
    }
}

Write-Host "=== Táº O EPICS ==="

$e1 = New-Issue "Epic" "Ná»n táº£ng Backend API â€” XÃ¡c thá»±c vÃ  Háº¡ táº§ng" "XÃ¢y dá»±ng lá»›p REST API trÃªn Laravel phá»¥c vá»¥ á»©ng dá»¥ng Flutter. CÃ i Ä‘áº·t Laravel Sanctum Ä‘á»ƒ xÃ¡c thá»±c báº±ng token, táº¡o cÃ¡c endpoint Ä‘Äƒng nháº­p/Ä‘Äƒng xuáº¥t cho Há»c viÃªn vÃ  Giáº£ng viÃªn, thiáº¿t láº­p háº¡ táº§ng lÆ°u FCM device token Ä‘á»ƒ gá»­i push notification. ÄÃ¢y lÃ  ná»n táº£ng báº¯t buá»™c trÆ°á»›c khi má»i tÃ­nh nÄƒng mobile cÃ³ thá»ƒ hoáº¡t Ä‘á»™ng."

$e2 = New-Issue "Epic" "Backend API â€” Cá»•ng Há»c viÃªn" "Táº¡o toÃ n bá»™ REST API phá»¥c vá»¥ cÃ¡c mÃ n hÃ¬nh phÃ­a Há»c viÃªn: dashboard, khÃ³a há»c, lá»›p há»c, bÃ i há»c, tiáº¿n Ä‘á»™, lá»‹ch há»c, thÃ´ng bÃ¡o, Ä‘iá»ƒm danh, chá»©ng chá»‰, bÃ i táº­p, quiz, recordings. TÃ¡i sá»­ dá»¥ng cÃ¡c Handler Ä‘Ã£ cÃ³ (HocVienDashboardHandler, HocVienKhoaHocHandler) vÃ  chá»‰ táº¡o API Controller wrapper tráº£ JSON."

$e3 = New-Issue "Epic" "Backend API â€” Cá»•ng Giáº£ng viÃªn" "Táº¡o REST API cho Giáº£ng viÃªn: dashboard thá»‘ng kÃª, danh sÃ¡ch lá»›p dáº¡y, chi tiáº¿t lá»›p, thá»i khÃ³a biá»ƒu, Ä‘iá»ƒm danh (táº¡o/sá»­a), cháº¥m bÃ i táº­p, bÃ¡o nghá»‰, thÃ´ng bÃ¡o, há»“ sÆ¡ cÃ¡ nhÃ¢n. TÃ¡i sá»­ dá»¥ng GvCenterHandler vÃ  GvCenterExamHandler hiá»‡n cÃ³."

$e4 = New-Issue "Epic" "Backend API â€” PhÃ²ng há»c trá»±c tuyáº¿n vÃ  Video" "API cho lá»›p há»c WebRTC (táº¡o LiveKit token phÃ¢n quyá»n GV/HV), upload recording, video streaming báº£o máº­t (R2/Google Drive proxy), catalog khÃ³a há»c cÃ´ng khai, khÃ³a miá»…n phÃ­."

$e5 = New-Issue "Epic" "Backend API â€” Thanh toÃ¡n vÃ  ÄÆ¡n hÃ ng" "API cho luá»“ng thanh toÃ¡n trong app: giá» hÃ ng, Ã¡p mÃ£ giáº£m giÃ¡, táº¡o Ä‘Æ¡n hÃ ng, xÃ¡c nháº­n thanh toÃ¡n (VNPay/Momo), quáº£n lÃ½ quyá»n truy cáº­p khÃ³a há»c sau khi mua."

$e6 = New-Issue "Epic" "Flutter â€” Khá»Ÿi táº¡o dá»± Ã¡n vÃ  Thiáº¿t káº¿ UI/UX" "Khá»Ÿi táº¡o Flutter project, xÃ¢y dá»±ng Design System (theme, mÃ u sáº¯c, typography), cáº¥u hÃ¬nh navigation, HTTP client, auth flow, onboarding. Thiáº¿t káº¿ chuáº©n Coursera/Udemy-style vá»›i dark mode, micro-animations, skeleton loading."

$e7 = New-Issue "Epic" "Flutter â€” Tráº£i nghiá»‡m Há»c viÃªn" "XÃ¢y dá»±ng toÃ n bá»™ giao diá»‡n phÃ­a Há»c viÃªn: Dashboard thÃ´ng minh, KhÃ³a há»c (danh sÃ¡ch + chi tiáº¿t + curriculum), Lesson Player nÃ¢ng cao (video/PDF, PiP, ghi chÃº timestamp, offline), Lá»‹ch há»c, ThÃ´ng bÃ¡o, Há»“ sÆ¡, Quiz, BÃ i táº­p, Recordings."

$e8 = New-Issue "Epic" "Flutter â€” Tráº£i nghiá»‡m Giáº£ng viÃªn" "Giao diá»‡n Giáº£ng viÃªn: Dashboard thá»‘ng kÃª, Quáº£n lÃ½ lá»›p há»c, Äiá»ƒm danh trá»±c tiáº¿p, Cháº¥m bÃ i táº­p, Thá»i khÃ³a biá»ƒu, BÃ¡o nghá»‰, Lá»‹ch sá»­ dáº¡y, ThÃ´ng bÃ¡o, Há»“ sÆ¡ GV."

$e9 = New-Issue "Epic" "Flutter â€” PhÃ²ng há»c trá»±c tuyáº¿n WebRTC" "TÃ­ch há»£p LiveKit SDK cho phÃ²ng há»c 1-1 vÃ  nhÃ³m nhá». Device check, video/audio realtime, chat DataChannel, cÃ´ng cá»¥ giáº£ng dáº¡y (recording, slide, screen share), Zoom/Meet launcher cho lá»›p Ä‘Ã´ng, xem láº¡i recordings."

$e10 = New-Issue "Epic" "Flutter â€” Thanh toÃ¡n vÃ  Giá» hÃ ng" "Luá»“ng mua khÃ³a há»c trong app: giá» hÃ ng, Ã¡p mÃ£ giáº£m giÃ¡, checkout, tÃ­ch há»£p cá»•ng thanh toÃ¡n (VNPay/Momo), xÃ¡c nháº­n Ä‘Æ¡n hÃ ng, lá»‹ch sá»­ giao dá»‹ch."

$e11 = New-Issue "Epic" "Flutter â€” Push Notification vÃ  Deep Link" "TÃ­ch há»£p Firebase Cloud Messaging, xá»­ lÃ½ push notification foreground/background, deep link tá»« notification Ä‘áº¿n buá»•i há»c/bÃ i táº­p/thÃ´ng bÃ¡o cá»¥ thá»ƒ."

$e12 = New-Issue "Epic" "Flutter â€” TÃ­nh nÄƒng nÃ¢ng cao vÃ  Gamification" "ÄÃ¡nh giÃ¡ khÃ³a há»c, wishlist/bookmark, huy hiá»‡u vÃ  thÃ nh tÃ­ch, báº£ng xáº¿p háº¡ng, há»i Ä‘Ã¡p Q&A trong bÃ i há»c, tÃ¬m kiáº¿m nÃ¢ng cao, khÃ³a miá»…n phÃ­, Ä‘á» xuáº¥t cÃ¡ nhÃ¢n hÃ³a."

$e13 = New-Issue "Epic" "Flutter â€” HoÃ n thiá»‡n, Kiá»ƒm thá»­ vÃ  PhÃ¡t hÃ nh" "Dark mode, Ä‘a ngÃ´n ngá»¯, thá»‘ng kÃª há»c táº­p, chia sáº» chá»©ng chá»‰, tá»‘i Æ°u hiá»‡u nÄƒng, kiá»ƒm thá»­ toÃ n diá»‡n, chuáº©n bá»‹ phÃ¡t hÃ nh App Store/Google Play."

# Save epic keys for child tasks
$epicKeys = @{ e1=$e1; e2=$e2; e3=$e3; e4=$e4; e5=$e5; e6=$e6; e7=$e7; e8=$e8; e9=$e9; e10=$e10; e11=$e11; e12=$e12; e13=$e13 }
$epicKeys | ConvertTo-Json | Set-Content "d:\xampp\htdocs\vku_dt\tmp\epic_keys.json"
Write-Host "`n=== ÄÃƒ Táº O 13 EPICS ==="
