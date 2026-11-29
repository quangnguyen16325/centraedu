<?php

namespace App\Validators\Request;

use App\Constants\CenterQuestionBankConstants;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class CenterQuestionBankValidator
{
    /**
     * Validate question bank list filter request payload.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateIndexFilters(Request $request): array
    {
        return Validator::make($request->all(), [
            'monhoc_id' => ['nullable', 'integer', 'min:1'],
            'category_id' => ['nullable', 'integer', 'min:1'],
            'loai' => [
                'nullable',
                'string',
                'in:' . implode(',', array_keys(CenterQuestionBankConstants::QUESTION_TYPE_LABELS)),
            ],
            'do_kho' => [
                'nullable',
                'string',
                'in:' . implode(',', array_keys(CenterQuestionBankConstants::DIFFICULTY_LABELS)),
            ],
            'chuong' => ['nullable', 'string', 'max:100'],
            'tag' => ['nullable', 'string', 'max:100'],
            'q' => ['nullable', 'string', 'max:' . CenterQuestionBankConstants::SEARCH_MAX_LENGTH],
            'trang_thai' => ['nullable', 'string', 'in:' . implode(',', CenterQuestionBankConstants::STATUSES)],
            CenterQuestionBankConstants::FILTER_PARAM_ACCESS => [
                'nullable',
                'integer',
                'in:' . implode(',', CenterQuestionBankConstants::ACCESS_VALUES),
            ],
            CenterQuestionBankConstants::FILTER_PARAM_SORT => [
                'nullable',
                'string',
                'in:' . implode(',', [
                    CenterQuestionBankConstants::SORT_NEWEST,
                    CenterQuestionBankConstants::SORT_OLDEST,
                ]),
            ],
        ])->validate();
    }

    /**
     * Validate homework question picker filters.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateHomeworkPickerFilters(Request $request): array
    {
        return Validator::make($request->query(), [
            'q' => ['nullable', 'string', 'max:' . CenterQuestionBankConstants::SEARCH_MAX_LENGTH],
            'mon_hoc_id' => ['nullable', 'integer', 'min:1'],
            'category_id' => ['nullable', 'integer', 'min:1'],
            'tag' => ['nullable', 'string', 'max:100'],
            'type' => [
                'nullable',
                'string',
                'in:' . implode(',', CenterQuestionBankConstants::HOMEWORK_PICKER_TYPES),
            ],
            'page' => ['nullable', 'integer', 'min:1', 'max:10000'],
        ])->validate();
    }

    /**
     * Validate create/update meta fields for question bank.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateMeta(Request $request): array
    {
        return Validator::make($request->all(), [
            'trang_thai' => [
                'nullable',
                'string',
                'in:' . implode(',', CenterQuestionBankConstants::STATUSES),
            ],
            'is_public' => [
                'nullable',
                'in:0,1,public,private',
            ],
            'access_scope' => [
                'nullable',
                'string',
                'in:public,private,0,1',
            ],
            'question_attachment_file' => [
                'nullable',
                'file',
                'max:8192',
                'mimes:mp3,mp4,jpg,jpeg,png',
            ],
            'question_bank_extra_file' => [
                'nullable',
                'file',
                'max:8192',
                'mimes:mp3,mp4,jpg,jpeg,png',
            ],
            'media_file' => [
                'nullable',
                'file',
                'max:8192',
                'mimes:mp3,mp4,jpg,jpeg,png',
            ],
            'mo_ta' => [
                'nullable',
                'string',
                'max:' . CenterQuestionBankConstants::DESCRIPTION_MAX_LENGTH,
            ],
            'save_action' => [
                'nullable',
                'string',
                'in:' . implode(',', CenterQuestionBankConstants::SAVE_ACTIONS),
            ],
        ], [
            'trang_thai.in' => CenterQuestionBankConstants::MESSAGE_INVALID_STATUS,
            'is_public.in' => CenterQuestionBankConstants::MESSAGE_INVALID_ACCESS,
            'access_scope.in' => CenterQuestionBankConstants::MESSAGE_INVALID_ACCESS,
            'question_attachment_file.max' => 'File đính kèm phải nhỏ hơn 8MB.',
            'question_attachment_file.mimes' => 'Chỉ chấp nhận file mp3, mp4, jpg, jpeg, png.',
            'question_bank_extra_file.max' => 'File đính kèm phải nhỏ hơn 8MB.',
            'question_bank_extra_file.mimes' => 'Chỉ chấp nhận file mp3, mp4, jpg, jpeg, png.',
            'media_file.max' => 'File đính kèm phải nhỏ hơn 8MB.',
            'media_file.mimes' => 'Chỉ chấp nhận file mp3, mp4, jpg, jpeg, png.',
            'mo_ta.max' => CenterQuestionBankConstants::MESSAGE_INVALID_DESCRIPTION,
            'save_action.in' => CenterQuestionBankConstants::MESSAGE_INVALID_SAVE_ACTION,
        ])->validate();
    }
}
