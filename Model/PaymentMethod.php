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

namespace Lyranetwork\PayzenEmbeddedHyva\Model;

class PaymentMethod extends \Lyranetwork\PayzenEmbedded\Model\PaymentMethod
{
    public function getTitle()
    {
        $activeModel = $this->dataHelper->getActiveModel();

        return $activeModel['cmsConfig']['cmsPaymentMethodLabel'][$this->dataHelper->getLocale()] ?? 'Payment by card';
    }
}
