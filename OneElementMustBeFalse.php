<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class OneElementMustBeFalse implements ValidationRule
{
    /**
     * Field name in array for validation rule
     *
     * @var string
     */
    protected $fieldName;

    /**
     * Create a new rule instance.
     */
    public function __construct(string $fieldName)
    {
        $this->fieldName = $fieldName;
    }

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(
        string $attribute,
        mixed $value,
        Closure $fail
    ): void {
        if (isset($this->fieldName)) {
            $contains = collect($value)->contains(function ($field) {
                return isset($field[$this->fieldName]) &&
                    in_array($field[$this->fieldName], [0, '0', false, 'false'], true);
            });

            if (! $contains) {
                $fail("At least one element {$this->fieldName} in the :attribute must be false.");
            }
        }
    }
}
