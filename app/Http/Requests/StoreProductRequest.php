<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    protected function prepareForValidation(): void
    {
        $product = $this->route('product');

        if ($product instanceof Product) {
            $this->merge(['kode_barang' => $product->kode_barang]);

            return;
        }

        if (blank($this->input('kode_barang'))) {
            $this->merge(['kode_barang' => Product::generateNextKode()]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $product = $this->route('product');
        $ignoreId = is_object($product) ? $product->id : $product;

        return [
            'kode_barang' => [
                'required',
                'string',
                'max:50',
                Rule::unique('products', 'kode_barang')->ignore($ignoreId),
            ],
            'nama_barang' => ['required', 'string', 'max:150'],
            'harga' => ['required', 'integer', 'min:100'],
            'stok' => ['required', 'integer', 'min:0'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'kode_barang.required' => 'Kode barang wajib diisi.',
            'kode_barang.unique' => 'Kode barang sudah digunakan.',
            'nama_barang.required' => 'Nama barang wajib diisi.',
            'harga.required' => 'Harga barang wajib diisi.',
            'harga.integer' => 'Harga barang harus berupa angka bulat.',
            'harga.min' => 'Harga barang minimal Rp 100.',
            'stok.required' => 'Stok barang wajib diisi.',
            'stok.integer' => 'Stok barang harus berupa angka bulat.',
            'stok.min' => 'Stok barang tidak boleh negatif.',
        ];
    }
}
