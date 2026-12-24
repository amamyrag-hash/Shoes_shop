<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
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
            'items'=>['required' , 'min:1', 'array'],
            'items.*.product_id'=>['required' , 'integer', 'min:1','distinct' , 'exists:products,id'],
            'items.*.quantity'=>['required', 'integer' , 'min:1',]
        ];
    }
    
    public function messages(): array
    {
        return [
            'items.required' => 'سفارش باید حداقل یک آیتم داشته باشد',
            'items.array' => 'فرمت آیتم های سفارش معتبر نیست',
            'items.min' => 'حداقل یدونه آیتم داشته باشد',

            'items.*.product_id.required' => 'شناسه محصول الزامی است',
            'items.*.product_id.integer' => 'آیدی محصول باید عدد باشد',
            'items.*.product_id.distinct' => 'آیدی هر محصول باید در یک آیتم باشد',
            'items.*.quantity.required' => 'تعداد ایتم ها نباید خالی باشد',
            'items.*.quantity.integer' => 'تعداد ایتم ها باید عدد باشد',
            'items.*.quantity.min' => 'تعداد آیتم ها نمیتواند کمتر از یک باشد',

        ];

    }
}
