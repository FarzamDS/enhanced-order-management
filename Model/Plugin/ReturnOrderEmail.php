/**
 * ReturnOrderEmail.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\OrderManagement\Model\Plugin;
use Magento\Rma\Model\Config;
use Kensium\Customer\Helper\Account;
use Magento\Customer\Model\CustomerFactory;
use Magento\Customer\Model\Session as CustomerSession;

    /**
     * ReturnOrderEmail class
     */
class ReturnOrderEmail
{
    private $account;
    private $customerFactory;
    private $customerSession;
    
        /**
         * __construct method
         *
         * @param Account $account
         * @param CustomerFactory $customerFactory
         * @param CustomerSession $customerSession
         * @return void
         */
public function __construct(
        Account $account,
        CustomerFactory $customerFactory,
        CustomerSession $customerSession
    ) {
        $this->account = $account;
        $this->customerFactory = $customerFactory;
        $this->customerSession = $customerSession;
    }
    
        /**
         * afterGetCopyTo method
         *
         * @param Config $subject
         * @param $result
         * @param $path = ''
         * @param $store = null
         * @return void
         */
public function afterGetCopyTo(Config $subject, $result, $path = '', $store = null)
    {
        $masterData = $this->getMasterData(); // Set variable value
        if($result) { // Check condition
            array_push($result, $masterData->getEmail());
            return $result;
        }
        return [$masterData->getEmail()];
    }
    
        /**
         * getMasterData method
         * @return void
         */
public function getMasterData()
    {
        $masterAccountId= $this->account->getMasterAccount($this->customerSession->getCustomer()->getId()); // Set variable value
        $masterData = $this->customerFactory->create()->load($masterAccountId); // Set variable value
        return $masterData;
    }
}
