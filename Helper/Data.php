<?php
/**
 * Copyright © Lyra Network.
 * This file is part of Hyvä Compatibility module for Lyra Embedded. See COPYING.md for license details.
 *
 * @author    Lyra Network (https://www.lyra.com/)
 * @copyright Lyra Network
 * @license   https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

namespace Lyranetwork\LyraEmbeddedHyva\Helper;

use Composer\InstalledVersions;
use Lyranetwork\LyraEmbedded\Model\Api\Form\Api as LyraApi;

class Data extends \Lyranetwork\LyraEmbedded\Helper\Data
{
    /**
     * @var string The current plugin version
     */
    private static $PLUGIN_VERSION = '1.0.0';

    /**
     * Build the contrib string identifying CMS and Hyvä Checkout versions.
     *
     * When using Hyvä Checkout, appends Hyvä version information to the standard contrib string.
     * Format: Magento_Embedded_2.x_PLUGIN_VERSION_Hyva_COMPATIBILITY_PLUGIN_VERSION/HyvaVersion/MagentoVersion/PHPVersion
     *
     * @return string
     */
    public function getContrib(): string
    {
        if ($this->checkoutSession->getHyvaCheckout()) {
            $cmsParam = parent::getDefault('CMS_IDENTIFIER') . '_' . parent::getDefault('PLUGIN_VERSION') .
                '_Hyva_' . self::$PLUGIN_VERSION;

            $cmsVersion = $this->productMetadata->getVersion();
            $hyvaCheckoutVersion = InstalledVersions::getVersion('hyva-themes/magento2-hyva-checkout');

            return $cmsParam . '/' . $hyvaCheckoutVersion . '/ '. $cmsVersion . '/' . LyraApi::shortPhpVersion();
        }

        return parent::getContrib();
    }
}