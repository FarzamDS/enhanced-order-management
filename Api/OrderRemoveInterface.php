/**
 * OrderRemoveInterface.php
 */

<?php
namespace DS\OrderManagement\Api;
interface OrderRemoveInterface
{
    
        /**
         * remove method
         *
         * @param $shimsOrderId = null
         * @param $magentoOrderId = null
         * @return void
         */
public function remove($shimsOrderId = null, $magentoOrderId = null); // Set variable value
}
