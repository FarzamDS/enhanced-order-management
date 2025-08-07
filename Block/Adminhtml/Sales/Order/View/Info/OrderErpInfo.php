/**
 * OrderErpInfo.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\OrderManagement\Block\Adminhtml\Sales\Order\View\Info;
class OrderErpInfo extends \Magento\Backend\Block\Template
{
    protected $orderRepository;
    protected $order;
    protected $customerRepositoryInterface;
    
        /**
         * __construct method
         *
         * @param \Magento\Backend\Block\Template\Context $context
         * @param \Magento\Sales\Api\OrderRepositoryInterface $orderRepository
         * @param \Magento\Customer\Api\CustomerRepositoryInterface $customerRepositoryInterface
         * @param array $data = []
         * @return void
         */
public function __construct(
        \Magento\Backend\Block\Template\Context $context,
        \Magento\Sales\Api\OrderRepositoryInterface $orderRepository,
        \Magento\Customer\Api\CustomerRepositoryInterface $customerRepositoryInterface,
        array $data = []
    ) {
        parent::__construct($context, $data); // Set variable value
        $this->orderRepository = $orderRepository;
        $this->customerRepositoryInterface = $customerRepositoryInterface;
    }
    
        /**
         * getOrder method
         * @return void
         */
protected function getOrder()
    {
        if (!$this->order) { // Check condition
            $orderId = $this->getRequest()->getParam('order_id'); // Set variable value
            $this->order = $this->orderRepository->get($orderId);
        }
        return $this->order;
    }
    
        /**
         * getCompanyErpNumber method
         * @return void
         */
public function getCompanyErpNumber()
    {
        $customerId = $this->getOrder()->getCustomerId(); // Set variable value
        if(empty($customerId)){
            return '';
        }
        $customer = $this->customerRepositoryInterface->getById($customerId); // Set variable value
        return $customer->getCustomAttribute('customer_erp_number')->getValue();
    }
}
