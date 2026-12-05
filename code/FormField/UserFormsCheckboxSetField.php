<?php

namespace SilverStripe\UserForms\FormField;

use SilverStripe\Forms\CheckboxSetField;
use SilverStripe\UserForms\Model\EditableFormField;

/**
 * @package userforms
 */
class UserFormsCheckboxSetField extends CheckboxSetField
{

    /**
     * If your project uses a custom UserFormsCheckboxSetField.ss, ensure that it includes
     * `$Top.getValidationAttributesHTML().RAW` so that custom validation messages work
     * For further details see
     * templates/SilverStripe/UserForms/FormField/UserFormsCheckboxSetField.ss
     *
     * Use on a template with .RAW - single and double quoted strings will be safely escaped
     *
     * @return string
     * @see EditableFormField::updateFormField()
     */
    public function getValidationAttributesHTML()
    {
        $attrs = array_filter(array_keys($this->getAttributes() ?? []), fn($attr) => !in_array($attr, ['data-rule-required', 'data-msg-required']));
        return $this->getAttributesHTML(...$attrs);
    }

    /**
     * jQuery validate requires that the value of the option does not contain
     * the actual value of the input.
     */
    public function getOptions()
    {
        $options = parent::getOptions();

        foreach ($options as $option) {
            $option->Name = "{$this->name}[]";
        }

        return $options;
    }

    /**
     * @inheritdoc
     *
     * @param Validator $validator
     *
     * @return bool
     * @deprecated FormField::validate() will take zero arguments and return a ValidationResult object instead of a boolean in CMS 6.0.0.
     * See: https://docs.silverstripe.org/en/5/changelogs/5.4.0/#deprecated-api
     */
    public function validate($validator)
    {
        // get the previous values (could contain comma-delimited list)
        /**
         * @deprecated FormField::Value() has been deprecated. It will be replaced by getFormattedValue() and getValue().
         * See: https://docs.silverstripe.org/en/5/changelogs/5.4.0/#deprecated-api
         */
        $previous = $this->Value();
        $value = $previous;
        if (is_string($value) && strstr($value ?? '', ",")) {
            $value = explode(",", $value ?? '');
        }

        // set the value as an array for parent validation

        $this->setValue($value);

        $validated = parent::validate($validator);

        // restore previous value after validation

        $this->setValue($previous);

        return $validated;
    }
}
