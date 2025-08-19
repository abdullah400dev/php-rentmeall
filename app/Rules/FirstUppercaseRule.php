<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class FirstUppercaseRule implements Rule
{
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value, $fail)
    {
        //
        if(!preg_match('~^\p{Lu}~u', $value)){
            $fail('The :attribute first letter must be uppercase and should be a letter.');
        }
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'The validation error message.';
    }
}
