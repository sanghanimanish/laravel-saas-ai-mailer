<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCampaignRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'campaign_name' => ['required', 'string', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'recipient_email' => ['required', 'string'],
            'content_id' => ['nullable', 'exists:contents,id'],
            'email_body' => ['nullable', 'string', 'required_without:content_id'],
            'schedule_time' => ['nullable', 'date', 'after_or_equal:today'],
        ];
    }
}