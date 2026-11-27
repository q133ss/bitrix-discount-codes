-- ---------------------------------------------------------------------------
-- oficemag.discount: структура хранения скидочных кодов
--
-- Один пользователь может иметь несколько кодов (история выдач),
-- поэтому связь USER_ID -> CODE реализована как 1:N.
-- ---------------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `b_oficemag_discount_codes`
(
    `ID`          INT(11)              NOT NULL AUTO_INCREMENT,
    `USER_ID`     INT(11)              NOT NULL,
    `CODE`        VARCHAR(32)          NOT NULL,
    `DISCOUNT`    TINYINT(3) UNSIGNED  NOT NULL,
    `DATE_CREATE` DATETIME             NOT NULL,
    `DATE_EXPIRE` DATETIME             NOT NULL,
    PRIMARY KEY (`ID`),
    UNIQUE KEY `UQ_OFICEMAG_DISCOUNT_CODE` (`CODE`),
    KEY `IX_OFICEMAG_DISCOUNT_USER_DATE` (`USER_ID`, `DATE_CREATE`),
    KEY `IX_OFICEMAG_DISCOUNT_DATE_CREATE` (`DATE_CREATE`)
)
    ENGINE = InnoDB
    DEFAULT CHARSET = utf8mb4
    COLLATE = utf8mb4_unicode_ci;
