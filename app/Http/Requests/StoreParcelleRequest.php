<?php

namespace App\Http\Requests;

use App\Models\Parcelle;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreParcelleRequest extends FormRequest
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
     * @return array<string, array<int, mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nom' => ['required', 'string', 'max:255'],
            'culture' => ['required', 'string', 'max:255'],
            'superficie' => ['required', 'numeric', 'min:0'],
            'date_plantation' => ['required', 'date'],
            'statut' => ['required', Rule::in(Parcelle::STATUTS)],
        ];
    }
}
