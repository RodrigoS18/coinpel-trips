<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateAdminRequest extends StoreAdminRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('admin')) ?? false;
    }

    public function rules(): array
    {
        $admin = $this->route('admin');

        $rules = parent::rules();

        unset($rules['password']);

        $rules['remove_photo'] = ['sometimes', 'boolean'];
        if ($this->boolean('remove_photo')) {
            $rules['profile_photo'][] = 'prohibited';
        }

        $rules['email'] = [
            'required',
            'email',
            'max:255',
            Rule::unique('users', 'email')->ignore($admin),
        ];

        return $rules;
    }
}
