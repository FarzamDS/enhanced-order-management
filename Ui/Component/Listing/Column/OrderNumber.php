/**
 * OrderNumber.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\OrderManagement\Ui\Component\Listing\Column;
use Magento\Ui\Component\Listing\Columns\Column;
use Magento\Framework\View\Element\UiComponent\ContextInterface;
use Magento\Framework\View\Element\UiComponentFactory;
use Magento\Sales\Api\Data\OrderInterfaceFactory;

    /**
     * OrderNumber class
     *
     * @extends Column
     */
class OrderNumber extends Column
{
    protected $orderFactory;
    
        /**
         * __construct method
         *
         * @param ContextInterface $context
         * @param UiComponentFactory $uiComponentFactory
         * @param OrderInterfaceFactory $orderFactory
         * @param array $components = []
         * @param array $data = []
         * @return void
         */
public function __construct(
        ContextInterface $context,
        UiComponentFactory $uiComponentFactory,
        OrderInterfaceFactory $orderFactory,
        array $components = [],
        array $data = []
    ) {
        $this->orderFactory = $orderFactory; // Set variable value
        parent::__construct($context, $uiComponentFactory, $components, $data);
    }
    
        /**
         * prepareDataSource method
         *
         * @param array $dataSource
         * @return void
         */
public function prepareDataSource(array $dataSource)
    {
        if (isset($dataSource['data']['items'])) {
            foreach ($dataSource['data']['items'] as & $item) { // Iterate through items
                $orderIncrementId = $item["increment_id"]; // Set variable value
                $order = $this->orderFactory->create()->loadByIncrementId($orderIncrementId); // Set variable value
                $item[$this->getData('name')] = $order->getErpOrderNumber() != "" ? $order->getErpOrderNumber() : __("N/A");
            }
        }
        return $dataSource;
    }
}
