$email = "natuan@vku.udn.vn"
$token = "ATATT3xFfGF0albYr-UWigVKTuATpmp3pbvpIaP9Q0rwX8eCmIJqpKEc6rvudfzTezGbJM5ufkB_cPPkXGHqD_wGY-3R4_6pAquUStPJ-pB70th-29hczBLimBNuM3-2qpoqyKSkiJ_LNSCBnsh9VZsmIu3eiSOqO6uffvRam_Y7TUKZtBGgkC4=77C6FEB8"
$base = "https://erp-daotao.atlassian.net"
$b64 = [Convert]::ToBase64String([Text.Encoding]::UTF8.GetBytes("${email}:${token}"))
$headers = @{ Authorization = "Basic $b64" }

function New-JiraIssue($type, $summary, $desc, $epicKey) {
    $paragraphs = @()
    foreach ($line in ($desc -split "`n")) {
        $t = $line.Trim()
        if ($t -ne "") {
            $paragraphs += @{ type = "paragraph"; content = @(@{ type = "text"; text = $t }) }
        }
    }
    $body = @{
        fields = @{
            project = @{ key = "MOB" }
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
        Write-Host "FAIL: $summary"
        return $null
    }
}

# Create Epics from JSON
Write-Host "=== TAO EPICS ==="
$epics = Get-Content "d:\xampp\htdocs\vku_dt\tmp\epics.json" -Raw -Encoding UTF8 | ConvertFrom-Json
$epicKeys = @()
foreach ($ep in $epics) {
    $key = New-JiraIssue $ep.type $ep.summary $ep.desc $null
    $epicKeys += $key
}

Write-Host "`n=== TAO TASKS ==="

# Load tasks from JSON
$tasks = Get-Content "d:\xampp\htdocs\vku_dt\tmp\tasks.json" -Raw -Encoding UTF8 | ConvertFrom-Json
foreach ($t in $tasks) {
    $eIdx = $t.epic - 1
    $eKey = if ($eIdx -ge 0 -and $eIdx -lt $epicKeys.Count) { $epicKeys[$eIdx] } else { $null }
    New-JiraIssue "Task" $t.summary $t.desc $eKey
}

Write-Host "`n=== HOAN THANH ==="
