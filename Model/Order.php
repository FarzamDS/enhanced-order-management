/**
 * Order.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\OrderManagement\Model;
class Order extends \Magento\Sales\Model\Order
{
    
        /**
         * getIncrementId method
         * @return void
         */
public function getIncrementId()
    {
        if ($this->getData('erp_order_number')){
            return $this->getData('erp_order_number');
        } else {
            return $this->getData('increment_id');
        }
    }
}
