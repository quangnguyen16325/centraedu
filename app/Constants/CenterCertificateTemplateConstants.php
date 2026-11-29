<?php

namespace App\Constants;

class CenterCertificateTemplateConstants
{
    public const TABLE = 'table_center_cert_template';

    public const ALLOWED_FILE_EXTENSIONS = ['pdf', 'png', 'jpg', 'jpeg'];
    public const IMAGE_EXTENSIONS = ['png', 'jpg', 'jpeg'];
    public const IMAGE_MIME_PREFIX = 'image/';
    public const MAX_FILE_SIZE_KB = 10240;
    public const STORAGE_DIRECTORY = 'center_cert_templates';

    public const ORIENTATION_LANDSCAPE = 'landscape';
    public const ORIENTATION_PORTRAIT = 'portrait';
    public const ORIENTATIONS = [
        self::ORIENTATION_LANDSCAPE,
        self::ORIENTATION_PORTRAIT,
    ];

    public const PAPER_SIZE_A4 = 'A4';
    public const PAPER_SIZE_A3 = 'A3';
    public const PAPER_SIZE_LETTER = 'Letter';
    public const PAPER_SIZES = [
        self::PAPER_SIZE_A4,
        self::PAPER_SIZE_A3,
        self::PAPER_SIZE_LETTER,
    ];
}
