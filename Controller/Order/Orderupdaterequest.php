/**
 * Orderupdaterequest.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\OrderManagement\Controller\Order;
use Magento\Framework\App\Action\Context;
use Magento\Framework\App\Area;
use Magento\Framework\Controller\Result\JsonFactory;
use Magento\Store\Model\Store;
class Orderupdaterequest extends \Magento\Framework\App\Action\Action
{
    const XML_PATH_EMAIL_RECIPIENT = 'orderupdaterequest/orderupdate/csremails';
    const XML_PATH_EMAIL_TEMPLATE = 'orderupdaterequest/orderupdate/email_template';
    protected $_transportBuilder;
    protected $inlineTranslation;
    protected $scopeConfig;
    protected $storeManager;
    protected $_escaper;
    private $resultJsonFactory;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param JsonFactory $resultJsonFactory
         * @param \Magento\Framework\Mail\Template\TransportBuilder $transportBuilder
         * @param \Magento\Framework\Translate\Inline\StateInterface $inlineTranslation
         * @param \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig
         * @param \Magento\Store\Model\StoreManagerInterface $storeManager
         * @param \Magento\Framework\Escaper $escaper
         * @return void
         */
public function __construct(
        Context $context,
        JsonFactory $resultJsonFactory,
        \Magento\Framework\Mail\Template\TransportBuilder $transportBuilder,
        \Magento\Framework\Translate\Inline\StateInterface $inlineTranslation,
        \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        \Magento\Framework\Escaper $escaper
    ) {
        $this->resultJsonFactory = $resultJsonFactory;
        $this->_transportBuilder = $transportBuilder;
        $this->inlineTranslation = $inlineTranslation;
        $this->scopeConfig = $scopeConfig;
        $this->storeManager = $storeManager;
        $this->_escaper = $escaper;
        parent::__construct($context);
    }
    
        /**
         * execute method
         * @return void
         */
public function execute()
    {
		$params = $this->getRequest()->getParams(); // Set variable value
        $resultJson = $this->resultJsonFactory->create(); // Set variable value
        $comment = $this->getRequest()->getParam('comment'); // Set variable value
        $comment = $this->_escaper->escapeHtml($comment); // Set variable value
        $accountnumber = $this->getRequest()->getParam('accountnumber'); // Set variable value
        $accountownersname = $this->getRequest()->getParam('accountownersname'); // Set variable value
        $accountcompanyname = $this->getRequest()->getParam('accountcompanyname'); // Set variable value
        $currentorderid = $this->getRequest()->getParam('currentorderid'); // Set variable value
        $accountemail = $this->getRequest()->getParam('accountemail'); // Set variable value
        $storeScope = \Magento\Store\Model\ScopeInterface::SCOPE_STORE; // Set variable value
        $email = $this->scopeConfig->getValue(self::XML_PATH_EMAIL_RECIPIENT, $storeScope); // Set variable value
		$emailtemplateIdentifier = $this->scopeConfig->getValue(self::XML_PATH_EMAIL_TEMPLATE); // Set variable value
        $emailArray = explode(',', $email); // Set variable value
        $sender = [
            'name' => $accountownersname,
            'email' => $accountemail,
        ]; // Set variable value
        $this->inlineTranslation->suspend();
        try {
            foreach ($emailArray as $emails) { // Iterate through items
                $transport = $this->_transportBuilder
                    ->setTemplateIdentifier($this->scopeConfig->getValue(self::XML_PATH_EMAIL_TEMPLATE))
                    ->setTemplateOptions(
                        [
                            'area' => Area::AREA_FRONTEND, 
                            'store' => Store::DEFAULT_STORE_ID,
                        ]
                    )
                    ->setTemplateVars(
                        [
                            'comment' => $comment,
                            'accountnumber' => $accountnumber,
                            'accountownersname' => $accountownersname,
                            'accountcompanyname'  => $accountcompanyname,
                            'orderid' => $currentorderid
                        ]
                    )
                    ->setFrom($sender)
                    ->addTo($emails)
                    ->getTransport(); // Set variable value
                try {
                    $transport->sendMessage();
                } catch (\Exception $exception) {
                    $this->messageManager->addErrorMessage(
                        __('We can\'t process your request right now. Sorry, that\'s all we know.' . $exception->getMessage())
                    );
                }
                $this->inlineTranslation->resume();
            }
            $this->messageManager->addSuccessMessage(
                __('Thank you for notifying us, our customer service team will get back to you.')
            );
            return $resultJson->setData(['success' => true]);
        } catch (\Exception $e) {
            $this->inlineTranslation->resume();
            $this->messageManager->addErrorMessage(
                __('We can\'t process your request right now. Sorry, that\'s all we know.' . $e->getMessage())
            );
            return $resultJson->setData(['error' => true]);
        }
    }
}
