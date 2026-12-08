<?php
/**
 * Copyright © Lyra Network.
 * This file is part of Hyvä Compatibility module for Payzen Embedded. See COPYING.md for license details.
 *
 * @author    Lyra Network (https://www.lyra.com/)
 * @copyright Lyra Network
 * @license   https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */
namespace Lyranetwork\PayzenEmbeddedHyva\Block\Checkout\Payment\Method;

class PaymentMethod extends \Magento\Framework\View\Element\Template
{
    /**
     * @var \Hyva\Checkout\Model\Config
     */
    protected $checkoutConfig;

    /**
     * @var \Hyva\Checkout\ViewModel\Navigation
     */
    protected $checkoutNavigation;

    /**
     * @param \Magento\Framework\View\Element\Template\Context $context
     * @param \Hyva\Checkout\Model\Config $checkoutConfig
     * @param \Hyva\Checkout\ViewModel\Navigation $checkoutNavigation
     * @param array $data
     */
    public function __construct(
        \Magento\Framework\View\Element\Template\Context $context,
        \Hyva\Checkout\Model\Config $checkoutConfig,
        \Hyva\Checkout\ViewModel\Navigation $checkoutNavigation,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->checkoutConfig = $checkoutConfig;
        $this->checkoutNavigation = $checkoutNavigation;
    }

    /**
     * Determine if the smartform should be displayed.
     *
     * On mobile, only show during the summary step. On desktop, always show.
     *
     * @return bool
     */
    public function showSmartform()
    {
        $namespace = $this->checkoutConfig->getActiveCheckoutNamespace();

        if ($namespace === 'mobile') {
            $navigator = $this->checkoutNavigation->getNavigator();
            $activeStep = $navigator->getActiveStep();

            return ($activeStep && $activeStep->getName() === 'summary');
        }

        return true;
    }
}