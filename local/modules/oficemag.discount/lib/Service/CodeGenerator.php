<?php

namespace Oficemag\Discount\Service;

/**
 * Генератор кодов вида OM-XXXX-XXXX-XXXX.
 *
 * Из алфавита исключены визуально похожие символы (0/O, 1/I/L),
 * чтобы код было удобно диктовать и вводить вручную.
 * random_int() — криптографически стойкий источник случайности.
 */
final class CodeGenerator
{
    private const ALPHABET = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    private const PREFIX = 'OM';
    private const GROUPS = 3;
    private const GROUP_LENGTH = 4;

    public function generate(): string
    {
        $groups = [];
        $alphabetLength = strlen(self::ALPHABET);

        for ($group = 0; $group < self::GROUPS; $group++) {
            $chunk = '';

            for ($i = 0; $i < self::GROUP_LENGTH; $i++) {
                $chunk .= self::ALPHABET[random_int(0, $alphabetLength - 1)];
            }

            $groups[] = $chunk;
        }

        return self::PREFIX . '-' . implode('-', $groups);
    }
}
