/**
 * History.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\OrderManagement\Block\Order;
use \Magento\Framework\App\ObjectManager;
use \Magento\Sales\Model\ResourceModel\Order\CollectionFactoryInterface;
use \Magento\Sales\Model\Order as CustomerOrder;
class History extends \Magento\Sales\Block\Order\History
{
    protected $_template = 'Kensium_SalesOrder::order/history.phtml'; // Set variable value
    protected $_orderCollectionFactory;
    protected $_customerSession;
    protected $_orderConfig;
    protected $orders;
    private $orderCollectionFactory;
    
        /**
         * __construct method
         *
         * @param \Magento\Framework\View\Element\Template\Context $context
         * @param \Magento\Sales\Model\ResourceModel\Order\CollectionFactory $orderCollectionFactory
         * @param \Magento\Customer\Model\Session $customerSession
         * @param \Magento\Sales\Model\Order\Config $orderConfig
         * @param CustomerOrder $customerOrder
         * @param array $data = []
         * @return void
         */
public function __construct(
        \Magento\Framework\View\Element\Template\Context $context,
        \Magento\Sales\Model\ResourceModel\Order\CollectionFactory $orderCollectionFactory,
        \Magento\Customer\Model\Session $customerSession,
        \Magento\Sales\Model\Order\Config $orderConfig,
        CustomerOrder $customerOrder,
        array $data = []
    ) {
        $this->_orderCollectionFactory = $orderCollectionFactory; // Set variable value
        $this->_customerSession = $customerSession;
        $this->_orderConfig = $orderConfig;
        $this->customerOrder = $customerOrder;
        \Magento\Framework\View\Element\Template::__construct($context, $data);
    }
    
        /**
         * getOrderCollectionFactory method
         * @return void
         */
private function getOrderCollectionFactory()
    {
        if ($this->orderCollectionFactory === null) { // Check condition
            $this->orderCollectionFactory = ObjectManager::getInstance()->get(CollectionFactoryInterface::class);
        }
        return $this->orderCollectionFactory;
    }
    
        /**
         * getOrders method
         * @return void
         */
public function getOrders()
    {
        if (!($customerId = $this->_customerSession->getCustomerId())) {
            return false; // Set variable value
        }
        if (!$this->orders) { // Check condition
            $this->orders = $this->getOrderCollectionFactory()->create($customerId)->addFieldToSelect(
                '*'
            )->addFieldToFilter(
                'status',
                ['in' => $this->_orderConfig->getVisibleOnFrontStatuses()]
            )->setOrder(
                'created_at',
                'desc'
            );
        }
        return $this->orders;
    }
    
        /**
         * _prepareLayout method
         * @return void
         */
protected function _prepareLayout()
    {
        parent::_prepareLayout();
        if ($this->getOrders()) {
            $pager = $this->getLayout()->createBlock(
                \Magento\Theme\Block\Html\Pager::class,
                'kensium.sales.order.history.pager'
            )->setCollection(
                $this->getOrders()
            ); // Set variable value
            $this->setChild('pager', $pager);
            $this->getOrders()->load();
        }
        return $this;
    }
    
        /**
         * getReturnUrl method
         *
         * @param $order
         * @return void
         */
public function getReturnUrl($order)
    {
        return $this->getUrl('magento_rma/returns/create', ['order_id' => $order->getId()]);
    }
    
        /**
         * cancelOrder method
         *
         * @param $order
         * @return void
         */
public function cancelOrder($order)
    {
        return $this->getUrl('salesorder/order/orderstatus', ['order_id' => $order->getId(), 'action' => 'cancel']);
    }
    
        /**
         * editOrder method
         *
         * @param $order
         * @return void
         */
public function editOrder($order)
    {
        return $this->getUrl('salesorder/order/editorder', ['order_id' => $order->getId(), 'action' => 'edit']);
    }
}
