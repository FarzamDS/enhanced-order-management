/**
 * Data.php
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

    /**
     * Data class
     *
     * @extends AbstractHelper
     */
class Data extends AbstractHelper
{
    public $orderRepository;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param \Magento\Customer\Model\Customer $customer
         * @param \Magento\Company\Api\CompanyManagementInterface $companyRepository
         * @param \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig
         * @return void
         */
public function __construct(
        Context $context,
    	\Magento\Customer\Model\Customer $customer,
		\Magento\Company\Api\CompanyManagementInterface $companyRepository,
        \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig
    ) {
        $this->customer = $customer;
		$this->companyRepository = $companyRepository;
        $this->scopeConfig = $scopeConfig;
        parent::__construct($context);
    }
    
        /**
         * getEnableordisable method
         * @return void
         */
public function getEnableordisable()
    {
        return  $this->scopeConfig->getValue('orderupdaterequest/orderupdate/enabledisable');
    }
    
        /**
         * getCustomerData method
         *
         * @param $customerId
         * @return void
         */
public function getCustomerData($customerId)
    {
		$customer = $this->customer->load($customerId); // Set variable value
        return $customer;
    }
    
        /**
         * getCustomerCompany method
         *
         * @param $companyId
         * @return void
         */
public function getCustomerCompany($companyId)
    {
        $company = $this->companyRepository->getByCustomerId($companyId); // Set variable value
        return $company;
    }
}
