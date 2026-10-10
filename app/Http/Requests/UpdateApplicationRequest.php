<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'job_posting_id' => [
                'sometimes',
                'required',
                'exists:job_postings,id',
            ],
            'status' => [
                'sometimes',
                'required',
                'string',
                'in:wishlist,applied,interview,offer,rejected,withdrawn',
            ],
            'applied_at' => ['sometimes', 'nullable', 'date'],
            'cover_letter' => ['sometimes', 'nullable', 'string'],
            'resume_version' => ['sometimes', 'nullable', 'string', 'max:255'],
        ];
    }
}