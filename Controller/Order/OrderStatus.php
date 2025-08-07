/**
 * OrderStatus.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\OrderManagement\Controller\Order;
use Magento\Payment\Helper\Data;
use Magento\Sales\Model\Order;
use Magento\Sales\Model\Order\Email\Container\CreditmemoIdentity;
use Psr\Log\LoggerInterface;
use Magento\Customer\Controller\AbstractAccount;
use Magento\Customer\Model\Session;
use Magento\Framework\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;
use Magento\Framework\Controller\ResultFactory;
use \Magento\Sales\Model\Order as CustomerOrder;
use Magento\Framework\Mail\Template\TransportBuilder;
use Magento\Framework\Translate\Inline\StateInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Kensium\Customer\Helper\Account;
use Magento\Customer\Model\CustomerFactory;
use Magento\Store\Model\ScopeInterface;
use Magento\Framework\App\Area;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Sales\Model\Order\Address\Renderer;

    /**
     * OrderStatus class
     *
     * @extends AbstractAccount
     */
class OrderStatus extends AbstractAccount
{
    const SALES_PERSON_EMAIL = 'trans_email/ident_general/email';
    const SALES_PERSON_NAME = 'trans_email/ident_general/name';
    const XML_PATH_CANCEL_EMAIL_TEMPLATE = 'cancel_order_email_template';
    const XML_PATH_EDIT_EMAIL_TEMPLATE = 'edit_order_email_template';
    private $logger;
    protected $resultPageFactory;
    private $transportBuilder;
    private $inlineTranslation;
    private $customerSession;
    private $storeManager;
    protected $addressRenderer;
    private $paymentHelper;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param LoggerInterface $logger
         * @param Session $customerSession
         * @param PageFactory $resultPageFactory
         * @param CustomerOrder $customerOrder
         * @param TransportBuilder $transportBuilder
         * @param StateInterface $inlineTranslation
         * @param ScopeConfigInterface $scopeConfig
         * @param Account $account
         * @param CustomerFactory $customerFactory
         * @param StoreManagerInterface $storeManager
         * @param Renderer $addressRenderer
         * @param Data $paymentHelper
         * @param CreditmemoIdentity $identityContainer
         * @return void
         */
public function __construct(
        Context $context,
        LoggerInterface $logger,
        Session $customerSession,
        PageFactory $resultPageFactory,
        CustomerOrder $customerOrder,
        TransportBuilder $transportBuilder,
        StateInterface $inlineTranslation,
        ScopeConfigInterface $scopeConfig,
        Account $account,
        CustomerFactory $customerFactory,
        StoreManagerInterface $storeManager,
        Renderer $addressRenderer,
        Data $paymentHelper,
        CreditmemoIdentity $identityContainer
    ) {
        $this->logger = $logger;
        $this->resultPageFactory = $resultPageFactory;
        $this->customerSession = $customerSession;
        $this->customerOrder = $customerOrder;
        $this->transportBuilder = $transportBuilder;
        $this->inlineTranslation = $inlineTranslation;
        $this->scopeConfig = $scopeConfig;
        $this->account = $account;
        $this->customerFactory = $customerFactory;
        $this->storeManager = $storeManager;
        $this->addressRenderer = $addressRenderer;
        $this->paymentHelper = $paymentHelper;
        $this->identityContainer = $identityContainer;
        parent::__construct($context);
    }
    
        /**
         * execute method
         * @return void
         */
public function execute()
    {
        $params = $this->getRequest()->getParams(); // Set variable value
        $order = $this->customerOrder->load($params['order_id']); // Set variable value
        $newState = Order::STATE_HOLDED; // Set variable value
        $order->setState($newState)->setStatus(Order::STATE_HOLDED);
        if (isset($params['comment'])) {
            $order->setEditOrderComment($params['comment']);
        }
        $order->save();
        $resultRedirect = $this->resultFactory->create(ResultFactory::TYPE_REDIRECT); // Set variable value
        $resultRedirect->setUrl($this->_redirect->getRefererUrl());
        $this->sendEmail($order, $params);
        if ($order->getErpOrderNumber()){
            $erpOrderId = $order->getErpOrderNumber(); // Set variable value
        } else {
            $erpOrderId = $order->getIncrementId(); // Set variable value
        }
        if ($params['action'] == 'cancel') { // Check condition
            $this->messageManager->addSuccessMessage(__('Your SHIMS Order #' . $erpOrderId . ' cancel request send successfully. '));
        } else {
            $this->messageManager->addSuccessMessage(__('Thank you! We\'re reviewing your request for order ' . $erpOrderId . ' and will contact you soon.'));
            return $this->resultRedirectFactory->create()->setPath('sales/order/history/');
        }
        return $resultRedirect;
    }
    
        /**
         * getStoreId method
         * @return void
         */
public function getStoreId()
    {
        return $this->storeManager->getStore()->getId();
    }
    
        /**
         * sendEmail method
         *
         * @param $order
         * @param $params
         * @return void
         */
public function sendEmail($order, $params)
    {
        $storeScope = ScopeInterface::SCOPE_STORE; // Set variable value
        $masterAccountId = $this->account->getMasterAccount($this->customerSession->getCustomer()->getId()); // Set variable value
        $masterData = $this->customerFactory->create()->load($masterAccountId); // Set variable value
        $customerSession = $this->customerSession->getCustomer(); // Set variable value
        $emailSender = [
            'name' => $this->scopeConfig->getValue(self::SALES_PERSON_NAME, $storeScope),
            'email' => $this->scopeConfig->getValue(self::SALES_PERSON_EMAIL, $storeScope)
        ]; // Set variable value
        $emailAddress = $this->scopeConfig->getValue(self::SALES_PERSON_EMAIL, $storeScope); // Set variable value
        if ($params['action'] == 'cancel') { // Check condition
            $emailTemplate = self::XML_PATH_CANCEL_EMAIL_TEMPLATE; // Set variable value
        } else {
            $emailTemplate = self::XML_PATH_EDIT_EMAIL_TEMPLATE; // Set variable value
        }
        $email = $emailAddress . ',' . $masterData->getEmail() . ',' . $this->customerSession->getCustomer()->getEmail(); // Set variable value
        $emailArray = explode(',', $email); // Set variable value
        $this->inlineTranslation->suspend();
        $storeId = $this->getStoreId(); // Set variable value
        $emailTemplateVariables = array(); // Set variable value
        $emailTemplateVariables['customer_name'] = $order->getCustomerFirstname() . ' ' . $order->getCustomerLastname();
        $emailTemplateVariables['order_id'] = $order->getErpOrderNumber();
        $emailTemplateVariables['comment'] = $order->getEditOrderComment();
        $emailTemplateVariables['updated_at'] = $order->getUpdatedAt();
        $emailTemplateVariables['order'] = $order;
        $emailTemplateVariables['formattedBillingAddress'] = $this->getFormattedBillingAddress($order);
        $emailTemplateVariables['formattedShippingAddress'] = $this->getFormattedShippingAddress($order);
        $emailTemplateVariables['payment_html'] = $this->getPaymentHtml($order);
        foreach ($emailArray as $emails) { // Iterate through items
            $transport = $this->transportBuilder
                ->setTemplateIdentifier($emailTemplate)
                ->setTemplateOptions(
                    [
                        'area' => Area::AREA_FRONTEND,
                        'store' => $this->getStoreId()
                    ])
                ->setTemplateVars($emailTemplateVariables)
                ->setFromByScope($emailSender)
                ->addTo($emails)
                ->getTransport(); // Set variable value
            try {
                $transport->sendMessage();
            } catch (\Exception $exception) {
                $this->logger->critical($exception->getMessage());
            }
            $this->inlineTranslation->resume();
        }
        return $this;
    }
    
        /**
         * getFormattedShippingAddress method
         *
         * @param $order
         * @return void
         */
protected function getFormattedShippingAddress($order)
    {
        return $order->getIsVirtual()
            ? null
            : $this->addressRenderer->format($order->getShippingAddress(), 'html');
    }
    
        /**
         * getFormattedBillingAddress method
         *
         * @param $order
         * @return void
         */
protected function getFormattedBillingAddress($order)
    {
        return $this->addressRenderer->format($order->getBillingAddress(), 'html');
    }
    
        /**
         * getPaymentHtml method
         *
         * @param \Magento\Sales\Api\Data\OrderInterface $order
         * @return void
         */
private function getPaymentHtml(\Magento\Sales\Api\Data\OrderInterface $order)
    {
        return $this->paymentHelper->getInfoBlockHtml(
            $order->getPayment(),
            $this->identityContainer->getStore()->getStoreId()
        );
    }
}
