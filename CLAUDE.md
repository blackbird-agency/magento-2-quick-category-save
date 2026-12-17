# Blackbird extension

This repository is a Blackbird Magento 2 extension sold on https://store.bird.eu/.

- `docs/` is the online documentation of the extension: on each push to `master`, the
  extensions-cicd pipeline publishes `docs/` and `changelog.md` to the store as is.
- Any change visible to a merchant or a developer (admin configuration, menus, grids, forms,
  frontend, CLI, GraphQL, cron, emails, import formats, requirements, removed features) updates
  `docs/` in the same commit: use the `extensions-update-doc` skill of the `magento-extensions`
  plugin before the change is committed.
- If that skill is not available, ask the developer to install the plugin from the Synolia
  marketplace: `/plugin install magento-extensions@synolia`.
- Support: https://support.bird.eu/ or support@bird.eu.
