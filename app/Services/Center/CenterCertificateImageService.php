<?php

namespace App\Services\Center;

use Carbon\Carbon;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class CenterCertificateImageService
{
    private const WIDTH = 1600;
    private const HEIGHT = 1100;

    /**
     * Render a certificate as a downloadable PNG image.
     *
     * @param object $cert
     *
     * @return Response
     */
    public function downloadPng(object $cert): Response
    {
        $image = $this->makeCanvas();
        $fontRegular = $this->regularFontPath();
        $fontBold = $this->boldFontPath();

        $ink = $this->color($image, 26, 26, 46);
        $muted = $this->color($image, 51, 65, 85);
        $light = $this->color($image, 71, 85, 105);
        $gold = $this->color($image, 201, 168, 92);

        $this->drawBorders($image, $gold);
        $this->drawGraduationCap($image, (int)(self::WIDTH / 2), 140, $ink, $gold);

        $this->centerText($image, 'TRUNG TÂM ĐÀO TẠO', 21, 245, $gold, $fontRegular, 8);
        $this->centerText($image, 'CHỨNG CHỈ', 56, 305, $ink, $fontBold);
        $this->centerText($image, $this->subtitle($cert), 25, 355, $muted, $fontRegular, 3);
        $this->centerText($image, 'Được cấp cho', 20, 430, $light, $fontRegular);
        $this->centerText($image, (string)$cert->hoten, 42, 490, $ink, $fontBold);
        $this->centerLine($image, 500, 540, 1100, $gold);
        $this->centerText($image, 'MSSV: ' . $cert->masv, 18, 575, $light, $fontRegular);

        $description = (string)$cert->title;

        $note = $this->certificateNote($cert);

        if ('' !== $note) {
            $description .= "\n" . $note;
        }

        $this->wrappedCenterText($image, $description, 21, 650, 860, 38, $muted, $fontRegular);
        $this->drawFooter($image, $cert, $ink, $light, $gold, $fontRegular, $fontBold);
        $this->rightText($image, 'No. ' . $cert->certificate_no, 13, 1510, 1026, $light, $fontRegular);

        ob_start();
        imagepng($image, null, 9);
        $content = (string)ob_get_clean();
        imagedestroy($image);

        $fileName = 'chung-chi-' . Str::slug((string)$cert->certificate_no) . '.png';

        return response($content, 200, [
            'Content-Type' => 'image/png',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
            'Content-Length' => (string)strlen($content),
        ]);
    }

    /**
     * Create the base image canvas.
     *
     * @return resource|\GdImage
     */
    private function makeCanvas()
    {
        $image = imagecreatetruecolor(self::WIDTH, self::HEIGHT);
        imageantialias($image, true);
        imagefill($image, 0, 0, $this->color($image, 255, 255, 255));

        return $image;
    }

    /**
     * Draw the certificate border and corners.
     *
     * @param resource|\GdImage $image
     * @param int $gold
     *
     * @return void
     */
    private function drawBorders($image, int $gold): void
    {
        imagesetthickness($image, 4);
        imagerectangle($image, 38, 38, self::WIDTH - 38, self::HEIGHT - 38, $gold);
        imagesetthickness($image, 2);
        imagerectangle($image, 56, 56, self::WIDTH - 56, self::HEIGHT - 56, $gold);

        $length = 80;
        $offset = 80;
        imagesetthickness($image, 3);
        imageline($image, $offset, $offset, $offset + $length, $offset, $gold);
        imageline($image, $offset, $offset, $offset, $offset + $length, $gold);
        imageline($image, self::WIDTH - $offset, $offset, self::WIDTH - $offset - $length, $offset, $gold);
        imageline($image, self::WIDTH - $offset, $offset, self::WIDTH - $offset, $offset + $length, $gold);
        imageline($image, $offset, self::HEIGHT - $offset, $offset + $length, self::HEIGHT - $offset, $gold);
        imageline($image, $offset, self::HEIGHT - $offset, $offset, self::HEIGHT - $offset - $length, $gold);
        imageline($image, self::WIDTH - $offset, self::HEIGHT - $offset, self::WIDTH - $offset - $length, self::HEIGHT - $offset, $gold);
        imageline($image, self::WIDTH - $offset, self::HEIGHT - $offset, self::WIDTH - $offset, self::HEIGHT - $offset - $length, $gold);
        imagesetthickness($image, 1);
    }

    /**
     * Draw a simple graduation cap symbol.
     *
     * @param resource|\GdImage $image
     * @param int $x
     * @param int $y
     * @param int $ink
     * @param int $gold
     *
     * @return void
     */
    private function drawGraduationCap($image, int $x, int $y, int $ink, int $gold): void
    {
        imagefilledpolygon($image, [
            $x - 52, $y,
            $x, $y - 25,
            $x + 52, $y,
            $x, $y + 25,
        ], 4, $ink);
        imagefilledrectangle($image, $x - 30, $y + 18, $x + 30, $y + 36, $ink);
        imageline($image, $x + 42, $y + 5, $x + 42, $y + 60, $gold);
        imagefilledellipse($image, $x + 42, $y + 64, 10, 10, $gold);
    }

    /**
     * Draw the footer signature blocks.
     *
     * @param resource|\GdImage $image
     * @param object $cert
     * @param int $ink
     * @param int $light
     * @param int $gold
     * @param string $fontRegular
     * @param string $fontBold
     *
     * @return void
     */
    private function drawFooter($image, object $cert, int $ink, int $light, int $gold, string $fontRegular, string $fontBold): void
    {
        $items = [
            [360, Carbon::parse($cert->issue_date)->format('d/m/Y'), 'NGÀY CẤP'],
            [800, $cert->ten_chuong_trinh ?? 'Trung tâm đào tạo', 'CHƯƠNG TRÌNH'],
            [1240, 'Ban Giám đốc', 'KÝ TÊN & ĐÓNG DẤU'],
        ];

        foreach ($items as [$x, $value, $label]) {
            $this->centerTextAt($image, (string)$value, 18, $x, 910, $ink, $fontBold, 320);
            imageline($image, $x - 130, 940, $x + 130, 940, $gold);
            $this->centerTextAt($image, $label, 15, $x, 975, $light, $fontRegular, 320, 2);
        }
    }

    /**
     * Get certificate subtitle text.
     *
     * @param object $cert
     *
     * @return string
     */
    private function subtitle(object $cert): string
    {
        return match ($cert->loai ?? 'completion') {
            'excellence' => 'HOÀN THÀNH XUẤT SẮC',
            'participation' => 'THAM GIA KHÓA HỌC',
            default => 'HOÀN THÀNH KHÓA HỌC',
        };
    }

    /**
     * Get the certificate congratulation note.
     *
     * @param object $cert
     *
     * @return string
     */
    private function certificateNote(object $cert): string
    {
        $note = trim((string)($cert->ghi_chu ?? ''));

        if ('' === $note || $this->isAutoIssueNote($note)) {
            return 'Chúc mừng bạn đã hoàn thành khóa học tại EDURA. Thành tích này là minh chứng cho sự kiên trì, chủ động và nỗ lực không ngừng trong quá trình học tập. Chúc bạn tiếp tục phát triển kỹ năng, mở rộng tri thức và đạt được những mục tiêu lớn hơn trên hành trình phía trước.';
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
            || str_contains($note, 'Cáº¥p tá»± Ä‘á»™ng khi há»c viÃªn hoÃ n thÃ nh toÃ n bá»™ ná»™i dung há»c');
    }

    /**
     * Draw centered text.
     *
     * @param resource|\GdImage $image
     * @param string $text
     * @param int $size
     * @param int $y
     * @param int $color
     * @param string $font
     * @param int $letterSpacing
     *
     * @return void
     */
    private function centerText($image, string $text, int $size, int $y, int $color, string $font, int $letterSpacing = 0): void
    {
        $this->centerTextAt($image, $text, $size, (int)(self::WIDTH / 2), $y, $color, $font, self::WIDTH, $letterSpacing);
    }

    /**
     * Draw text centered around one point.
     *
     * @param resource|\GdImage $image
     * @param string $text
     * @param int $size
     * @param int $x
     * @param int $y
     * @param int $color
     * @param string $font
     * @param int $maxWidth
     * @param int $letterSpacing
     *
     * @return void
     */
    private function centerTextAt(
        $image,
        string $text,
        int $size,
        int $x,
        int $y,
        int $color,
        string $font,
        int $maxWidth,
        int $letterSpacing = 0
    ): void {
        if ($letterSpacing > 0) {
            $this->spacedCenterTextAt($image, $text, $size, $x, $y, $color, $font, $letterSpacing);

            return;
        }

        $text = $this->fitText($text, $size, $font, $maxWidth);
        $box = imagettfbbox($size, 0, $font, $text);
        $width = $box[2] - $box[0];
        imagettftext($image, $size, 0, (int)($x - ($width / 2)), $y, $color, $font, $text);
    }

    /**
     * Draw text with manual letter spacing.
     *
     * @param resource|\GdImage $image
     * @param string $text
     * @param int $size
     * @param int $x
     * @param int $y
     * @param int $color
     * @param string $font
     * @param int $spacing
     *
     * @return void
     */
    private function spacedCenterTextAt($image, string $text, int $size, int $x, int $y, int $color, string $font, int $spacing): void
    {
        $chars = preg_split('//u', $text, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $width = 0;

        foreach ($chars as $char) {
            $box = imagettfbbox($size, 0, $font, $char);
            $width += ($box[2] - $box[0]) + $spacing;
        }

        $cursor = (int)($x - ($width / 2));

        foreach ($chars as $char) {
            imagettftext($image, $size, 0, $cursor, $y, $color, $font, $char);
            $box = imagettfbbox($size, 0, $font, $char);
            $cursor += ($box[2] - $box[0]) + $spacing;
        }
    }

    /**
     * Draw wrapped centered text.
     *
     * @param resource|\GdImage $image
     * @param string $text
     * @param int $size
     * @param int $y
     * @param int $maxWidth
     * @param int $lineHeight
     * @param int $color
     * @param string $font
     *
     * @return void
     */
    private function wrappedCenterText($image, string $text, int $size, int $y, int $maxWidth, int $lineHeight, int $color, string $font): void
    {
        $lines = [];

        foreach (explode("\n", $text) as $paragraph) {
            $lines = array_merge($lines, $this->wrapText($paragraph, $size, $font, $maxWidth));
        }

        foreach ($lines as $index => $line) {
            $this->centerText($image, $line, $size, $y + ($index * $lineHeight), $color, $font);
        }
    }

    /**
     * Wrap text to a target pixel width.
     *
     * @param string $text
     * @param int $size
     * @param string $font
     * @param int $maxWidth
     *
     * @return array
     */
    private function wrapText(string $text, int $size, string $font, int $maxWidth): array
    {
        $words = preg_split('/\s+/u', trim($text)) ?: [];
        $lines = [];
        $line = '';

        foreach ($words as $word) {
            $test = '' === $line ? $word : $line . ' ' . $word;

            if ($this->textWidth($test, $size, $font) <= $maxWidth) {
                $line = $test;
                continue;
            }

            if ('' !== $line) {
                $lines[] = $line;
            }

            $line = $word;
        }

        if ('' !== $line) {
            $lines[] = $line;
        }

        return $lines;
    }

    /**
     * Fit long text with an ellipsis.
     *
     * @param string $text
     * @param int $size
     * @param string $font
     * @param int $maxWidth
     *
     * @return string
     */
    private function fitText(string $text, int $size, string $font, int $maxWidth): string
    {
        if ($this->textWidth($text, $size, $font) <= $maxWidth) {
            return $text;
        }

        while (mb_strlen($text) > 1 && $this->textWidth($text . '...', $size, $font) > $maxWidth) {
            $text = mb_substr($text, 0, -1);
        }

        return $text . '...';
    }

    /**
     * Get text width in pixels.
     *
     * @param string $text
     * @param int $size
     * @param string $font
     *
     * @return int
     */
    private function textWidth(string $text, int $size, string $font): int
    {
        $box = imagettfbbox($size, 0, $font, $text);

        return $box[2] - $box[0];
    }

    /**
     * Draw a centered horizontal line.
     *
     * @param resource|\GdImage $image
     * @param int $x1
     * @param int $y
     * @param int $x2
     * @param int $color
     *
     * @return void
     */
    private function centerLine($image, int $x1, int $y, int $x2, int $color): void
    {
        imageline($image, $x1, $y, $x2, $y, $color);
    }

    /**
     * Draw right-aligned text.
     *
     * @param resource|\GdImage $image
     * @param string $text
     * @param int $size
     * @param int $x
     * @param int $y
     * @param int $color
     * @param string $font
     *
     * @return void
     */
    private function rightText($image, string $text, int $size, int $x, int $y, int $color, string $font): void
    {
        $box = imagettfbbox($size, 0, $font, $text);
        imagettftext($image, $size, 0, $x - ($box[2] - $box[0]), $y, $color, $font, $text);
    }

    /**
     * Allocate a color on an image.
     *
     * @param resource|\GdImage $image
     * @param int $red
     * @param int $green
     * @param int $blue
     *
     * @return int
     */
    private function color($image, int $red, int $green, int $blue): int
    {
        return imagecolorallocate($image, $red, $green, $blue);
    }

    /**
     * Get regular font path.
     *
     * @return string
     */
    private function regularFontPath(): string
    {
        return public_path('fonts/NotoSansJP-VF.ttf');
    }

    /**
     * Get bold font path.
     *
     * @return string
     */
    private function boldFontPath(): string
    {
        return public_path('fonts/NotoSansJP-VF.ttf');
    }
}
