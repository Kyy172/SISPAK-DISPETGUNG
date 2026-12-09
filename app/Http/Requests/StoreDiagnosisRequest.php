<?php

namespace App\Http\Requests;

use App\Models\Symptom;
use App\Services\CertaintyFactorService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreDiagnosisRequest extends FormRequest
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
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'symptoms' => ['required', 'array'],
            'symptoms.*' => ['required', 'numeric', 'in:0,0.2,0.4,0.6,0.8,1'],
        ];
    }

    /**
     * Get custom validation messages in Indonesian.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'symptoms.required' => 'Daftar gejala wajib diisi sebelum memulai diagnosa.',
            'symptoms.array' => 'Format data gejala tidak valid.',
            'symptoms.*.in' => 'Nilai tingkat keyakinan harus sesuai skala Certainty Factor (0 sampai 1).',
        ];
    }

    /**
     * Ensure at least one valid symptom has a positive certainty factor.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $validCodes = Symptom::query()->pluck('code')->all();
            $submitted = $this->input('symptoms', []);
            $allowedValues = CertaintyFactorService::allowedValues();
            $hasPositive = false;

            foreach ($submitted as $code => $value) {
                if (! in_array(strtoupper((string) $code), $validCodes, true)) {
                    $validator->errors()->add('symptoms', "Kode gejala {$code} tidak ditemukan dalam basis pengetahuan.");

                    return;
                }

                $numeric = (float) $value;
                $matchesAllowed = false;

                foreach ($allowedValues as $allowed) {
                    if (abs($numeric - $allowed) < 0.0001) {
                        $matchesAllowed = true;
                        break;
                    }
                }

                if (! $matchesAllowed) {
                    $validator->errors()->add('symptoms', 'Nilai tingkat keyakinan tidak sesuai tabel Certainty Factor.');

                    return;
                }

                if ($numeric > 0.0) {
                    $hasPositive = true;
                }
            }

            if (! $hasPositive) {
                $validator->errors()->add('symptoms', 'Pilih minimal satu gejala dengan tingkat keyakinan selain "Tidak Ada".');
            }
        });
    }
}
