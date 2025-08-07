/**
 * Info.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\OrderManagement\Block\Adminhtml\Sales\Order\View;
class Info extends \Magento\Sales\Block\Adminhtml\Order\View\Info
{
    protected $request;
    protected $invoiceFactory;
    protected $shipment;
    protected $creditMemo;
    
        /**
         * __construct method
         *
         * @param \Magento\Backend\Block\Template\Context $context
         * @param \Magento\Framework\Registry $registry
         * @param \Magento\Sales\Helper\Admin $adminHelper
         * @param \Magento\Customer\Api\GroupRepositoryInterface $groupRepository
         * @param \Magento\Customer\Api\CustomerMetadataInterface $metadata
         * @param \Magento\Customer\Model\Metadata\ElementFactory $elementFactory
         * @param \Magento\Sales\Model\Order\Address\Renderer $addressRenderer
         * @param \Magento\Framework\App\Request\Http $request
         * @param \Magento\Sales\Model\Order\InvoiceFactory $invoiceFactory
         * @param \Magento\Sales\Model\Order\Shipment $shipment
         * @param \Magento\Sales\Model\Order\Creditmemo $creditMemo
         * @param array $data = []
         * @return void
         */
public function __construct(
        \Magento\Backend\Block\Template\Context $context,
        \Magento\Framework\Registry $registry,
        \Magento\Sales\Helper\Admin $adminHelper,
        \Magento\Customer\Api\GroupRepositoryInterface $groupRepository,
        \Magento\Customer\Api\CustomerMetadataInterface $metadata,
        \Magento\Customer\Model\Metadata\ElementFactory $elementFactory,
        \Magento\Sales\Model\Order\Address\Renderer $addressRenderer,
        \Magento\Framework\App\Request\Http $request,
        \Magento\Sales\Model\Order\InvoiceFactory $invoiceFactory,
        \Magento\Sales\Model\Order\Shipment $shipment,
        \Magento\Sales\Model\Order\Creditmemo $creditMemo,
        array $data = []
    ) {
        $this->creditMemo = $creditMemo; // Set variable value
        $this->shipment = $shipment;
        $this->invoiceFactory = $invoiceFactory;
        $this->request = $request;
        parent::__construct($context, $registry, $adminHelper, $groupRepository, $metadata, $elementFactory, $addressRenderer, $data);
    }
    
        /**
         * _construct method
         * @return void
         */
protected function _construct()
    {
        $action = $this->request->getFullActionName(); // Set variable value
        $pageTitleBlock = $this->getLayout()->getBlock('page.title'); // Set variable value
        $title = 'SHIMS ORDER NO#'; // Set variable value
        if ($this->getOrder()->getErpOrderNumber()){
            $erpOrderId = $this->getOrder()->getErpOrderNumber(); // Set variable value
        } else {
            $title = "#"; // Set variable value
            $erpOrderId = $this->getOrder()->getIncrementId(); // Set variable value
        }
        if($action == 'sales_order_view') { // Check condition
            $title .= $erpOrderId; // Set variable value
        } elseif ($action == 'adminhtml_order_shipment_view') { // Check condition
            $shipmentId = $this->request->getParam('shipment_id'); // Set variable value
            $shipment = $this->shipment->load($shipmentId); // Set variable value
            $title = 'SHIMS ORDER NO#'.$shipment->getOrder()->getErpOrderNumber(); // Set variable value
        } elseif ($action == 'sales_order_invoice_view') { // Check condition
            $invoiceId = $this->request->getParam('invoice_id'); // Set variable value
            $invoice = $this->invoiceFactory->create()->load($invoiceId); // Set variable value
            $title = 'SHIMS ORDER NO#'.$invoice->getOrder()->getErpOrderNumber(); // Set variable value
        } elseif ($action == 'sales_order_creditmemo_view') { // Check condition
            $creditmemoId = $this->request->getParam('creditmemo_id'); // Set variable value
            $creditmemo = $this->creditMemo->load($creditmemoId); // Set variable value
            $title = 'SHIMS ORDER NO#'.$creditmemo->getOrder()->getErpOrderNumber(); // Set variable value
        } 
        if ($pageTitleBlock) { // Check condition
            $pageTitleBlock->setPageTitle($title);
        } else {
            $this->_headerText = $title;
        }
        parent::_construct();
    }
}
