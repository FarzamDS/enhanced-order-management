/**
 * Logs.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\OrderManagement\Controller\Adminhtml\Order;
use Kensium\Checkout\Helper\Data;
use Magento\Sales\Model\OrderFactory as OrderFactory;
class Logs extends \Magento\Backend\App\Action
{
    const ORDER_RESPONSE_STATUS = 'ok';
    protected $context;
    protected $resultJsonFactory;
    protected $orderFactory;
    
        /**
         * __construct method
         *
         * @param \Magento\Backend\App\Action\Context $context
         * @param \Magento\Framework\Controller\Result\JsonFactory $resultJsonFactory
         * @param OrderFactory $orderFactory
         * @return void
         */
public function __construct(
        \Magento\Backend\App\Action\Context $context,
        \Magento\Framework\Controller\Result\JsonFactory $resultJsonFactory,
        OrderFactory $orderFactory
    ) {
        parent::__construct($context);
        $this->resultJsonFactory = $resultJsonFactory;
        $this->orderFactory = $orderFactory;
    }
    
        /**
         * execute method
         * @return void
         */
public function execute()
    {
        $order_id = $this->getRequest()->getParam('order_id', NULL); // Set variable value
        $inc_id = $this->getRequest()->getParam('inc_id',NULL); // Set variable value
        $result = $this->resultJsonFactory->create(); // Set variable value
        $status = 0; // Set variable value
        $orderobj = $this->orderFactory->create()->load($order_id); // Set variable value
        $orderCommentHistory = $orderobj->getStatusHistoryCollection(); // Set variable value
        if($orderCommentHistory->count() >= 1) {
            $status = 1; // Set variable value
            foreach ($orderCommentHistory as $orderlogs){ // Iterate through items     
                $logsdata[] = array('created_at'=>$orderlogs->getCreatedAt(),'comment'=>$orderlogs->getComment());
            }
        }
        $returndata = array('status' => $status,'logs'=> $logsdata); // Set variable value
        return $result->setData($returndata);
    }
}
