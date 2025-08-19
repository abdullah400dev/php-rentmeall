<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\InvokableRule;

class UppercaseRule implements InvokableRule
{
    /**
     * Run the validation rule.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     * @return void
     */
    public function __invoke($attribute, $value, $fail)
    {
        if(!preg_match('~^\p{Lu}~u', $value)){
            $fail('The :attribute first letter must be uppercase.');
        }
    }
}
