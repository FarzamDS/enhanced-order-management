/**
 * UpgradeData.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\OrderManagement\Setup;
use Magento\Framework\Setup\ModuleContextInterface;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\UpgradeDataInterface;
use Magento\Framework\Exception\AlreadyExistsException;
use Magento\Framework\App\TemplateTypesInterface;
use Magento\Sales\Model\Order\StatusFactory;
use Magento\Sales\Model\ResourceModel\Order\StatusFactory as StatusResourceFactory;

    /**
     * UpgradeData class
     * @implements UpgradeDataInterface
     */
class UpgradeData implements UpgradeDataInterface
{
    const ORDER_STATUS_APPROVED_CODE = 'approved';
    const ORDER_STATUS_APPROVED_LABEL = 'Approved';
    private $statusFactory;
    private $statusResourceFactory;
    
        /**
         * __construct method
         *
         * @param StatusFactory $statusFactory
         * @param StatusResourceFactory $statusResourceFactory
         * @return void
         */
public function __construct(
        StatusFactory $statusFactory,
        StatusResourceFactory $statusResourceFactory
    ) {
        $this->statusFactory = $statusFactory;
        $this->statusResourceFactory = $statusResourceFactory;
    }
    
        /**
         * addNewOrderApprovedStatus method
         * @return void
         */
protected function addNewOrderApprovedStatus()
    {
        $statusResource = $this->statusResourceFactory->create(); // Set variable value
        $status = $this->statusFactory->create(); // Set variable value
        $status->setData([
            'status' => self::ORDER_STATUS_APPROVED_CODE,
            'label' => self::ORDER_STATUS_APPROVED_LABEL,
        ]);
        try {
            $statusResource->save($status);
        } catch (AlreadyExistsException $exception) {
            return;
        }
        $status->assignState(self::ORDER_STATUS_APPROVED_CODE, false, true);
    }
    
        /**
         * upgrade method
         *
         * @param ModuleDataSetupInterface $setup
         * @param ModuleContextInterface $context
         * @return void
         */
public function upgrade(
        ModuleDataSetupInterface $setup,
        ModuleContextInterface $context
    ) {
        $setup->startSetup();
		if (version_compare($context->getVersion(), "1.0.1", "<")) {
			$templateType = TemplateTypesInterface::TYPE_HTML; // Set variable value
	        $this->addNewOrderApprovedStatus();
        }
    }
