<?php

namespace App\Http\Requests;

class ResetAdminPasswordRequest extends ChangePasswordRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can(
            'resetPassword',
            $this->route('admin')
        ) ?? false;
    }
}
