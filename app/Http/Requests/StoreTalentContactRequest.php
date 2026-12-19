<?php

namespace App\Http\Requests;

class StoreTalentContactRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'message' => ['required', 'string', 'max:2000'],
            'type' => ['sometimes', 'in:invite,message'],
            'project_id' => ['sometimes', 'nullable', 'integer', 'exists:projects,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'message.required' => 'Tell the candidate why you would like to get in touch.',
        ];
    }
}
