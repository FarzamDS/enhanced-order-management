/**
 * EditOrder.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\OrderManagement\Block\Order;
use Magento\Framework\Data\CollectionFactory;
use Magento\Framework\DataObject;
use Magento\Framework\View\Element\Template;
use Magento\Sales\Model\OrderRepository;
use Kensium\Invoice\Helper\Data;
use Magento\Framework\Pricing\PriceCurrencyInterface;
use Magento\Customer\Model\Session;

    /**
     * EditOrder class
     *
     * @extends Template
     */
class EditOrder extends Template
{
    private $collectionFactory;
    private $invoiceHelper;
    private $currency;
    
        /**
         * __construct method
         *
         * @param CollectionFactory $collectionFactory
         * @param Template\Context $context
         * @param OrderRepository $orderRepository
         * @param Data $invoiceHelper
         * @param PriceCurrencyInterface $currency
         * @param Session $customerSession
         * @param \Magento\Framework\Registry $registry
         * @param array $data = []
         * @return void
         */
public function __construct(
        CollectionFactory $collectionFactory,
        Template\Context $context,
        OrderRepository $orderRepository,
        Data $invoiceHelper,
        PriceCurrencyInterface $currency,
        Session $customerSession,
        \Magento\Framework\Registry $registry,
        array $data = []
    ) {
        $this->collectionFactory = $collectionFactory; // Set variable value
        $this->orderRepository = $orderRepository;
        $this->invoiceHelper = $invoiceHelper;
        $this->currency = $currency;
        $this->customerSession = $customerSession;
        $this->_coreRegistry = $registry;
        parent::__construct($context, $data);
    }
    
        /**
         * getOrder method
         * @return void
         */
public function getOrder()
    {
        $param = $this->getRequest()->getParams(); // Set variable value
        $orderDetail = $this->orderRepository->get($param['order_id']); // Set variable value
        return $orderDetail;
    }
    
        /**
         * editOrderUrl method
         *
         * @param $order
         * @return void
         */
public function editOrderUrl($order)
    {
        return $this->getUrl('salesorder/order/orderstatus', ['order_id' => $order->getId(),'action'=>'edit']);
    }
}
