<?php

namespace App\DTO\Admin\CourseRegistration;

use Illuminate\Http\Request;

class RegistrationPeriodDTO
{
    public function __construct(
        public readonly ?string $startTime,
        public readonly ?string $endTime,
        public readonly ?string $allSchoolStartTime,
        public readonly ?string $allSchoolEndTime,
        public readonly ?string $adjustmentStartTime,
        public readonly ?string $adjustmentEndTime,
        public readonly ?string $notes,
        public readonly ?string $server,
        public readonly ?string $comboArray,
        public readonly ?string $commonSubjectsArray,
        public readonly ?string $electiveSubjectsArray,
        public readonly ?string $allSchoolSubjectsArray,
        public readonly bool $isComboRequired,
        public readonly bool $allowRetakeImprovement,
        public readonly bool $isCommonRegistrationEnabled
    ) {}

    public static function fromRequest(Request $request, ...$args): self
    {
        return new self(
            startTime: $request->input('thoigianbatdau'),
            endTime: $request->input('thoigianketthuc'),
            allSchoolStartTime: $request->input('thoigiantoantruongbatdau'),
            allSchoolEndTime: $request->input('thoigiantoantruongketthuc'),
            adjustmentStartTime: $request->input('thoigianhieuchinhbatdau'),
            adjustmentEndTime: $request->input('thoigianhieuchinhketthuc'),
            notes: $request->input('ghichu'),
            server: $request->input('server2'),
            comboArray: $request->input('array_combo'),
            commonSubjectsArray: $request->input('array_monchung'),
            electiveSubjectsArray: $request->input('array_tuchon'),
            allSchoolSubjectsArray: $request->input('array_toantruong'),
            isComboRequired: $request->has('batbuoc_combo'),
            allowRetakeImprovement: $request->has('chohoc_caithien'),
            isCommonRegistrationEnabled: $request->has('dangkychung_combo')
        );
    }

    public function toArray(): array
    {
        return [
            'thoigianbatdau' => $this->startTime,
            'thoigianketthuc' => $this->endTime,
            'thoigiantoantruongbatdau' => $this->allSchoolStartTime,
            'thoigiantoantruongketthuc' => $this->allSchoolEndTime,
            'thoigianhieuchinhbatdau' => $this->adjustmentStartTime,
            'thoigianhieuchinhketthuc' => $this->adjustmentEndTime,
            'ghichu' => $this->notes,
            'server' => $this->server,
            'array_combo' => $this->comboArray,
            'array_monchung' => $this->commonSubjectsArray,
            'array_tuchon' => $this->electiveSubjectsArray,
            'array_toantruong' => $this->allSchoolSubjectsArray,
            'batbuoc_combo' => $this->isComboRequired ? 1 : 0,
            'chohoc_caithien' => $this->allowRetakeImprovement ? 1 : 0,
            'dangkychung_combo' => $this->isCommonRegistrationEnabled ? 1 : 0,
        ];
    }
}
