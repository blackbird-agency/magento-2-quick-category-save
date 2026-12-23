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

namespace Blackbird\QuickCategorySave\Api;

interface FullSaveRequirementCheckerInterface
{
    /**
     * Attributes added by Smile ElasticSuite whose change implies updating the category products
     */
    public const ATTRIBUTES = ['is_virtual_category', 'use_store_positions'];

    /**
     * @param array $categoryPostData
     * @return bool
     */
    public function isFullSaveRequired(array $categoryPostData): bool;
}
