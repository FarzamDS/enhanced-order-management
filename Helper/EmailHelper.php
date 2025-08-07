/**
 * EmailHelper.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\OrderManagement\Helper;
use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Magento\Store\Model\ScopeInterface;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Framework\Mail\Template\TransportBuilder;
use Magento\Framework\App\Area;

    /**
     * EmailHelper class
     *
     * @extends AbstractHelper
     */
class EmailHelper extends AbstractHelper
{
    const SHIMS_SYNC_ORDER_REMOVE_RECEIPENT = "shimssyncorderremove/general/shims_sync_order_removed_emails_to";
    const SHIMS_SYNC_ORDER_REMOVE_EMAIL_TEMPLATE = "shimssyncorderremove/general/email_template";
    protected $storeManager;
    protected $transportBuilder;
    
        /**
         * __construct method
         *
         * @param Context               $context
         * @param StoreManagerInterface $storeManager
         * @param TransportBuilder      $transportBuilder
         * @return void
         */
public function __construct(
        Context               $context,
        StoreManagerInterface $storeManager,
        TransportBuilder      $transportBuilder
    )
    {
        parent::__construct($context);
        $this->storeManager = $storeManager;
        $this->transportBuilder = $transportBuilder;
    }
    
        /**
         * sendEmail method
         *
         * @param $emailData
         * @return void
         */
public function sendEmail($emailData)
    {
        $storeScope = ScopeInterface::SCOPE_STORE; // Set variable value
        $emailSender = [
            'name' => "Shop",
            'email' => "info@shop.com"
        ]; // Set variable value
        $receipents = $this->scopeConfig->getValue(self::SHIMS_SYNC_ORDER_REMOVE_RECEIPENT, $storeScope); // Set variable value
        if (!$receipents) { // Check condition
            return;
        }
        $receipentsArray = explode(',', $receipents); // Set variable value
        $emailTemplate = $this->scopeConfig->getValue(self::SHIMS_SYNC_ORDER_REMOVE_EMAIL_TEMPLATE, $storeScope); // Set variable value
        try {
            foreach ($receipentsArray as $email) { // Iterate through items
                $transport = $this->transportBuilder
                    ->setTemplateIdentifier($emailTemplate)
                    ->setTemplateOptions(
                        [
                            'area' => Area::AREA_FRONTEND,
                            'store' => $this->getStoreId()
                        ])
                    ->setTemplateVars($emailData)
                    ->setFromByScope($emailSender)
                    ->addTo(trim($email))
                    ->getTransport(); // Set variable value
                $transport->sendMessage();
            }
        } catch (\Exception $exception) {
            $exception->getMessage();
        }
        return $this;
    }
    
        /**
         * getStoreId method
         * @return void
         */
public function getStoreId()
    {
        return $this->storeManager->getStore()->getId();
    }
}
