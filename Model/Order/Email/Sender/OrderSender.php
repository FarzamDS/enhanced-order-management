/**
 * OrderSender.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\OrderManagement\Model\Order\Email\Sender;
use Magento\Payment\Helper\Data as PaymentHelper;
use Magento\Sales\Model\Order;
use Magento\Sales\Model\Order\Email\Container\OrderIdentity;
use Magento\Sales\Model\Order\Email\Container\Template;
use Magento\Sales\Model\ResourceModel\Order as OrderResource;
use Magento\Sales\Model\Order\Address\Renderer;
use Magento\Framework\Event\ManagerInterface;
use Magento\Sales\Model\Order\Email\SenderBuilderFactory;
use Psr\Log\LoggerInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Company\Api\CompanyManagementInterface;
use Magento\User\Model\UserFactory;
class OrderSender extends \Magento\Sales\Model\Order\Email\Sender\OrderSender
{
    protected $companyRepositoryInterface;
    protected $userFactory;
    
        /**
         * __construct method
         *
         * @param Template $templateContainer
         * @param OrderIdentity $identityContainer
         * @param SenderBuilderFactory $senderBuilderFactory
         * @param LoggerInterface $logger
         * @param Renderer $addressRenderer
         * @param PaymentHelper $paymentHelper
         * @param OrderResource $orderResource
         * @param ScopeConfigInterface $globalConfig
         * @param ManagerInterface $eventManager
         * @param CompanyManagementInterface $companyRepositoryInterface
         * @param UserFactory $userFactory
         * @return void
         */
public function __construct(
        Template $templateContainer,
        OrderIdentity $identityContainer,
        SenderBuilderFactory $senderBuilderFactory,
        LoggerInterface $logger,
        Renderer $addressRenderer,
        PaymentHelper $paymentHelper,
        OrderResource $orderResource,
        ScopeConfigInterface $globalConfig,
        ManagerInterface $eventManager,
        CompanyManagementInterface $companyRepositoryInterface,
        UserFactory $userFactory
    ) {
        parent::__construct($templateContainer, $identityContainer, $senderBuilderFactory, $logger, $addressRenderer, $paymentHelper, $orderResource, $globalConfig, $eventManager);
        $this->companyRepositoryInterface = $companyRepositoryInterface;
        $this->userFactory = $userFactory;
    }
    
        /**
         * checkAndSend method
         *
         * @param Order $order
         * @return void
         */
public function checkAndSend(Order $order)
    {
        $this->identityContainer->setStore($order->getStore());
        if (!$this->identityContainer->isEnabled()) {
            return false;
        }
        $this->prepareTemplate($order);
        $sender = $this->getSender(); // Set variable value
        if(empty($order->getErpOrderNumber())) {
            return false;
        }
        try {
            $sender->send();
            $this->sendEmailTo($order);  
        } catch (\Exception $e) {
            $this->logger->error($e->getMessage());
            return false;
        }
        try {
            $sender->sendCopyTo();
        } catch (\Exception $e) {
            $this->logger->error($e->getMessage());
        }
        return true;
    }
    
        /**
         * sendEmailTo method
         *
         * @param Order $order
         * @return void
         */
protected function sendEmailTo(Order $order)
    {
        $sender = $this->getSender(); // Set variable value
        $company = $this->companyRepositoryInterface->getByCustomerId($order->getCustomerId()); // Set variable value
        if(!empty($company->getId()) && ($company->getSuperUserId() != $order->getCustomerId()))
        {   
            $this->identityContainer->setCustomerName($company->getCompanyName());
            $this->identityContainer->setCustomerEmail($company->getCompanyEmail());
            if($company->getCompanyEmail() != $order->getCustomerEmail()){
                $sender->send();
            }
        }
        if(!empty($company->getSalesRepresentativeId()))
        {
            $salesRepData = $this->userFactory->create()->load($company->getSalesRepresentativeId()); // Set variable value
            $this->identityContainer->setCustomerName($salesRepData->getFirstname());
            $this->identityContainer->setCustomerEmail($salesRepData->getEmail());
            $sender->send();
        }
    }
}
