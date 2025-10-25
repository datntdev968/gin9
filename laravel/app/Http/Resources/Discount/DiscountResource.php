<?php

namespace App\Http\Resources\Discount;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Carbon;

class DiscountResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return array_merge(
            parent::toArray($request),
            [
                'created_at' => $this->created_at?->format('d/m/Y'),

                'discount_value_display' => $this->type === 'percentage'
                    ? number_format($this->discount_value, 0)  . '%'
                    : formatPrice($this->discount_value) . 'đ',

                'usage_limit_display' => $this->usage_limit
                    ?  $this->usage_limit . ' lượt'
                    . ($this->usage_limit_per_user ? ' | ' . $this->usage_limit_per_user . '/người' : '')
                    : 'Không giới hạn',

                'valid_range_display' => ($this->start_date ? date('d/m/Y', strtotime($this->start_date)) : '...') . ' - '
                    . ($this->end_date ? date('d/m/Y', strtotime($this->end_date)) : '...'),

                'description_display' => $this->buildDiscountDescription(),

                'is_expired' => $this->isExpired(),
            ]
        );
    }

    /**
     * Build human-readable discount description.
     */
    protected function buildDiscountDescription(): string
    {
        $minOrderValue = $this->min_order_value > 0
            ? ' cho đơn từ ' . '₫' . formatPrice($this->min_order_value)
            : '';

        switch ($this->type) {
            case 'percentage':
                $desc = 'Giảm ' . number_format($this->discount_value, 0) . '%';
                if ($this->max_discount_value) {
                    $desc .= ' tối đa ' . '₫' . formatPrice($this->max_discount_value);
                }
                $desc .= $minOrderValue;
                break;

            case 'fixed':
                $desc = 'Giảm ' . '₫' . formatPrice($this->discount_value) . $minOrderValue;
                break;

            case 'free_shipping':
                $desc = 'Miễn phí vận chuyển';
                if ($this->discount_value > 0) {
                    $desc .= ' (tối đa ' . '₫' . formatPrice($this->discount_value) . ')';
                }
                $desc .= $minOrderValue;
                break;

            default:
                $desc = $this->description ?? '';
                break;
        }

        return trim($desc);
    }

    /**
     * Determine if the discount is expired.
     */
    protected function isExpired(): bool
    {
        if ($this->end_date) {
            return Carbon::parse($this->end_date)->lt(now());
        }

        return false;
    }
}
