<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'job_posting_id' => ['required', 'exists:job_postings,id'],
            'status' => [
                'required',
                'string',
                'in:wishlist,applied,interview,offer,rejected,withdrawn',
            ],
            'applied_at' => ['nullable', 'date'],
            'cover_letter' => ['nullable', 'string'],
            'resume_version' => ['nullable', 'string', 'max:255'],
        ];
    }
}