<?php

namespace Oficemag\Discount;

use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\ORM\Fields\DatetimeField;
use Bitrix\Main\ORM\Fields\IntegerField;
use Bitrix\Main\ORM\Fields\StringField;
use Bitrix\Main\ORM\Fields\Validators\LengthValidator;

/**
 * ORM-описание таблицы b_oficemag_discount_codes.
 *
 * Bitrix ORM использует getTableName() как физическое имя таблицы
 * (префикс b_ не добавляется автоматически), поэтому префикс указан явно.
 */
final class DiscountCodesTable extends DataManager
{
    public static function getTableName(): string
    {
        return 'b_oficemag_discount_codes';
    }

    public static function getMap(): array
    {
        return [
            new IntegerField('ID', [
                'primary' => true,
                'autocomplete' => true,
            ]),
            new IntegerField('USER_ID', [
                'required' => true,
            ]),
            new StringField('CODE', [
                'required' => true,
                'unique' => true,
                'validation' => [__CLASS__, 'validateCode'],
            ]),
            new IntegerField('DISCOUNT', [
                'required' => true,
            ]),
            new DatetimeField('DATE_CREATE', [
                'required' => true,
            ]),
            new DatetimeField('DATE_EXPIRE', [
                'required' => true,
            ]),
        ];
    }

    public static function validateCode(): array
    {
        return [
            new LengthValidator(3, 32),
        ];
    }
}
