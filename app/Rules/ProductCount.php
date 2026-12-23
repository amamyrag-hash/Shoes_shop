<?php

namespace App\Rules;

use App\Models\Product;
use Closure;
use Illuminate\Contracts\Validation\DataAwareRule;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;
use Pest\Support\Arr;

class ProductCount implements ValidationRule , DataAwareRule
{
    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */

    protected $data = [];

    public function setData(array $data)
    {
        $this->data = $data;

        return $this;
    }
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $productKey = preg_replace("/\.quantity$/" , ".product_id" , $attribute);

        $productId = Arr::get($this->data , $productKey);

        $product = Product::find($productId);

        if(!$product || $product->stock < $value){
            $fail("محصول مورد نظر به تعداد مورد نظره شما موجود نیست");
        }
    }
}
