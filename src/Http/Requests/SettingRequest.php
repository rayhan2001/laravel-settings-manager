<?php


namespace Rayhan\Settings\Http\Requests;


use Illuminate\Foundation\Http\FormRequest;


class SettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // gate/permission can be added externally via route middleware
    }


    public function rules(): array
    {
        // Build rules from config sections
        $rules = [];
        foreach (config('settings.sections') as $sectionKey => $section) {
            foreach ($section['fields'] as $field) {
                $key = $field['key'];
                $rule = $field['rules'] ?? 'nullable';
                $rules[$key] = $rule;
            }
        }
        return $rules;
    }


    public function messages(): array
    {
        return [
            'url' => 'Invalid URL format.',
            'email' => 'Please provide a valid email address.',
        ];
    }
}
