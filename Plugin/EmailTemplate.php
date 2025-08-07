/**
 * EmailTemplate.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\OrderManagement\Plugin;

    /**
     * EmailTemplate class
     */
class EmailTemplate 
{
    
        /**
         * beforeBeforeSave method
         *
         * @param \Magento\Email\Model\Template $subject
         * @return void
         */
public function beforeBeforeSave(\Magento\Email\Model\Template $subject)
    {
    	$subject->setData('is_legacy', 1);
        return [];
    }
}
