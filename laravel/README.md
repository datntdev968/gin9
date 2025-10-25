CREATE TABLE discount_product (
id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
discount_id BIGINT UNSIGNED NOT NULL,
product_id BIGINT UNSIGNED NOT NULL,

    FOREIGN KEY (discount_id) REFERENCES discounts(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,

    UNIQUE KEY unique_discount_product (discount_id, product_id)

);

CREATE TABLE discount_usage (
id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
discount_id BIGINT UNSIGNED NOT NULL,
customer_id BIGINT UNSIGNED,
order_id BIGINT UNSIGNED,
used_at DATETIME DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (discount_id) REFERENCES discounts(id) ON DELETE CASCADE,
    FOREIGN KEY (customer_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE SET NULL

);
