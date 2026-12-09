UPGRADE 4.x
===========

UPGRADE FROM 4.46 to 4.47
=========================

## Sorting through the request is limited to the list fields

`filter[_sort_by]` from the request (or from the persisted filters) is only used if it is a field of the
list or the default sort field from `configureDefaultSortValues()`. Other values are ignored, because
sorting by a field that is not shown reveals the order of its values. If you link to a list sorted by
another field, add it to the list or set the sort value in `configureFilterParameters()`.

UPGRADE FROM 4.45 to 4.46
=========================

## Permission checks in the helper actions

The helper actions behind the admin widgets now check permissions:

- `sonata_admin_retrieve_form_element` and `sonata_admin_append_form_element` need the `create`
  permission of the admin without an `objectId`, and the `edit` permission on the object otherwise,
  like the form they belong to.
- `sonata_admin_short_object_information` needs the `show` or `edit` permission on the object, or the
  `list` permission of the admin. Sub requests, which the model list and association widgets use to
  render the description of their value, are not checked. Users who may only create objects in the
  admin of the model list field get the id instead of the description after creating an item in the
  modal, until the form is reloaded.

Passing no `RequestStack` to `GetShortObjectDescriptionAction` is deprecated. Without it, no permission
is checked, like before.

## Deprecated relying on the implicit noop security handler

Not setting `sonata_admin.security.handler` is deprecated. It still falls back to
`sonata.admin.security.handler.noop`, which grants every admin action to everybody passing the
firewall, but the default value will change to `sonata.admin.security.handler.role` in 5.0.

Set the option explicitly, also if you want to keep the current behavior:

```yaml
# config/packages/sonata_admin.yaml
sonata_admin:
    security:
        handler: sonata.admin.security.handler.noop
```

UPGRADE FROM 4.41 to 4.42
=========================

## Optional Symfony ACL integration

Before 4.42.0 the `symfony/security-acl` package was a hard dependency even if no ACL features were used.
Starting with 4.42.0 the dependency is now optional and users who are using ACL features should not be impacted as they
also need to have `symfony/acl-bundle` installed anyway (which requires `symfony/security-acl`).

In case `symfony/security-acl` is not installed we are now also skipping registration of some ACL related services.

UPGRADE FROM 4.18 to 4.19
=========================

## Form errors retrieved via ajax calls

This change will most likely not affect you since normally the admin is not used
directly as an api for create or edit objects.

Previously ajax form errors that happen on creation / edit of an admin object
were outputted as a custom json that didn't had the information about which field
had the error. This was a problem because the form was not able to highlight the
field with the error.

Now the ajax form errors are outputted with the standard Symfony json format for
validation errors.

To be able to output errors with that new format, you will also need to have
`symfony/serializer` installed.

Before:

```json
    {
        "result":"error",
        "errors": [
            "Form error message"
        ]
    }
```

After:

```json
    {
        "type":"https://symfony.com/errors/validation",
        "title":"Validation Failed",
        "detail":"name: Form error message",
        "violations": [
            {
                "propertyPath":"name",
                "title":"Form error message",
                "parameters":[]
            }
        ]
    }
```

## BCLabelTranslatorStrategy

The BCLabelTranslatorStrategy is deprecated. Please use another label translator strategy or
implements your own directly in your project.

UPGRADE FROM 4.13 to 4.14
=========================

## FilterInterface

Not implementing `getFormOptions()` is deprecated, it will replace the `getRenderSettings()`
in next major. If you have an implementation this way:
```php
public function getRenderSettings(): array
{
    return [DefaultType::class, [
        'operator_type' => $this->getOption('operator_type'),
        'operator_options' => $this->getOption('operator_options'),
        'field_type' => $this->getFieldType(),
        'field_options' => $this->getFieldOptions(),
        'label' => $this->getLabel(),
    ]];
}
```
You can implement the `getFormOptions()` method this way:
```php
public function getFormOptions(): array
{
    return [
        'operator_type' => $this->getOption('operator_type'),
        'operator_options' => $this->getOption('operator_options'),
        'field_type' => $this->getFieldType(),
        'field_options' => $this->getFieldOptions(),
        'label' => $this->getLabel(),
    ];
}
```

UPGRADE FROM 4.12.0 to 4.13.0
=============================

## Batch action is relevant

Deprecate `batchAction%sIsRelevant` hook. You must handle the specific logic in your
batch action controller directly.

UPGRADE FROM 4.11.1 to 4.12.0
=============================

## Datetime picker assets

Datetime picker assets were moved from SonataAdminBundle to form-extensions.
Normally this should not affect you, unless you have modified
the default javascript and/or stylesheets
(remember that you can also add extra stylesheets or javascript using
`extra_stylesheets` and `extra_javascripts` to avoid this kind of issues):

Before
```yaml
    sonata_admin:
        assets:
            javascript:
                bundles/sonataadmin/app.js
                your_own.js
            stylesheets:
                bundles/sonataadmin/app.css
                your_own.css
```

After
```yaml
    sonata_admin:
        assets:
            javascript:
                bundles/sonataadmin/app.js
                bundles/sonataform/app.js
                your_own.js
            stylesheets:
                bundles/sonataadmin/app.css
                bundles/sonataform/app.css
                your_own.css
```

UPGRADE FROM 4.7 to 4.8
=======================

## Admin definitions

Deprecate passing the code, the model class and the controller in the arguments section.

Before
```yaml
    services:
        app.admin.car:
            class: App\Admin\CarAdmin
            tags:
                - { name: sonata.admin, manager_type: orm, group: Demo, label: Car }
            arguments:
                - admin_car
                - App\Entity\Car
                - App\Controller\CarAdminController
```
After
```yaml
    services:
        app.admin.car:
            class: App\Admin\CarAdmin
            tags:
                - { name: sonata.admin, code: admin_car, model_class: App\Entity\Car, controller: App\Controller\CarAdminController, manager_type: orm, group: Demo, label: Car }
```

UPGRADE FROM 4.0 to 4.1
=======================

### appendParentObject is called inside createNewInstance with child admins

In a child admin, if you were overriding `createNewInstance` and relying on sonata to provide the needed "parent" entity
to the instance, now you have to call `appendParentObject` manually.

Before:
```php
final class PostAdmin extends AbstractAdmin
{
    public function createNewInstance(): object
    {
        return new Post();
    }
}
```

After:
```php

final class PostAdmin extends AbstractAdmin
{
    public function createNewInstance(): object
    {
        $object = new Post();

         // set the post author if the parent admin is "AuthorAdmin"
        $this->appendParentObject($object);

        return $object;
    }
}
```
