<?php

namespace App\Validators\Request;

use App\Constants\WebsiteMetaConstants;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class WebsiteMetaValidator
{
    /**
     * Validate website meta update request.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateUpdate(Request $request): array
    {
        return Validator::make(
            $request->all(),
            [
                'title' => [
                    'required',
                    'string',
                    'max:' . WebsiteMetaConstants::TITLE_MAX_LENGTH,
                ],
                'description' => [
                    'required',
                    'string',
                    'max:' . WebsiteMetaConstants::DESCRIPTION_MAX_LENGTH,
                ],
                'keywords' => [
                    'nullable',
                    'string',
                    'max:' . WebsiteMetaConstants::KEYWORDS_MAX_LENGTH,
                ],
                'site_name' => [
                    'nullable',
                    'string',
                    'max:' . WebsiteMetaConstants::SITE_NAME_MAX_LENGTH,
                ],
                'meta_image' => [
                    'nullable',
                    'file',
                    'mimetypes:' . implode(',', WebsiteMetaConstants::IMAGE_MIME_TYPES),
                    'max:' . WebsiteMetaConstants::IMAGE_MAX_KB,
                ],
                'remove_meta_image' => ['nullable', 'boolean'],
            ],
            [],
            [
                'title' => WebsiteMetaConstants::LABEL_TITLE,
                'description' => WebsiteMetaConstants::LABEL_DESCRIPTION,
                'keywords' => WebsiteMetaConstants::LABEL_KEYWORDS,
                'site_name' => WebsiteMetaConstants::LABEL_SITE_NAME,
                'meta_image' => WebsiteMetaConstants::LABEL_IMAGE,
            ]
        )->validate();
    }
}
