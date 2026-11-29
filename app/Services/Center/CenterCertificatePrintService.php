<?php

namespace App\Services\Center;

use Carbon\Carbon;
use Illuminate\Support\Str;

class CenterCertificatePrintService
{
    private const DEFAULT_CERTIFICATE_NOTE = 'Chúc mừng bạn đã hoàn thành khóa học tại EDURA. Thành tích này là minh chứng cho sự kiên trì, chủ động và nỗ lực không ngừng trong quá trình học tập. Chúc bạn tiếp tục phát triển kỹ năng, mở rộng tri thức và đạt được những mục tiêu lớn hơn trên hành trình phía trước.';

    /**
     * Build data for the certificate print view.
     *
     * @param object $cert
     * @param object|null $template
     * @param bool $isDownloadPng
     *
     * @return array
     */
    public function buildPrintViewData(object $cert, ?object $template, bool $isDownloadPng = false): array
    {
        $centerFavicon = setting('center.favicon_url') ?: '/images/logo_site.png';
        $centerFaviconIsRemote = filter_var($centerFavicon, FILTER_VALIDATE_URL);
        $faviconUrl = $centerFaviconIsRemote ? $centerFavicon : asset(ltrim($centerFavicon, '/')) . '?v=2';

        return [
            'cert' => $cert,
            'template' => $template,
            'hasTemplate' => $this->hasTemplate($template),
            'compiledHtml' => $this->compileTemplateHtml($cert, $template),
            'certificateNote' => $this->certificateNote($cert),
            'issueDateFormatted' => Carbon::parse($cert->issue_date)->format('d/m/Y'),
            'downloadFileName' => 'chung-chi-' . Str::slug((string)$cert->certificate_no) . '.png',
            'centerFavicon' => $centerFavicon,
            'centerFaviconIsRemote' => (bool)$centerFaviconIsRemote,
            'faviconUrl' => $faviconUrl,
            'faviconFallbackUrl' => asset('public/' . ltrim($centerFavicon, '/')) . '?v=2',
            'isDownloadPng' => $isDownloadPng,
        ];
    }

    /**
     * Check whether a certificate template has renderable content.
     *
     * @param object|null $template
     *
     * @return bool
     */
    private function hasTemplate(?object $template): bool
    {
        return (bool)($template && (!empty($template->html_content) || !empty($template->template_file_path)));
    }

    /**
     * Compile template HTML for the certificate print view.
     *
     * @param object $cert
     * @param object|null $template
     *
     * @return string
     */
    private function compileTemplateHtml(object $cert, ?object $template): string
    {
        if (!$template) {
            return '';
        }

        if (!empty($template->html_content)) {
            return $this->replacePlaceholders((string)$template->html_content, $this->templateReplacements($cert));
        }

        if (empty($template->template_file_path)) {
            return '';
        }

        $templateFilePath = (string)$template->template_file_path;

        if (!str_starts_with($templateFilePath, '/') && !str_starts_with($templateFilePath, 'http') && !str_starts_with($templateFilePath, 'data:')) {
            $templateFilePath = '/storage/' . ltrim($templateFilePath, '/');
        }
        $escapedPath = e($templateFilePath);

        if (str_ends_with(strtolower($templateFilePath), '.pdf')) {
            return '<iframe src="' . $escapedPath . '" style="width:1100px; height:760px; border:none;"></iframe>';
        }

        $layers = !empty($template->coordinates_json) ? json_decode((string)$template->coordinates_json, true) : null;

        if (!empty($layers) && is_array($layers)) {
            $replacements = $this->templateReplacements($cert);
            $hoten = $replacements['hoten'] ?? '';
            $masv = $replacements['masv'] ?? '';
            $dateStr = $replacements['issue_date'] ?? '';
            $certNo = $replacements['certificate_code'] ?? '';
            $programName = $replacements['program_name'] ?? '';

            $layersHtml = '';

            foreach ($layers as $layer) {
                $lType = $layer['type'] ?? 'text';
                $lX = (int)($layer['x'] ?? 0);
                $lY = (int)($layer['y'] ?? 0);
                $lWidth = !empty($layer['width']) ? (int)$layer['width'] : null;
                $lAlign = $layer['align'] ?? 'left';

                if ('image' === $lType) {
                    $rawImgSrc = (string)($layer['src'] ?? '');

                    if (!empty($rawImgSrc) && !str_starts_with($rawImgSrc, '/') && !str_starts_with($rawImgSrc, 'http') && !str_starts_with($rawImgSrc, 'data:')) {
                        $rawImgSrc = '/storage/' . ltrim($rawImgSrc, '/');
                    }
                    $imgSrc = e($rawImgSrc);
                    $imgWidth = $lWidth ?: 80;
                    $layersHtml .= '<div style="position:absolute; left:' . $lX . 'px; top:' . $lY . 'px; width:' . $imgWidth . 'px;">'
                        . '<img src="' . $imgSrc . '" style="width:' . $imgWidth . 'px; height:auto; display:block; border-radius:4px;"></div>';
                } else {
                    $txt = (string)($layer['text'] ?? ($layer['code'] ?? ''));
                    $txt = str_replace(
                        ['%u%', '%p%', '%c%', '%d%', '{hoten}', '{masv}', '{chuong_trinh}', '{program_name}', '{ten_chuong_trinh}', '{ngay_cap}', '{ma_chung_chi}'],
                        [$hoten, $programName, $certNo, $dateStr, $hoten, $masv, $programName, $programName, $programName, $dateStr, $certNo],
                        $txt
                    );
                    $txt = $this->replacePlaceholders($txt, $replacements);
                    $fSize = (int)($layer['fontSize'] ?? 14);
                    $fWeight = $layer['fontWeight'] ?? 'normal';
                    $fColor = e($layer['color'] ?? '#1e293b');
                    $widthStyle = $lWidth ? ('min-width:' . $lWidth . 'px; width:' . $lWidth . 'px;') : '';

                    $layersHtml .= '<div style="position:absolute; left:' . $lX . 'px; top:' . $lY . 'px; ' . $widthStyle . ' text-align:' . $lAlign . '; white-space:nowrap;">'
                        . '<span style="font-size:' . $fSize . 'px; font-weight:' . $fWeight . '; color:' . $fColor . '; font-family:\'Times New Roman\', \'Inter\', serif; display:inline-block; width:100%;">'
                        . e($txt) . '</span></div>';
                }
            }

            $isPortrait = ($template->orientation ?? '') === 'portrait';
            $canvasW = $isPortrait ? 565 : 800;
            $canvasH = $isPortrait ? 800 : 565;

            return '<div class="cert cert-card cert-canvas" style="position:relative; width:' . $canvasW . 'px; height:' . $canvasH . 'px; min-width:' . $canvasW . 'px; min-height:' . $canvasH . 'px; margin:0 auto; background-color:#ffffff; background-image:url(\'' . $escapedPath . '\'); background-size:cover; background-position:center; background-repeat:no-repeat; border-radius:8px; box-shadow:0 8px 24px rgba(0,0,0,0.12); overflow:hidden;">'
                . $layersHtml . '</div>';
        }

        return '<div class="cert cert-card" style="width:1100px; height:760px; display:flex; justify-content:center; align-items:center; background:#f8fafc; border:1px solid #cbd5e1; border-radius:12px; overflow:hidden;"><img src="' . $escapedPath . '" style="max-width:100%; max-height:100%; object-fit:contain;"></div>';
    }

    /**
     * Build template placeholder replacements.
     *
     * @param object $cert
     *
     * @return array
     */
    private function templateReplacements(object $cert): array
    {
        $issueDate = Carbon::parse($cert->issue_date)->format('d/m/Y');
        $programName = $cert->ten_chuong_trinh ?? '';
        $loaiLabel = $this->loaiLabel($cert);

        return [
            'student_name' => $cert->hoten,
            'hoten' => $cert->hoten,
            'student_code' => $cert->masv,
            'masv' => $cert->masv,
            'program_name' => $programName,
            'ten_chuong_trinh' => $programName,
            'chuong_trinh' => $programName,
            'certificate_title' => $cert->title,
            'tieude' => $cert->title,
            'classification' => $loaiLabel,
            'xeploai' => $loaiLabel,
            'issue_date' => $issueDate,
            'ngaycap' => $issueDate,
            'ngay_cap' => $issueDate,
            'certificate_code' => $cert->certificate_no,
            'so_chung_chi' => $cert->certificate_no,
            'ma_chung_chi' => $cert->certificate_no,
            'note' => $cert->ghi_chu,
            'ghichu' => $cert->ghi_chu,
        ];
    }

    /**
     * Replace template placeholders with certificate data.
     *
     * @param string $html
     * @param array $replacements
     *
     * @return string
     */
    private function replacePlaceholders(string $html, array $replacements): string
    {
        foreach ($replacements as $key => $value) {
            $html = preg_replace_callback(
                '/\{{1,2}\s*' . preg_quote((string)$key, '/') . '\s*\}{1,2}/i',
                fn () => (string)($value ?? ''),
                $html
            );
        }

        return $html;
    }

    /**
     * Get certificate classification label.
     *
     * @param object $cert
     *
     * @return string
     */
    private function loaiLabel(object $cert): string
    {
        return match ($cert->loai ?? 'completion') {
            'excellence' => 'Xuất sắc',
            'participation' => 'Tham gia',
            default => 'Hoàn thành',
        };
    }

    /**
     * Get the certificate note.
     *
     * @param object $cert
     *
     * @return string
     */
    private function certificateNote(object $cert): string
    {
        $note = trim((string)($cert->ghi_chu ?? ''));

        if ('' === $note || $this->isAutoIssueNote($note)) {
            return self::DEFAULT_CERTIFICATE_NOTE;
        }

        return $note;
    }

    /**
     * Check whether the note is the old automatic issue text.
     *
     * @param string $note
     *
     * @return bool
     */
    private function isAutoIssueNote(string $note): bool
    {
        return str_contains($note, 'Cấp tự động khi học viên hoàn thành toàn bộ nội dung học')
            || str_contains($note, 'Cáº¥p tá»± Ä‘á»™ng khi há» c viÃªn hoÃ n thÃ nh toÃ n bá»™ ná»™i dung há» c');
    }
}
