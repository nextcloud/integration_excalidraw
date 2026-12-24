# Excalidraw integration in Nextcloud

[Excalidraw](https://excalidraw.com/)

This integration app lets users create Excalidraw boards, share board links and open boards directly in Nextcloud.

> Note: Shared boards within iframe doesn't share state with the direct open board. This is a limitation on the Excalidraw side (https://github.com/excalidraw/excalidraw/issues/4308#issuecomment-2322861355).

## 🔧 Configuration

### Admin settings

You can set the target Excalidraw server address in the the "Connected accounts" admin settings section.

## Audit log

When the **admin_audit** app is enabled, the app writes these actions to the audit log. On Nextcloud 36 and later, the operation is in the `data.operation` field of the entry.

| Operation | Logged when |
|---|---|
| `integration_excalidraw.admin_config.updated` | An admin changed the Excalidraw admin settings. The names of the changed settings and the resulting Excalidraw base URL are logged. |

## 🛠️ State of maintenance

While there are some things that could be done to further improve this app, the app is currently maintained with **limited effort**. This means:

* The main functionality works for the majority of the use cases
* We will ensure that the app will continue to work like this for future releases and we will fix bugs that we classify as 'critical'
* We will not invest further development resources ourselves in advancing the app with new features
* We do review and enthusiastically welcome community PR's

We would be more than excited if you would like to collaborate with us. We will merge pull requests for new features and fixes. We also would love to welcome co-maintainers.

If you are a customer of Nextcloud and you have a strong business case for any development of this app, we will consider your wishes for our roadmap. Please contact your account manager to talk about the possibilities.
