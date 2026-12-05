<?php

namespace SilverStripe\UserForms\Model\EditableFormField;

use SilverStripe\Model\List\Map;
use SilverStripe\Model\List\SS_List;
use SilverStripe\Forms\CheckboxField;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\GridField\GridField;
use SilverStripe\Forms\GridField\GridFieldButtonRow;
use SilverStripe\Forms\GridField\GridFieldConfig;
use SilverStripe\Forms\GridField\GridFieldDeleteAction;
use SilverStripe\Forms\GridField\GridFieldToolbarHeader;
use SilverStripe\Forms\Tab;
use SilverStripe\Forms\TextField;
use SilverStripe\ORM\HasManyList;
use SilverStripe\UserForms\Model\EditableFormField;
use Symbiote\GridFieldExtensions\GridFieldAddNewInlineButton;
use Symbiote\GridFieldExtensions\GridFieldEditableColumns;
use Symbiote\GridFieldExtensions\GridFieldOrderableRows;
use Symbiote\GridFieldExtensions\GridFieldTitleHeader;

/**
 * Base class for multiple option fields such as {@link EditableDropdownField}
 * and radio sets.
 *
 * Implemented as a class but should be viewed as abstract, you should
 * instantiate a subclass such as {@link EditableDropdownField}
 *
 * @see EditableCheckboxGroupField
 * @see EditableDropdownField
 *
 * @package userforms
 * @method HasManyList<EditableOption> Options()
 */
class EditableMultipleOptionField extends EditableFormField
{
    /**
     * Define this field as abstract (not inherited)
     *
     * @config
     * @var bool
     */
    private static $abstract = true;

    private static $has_many = [
        'Options' => EditableOption::class,
    ];

    private static $owns = [
        'Options',
    ];

    private static $cascade_deletes = [
        'Options',
    ];

    private static $cascade_duplicates = [
        'Options',
    ];

    private static $table_name = 'EditableMultipleOptionField';

    /**
     * @return FieldList
     */
    public function getCMSFields()
    {
        $this->beforeUpdateCMSFields(function ($fields) {
            $editableColumns = GridFieldEditableColumns::create();
            $editableColumns->setDisplayFields([
                'Title' => [
                    'title' => _t(self::class.'.TITLE', 'Title'),
                    'callback' => fn($record, $column, $grid) => TextField::create($column)
                ],
                'Value' => [
                    'title' => _t(self::class.'.VALUE', 'Value'),
                    'callback' => fn($record, $column, $grid) => TextField::create($column)
                ],
                'Default' => [
                    'title' => _t(self::class.'.DEFAULT', 'Selected by default?'),
                    'callback' => fn($record, $column, $grid) => CheckboxField::create($column)
                ]
            ]);

            $optionsConfig = GridFieldConfig::create()
                ->addComponents(
                    GridFieldToolbarHeader::create(),
                    GridFieldTitleHeader::create(),
                    GridFieldOrderableRows::create('Sort'),
                    $editableColumns,
                    GridFieldButtonRow::create(),
                    GridFieldAddNewInlineButton::create(),
                    GridFieldDeleteAction::create()
                );

            $optionsGrid = GridField::create(
                'Options',
                _t('SilverStripe\\UserForms\\Model\\EditableFormField.CUSTOMOPTIONS', 'Options'),
                $this->Options(),
                $optionsConfig
            );

            $fields->insertAfter('Main', Tab::create('Options', _t(self::class.'.OPTIONSTAB', 'Options')));
            $fields->addFieldToTab('Root.Options', $optionsGrid);
        });

        $fields = parent::getCMSFields();

        return $fields;
    }

    /**
     * Return whether or not this field has addable options such as a
     * {@link EditableDropdown} or {@link EditableRadioField}
     *
     * @return bool
     */
    public function getHasAddableOptions()
    {
        return true;
    }

    /**
     * Gets map of field options suitable for use in a form
     *
     * @return array
     */
    protected function getOptionsMap()
    {
        $optionSet = $this->Options();
        $optionMap = $optionSet->map('Value', 'Title');
        if ($optionMap instanceof Map) {
            return $optionMap->toArray();
        }
        return $optionMap;
    }

    /**
     * Returns all default options
     *
     * @return SS_List
     */
    protected function getDefaultOptions()
    {
        return $this->Options()->filter(['Default' => 1]);
    }
}
