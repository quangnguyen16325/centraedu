<?php

namespace App\Validators\Request;

use App\Constants\CenterClassSessionConstants;
use App\Constants\CenterLearningModeConstants;
use App\Constants\MeetingPlatformConstants;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CenterClassSessionValidator
{
    /**
     * Validate a class session request.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validate(Request $request): array
    {
        $learningMode = (string)$request->input('learning_mode');

        if (CenterClassSessionConstants::MODE_ONLINE === $learningMode) {
            $learningMode = CenterLearningModeConstants::ONLINE_MODE;
        } elseif (CenterClassSessionConstants::MODE_OFFLINE === $learningMode) {
            $learningMode = CenterLearningModeConstants::OFFLINE_MODE;
        }
        $request->merge(['learning_mode' => $learningMode]);

        if (!$request->filled('meeting_url')) {
            $request->merge(['meeting_url' => null]);
        }

        if (!$request->filled('room')) {
            $request->merge(['room' => null]);
        }

        if (!$request->filled('email_gv')) {
            $request->merge(['email_gv' => null]);
        }

        $validated = Validator::make($request->all(), [
            'learning_mode' => ['required', Rule::in(CenterLearningModeConstants::SESSION_MODES)],
            'session_date' => ['required', 'date_format:Y-m-d', 'max:10'],
            'start_time' => ['required', 'regex:/^\d{1,2}:\d{2}(:\d{2})?$/', 'max:8'],
            'end_time' => ['required', 'regex:/^\d{1,2}:\d{2}(:\d{2})?$/', 'max:8'],
            'email_gv' => ['nullable', 'email', 'max:255'],
            'room' => ['nullable', 'string', 'max:255'],
            'is_bu' => ['nullable'],
            'meeting_platform' => [
                'nullable',
                Rule::in([MeetingPlatformConstants::ZOOM, MeetingPlatformConstants::BBB]),
            ],
            'meeting_url' => ['nullable', 'url', 'max:500'],
            'noi_dung' => ['nullable', 'string', 'max:1000'],
            'allow_schedule_conflicts' => ['nullable', 'boolean'],
        ], [
            'learning_mode.required' => 'Vui lòng chọn loại buổi học.',
            'learning_mode.in' => 'Loại hình buổi học không hợp lệ.',
            'session_date.required' => 'Vui lòng chọn ngày học.',
            'session_date.date_format' => 'Ngày học không đúng định dạng (YYYY-MM-DD).',
            'session_date.max' => 'Ngày học không được vượt quá 10 ký tự.',
            'start_time.required' => 'Vui lòng nhập giờ bắt đầu.',
            'start_time.regex' => 'Giờ bắt đầu không đúng định dạng (HH:mm).',
            'start_time.max' => 'Giờ bắt đầu không được vượt quá 8 ký tự.',
            'end_time.required' => 'Vui lòng nhập giờ kết thúc.',
            'end_time.regex' => 'Giờ kết thúc không đúng định dạng (HH:mm).',
            'end_time.max' => 'Giờ kết thúc không được vượt quá 8 ký tự.',
            'email_gv.email' => 'Email giảng viên không hợp lệ.',
            'email_gv.max' => 'Email giảng viên không được vượt quá 255 ký tự.',
            'meeting_platform.in' => 'Nền tảng phòng học trực tuyến không hợp lệ.',
            'meeting_url.url' => 'Link phòng học trực tuyến phải là đường dẫn URL hợp lệ (bắt đầu bằng http:// hoặc https://).',
            'meeting_url.max' => 'Link phòng học trực tuyến không được vượt quá 500 ký tự.',
            'room.max' => 'Tên phòng học không được vượt quá 255 ký tự.',
            'noi_dung.max' => 'Nội dung buổi học không được vượt quá 1000 ký tự.',
        ])->validate();

        $startTime = substr((string)$validated['start_time'], 0, 5);
        $endTime = substr((string)$validated['end_time'], 0, 5);
        $today = date('Y-m-d');
        $nowTime = date('H:i');

        if ($validated['session_date'] < $today) {
            throw ValidationException::withMessages([
                'session_date' => 'Thời gian không hợp lệ: Không thể chọn ngày trong quá khứ.',
            ]);
        }

        if ($validated['session_date'] === $today && $startTime <= $nowTime) {
            throw ValidationException::withMessages([
                'start_time' => 'Thời gian không hợp lệ: Chỉ có thể thiết lập lịch từ thời điểm hiện tại (' . $nowTime . ') trở đi.',
            ]);
        }

        if ($endTime <= $startTime) {
            throw ValidationException::withMessages([
                'end_time' => 'Giờ kết thúc phải sau giờ bắt đầu.',
            ]);
        }

        $validated['start_time'] = $startTime;
        $validated['end_time'] = $endTime;
        $validated['is_bu'] = $request->has('is_bu') ? $request->boolean('is_bu') : null;
        $validated['email_gv'] = (string)($validated['email_gv'] ?? '');
        $validated['allow_schedule_conflicts'] = $request->boolean('allow_schedule_conflicts');

        return $validated;
    }
}
