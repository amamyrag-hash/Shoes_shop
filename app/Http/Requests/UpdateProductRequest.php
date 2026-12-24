<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'category_id'=>['required', 'integer','exists:categories,id'],
            'name' => ['required', 'string', 'max:100'],
            'sku' => ['required', 'string', 'max:50', Rule::unique('products,id')->ignore($this->route('product'))],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:1', 'decimal:0,2', 'max:99999999.99'],
            'stock' => ['nullable', 'integer', 'min:0', 'max:32767'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function message()
    {
        return[
            'category_id.required' => 'انتخاب دسته‌بندی الزامی است.',
            'category_id.integer'  => 'دسته‌بندی انتخاب‌شده معتبر نیست.',
            'category_id.exists'   => 'این دسته‌بندی وجود ندارد.',
            'sku.unique' => 'این محصول قبلا ثبت شده است SKU',
            'sku.required' => 'الزامی است SKU وارد کردن',
            'name.required' => 'نام محصول الزامی است',
            'price.required' => 'قیمت الزامی است',
            'price.integer' => 'قیمت باید عدد صحیح باشد',
            'stock.integer' => 'تعدا باید عدد باشد',
            'image.required' => 'تصویر محصول الزامی است.',
            'image.image'    => 'فایل انتخاب‌شده باید تصویر باشد.',
            'image.mimes'    => 'فرمت تصویر باید jpg، jpeg، png یا webp باشد.',
            'image.max'      => 'حجم تصویر نباید بیشتر از ۲ مگابایت باشد.',
            'image.uploaded' => 'آپلود تصویر ناموفق بود. دوباره تلاش کن.',
        ];
    }
}
