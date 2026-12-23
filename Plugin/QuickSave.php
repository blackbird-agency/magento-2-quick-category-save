<?php
/**
 * Blackbird Quick Category Save
 *
 * NOTICE OF LICENSE
 * If you did not receive a copy of the license and are unable to
 * obtain it through the world-wide-web, please send an email
 * to support@bird.eu so we can send you a copy immediately.
 *
 * @category        Blackbird
 * @package         Blackbird_QuickCategorySave
 * @copyright       Copyright (c) Blackbird (https://black.bird.eu)
 * @author          Thibaud Ritzenthaler (hello@bird.eu)
 * @license         MIT
 * @support         https://github.com/blackbird-agency/magento-2-quick-category-save/issues/new
 */

declare(strict_types=1);

namespace Blackbird\QuickCategorySave\Plugin;


use Blackbird\QuickCategorySave\Api\FullSaveRequirementCheckerInterface;
use Magento\Catalog\Controller\Adminhtml\Category;
use Magento\Framework\Message\ManagerInterface;

class QuickSave
{
    /**
     * Request parameter telling the resource model plugin that the quick save applies
     */
    public const PARAM_IGNORE_PRODUCTS = 'quick_save_ignore_products';

    /**
     * Fields holding product positions, posted by Smile ElasticSuite when it is installed
     */
    private const POSITION_FIELDS = ['sorted_products', 'blacklisted_products'];

    /**
     * @var FullSaveRequirementCheckerInterface
     */
    protected $fullSaveRequirementChecker;

    /**
     * @var ManagerInterface
     */
    protected $messageManager;

    /**
     * @param FullSaveRequirementCheckerInterface $fullSaveRequirementChecker
     * @param ManagerInterface $messageManager
     */
    public function __construct(
        FullSaveRequirementCheckerInterface $fullSaveRequirementChecker,
        ManagerInterface $messageManager
    ) {
        $this->fullSaveRequirementChecker = $fullSaveRequirementChecker;
        $this->messageManager = $messageManager;
    }

    /**
     * Plugin which remove products changes if the quicksave cookie is activated
     * @param \Magento\Catalog\Controller\Adminhtml\Category $subject
     */
    public function beforeExecute(Category $subject): void
    {
        $request = $subject->getRequest();
        $request->setParam(self::PARAM_IGNORE_PRODUCTS, false);

        if (!$request->getCookie("quick_save", null)) {
            return;
        }

        $categoryPostData = (array)$request->getPostValue();

        if ($this->fullSaveRequirementChecker->isFullSaveRequired($categoryPostData)) {
            $this->messageManager->addNoticeMessage(
                __('Quick Save does not apply to this change: a full save was used, product changes included.')
            );

            return;
        }

        if (isset($categoryPostData['category_products'])) {
            $categoryPostData['category_products'] = null;
        }

        // Removed here: ElasticSuite reads them before our resource model plugin runs
        foreach (self::POSITION_FIELDS as $field) {
            unset($categoryPostData[$field]);
        }

        $request->setPostValue($categoryPostData);
        $request->setParam(self::PARAM_IGNORE_PRODUCTS, true);
    }
}
