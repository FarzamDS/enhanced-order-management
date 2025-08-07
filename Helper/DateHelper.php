/**
 * DateHelper.php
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
use Magento\Framework\Stdlib\DateTime\TimezoneInterface;

    /**
     * DateHelper class
     *
     * @extends AbstractHelper
     */
class DateHelper extends AbstractHelper
{
    protected $timezone;
    
        /**
         * __construct method
         *
         * @param Context           $context
         * @param TimezoneInterface $timezone
         * @return void
         */
public function __construct(
        Context           $context,
        TimezoneInterface $timezone
    )
    {
        parent::__construct($context);
        $this->timezone = $timezone;
    }
    
        /**
         * getFormattedDateFromString method
         *
         * @param $strDate
         * @return void
         */
public function getFormattedDateFromString($strDate)
    {
        if (!empty($strDate)) {
            return $this->timezone->date(new \DateTime($strDate))->format('F j, Y');
        }
        return "";
    }
    
        /**
         * getFormattedTimeFromString method
         *
         * @param $strDate
         * @return void
         */
public function getFormattedTimeFromString($strDate)
    {
        if (!empty($strDate)) {
            return $this->timezone->date(new \DateTime($strDate))->format('g:ia');
        }
        return "";
    }
}
