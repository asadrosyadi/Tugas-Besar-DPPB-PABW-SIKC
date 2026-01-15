<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRekamMedisRequest extends FormRequest
{
    public function authorize()
    {
        // hanya dokter atau staf (mis. role !== 'patient') boleh membuat rekam medis
        return auth()->check() && auth()->user()->role !== 'patient';
    }

    public function rules()
    {
        return [
            'patient_id' => ['required','exists:users,id'],
            'dokter_id' => ['required','exists:dokters,id'],
            'visit_date' => ['required','date'],
            'diagnosis' => ['required','string'],
            'treatment' => ['required','string'],
            'prescriptions' => ['nullable','string'],
            'follow_up_date' => ['nullable','date'],
        ];
    }
}
