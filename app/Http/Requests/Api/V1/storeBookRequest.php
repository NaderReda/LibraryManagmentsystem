<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
class storeBookRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title'          => 'required|string|min:2|max:255',
            'isbn'           => 'required|string|unique:books,isbn',
            'description'    => 'nullable|string|max:2000',
            'published_year' => 'nullable|integer|min:1000|max:' . date('Y'),
            'total_copies'   => 'required|integer|min:1',
            'price'          => 'nullable|numeric|min:0',
            'author_id'      => 'required|exists:authors,id',
            'category_id'    => 'required|exists:categories,id',
        ];
    }

    public function messages():array
    {
        return [
            'title.required'     => 'عنوان الكتاب مطلوب',
            'isbn.required'      => 'رقم ISBN مطلوب',
            'isbn.unique'        => 'رقم ISBN موجود من قبل',
            'author_id.exists'   => 'المؤلف غير موجود',
            'category_id.exists' => 'القسم غير موجود',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'status' => false,
            'message' => 'validation errors',
            'errors' => $validator->errors(),
        ], 422));
    }

    protected function failedAuthorization()
    {
        throw new HttpResponseException(response()->json([
            'status' => false,
            'message' => 'Admins only',
        ], 403));
    }
}
