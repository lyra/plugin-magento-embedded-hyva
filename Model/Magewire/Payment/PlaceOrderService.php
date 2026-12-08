<?php
/**
 * Copyright © Lyra Network.
 * This file is part of Hyvä Compatibility module for Payzen Embedded. See COPYING.md for license details.
 *
 * @author    Lyra Network (https://www.lyra.com/)
 * @copyright Lyra Network
 * @license   https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

namespace Lyranetwork\PayzenEmbeddedHyva\Model\Magewire\Payment;

use Hyva\Checkout\Model\Magewire\Payment\AbstractPlaceOrderService;

class PlaceOrderService extends AbstractPlaceOrderService
{
    /**
     * Determine if the payment method should redirect after order placement.
     *
     * Payzen Embedded handles post-order flows on the client-side via JavaScript,
     * so no redirect is needed.
     *
     * @return bool
     */
    public function canRedirect(): bool
    {
        return false;
    }
}