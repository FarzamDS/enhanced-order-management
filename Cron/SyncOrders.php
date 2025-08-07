/**
 * SyncOrders.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\OrderManagement\Cron;
use Magento\Sales\Api\OrderRepositoryInterface;
use Kensium\Checkout\Helper\Data;
use Magento\Framework\Serialize\SerializerInterface;
use Magento\Store\Model\ScopeInterface;

    /**
     * SyncOrders class
     */
class SyncOrders
{
    protected $orderCollectionFactory;
    protected $orderRepository;
    protected $checkoutHelper;
    protected $serializer;
    protected $scopeConfig;
    const ORDER_RESPONSE_STATUS = 'ok';
    const XML_PATH_VIRTUAL_PRODUCT_ID = 'invoice/invoice_general_settings/virtual_product_id';
    const XML_PATH_OVERAGE_PRODUCT_SKUS = 'open_order/orderoverage/virtual_order_payment_product';
    
        /**
         * __construct method
         *
         * @param \Magento\Sales\Api\OrderRepositoryInterface $orderRepository
         * @param Data $checkoutHelper
         * @param SerializerInterface $serializer
         * @param \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig
         * @param \Magento\Sales\Model\ResourceModel\Order\CollectionFactory $orderCollectionFactory
         * @return void
         */
public function __construct(
        \Magento\Sales\Api\OrderRepositoryInterface $orderRepository,
        Data $checkoutHelper,
        SerializerInterface $serializer,
        \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig,
        \Magento\Sales\Model\ResourceModel\Order\CollectionFactory $orderCollectionFactory 
    ) {
        $this->orderRepository = $orderRepository;
        $this->checkoutHelper = $checkoutHelper;
        $this->serializer = $serializer;
        $this->scopeConfig = $scopeConfig;
        $this->orderCollectionFactory = $orderCollectionFactory;
    }
    
        /**
         * execute method
         * @return void
         */
public function execute()
    {
        $retryCount = $this->scopeConfig->getValue('ordersync/configurable_cron/resync_times', \Magento\Store\Model\ScopeInterface::SCOPE_STORE); // Set variable value
$writer = new \Zend\Log\Writer\Stream(BP . '/var/log/syncOrdersCron.log'); // Set variable value
$logger = new \Zend\Log\Logger(); // Set variable value
$logger->addWriter($writer);
$logger->info('entered into the logger'.__LINE__);
        $orderCollection = $this->orderCollectionFactory->create()
         ->addAttributeToSelect('*')
         ->addFieldToFilter('can_resync', 1)
         ->addFieldToFilter('resync_count', array("lt" => $retryCount))
         ->addFieldToFilter('erp_order_number', array('null' => true)); // Set variable value 
        foreach ($orderCollection as $order) { // Iterate through items
$logger->info('entered into the logger'.__LINE__);
$logger->info($order->getId());
$logger->info('entered into the logger'.__LINE__);
            $orderData = $this->orderRepository->get($order->getId()); // Set variable value
            $cansync  = $this->hasVirtualProductforOrder($orderData); // Set variable value
            if (!$cansync) { // Check condition
$logger->info('entered into the logger'.__LINE__);
$logger->info($order->getId());
$logger->info('entered into the logger'.__LINE__);
                try {
                    $shimsOrderResponse = $this->checkoutHelper->submitOrderToShims($orderData); // Set variable value
$logger->info('entered into the logger'.__LINE__);
$logger->info($shimsOrderResponse);
$logger->info('entered into the logger'.__LINE__);
                    $responseOrderArray = $this->serializer->serialize($shimsOrderResponse); // Set variable value
                    $ordersyncCount = $orderData->getResyncCount(); // Set variable value
                    $orderData->setResyncCount($ordersyncCount+1);
                    $orderData->setShimsOrderResponse($responseOrderArray);
                    $orderData->addStatusHistoryComment($responseOrderArray);
$logger->info('entered into the logger'.__LINE__);
                    if (array_key_exists('status', $shimsOrderResponse) && $shimsOrderResponse['status'] == self::ORDER_RESPONSE_STATUS && !empty($shimsOrderResponse['orn'])) {
$logger->info('entered into the logger'.__LINE__);
                        $orderData->setErpOrderNumber($shimsOrderResponse['orn']);
                    }
                } catch (\Exception $e) {
$logger->info($e->getMessage().'entered into the logger'.__LINE__);
                    $orderData->addStatusHistoryComment($e->getMessage());
                }
$logger->info('entered into the logger'.__LINE__);
                $orderData->save();
$logger->info('entered into the logger'.__LINE__);
            }
            $logger->info('entered into the logger'.__LINE__);
        }
    }
    
        /**
         * hasVirtualProductforOrder method
         *
         * @param $order
         * @return void
         */
public function hasVirtualProductforOrder($order) {
        $virtualProductIds =  $this->scopeConfig->getValue(
            self::XML_PATH_VIRTUAL_PRODUCT_ID,
            ScopeInterface::SCOPE_STORE
        ); // Set variable value
        $virtualProductSkus = explode(",", $virtualProductIds); // Set variable value
        $orderOverageProducts =  $this->scopeConfig->getValue(
            self::XML_PATH_OVERAGE_PRODUCT_SKUS,
            ScopeInterface::SCOPE_STORE
        ); // Set variable value
        $orderOverageSkus = explode(",", $orderOverageProducts); // Set variable value
        $items = $order->getAllItems(); // Set variable value
        $authorizePaymnetOnly = false; // Set variable value
        foreach($items as $item) { // Iterate through items
            if (in_array($item->getSku(), $virtualProductSkus) || in_array($item->getSku(), $orderOverageSkus) ) {
                return true;
            }
        }
        return false;
    }
}
