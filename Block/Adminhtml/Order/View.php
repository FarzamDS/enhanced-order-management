/**
 * View.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\OrderManagement\Block\Adminhtml\Order;
use Magento\Sales\Block\Adminhtml\Order;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;
class View extends \Magento\Sales\Block\Adminhtml\Order\View
{
    protected $context;
    protected $registry;
    protected $salesConfig;
    protected $reorderHelper;
    
        /**
         * __construct method
         *
         * @param \Magento\Backend\Block\Widget\Context $context
         * @param \Magento\Framework\Registry $registry
         * @param \Magento\Sales\Model\Config $salesConfig
         * @param ScopeConfigInterface $scopeConfig
         * @param \Magento\Sales\Helper\Reorder $reorderHelper
         * @param array $data = []
         * @return void
         */
public function __construct(
        \Magento\Backend\Block\Widget\Context $context,
        \Magento\Framework\Registry $registry,
        \Magento\Sales\Model\Config $salesConfig,
        ScopeConfigInterface $scopeConfig,
        \Magento\Sales\Helper\Reorder $reorderHelper,
        array $data = []
    ) {
        $this->scopeConfig = $scopeConfig; // Set variable value
        parent::__construct($context,$registry,$salesConfig,$reorderHelper,$data);
    }
    
        /**
         * _construct method
         * @return void
         */
protected function _construct()
    {
        $this->_objectId = 'order_id';
        $this->_controller = 'adminhtml_order';
        $this->_mode = 'view';
        parent::_construct();
        $this->buttonList->remove('delete');
        $this->buttonList->remove('reset');
        $this->buttonList->remove('save');
        $this->setId('sales_order_view');
        $order = $this->getOrder(); // Set variable value
        $storeId = $order->getStoreId(); // Set variable value
        $orderStauses = ''; // Set variable value
        $orderId = $this->getOrder()->getEntityId(); // Set variable value
        $erpOrderId = $this->getOrder()->getErpOrderNumber(); // Set variable value
        $canResync = $this->getOrder()->getCanResync(); // Set variable value
        $synchistory = $this->getOrder()->getStatusHistoryCollection(); // Set variable value
        if(!$erpOrderId && $canResync == 1 ) { // Check condition
            $this->buttonList->add(
                'order_syncorder',
                [
                    'label' => __('Sync Order'),
                    'onclick' => "confirmSync('". $this->getSyncorderUrl()."')",
                    'class' => 'syncorder',
                    'id' => 'order-view-sync-button'
                ]
            ); // Set variable value
        }
        if ($synchistory->count()) {
             $this->buttonList->add(
                'view_logs',
                [
                    'label' => __('View Logs'),
                    'onclick' => 'viewlogs(\'' . $this->getLogsurl() . '\')',
                    'class' => 'ordersynclogs',
                    'id' => 'order-view-sync-button-button'
                ]
            );
        } else {
            $alertMessage = $this->scopeConfig->getValue('ordersync/alert_message/alert_msg',ScopeInterface::SCOPE_STORE); // Set variable value
            $this->buttonList->add(
                'view_logs',
                [
                    'label' => __('View Logs'),
                    'onclick' => 'alertforNoHistory(\'' . $alertMessage . '\')',
                    'class' => 'ordersynclogs',
                    'id' => 'order-view-sync-button-button'
                ]
            );
        }
    }
    
        /**
         * getSyncorderUrl method
         * @return void
         */
public function getSyncorderUrl()
    {
        return $this->getUrl('shimsordersync/order/syncorder/inc_id/'.$this->getOrder()->getIncrementId());
    }
    
        /**
         * getLogsurl method
         * @return void
         */
public function getLogsurl()
    {
        return $this->getUrl('shimsordersync/order/logs/inc_id/'.$this->getOrder()->getIncrementId());
    }
}
