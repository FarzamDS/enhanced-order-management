/**
 * OrderUpdate.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\OrderManagement\Model;
use DS\OrderManagement\Api\OrderUpdateInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\App\Area;
use Magento\Store\Model\Store;
use Magento\Framework\Mail\Template\TransportBuilder;
use DS\OrderManagement\Model\Order\Email\Sender\OrderSender;

    /**
     * OrderUpdate class
     * @implements OrderUpdateInterface
     */
class OrderUpdate implements OrderUpdateInterface
{
    const SALES_PERSON_EMAIL = 'trans_email/ident_general/email';
    const SALES_PERSON_NAME = 'trans_email/ident_general/name';
    const APPROVED_ORDER_EMAIL_TEMPLATE = 'approved/order_approved/email_template';
    protected $orderObject;
    protected $scopeConfig;
    protected $transportBuilder;
    protected $ordersCollection;
    protected $orderSender;
    
        /**
         * __construct method
         *
         * @param \Magento\Sales\Model\Order $orderObject
         * @param ScopeConfigInterface $scopeConfig
         * @param \Magento\Sales\Model\ResourceModel\Order\Collection $ordersCollection
         * @param TransportBuilder $transportBuilder
         * @param OrderSender $orderSender
         * @return void
         */
public function __construct(
        \Magento\Sales\Model\Order $orderObject,
        ScopeConfigInterface $scopeConfig,
        \Magento\Sales\Model\ResourceModel\Order\Collection $ordersCollection,
        TransportBuilder $transportBuilder,
        OrderSender $orderSender
    ) {
        $this->orderObject = $orderObject;
        $this->scopeConfig = $scopeConfig;
        $this->ordersCollection = $ordersCollection;
        $this->transportBuilder = $transportBuilder;
        $this->orderSender = $orderSender;
    }
    
        /**
         * updateorder method
         *
         * @param $entity
         * @return void
         */
public function updateorder($entity)
    {
        $writer = new \Zend\Log\Writer\Stream(BP . '/var/log/orderApprovalRequestResponse.log'); // Set variable value
        $logger = new \Zend\Log\Logger(); // Set variable value
        $logger->addWriter($writer);
        $logger->info('Request:');
        $logger->info(print_r($entity,1));
        $logger->info('Response:');
        try {
            $erpOrderId = $entity['erporderid']; // Set variable value
            $order_collection = $this->ordersCollection->addAttributeToSelect('entity_id')
                        ->addFieldToFilter('erp_order_number', $erpOrderId)
                        ->getFirstItem(); // Set variable value
            if ($order_collection['entity_id']) { // Check condition
                $order = $this->orderObject->load($order_collection['entity_id']); // Set variable value
                $orderState = $entity['status']; // Set variable value
                $order->setState($orderState)->setStatus($orderState);
                $order->save();
                if ($this->sendOrderApprovalEmail($order)){
                    $logger->info("Email sent and order status changed");
                    return true;
                } else {
                    $logger->info("Failed to send email");
                    return false;
                }            
            } else {
                $msg = "There is no order matching with the ERP Order Number: {".$entity['erporderid'].'}'; // Set variable value
                $logger->info($msg);
                return $msg;
            }            
        } catch (\Exception $e) {
            $logger->info($e->getMessage());
            return $e->getMessage();
        }
    }
    
        /**
         * sendOrderApprovalEmail method
         *
         * @param $order
         * @return void
         */
protected function sendOrderApprovalEmail ($order){
        $this->orderSender->checkAndSend($order);
        return true;
    }
}
