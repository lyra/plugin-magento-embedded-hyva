<?php
/**
 * Copyright © Lyra Network.
 * This file is part of Hyvä Compatibility module for Payzen Embedded. See COPYING.md for license details.
 *
 * @author    Lyra Network (https://www.lyra.com/)
 * @copyright Lyra Network
 * @license   https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

declare(strict_types=1);

namespace Lyranetwork\PayzenEmbeddedHyva\Magewire\Payment\Method;

use Magewirephp\Magewire\Component;
use Lyranetwork\PayzenEmbeddedHyva\Model\OrderPaymentService;

class PaymentMethod extends Component
{
    private OrderPaymentService $orderPaymentService;

    public array $paymentConfig = [];

    public function __construct(
        OrderPaymentService $orderPaymentService
    ) {
        $this->orderPaymentService = $orderPaymentService;
    }

    /**
     * Generate and return a payment form token for the last placed order.
     *
     * @return array Payment configuration with formToken
     */
    public function setOrderToken(): array
    {
        $token = $this->orderPaymentService->getOrderToken();
        if (! $token) {
            return [];
        }

        $this->paymentConfig['formToken'] = $token;

        return $this->paymentConfig;
    }

    /**
     * Restore a previously placed order's quote for retry payment attempts.
     *
     * @return void
     */
    public function restoreCart(): void
    {
        $this->orderPaymentService->restoreCart();
    }
}