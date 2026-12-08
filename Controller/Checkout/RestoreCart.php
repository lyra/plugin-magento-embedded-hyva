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

use Lyranetwork\PayzenEmbeddedHyva\Model\OrderPaymentService;
use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\Data\Form\FormKey\Validator as FormKeyValidator;

class RestoreCart extends Action implements HttpPostActionInterface
{
    private OrderPaymentService $orderPaymentService;
    private FormKeyValidator $formKeyValidator;

    public function __construct(
        Context $context,
        OrderPaymentService $orderPaymentService,
        FormKeyValidator $formKeyValidator
    ) {
        parent::__construct($context);
        $this->orderPaymentService = $orderPaymentService;
        $this->formKeyValidator = $formKeyValidator;
    }

    /**
     * Restore the quote of the last placed order to allow another payment attempt.
     *
     * @return \Magento\Framework\Controller\Result\Json
     */
    public function execute()
    {
        $result = $this->resultFactory->create(ResultFactory::TYPE_JSON);

        if (! $this->formKeyValidator->validate($this->getRequest())) {
            return $result->setHttpResponseCode(403)->setData([
                'error' => true,
                'message' => 'Invalid form key.'
            ]);
        }

        try {
            $this->orderPaymentService->restoreCart();

            return $result->setData(['success' => true]);
        } catch (\Exception $e) {
            return $result->setData([
                'error' => true,
                'message' => $e->getMessage()
            ]);
        }
    }
}
