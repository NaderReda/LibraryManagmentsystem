<?php

namespace App\Http\Requests\Api\V1;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class UpdateBookRequest extends FormRequest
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
        $bookId = $this->route('book')->id;
        return [
            'title'          => 'sometimes|string|min:2|max:255',
            'isbn'           => 'sometimes|string|unique:books,isbn,' . $bookId,
            'description'    => 'nullable|string|max:2000',
            'published_year' => 'nullable|integer|min:1000|max:' . date('Y'),
            'total_copies'   => 'sometimes|integer|min:1',
            'price'          => 'nullable|numeric|min:0',
            'author_id'      => 'sometimes|exists:authors,id',
            'category_id'    => 'sometimes|exists:categories,id',
        ];
    }
    protected function failedValidation(Validator $validator)
    {
          throw new HttpResponseException(response()->json([
              'status'  => false,
              'message' => 'Validation errors',
              'errors'  => $validator->errors(),
          ], 422));
    }

}
