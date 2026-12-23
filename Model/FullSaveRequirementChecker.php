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

namespace Blackbird\QuickCategorySave\Model;

use Blackbird\QuickCategorySave\Api\FullSaveRequirementCheckerInterface;
use Magento\Catalog\Model\ResourceModel\Category as CategoryResource;
use Magento\Store\Model\Store;

class FullSaveRequirementChecker implements FullSaveRequirementCheckerInterface
{
    /**
     * @var CategoryResource
     */
    protected $categoryResource;

    /**
     * @param CategoryResource $categoryResource
     */
    public function __construct(
        CategoryResource $categoryResource
    ) {
        $this->categoryResource = $categoryResource;
    }

    /**
     * @inheritDoc
     */
    public function isFullSaveRequired(array $categoryPostData): bool
    {
        $categoryId = (int)($categoryPostData['entity_id'] ?? 0);

        if (!$categoryId) {
            return false;
        }

        foreach (self::ATTRIBUTES as $attributeCode) {
            if ($this->hasChanged($categoryId, $attributeCode, $categoryPostData)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param int $categoryId
     * @param string $attributeCode
     * @param array $categoryPostData
     * @return bool
     */
    protected function hasChanged(int $categoryId, string $attributeCode, array $categoryPostData): bool
    {
        $useDefault = $this->toBool($categoryPostData['use_default'][$attributeCode] ?? false);

        if (!$useDefault && !isset($categoryPostData[$attributeCode])) {
            return false;
        }

        if (!$this->categoryResource->getAttribute($attributeCode)) {
            return false;
        }

        $storeId = (int)($categoryPostData['store_id'] ?? Store::DEFAULT_STORE_ID);
        $newValue = $useDefault
            ? $this->getStoredValue($categoryId, $attributeCode, Store::DEFAULT_STORE_ID)
            : $this->toBool($categoryPostData[$attributeCode]);

        return $newValue !== $this->getStoredValue($categoryId, $attributeCode, $storeId);
    }

    /**
     * @param int $categoryId
     * @param string $attributeCode
     * @param int $storeId
     * @return bool
     */
    protected function getStoredValue(int $categoryId, string $attributeCode, int $storeId): bool
    {
        return $this->toBool($this->categoryResource->getAttributeRawValue($categoryId, $attributeCode, $storeId));
    }

    /**
     * @param mixed $value
     * @return bool
     */
    protected function toBool($value): bool
    {
        return is_scalar($value) && filter_var($value, FILTER_VALIDATE_BOOLEAN);
    }
}
