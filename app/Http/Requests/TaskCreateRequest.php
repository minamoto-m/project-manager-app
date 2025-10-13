<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Carbon\Carbon;

class TaskCreateRequest extends FormRequest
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
            'title' => 'required|string|min:1|max:255',
            'description' => 'nullable|string|max:1000',
            'project_id' => 'required|integer',
            'priority' => 'integer|min:1|max:3',
            'due_date' => 'nullable|date|after_or_equal:today',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'title.required' => 'タイトルは必須です。',
            'title.min' => 'タイトルは1文字以上で入力してください。',
            'title.max' => 'タイトルは255文字以内で入力してください。',
            'description.max' => '説明は1000文字以内で入力してください。',
            'project_id.required' => 'プロジェクトIDは必須です。',
            'priority.min' => '優先度は1以上で入力してください。',
            'priority.max' => '優先度は3以下で入力してください。',
            'due_date.date' => '期限は有効な日付形式で入力してください。',
            'due_date.after_or_equal' => '期限は今日以降の日付で入力してください。',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
          // 作成者IDを現在のユーザーIDに設定
            // $this->merge([
            //     'creater_id' => auth()->id(), // 認証されたユーザーのIDを自動取得
            // ]);
    }

    /**
     * Get the validated data from the request.
     */
    public function validated($key = null, $default = null)
    {
        $validated = parent::validated($key, $default);

        // due_dateが文字列の場合はCarbonインスタンスに変換
        if (isset($validated['due_date']) && is_string($validated['due_date'])) {
            $validated['due_date'] = Carbon::parse($validated['due_date']);
        }

        return $validated;
    }
}
