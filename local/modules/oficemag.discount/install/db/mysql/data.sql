-- ---------------------------------------------------------------------------
-- oficemag.discount: тестовые данные
--
-- Скрипт идемпотентен: повторный запуск не создаёт дубликаты благодаря
-- INSERT IGNORE + UNIQUE-индексу по CODE.
--
-- Коды привязываются к реальным пользователям из b_user:
--   OM-DEMO-ACTIVE  — активный код первого пользователя (25%);
--   OM-DEMO-EXPIRED — просроченный код первого пользователя (40%);
--   OM-DEMO-FOREIGN — активный код второго пользователя (15%).
--
-- DATE_EXPIRE всегда = DATE_CREATE + 3 часа.
-- ---------------------------------------------------------------------------

INSERT IGNORE INTO `b_oficemag_discount_codes`
    (`USER_ID`, `CODE`, `DISCOUNT`, `DATE_CREATE`, `DATE_EXPIRE`)
SELECT `ID`,
       'OM-DEMO-ACTIVE',
       25,
       NOW() - INTERVAL 10 MINUTE,
       NOW() + INTERVAL 170 MINUTE
FROM `b_user`
ORDER BY `ID` ASC
LIMIT 1;

INSERT IGNORE INTO `b_oficemag_discount_codes`
    (`USER_ID`, `CODE`, `DISCOUNT`, `DATE_CREATE`, `DATE_EXPIRE`)
SELECT `ID`,
       'OM-DEMO-EXPIRED',
       40,
       NOW() - INTERVAL 4 HOUR,
       NOW() - INTERVAL 1 HOUR
FROM `b_user`
ORDER BY `ID` ASC
LIMIT 1;

INSERT IGNORE INTO `b_oficemag_discount_codes`
    (`USER_ID`, `CODE`, `DISCOUNT`, `DATE_CREATE`, `DATE_EXPIRE`)
SELECT `ID`,
       'OM-DEMO-FOREIGN',
       15,
       NOW() - INTERVAL 5 MINUTE,
       NOW() + INTERVAL 175 MINUTE
FROM `b_user`
ORDER BY `ID` ASC
LIMIT 1 OFFSET 1;
