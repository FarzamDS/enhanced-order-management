/**
 * SyncOrder.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\OrderManagement\Controller\Adminhtml\Order;
use Kensium\Checkout\Helper\Data;
use Magento\Framework\Serialize\SerializerInterface;
use Magento\Sales\Api\OrderRepositoryInterface;
use Magento\Sales\Model\Order;
class SyncOrder extends \Magento\Backend\App\Action
{
    const ORDER_RESPONSE_STATUS = 'ok';
    protected $context;
    protected $messageManager;
    protected $checkoutHelper;
    protected $orderRepository;
    protected $serializer;
    protected $salesOrder;
    
        /**
         * __construct method
         *
         * @param \Magento\Backend\App\Action\Context $context
         * @param Data $checkoutHelper
         * @param OrderRepositoryInterface $orderRepository
         * @param \Magento\Sales\Model\Order $salesOrder
         * @param SerializerInterface $serializer
         * @param \Magento\Framework\Message\ManagerInterface $messageManager
         * @return void
         */
public function __construct(
        \Magento\Backend\App\Action\Context $context,
        Data $checkoutHelper,
        OrderRepositoryInterface $orderRepository,
        \Magento\Sales\Model\Order $salesOrder,
        SerializerInterface $serializer,
        \Magento\Framework\Message\ManagerInterface $messageManager
    ) {
        parent::__construct($context);
        $this->messageManager = $messageManager;
        $this->serializer = $serializer;
        $this->checkoutHelper = $checkoutHelper;
        $this->orderRepository = $orderRepository;
        $this->salesOrder = $salesOrder;
    }
    
        /**
         * execute method
         * @return void
         */
public function execute()
    {
        $orderId = $this->getRequest()->getParam('order_id', NULL); // Set variable value
        $inc_id = $this->getRequest()->getParam('inc_id',NULL); // Set variable value
        $orderData = $this->orderRepository->get($orderId); // Set variable value
        $salsesOrderObj = $this->salesOrder->load($orderId); // Set variable value
        try {
            $shimsOrderResponse = $this->checkoutHelper->submitOrderToShims($orderData); // Set variable value
            $responseOrderArray = $this->serializer->serialize($shimsOrderResponse); // Set variable value
            $orderData->setShimsOrderResponse($responseOrderArray);
            $orderData->addCommentToStatusHistory($responseOrderArray);
            if (array_key_exists('status', $shimsOrderResponse) && $shimsOrderResponse['status'] == self::ORDER_RESPONSE_STATUS && !empty($shimsOrderResponse['orn'])) {
                $orderData->setErpOrderNumber($shimsOrderResponse['orn']);
                $this->messageManager->addSuccess(__("Order got Sync to ERP Successfully."));
            } else {
                if (array_key_exists('status', $shimsOrderResponse) && $shimsOrderResponse['status'] == 'error') {
                    $this->messageManager->addError(__($shimsOrderResponse['message']));
                } else if (array_key_exists('response_status_code', $shimsOrderResponse) && $shimsOrderResponse['response_status_code'] == 404) {
                    $this->messageManager->addError(__($shimsOrderResponse['response_status_message']));
                } else {
                    $this->messageManager->addError(__('There is some Issue with the Order Sync, Please check the order Logs'));
                }
            }
        } catch (\Exception $e) {
            $this->messageManager->addError(__($e->getMessage()));
        }
        $orderData->save();
        return $this->resultRedirectFactory->create()->setPath('sales/order/view/order_id/'.$orderId,['_current' => true]);
    }
}
