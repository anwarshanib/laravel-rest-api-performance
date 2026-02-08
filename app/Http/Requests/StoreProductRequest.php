<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @OA\Schema(
 *     schema="StoreProductRequest",
 *     required={"category_id", "name", "sku", "price", "stock"},
 *     @OA\Property(property="category_id", type="integer", example=1),
 *     @OA\Property(property="name", type="string", maxLength=255, example="Laptop"),
 *     @OA\Property(property="sku", type="string", maxLength=100, example="LAP001"),
 *     @OA\Property(property="description", type="string", nullable=true, example="High-performance laptop"),
 *     @OA\Property(property="price", type="number", format="float", minimum=0, example=999.99),
 *     @OA\Property(property="stock", type="integer", minimum=0, example=50),
 *     @OA\Property(property="is_active", type="boolean", example=true)
 * )
 */
class StoreProductRequest extends FormRequest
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
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'sku' => 'required|string|unique:products,sku|max:100',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'is_active' => 'boolean',
        ];
    }
}
