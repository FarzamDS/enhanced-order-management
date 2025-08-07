/**
 * Totals.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\OrderManagement\Block\Adminhtml\Order;
use Magento\Sales\Block\Adminhtml\Order\Totals as MagentoOrderTotals;
use Kensium\ERPProvider\Helper\Order as KensiumERPOrderHelper;
use Magento\Framework\Pricing\PriceCurrencyInterface;

    /**
     * Totals class
     *
     * @extends MagentoOrderTotals
     */
class Totals extends MagentoOrderTotals
{
    protected $currency;
    protected $erpOrderHelper;
    
        /**
         * __construct method
         *
         * @param \Magento\Framework\View\Element\Template\Context $context
         * @param \Magento\Framework\Registry                      $registry
         * @param \Magento\Sales\Helper\Admin                      $adminHelper
         * @param PriceCurrencyInterface                           $currency
         * @param KensiumERPOrderHelper                            $erpOrderHelper
         * @param array                                            $data = []
         * @return void
         */
public function __construct(
        \Magento\Framework\View\Element\Template\Context $context,
        \Magento\Framework\Registry                      $registry,
        \Magento\Sales\Helper\Admin                      $adminHelper,
        PriceCurrencyInterface                           $currency,
        KensiumERPOrderHelper                            $erpOrderHelper,
        array                                            $data = []
    )
    {
        parent::__construct(
            $context,
            $registry,
            $adminHelper,
            $data
        ); // Set variable value
        $this->currency = $currency;
        $this->erpOrderHelper = $erpOrderHelper;
    }
    
        /**
         * getOrderDetail method
         *
         * @param $shimsId
         * @return void
         */
public function getOrderDetail($shimsId)
    {
        $orderDetail = $this->erpOrderHelper->getOrderDetail($shimsId); // Set variable value
        if (!$orderDetail) { // Check condition
            return [];
        }
        return $orderDetail;
    }
    
        /**
         * getFormattedPrice method
         *
         * @param $amount
         * @return void
         */
public function getFormattedPrice($amount)
    {
        return $this->currency->convertAndFormat($amount);
    }
}
