<?php

namespace App\Constants;

class CenterClassStudentAssignmentConstants
{
    public const IMPORT_MAX_FILE_SIZE_KB = 5120;
    public const IMPORT_MAX_ROWS = 1000;
    public const IMPORT_HEADER_SCAN_ROWS = 10;
    public const ROSTER_VERSION_ALGORITHM = 'sha256';
    public const IMPORT_EXTENSIONS = [
        'xlsx',
        'xls',
        'csv',
    ];
    public const IMPORT_MIME_TYPES = [
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'application/vnd.ms-excel',
        'text/csv',
        'text/plain',
        'application/csv',
        'application/octet-stream',
        'application/vnd.ms-office',
        'application/x-ole-storage',
        'application/zip',
    ];
    public const IMPORT_HEADER_ALIASES = [
        'masv',
        'ma sv',
        'ma hoc vien',
        'student id',
        'student code',
    ];
}
