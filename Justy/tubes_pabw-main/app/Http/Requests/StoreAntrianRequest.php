<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAntrianRequest extends FormRequest
{
    public function authorize()
    {
        // wajib login untuk mendaftar antrian
        return auth()->check();
    }

    public function rules()
    {
        return [
            'puskesmas_id' => ['required','exists:puskesmas,id'],
            'poli_id' => ['required','exists:polis,id'],
            'dokter_id' => ['nullable','exists:dokters,id'],
            'scheduled_at' => ['nullable','date'],
            'queue_date' => ['nullable','date'],
            'notes' => ['nullable','string'],
        ];
    }
}
