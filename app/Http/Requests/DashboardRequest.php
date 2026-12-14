<?php

namespace App\Http\Requests;

use App\Enums\SalesTrendPeriod;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DashboardRequest extends FormRequest
{
    protected $redirectRoute = 'dashboard';

    public function rules(): array
    {
        return [
            'period' => ['sometimes', Rule::enum(SalesTrendPeriod::class)],
            'start_date' => ['exclude_unless:period,custom', 'required', 'date_format:Y-m-d'],
            'end_date' => ['exclude_unless:period,custom', 'required', 'date_format:Y-m-d', 'after_or_equal:start_date'],
        ];
    }

    public function messages(): array
    {
        return [
            'period.enum' => 'Pilihan periode grafik tidak valid.',
            'start_date.required' => 'Pilih tanggal mulai.',
            'end_date.required' => 'Pilih tanggal akhir.',
            '*.date_format' => 'Gunakan format tanggal yang valid.',
            'end_date.after_or_equal' => 'Tanggal akhir harus sama dengan atau setelah tanggal mulai.',
        ];
    }
}
