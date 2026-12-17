<?php

namespace Fynduck\MaibEcommerce\Enums;

/**
 * Payment statuses returned by the maib e-Commerce API.
 *
 * Unknown / future values are tolerated by callers via tryFrom(), so adding a
 * status here is non-breaking.
 */
enum PaymentStatus: string
{
    case CREATED = 'CREATED';
    case PENDING = 'PENDING';
    case OK = 'OK';
    case FAILED = 'FAILED';
    case DECLINED = 'DECLINED';
    case TIMEOUT = 'TIMEOUT';
    case REVERSED = 'REVERSED';
    case REFUNDED = 'REFUNDED';

    public function isSuccessful(): bool
    {
        return $this === self::OK;
    }

    /**
     * Ended without being paid: failed, declined by maib, or not paid in the
     * ten minutes maib gives its payment page.
     */
    public function isFailed(): bool
    {
        return in_array($this, [self::FAILED, self::DECLINED, self::TIMEOUT], true);
    }
}
