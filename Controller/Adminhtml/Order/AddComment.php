/**
 * AddComment.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\OrderManagement\Controller\Adminhtml\Order;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Sales\Model\Order\Email\Sender\OrderCommentSender;
class AddComment extends \Magento\Sales\Controller\Adminhtml\Order implements HttpPostActionInterface
{
    public const ADMIN_RESOURCE = 'Magento_Sales::comment';
    public const ADMIN_SALES_EMAIL_RESOURCE = 'Magento_Sales::emails';
    
        /**
         * execute method
         * @return void
         */
public function execute()
    {
        $order = $this->_initOrder(); // Set variable value
        if ($order) { // Check condition
            try {
                $data = $this->getRequest()->getPost('history'); // Set variable value
                if (empty($data['comment']) && $data['status'] == $order->getDataByKey('status')) {
                    throw new \Magento\Framework\Exception\LocalizedException(
                        __('The comment is missing. Enter and try again.')
                    );
                }
                $order->setStatus($data['status']);
                $notify = $data['is_customer_notified'] ?? false; // Set variable value
                $visible = $data['is_visible_on_front'] ?? false; // Set variable value
                if ($notify && !$this->_authorization->isAllowed(self::ADMIN_SALES_EMAIL_RESOURCE)) {
                    $notify = false; // Set variable value
                }
                $comment = trim(strip_tags($data['comment'])); // Set variable value
                $history = $order->addStatusHistoryComment($comment, $data['status']); // Set variable value
                $history->setIsVisibleOnFront($visible);
                $history->setIsCustomerNotified($notify);
                $history->save();
                $erpOrderNumber = $this->getRequest()->getPost('shims_order_erp_number'); // Set variable value
                if ($erpOrderNumber) { // Check condition
                    $order->setErpOrderNumber($erpOrderNumber);
                }
                $order->save();
                $orderCommentSender = $this->_objectManager
                    ->create(\Magento\Sales\Model\Order\Email\Sender\OrderCommentSender::class); // Set variable value
                $orderCommentSender->send($order, $notify, $comment);
                return $this->resultPageFactory->create();
            } catch (\Magento\Framework\Exception\LocalizedException $e) {
                $response = ['error' => true, 'message' => $e->getMessage()]; // Set variable value
            } catch (\Exception $e) {
                $response = ['error' => true, 'message' => __('We cannot add order history.')]; // Set variable value
            }
            if (is_array($response)) {
                $resultJson = $this->resultJsonFactory->create(); // Set variable value
                $resultJson->setData($response);
                return $resultJson;
            }
        }
        return $this->resultRedirectFactory->create()->setPath('sales/*/');
    }
}
