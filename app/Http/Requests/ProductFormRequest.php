<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validate a listing before the catalog controller saves it.
 */
class ProductFormRequest extends FormRequest
{
    /**
     * Keep the first catalog lesson open; seller ownership comes in a later module.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Describe the product fields accepted by both create and edit forms.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // A product slug must be unique, except for the listing currently being edited.
        $slugMustBeUnique = Rule::unique('products', 'slug');
        $currentProduct = $this->route('product');

        if ($currentProduct instanceof Product) {
            $slugMustBeUnique->ignore($currentProduct);
        }

        return [
            'name' => ['required', 'string', 'max:160'],
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')],
            'slug' => ['required', 'alpha_dash', 'max:180', $slugMustBeUnique],
            'description' => ['required', 'string', 'max:10000'],
            'price' => ['required', 'numeric', 'decimal:0,2', 'min:0.01'],
            'stock' => ['required', 'integer', 'min:0'],
            'is_available' => ['required', 'boolean'],
        ];
    }
}
