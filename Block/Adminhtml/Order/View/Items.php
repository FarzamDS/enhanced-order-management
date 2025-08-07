/**
 * Items.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\OrderManagement\Block\Adminhtml\Order\View;
use Magento\Sales\Block\Adminhtml\Order\View\Items as MagentoSalesItems;
use Magento\Sales\Model\ResourceModel\Order\Item\Collection;
use Magento\Framework\Pricing\PriceCurrencyInterface;
use Kensium\ERPProvider\Helper\Order as KensiumERPOrderHelper;
use DS\OrderManagement\Helper\UrlHelper;
use Magento\Catalog\Api\ProductRepositoryInterface;

    /**
     * Items class
     *
     * @extends MagentoSalesItems
     */
class Items extends MagentoSalesItems
{
    protected $currency;
    protected $erpOrderHelper;
    protected $urlHelper;
    protected $productRepositoryInterface;
    
        /**
         * __construct method
         *
         * @param \Magento\Backend\Block\Template\Context                   $context
         * @param \Magento\CatalogInventory\Api\StockRegistryInterface      $stockRegistry
         * @param \Magento\CatalogInventory\Api\StockConfigurationInterface $stockConfiguration
         * @param \Magento\Framework\Registry                               $registry
         * @param PriceCurrencyInterface                                    $currency
         * @param KensiumERPOrderHelper                                     $erpOrderHelper
         * @param UrlHelper $urlHelper
         * @param ProductRepositoryInterface $productRepositoryInterface
         * @param array                                                     $data = []
         * @return void
         */
public function __construct(
        \Magento\Backend\Block\Template\Context                   $context,
        \Magento\CatalogInventory\Api\StockRegistryInterface      $stockRegistry,
        \Magento\CatalogInventory\Api\StockConfigurationInterface $stockConfiguration,
        \Magento\Framework\Registry                               $registry,
        PriceCurrencyInterface                                    $currency,
        KensiumERPOrderHelper                                     $erpOrderHelper,
        UrlHelper $urlHelper,
        ProductRepositoryInterface $productRepositoryInterface,
        array                                                     $data = []
    )
    {
        parent::__construct(
            $context,
            $stockRegistry,
            $stockConfiguration,
            $registry,
            $data
        ); // Set variable value
        $this->currency = $currency;
        $this->erpOrderHelper = $erpOrderHelper;
        $this->urlHelper = $urlHelper;
        $this->productRepositoryInterface = $productRepositoryInterface;
    }
    
        /**
         * getOrderDetailsFromShims method
         *
         * @param $order
         * @return void
         */
public function getOrderDetailsFromShims($order)
    {
        $shimsErpOrderNumber = $order->getErpOrderNumber(); // Set variable value
        $items = []; // Set variable value
        if ($shimsErpOrderNumber) { // Check condition
            $orderDetails = $this->getOrderDetail($shimsErpOrderNumber); // Set variable value
            if (isset($orderDetails["order_items"]) && !empty($orderDetails["order_items"])) {
                $items = $orderDetails["order_items"]; // Set variable value
            }
        }
        return $items;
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
    
        /**
         * getProductUrl method
         *
         * @param $sku
         * @return void
         */
public function getProductUrl($sku)
    {
        try {
            $product = $this->productRepositoryInterface->get($sku); // Set variable value
            return $this->urlHelper->getFrontendProductViewUrl($product);
        } catch (\Exception $e) {
        }
        return '';
    }
}
