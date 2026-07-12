USE lumenora;

-- 1. Shipping Methods
INSERT INTO shipping_methods (code, name, fee, estimated_days_min, estimated_days_max, is_active)
VALUES
    ('standard', 'Standard Shipping', 5.00, 3, 5, 1),
    ('express', 'Express Shipping', 15.00, 1, 2, 1),
    ('free', 'Free Shipping', 0.00, 5, 7, 1)
ON DUPLICATE KEY UPDATE
    name = VALUES(name), fee = VALUES(fee),
    estimated_days_min = VALUES(estimated_days_min),
    estimated_days_max = VALUES(estimated_days_max),
    is_active = VALUES(is_active);

-- 2. Promotions
INSERT INTO promotions (code, discount_type, discount_value, minimum_order_amount, is_active)
VALUES
    ('GLOW10', 'percent', 10.00, NULL, 1),
    ('FREESHIP', 'shipping', 5.00, 50.00, 1),
    ('WELCOME5', 'flat', 5.00, NULL, 1)
ON DUPLICATE KEY UPDATE
    discount_type = VALUES(discount_type),
    discount_value = VALUES(discount_value),
    minimum_order_amount = VALUES(minimum_order_amount),
    is_active = VALUES(is_active);
