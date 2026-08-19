<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; 
    }

    public function rules(): array
    {
        return [
            'quadra'   => 'required|string|max:50',
            'lote'     => 'required|string|max:50',
            'lote_num' => 'required|numeric',
        ];
    }
}