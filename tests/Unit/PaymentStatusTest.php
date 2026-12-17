<?php

use Fynduck\MaibEcommerce\Enums\PaymentStatus;

it('treats refused, declined and timed out payments as failed', function (string $status): void {
    expect(PaymentStatus::from($status)->isFailed())->toBeTrue()
        ->and(PaymentStatus::from($status)->isSuccessful())->toBeFalse();
})->with(['FAILED', 'DECLINED', 'TIMEOUT']);

it('does not treat open, paid or refunded payments as failed', function (string $status): void {
    expect(PaymentStatus::from($status)->isFailed())->toBeFalse();
})->with(['CREATED', 'PENDING', 'OK', 'REVERSED', 'REFUNDED']);
