/**
 * UrlHelper.php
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
use Magento\Backend\Model\UrlInterface;
use Magento\Catalog\Model\Product\Url as FrontendUrlInterface;

    /**
     * UrlHelper class
     *
     * @extends AbstractHelper
     */
class UrlHelper extends AbstractHelper
{
    protected $urlBuilder;
    protected $frontUrlModel;
    
        /**
         * __construct method
         *
         * @param Context      $context
         * @param UrlInterface $urlBuilder
         * @param FrontendUrlInterface $frontUrlModel
         * @return void
         */
public function __construct(
        Context      $context,
        UrlInterface $urlBuilder,
        FrontendUrlInterface $frontUrlModel
    )
    {
        parent::__construct($context);
        $this->urlBuilder = $urlBuilder;
        $this->frontUrlModel = $frontUrlModel;
    }
    
        /**
         * getAdminOrderUrlFromOrder method
         *
         * @param $order
         * @return void
         */
public function getAdminOrderUrlFromOrder($order)
    {
        try {
            $url = $this->urlBuilder->getUrl(
                'sales/order/view',
                ['order_id' => $order->getId(), '_current' => true]
            ); // Set variable value
            return $url;
        } catch (\Magento\Framework\Exception\NoSuchEntityException $e) {
            return "";
        }
    }
    
        /**
         * getAdminCustomerUrlFromCustomer method
         *
         * @param $customer
         * @return void
         */
public function getAdminCustomerUrlFromCustomer($customer)
    {
        try {
            $url = $this->urlBuilder->getUrl(
                'customer/index/edit',
                ['id' => $customer->getId(), '_current' => true]
            ); // Set variable value
            return $url;
        } catch (\Magento\Framework\Exception\NoSuchEntityException $e) {
            return "";
        }
    }
    
        /**
         * getAdminCompanyUrlFromCustomer method
         *
         * @param $company
         * @return void
         */
public function getAdminCompanyUrlFromCustomer($company)
    {
        try {
            $url = $this->urlBuilder->getUrl(
                'company/index/edit',
                ['id' => $company->getId(), '_current' => true]
            ); // Set variable value
            return $url;
        } catch (\Magento\Framework\Exception\NoSuchEntityException $e) {
            return "";
        }
    }
    
        /**
         * getAdminProductUrlFromProduct method
         *
         * @param $product
         * @return void
         */
public function getAdminProductUrlFromProduct($product)
    {
        try {
            $url = $this->urlBuilder->getUrl(
                'product/index/edit',
                ['id' => $product->getId(), '_current' => true]
            ); // Set variable value
            return $url;
        } catch (\Magento\Framework\Exception\NoSuchEntityException $e) {
            return "";
        }
    }
    
        /**
         * getFrontendProductViewUrl method
         *
         * @param $product
         * @return void
         */
public function getFrontendProductViewUrl($product)
    {
         return $this->frontUrlModel->getUrl($product);
    }
}
