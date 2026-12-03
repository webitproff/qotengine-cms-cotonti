/**
 * Pay Orders in Market DB installation
 * payordersmarket.install.sql
 */

-- ---------------------------------------------------------------------------
-- Таблица корзины
-- ---------------------------------------------------------------------------


CREATE TABLE `cot_payordersmarket_cart` (
    `cart_id`       INT UNSIGNED        NOT NULL AUTO_INCREMENT,
    `cart_userid`   INT UNSIGNED        NOT NULL DEFAULT '0',
    `cart_session`  VARCHAR(255)        NOT NULL DEFAULT '',
    `cart_itemid`   INT UNSIGNED        NOT NULL,
    `cart_qty`      INT UNSIGNED        NOT NULL DEFAULT '1',
    `cart_date`     INT UNSIGNED        NOT NULL,
    PRIMARY KEY (`cart_id`),
    KEY `cart_userid`   (`cart_userid`),
    KEY `cart_session`  (`cart_session`),
    KEY `cart_itemid`   (`cart_itemid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- Таблица позиций заказа
-- ---------------------------------------------------------------------------


CREATE TABLE `cot_payordersmarket_order_items` (
    `order_item_id`         INT UNSIGNED        NOT NULL AUTO_INCREMENT,
    `order_item_orderid`    INT UNSIGNED        NOT NULL,
    `order_item_productid`  INT UNSIGNED        NOT NULL,
    `order_item_title`      VARCHAR(255)        NOT NULL,
    `order_item_price`      FLOAT(16,2)         NOT NULL,
    `order_item_qty`        INT UNSIGNED        NOT NULL DEFAULT '1',
    `order_item_subtotal`   FLOAT(16,2)         NOT NULL,
    PRIMARY KEY (`order_item_id`),
    KEY `order_item_orderid`    (`order_item_orderid`),
    KEY `order_item_productid`  (`order_item_productid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- Основная таблица заказов
-- ---------------------------------------------------------------------------


CREATE TABLE `cot_payordersmarket` (
    `order_id`          INT UNSIGNED        NOT NULL AUTO_INCREMENT,
    `order_pid`         VARCHAR(255)        NOT NULL DEFAULT '',
    `order_userid`      INT UNSIGNED        NOT NULL,
    `order_seller`      INT UNSIGNED        NOT NULL,
    `order_date`        INT UNSIGNED        NOT NULL,
    `order_paid`        INT UNSIGNED        NOT NULL DEFAULT '0',
    `order_done`        INT UNSIGNED        NOT NULL DEFAULT '0',
    `order_cancel`      INT UNSIGNED        NOT NULL DEFAULT '0',
    `order_claim`       INT UNSIGNED        NOT NULL DEFAULT '0',
    `order_cost`        FLOAT(16,2)         NOT NULL,
    `order_count`       INT                 NOT NULL,
    `order_email`       VARCHAR(255)        NOT NULL DEFAULT '',
    `order_status`      ENUM('new','paid','done','cancel','claim') NOT NULL DEFAULT 'new',
    `order_claimtext`   TEXT                NULL DEFAULT NULL,
    `order_text`        TEXT                NULL DEFAULT NULL,
    `order_note`        TEXT                NULL DEFAULT NULL,
    PRIMARY KEY (`order_id`),
    KEY `order_userid`  (`order_userid`),
    KEY `order_seller`  (`order_seller`),
    KEY `order_status`  (`order_status`),
    KEY `order_date`    (`order_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;