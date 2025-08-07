/**
 * OrderRemove.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\OrderManagement\Model;
use DS\OrderManagement\Api\OrderRemoveInterface;
use Magento\Sales\Api\OrderRepositoryInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Sales\Model\Order;
use Magento\Sales\Model\Order\Status\HistoryFactory;
use DS\OrderManagement\Helper\EmailHelper;
use DS\OrderManagement\Helper\CustomerHelper;
use DS\OrderManagement\Helper\UrlHelper;
use Magento\Framework\Api\SearchCriteriaBuilder;
use DS\OrderManagement\Helper\DateHelper;

    /**
     * OrderRemove class
     * @implements OrderRemoveInterface
     */
class OrderRemove implements OrderRemoveInterface
{
    const ORDER_STATUS_HOLD = "holded";
    const ORDER_STATUS_HOLD_COMMENT = "Order status changed to hold via SHIMS.";
    protected $orderRepository;
    protected $historyFactory;
    protected $kensiumSalesOrderEmailHelper;
    protected $kensiumSalesOrderCustomerHelper;
    protected $urlHelper;
    protected $searchCriteriaBuilder;
    protected $dateHelper;
    
        /**
         * __construct method
         *
         * @param OrderRepositoryInterface $orderRepository
         * @param HistoryFactory           $historyFactory
         * @param EmailHelper              $kensiumSalesOrderEmailHelper
         * @param CustomerHelper           $kensiumSalesOrderCustomerHelper
         * @param UrlHelper                $urlHelper
         * @param SearchCriteriaBuilder    $searchCriteriaBuilder
         * @param DateHelper               $dateHelper
         * @return void
         */
public function __construct(
        OrderRepositoryInterface $orderRepository,
        HistoryFactory           $historyFactory,
        EmailHelper              $kensiumSalesOrderEmailHelper,
        CustomerHelper           $kensiumSalesOrderCustomerHelper,
        UrlHelper                $urlHelper,
        SearchCriteriaBuilder    $searchCriteriaBuilder,
        DateHelper               $dateHelper
    )
    {
        $this->orderRepository = $orderRepository;
        $this->historyFactory = $historyFactory;
        $this->kensiumSalesOrderEmailHelper = $kensiumSalesOrderEmailHelper;
        $this->kensiumSalesOrderCustomerHelper = $kensiumSalesOrderCustomerHelper;
        $this->urlHelper = $urlHelper;
        $this->searchCriteriaBuilder = $searchCriteriaBuilder;
        $this->dateHelper = $dateHelper;
    }
    
        /**
         * remove method
         *
         * @param $shimsOrderId = null
         * @param $magentoOrderId = null
         * @return void
         */
public function remove($shimsOrderId = null, $magentoOrderId = null)
    {
        if (!$shimsOrderId && !$magentoOrderId) { // Check condition
            throw new \Exception("Please provide 'magentoOrderId' or 'shimsOrderId'"); // Set variable value
        }
        try {
            $order = null; // Set variable value
            if ($magentoOrderId) { // Check condition
                $order = $this->orderRepository->get($magentoOrderId); // Set variable value
            }
            if (!$order && $shimsOrderId) { // Check condition
                $searchCriteria = $this->getSearchCriteriaWithShimsOrderIdFilter($shimsOrderId); // Set variable value
                $ordersList = $this->orderRepository->getList($searchCriteria); // Set variable value
                if ($ordersList->getSize()) {
                    $order = $ordersList->getFirstItem(); // Set variable value
                }
            }
            if ($order->getEntityId()) {
               if ($order->getStatus() == self::ORDER_STATUS_HOLD) {
                   throw new \Exception(__("Order already marked as hold."));
               }
                $history = $this->historyFactory->create()
                    ->setStatus(self::ORDER_STATUS_HOLD)
                    ->setEntityName(Order::ENTITY)
                    ->setComment(__(self::ORDER_STATUS_HOLD_COMMENT)); // Set variable value
                $order->addStatusHistory($history);
                $this->orderRepository->save($order);
                $customer = $this->kensiumSalesOrderCustomerHelper->getCustomerById($order->getCustomerId()); // Set variable value
                $company = $this->kensiumSalesOrderCustomerHelper->getCompanyFromCustomerId($customer->getId()); // Set variable value
                $emailData = [
                    "shims_order_id" => $order->getErpOrderNumber(),
                    "shims_customer_id" => $customer->getCustomerErpNumber(),
                    "order_link" => $this->urlHelper->getAdminOrderUrlFromOrder($order),
                    "order_id" => $order->getId(),
                    "order_date" => $this->dateHelper->getFormattedDateFromString($order->getCreatedAt()),
                    "order_time" => $this->dateHelper->getFormattedTimeFromString($order->getCreatedAt()),
                    "customer_link" => $this->urlHelper->getAdminCustomerUrlFromCustomer($customer),
                    "customer_id" => $customer->getId(),
                    "customer_name" => $customer->getFirstname() . " " . $customer->getLastname(),
                    "company_link" => $this->urlHelper->getAdminCompanyUrlFromCustomer($company),
                    "company_id" => $company->getId(),
                    "company_name" => $company->getCompanyName()
                ]; // Set variable value
                $this->kensiumSalesOrderEmailHelper->sendEmail($emailData);
                return true;
            }
            throw new NoSuchEntityException(__('Order does not exist.'));
        } catch (NoSuchEntityException $e) {
            throw new LocalizedException(__($e->getMessage()));
        } catch (\Exception $e) {
            throw new LocalizedException(__($e->getMessage()));
        }
    }
    
        /**
         * getSearchCriteriaWithShimsOrderIdFilter method
         *
         * @param $shimsOrderId
         * @return void
         */
public function getSearchCriteriaWithShimsOrderIdFilter($shimsOrderId)
    {
        return $this->searchCriteriaBuilder
            ->addFilter("erp_order_number", $shimsOrderId, "eq")
            ->create();
    }
}
