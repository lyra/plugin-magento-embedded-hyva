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

namespace Lyranetwork\PayzenEmbeddedHyva\Controller\Checkout;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;
use Lyranetwork\PayzenEmbedded\Model\Payment\ConfigProvider;

class PaymentConfig extends Action
{
    private ConfigProvider $configProvider;

    public function __construct(
        Context $context,
        ConfigProvider $configProvider
    ) {
        parent::__construct($context);
        $this->configProvider = $configProvider;
    }

    /**
     * Retrieve payment configuration for Payzen Embedded.
     *
     * If orderToken param is set, fetches the form token for the last placed order.
     * Otherwise returns the standard payment configuration.
     *
     * @return \Magento\Framework\Controller\Result\Json
     */
    public function execute()
    {
        $result = $this->resultFactory->create(ResultFactory::TYPE_JSON);

        try {
            $config = $this->configProvider->getConfig();
            $paymentConfig = $config['payment']['payzen_embedded'] ?? [];

            return $result->setData($paymentConfig);
        } catch (\Exception $e) {
            return $result->setData([
                'error' => true,
                'message' => $e->getMessage()
            ]);
        }
    }
}
