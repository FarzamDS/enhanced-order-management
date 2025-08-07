/**
 * CustomerHelper.php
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
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Customer\Model\CustomerFactory;
use Magento\Company\Api\CompanyManagementInterface;

    /**
     * CustomerHelper class
     *
     * @extends AbstractHelper
     */
class CustomerHelper extends AbstractHelper
{
    protected $customerRepositoryInterface;
    protected $customerFactory;
    protected $companyManagementInterface;
    
        /**
         * __construct method
         *
         * @param Context                     $context
         * @param CustomerRepositoryInterface $customerRepositoryInterface
         * @param CustomerFactory             $customerFactory
         * @param CompanyManagementInterface  $companyManagementInterface
         * @return void
         */
public function __construct(
        Context                     $context,
        CustomerRepositoryInterface $customerRepositoryInterface,
        CustomerFactory             $customerFactory,
        CompanyManagementInterface  $companyManagementInterface
    )
    {
        parent::__construct($context);
        $this->customerRepositoryInterface = $customerRepositoryInterface;
        $this->customerFactory = $customerFactory;
        $this->companyManagementInterface = $companyManagementInterface;
    }
    
        /**
         * getCustomerById method
         *
         * @param $id
         * @return void
         */
public function getCustomerById($id)
    {
        try {
            $customerDataModel = $this->customerRepositoryInterface->getById($id); // Set variable value
            return $this->customerFactory->create()->load($customerDataModel->getId());
        } catch (\Exception $e) {
        }
        return null;
    }
    
        /**
         * getCompanyFromCustomerId method
         *
         * @param $customerId
         * @return void
         */
public function getCompanyFromCustomerId($customerId)
    {
        try {
            return $this->companyManagementInterface->getByCustomerId($customerId);
        } catch (\Exception $e) {
        }
        return null;
    }
}
