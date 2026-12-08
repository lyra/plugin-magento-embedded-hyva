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

use Lyranetwork\PayzenEmbedded\Helper\Data;
use Lyranetwork\PayzenEmbedded\Model\PaymentMethod as PayzenPaymentMethod;
use Magento\Framework\Event\ManagerInterface as EventManager;
use Magento\Quote\Api\CartRepositoryInterface;

class OrderPaymentService
{
    private Data $dataHelper;
    private PayzenPaymentMethod $method;
    private CartRepositoryInterface $cartRepository;
    private EventManager $eventManager;

    public function __construct(
        Data $dataHelper,
        PayzenPaymentMethod $method,
        CartRepositoryInterface $cartRepository,
        EventManager $eventManager
    ) {
        $this->dataHelper = $dataHelper;
        $this->method = $method;
        $this->cartRepository = $cartRepository;
        $this->eventManager = $eventManager;
    }

    /**
     * Generate a payment form token for the last placed order.
     *
     * @return string|null
     */
    public function getOrderToken(): ?string
    {
        $checkout = $this->dataHelper->getCheckout();

        $lastIncrementId = $checkout->getData(Data::LAST_REAL_ID);
        if ($lastIncrementId) {
            $order = $this->dataHelper->getOrderByIncrementId($lastIncrementId);
        } else {
            $orderId = $checkout->getLastOrderId();
            $order = $orderId ? $this->dataHelper->getOrderById($orderId) : null;
        }

        if (! $order) {
            return null;
        }

        $token = $this->method->getTokenForOrder($order);

        return $token ?: null;
    }

    /**
     * Restore a previously placed order's quote for retry payment attempts.
     *
     * @return void
     */
    public function restoreCart(): void
    {
        $checkout = $this->dataHelper->getCheckout();
        $lastIncrementId = $checkout->getData(Data::LAST_REAL_ID);
        if (! $lastIncrementId) {
            return;
        }

        $order = $this->dataHelper->getOrderByIncrementId($lastIncrementId);
        if (! $order) {
            return;
        }

        $quote = $this->cartRepository->get($order->getQuoteId());

        if ($quote->getId() && ! $quote->getIsActive() && ($this->method->getConfigData('rest_attempts') !== '0')) {
            $checkout->setData(Data::LAST_REAL_ID, null);

            $this->dataHelper->log("Restore cart for order #{$order->getIncrementId()} to allow more payment attempts.");
            $quote->setIsActive(true)->setReservedOrderId(null);
            $this->cartRepository->save($quote);

            // To comply with Magento\Checkout\Model\Session::restoreQuote() method.
            $checkout->replaceQuote($quote)->unsLastRealOrderId();
            $this->eventManager->dispatch('restore_quote', ['order' => $order, 'quote' => $quote]);
        }
    }
}
