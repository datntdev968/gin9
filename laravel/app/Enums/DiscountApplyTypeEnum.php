<?php

namespace App\Enums;

enum DiscountApplyTypeEnum: string
{
    case ALL_ORDER = 'all_order';
    case ORDER_AMOUNT_FROM = 'order_amount_from';
    case PRODUCT_COLLECTION = 'product_collection';
    case PRODUCT_CATALOGUE = 'product_catalogue';
    case PRODUCT = 'product';
    case CUSTOMER = 'customer';
    case VARIANT = 'variant';
    case ONCE_PER_CUSTOMER = 'once_per_customer';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function labels(): array
    {
        return [
            self::ALL_ORDER->value => 'Tất cả đơn hàng',
            self::ORDER_AMOUNT_FROM->value => 'Đơn hàng từ giá trị',
            self::PRODUCT_COLLECTION->value => 'Bộ sưu tập sản phẩm',
            self::PRODUCT_CATALOGUE->value => 'Danh mục sản phẩm',
            self::PRODUCT->value => 'Sản phẩm',
            self::CUSTOMER->value => 'Khách hàng',
            self::VARIANT->value => 'Biến thể sản phẩm',
            self::ONCE_PER_CUSTOMER->value => 'Một lần cho mỗi khách hàng',
        ];
    }
}
