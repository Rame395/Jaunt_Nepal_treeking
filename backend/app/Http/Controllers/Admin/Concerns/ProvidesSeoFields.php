<?php

namespace App\Http\Controllers\Admin\Concerns;

trait ProvidesSeoFields
{
    protected function seoRules(): array
    {
        return [
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:320'],
        ];
    }
}
