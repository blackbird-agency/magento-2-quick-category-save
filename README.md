# Quick Category Save

[![License: MIT](https://img.shields.io/github/license/blackbird-agency/magento-2-quick-category-save.svg?style=flat-square)](./LICENSE)

- Store: <https://store.bird.eu/en/extension-quick-category-save-magento-2.html>
- Support: <https://support.bird.eu/> or <support@bird.eu>

Quick Category Save module create a new button in the category page which save all the configurations of a category without product update, preventing it to be offline for too much time.
The free source is available at the [GitHub repository](https://github.com/blackbird-agency/magento-2-quick-category-save)

Changes made to the products of the category are ignored by the Quick Save button: use the regular Save button to add, remove or sort products.

## Setup

### Get the package

**Zip Package:**

Unzip the package in app/code/Blackbird/QuickCategorySave, from the root of your Magento instance.

**Composer Package:**

```
composer require blackbird/quick-category-save
```

### Install the module

Go to your Magento root, then run the following Magento command:

```
php bin/magento setup:upgrade
```

**If you are in production mode, do not forget to recompile and redeploy the static resources, or to use the `--keep-generated` option.**

## Smile ElasticSuite compatibility

The module works with or without [Smile ElasticSuite](https://github.com/Smile-SA/elasticsuite). It does not require it: without ElasticSuite, the fields below do not exist and Quick Save behaves as described above.

With ElasticSuite, Quick Save also ignores the product positions and the blacklisted products posted by the category form. They stay as they are in the database, and ElasticSuite does not reindex the positioned products.

Some changes cannot be saved without updating the products of the category. The behavior of the Quick Save button depends on what was changed:

| Change made in the form | Save used | Why |
|---|---|---|
| Content, SEO, images, design… | Quick Save | The products are not affected. |
| Products, positions, blacklisted products | Quick Save, **these changes are ignored** | Use the regular Save button to save them. |
| Enable or disable the category, `Is Anchor` | Quick Save | Magento reindexes the category anyway. A full save would also reindex the positioned products. |
| Switch the category to virtual, or back | **Full save** | ElasticSuite has to update the products assigned to the category. |
| Use store positions, or go back to the default ones | **Full save** | The positions come from another scope: the previous ones are cleaned and the products reindexed. |

When Quick Save switches to a full save, **every change made in the form is saved, including products and positions**, and a notice tells the user about it in the back office.

## Support

- If you have any issue with this code, feel free to [open an issue](https://github.com/blackbird-agency/magento-2-quick-category-save/issues/new).
- If you want to contribute to this project, feel free to [create a pull request](https://github.com/blackbird-agency/magento-2-quick-category-save/compare).

## Contact

For further information, contact us:

- by email: support@bird.eu
- or by form: [https://support.bird.eu/](https://support.bird.eu/)

## Authors

- [**Thibaud Ritzenthaler**](https://github.com/thibaud-bird) - *Maintainer* -
- [**Blackbird Team**](https://github.com/blackbird-agency) - *Contributor* -

## License

This project is licensed under the MIT License - see the [LICENSE](./LICENSE) file for details.

***That's all folks !***


