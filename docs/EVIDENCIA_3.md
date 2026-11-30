# Evidence 3 / Learning Outcome 3

Evidence 3 completes the existing Halcon Web Application without replacing the Laravel 7 architecture or the work from Evidence 1 and Evidence 2. All user interface changes use Blade templates in `resources/views` and Bootstrap 4 styles.

## Welcome View

The public Welcome View was redesigned as an order-tracking landing page with clear labels, validation feedback, a consistent Halcon visual identity, and a functional query form.

The query now requires both `customer_number` and `invoice_number`. The controller searches the invoice and constrains the related customer in the same database query, so a correct invoice paired with a different customer number cannot expose an order.

The public result includes Customer Number, Invoice Number, Status, the relevant date, customer and address information, materials, and quantities. A Delivery photograph is shown only when the order status is `Delivered`; non-delivered results do not render delivery evidence.

## Dashboard

The role-aware Dashboard is the entry point for authenticated personnel. Every visible card links to a section the current user is authorized to use.

### Users

The Users section lists accounts and supports creation, editing, activation/inactivation, password changes, and assignment of the existing Administrator, Sales, Purchasing, Warehouse, and Route roles. It is restricted to Administrator on both the navigation and backend.

### Orders

The Orders section supports listing, creating, viewing, editing, sequential status updates, photographic evidence, and logical archiving. Its GET filters cover Invoice Number, Customer Number, Date, and Status, and the table includes all rubric fields. New orders always start as `Ordered` on the server regardless of submitted form data.

Status transitions are server validated in this sequence:

`Ordered -> In Process -> In Route -> Delivered`

Warehouse can perform the two preparation transitions. Route can finalize an In Route order as Delivered and must provide a delivery photograph. Administrator can administer orders and perform sequential transitions. Sales can create and consult orders. Purchasing can consult orders.

### Archived Orders

Orders use Laravel `SoftDeletes`. Administrator can list archived orders, inspect their complete detail, and restore them. Restoration never duplicates a record and returns a visible Bootstrap success alert.

## Security

Authorization Gates in `AuthServiceProvider` protect Dashboard, Users, Orders, status changes, evidence upload, archiving, and Archived Orders. Hiding a Blade control is only a presentation measure; every controller action also calls a Gate or uses authorization middleware.

Role permissions are:

| Role | Permissions |
| --- | --- |
| Administrator | Dashboard, Users, Orders, status workflow, archive, and Archived Orders |
| Sales | Dashboard, list/view Orders, and Create Order |
| Purchasing | Dashboard and list/view Orders |
| Warehouse | Dashboard, list/view Orders, `Ordered -> In Process -> In Route` |
| Route | Dashboard, list/view Orders, photographic evidence, and `In Route -> Delivered` |

Only Route passes the `upload-evidence` Gate. A manual request from Administrator, Sales, Purchasing, or Warehouse receives HTTP 403. The Route-only form is also conditionally rendered in Blade. The custom `resources/views/errors/403.blade.php` explains the denial and provides a Back to Dashboard action.

Inactive accounts remain blocked by the existing login credential constraint. Public registration remains disabled.

## User Experience

The shared Blade layout provides consistent role-aware navigation, active-link feedback, reusable Bootstrap alerts, responsive containers, recognizable actions, Back/Save/Cancel controls, status badges, and empty-result messages.

Success alerts are implemented and tested after:

- creating an order;
- modifying an order;
- archiving an order;
- restoring an order.

The interface uses Bootstrap grid layouts and `.table-responsive`; a dedicated stylesheet adds a consistent navy, blue, and gold visual system. Desktop behavior was visually verified in the running application. The mobile/tablet rules are implemented, but a reliable narrow CSS viewport could not be produced by the available browser automation, so no cropped or simulated image is included as mobile evidence.

## Tests

`tests/Feature/Evidence3WorkflowTest.php` adds 25 Evidence 3 tests for:

- both required public identifiers and correct/mismatched combinations;
- Delivered/non-delivered evidence visibility;
- guest and inactive-account protection;
- Users authorization for all five roles and the custom 403 Blade;
- Route-only evidence upload and 403 responses for other roles;
- Sales order creation with forced Ordered status;
- Warehouse and Route transitions plus invalid transition rejection;
- create/update/archive/restore alerts and SoftDeletes;
- all four order filters.

The Evidence 2 regression tests were updated only where the Evidence 3 contract changed. Final command result:

```text
Tests: 47 passed
Time: 2.88s
```

All Blade templates were also compiled successfully with `php artisan view:cache`.

## Evidence

All images in `docs/evidencias/evidencia-3/` are real screenshots from the running local Laravel application using a temporary isolated SQLite demo database.

| File | Verified view |
| --- | --- |
| `01_welcome.png` | Public Welcome View |
| `02_public_search.png` | Functional two-value query, In Process result |
| `03_public_delivered.png` | Delivered result with delivery evidence |
| `04_dashboard.png` | Administrator Dashboard |
| `05_users.png` | Functional Users section |
| `06_orders.png` | Orders table and actions |
| `07_order_filters.png` | Customer Number and Status filters |
| `08_order_detail.png` | Complete order detail |
| `09_sales_role.png` | Sales navigation and read/create permissions |
| `10_warehouse_role.png` | Warehouse authorized next status |
| `11_route_photo.png` | Route-only evidence and delivery actions |
| `12_permission_403.png` | Custom permission error view |
| `13_archived_orders.png` | Archived Orders section |
| `14_restore_alert.png` | Successful restore alert |

## GitHub

- Repository: https://github.com/AlejandroVela333/Halcon-Web-Application
- Branch: `feature/evidencia-3`
- Branch URL: https://github.com/AlejandroVela333/Halcon-Web-Application/tree/feature/evidencia-3

## Demo Credentials

All active demo users use the password `password`.

| Role | Email |
| --- | --- |
| Administrator | `admin@halcon.test` |
| Sales | `sales@halcon.test` |
| Purchasing | `purchasing@halcon.test` |
| Warehouse | `warehouse@halcon.test` |
| Route | `route@halcon.test` |

The inactive login test account is `route.inactive@halcon.test` with the same demo password.

## Conclusion

Evidence 3 completes the rubric areas with Blade-only views, functional public tracking, three operational dashboard sections, backend role enforcement, sequential order processing, Route-only evidence, a custom 403 experience, filters, alerts, and regression coverage while preserving Laravel 7 and the previous evidence.

## Rubric Checklist

```text
WELCOME VIEW
[x] Attractive design
[x] Functional query

DASHBOARD
[x] Users section functional
[x] Orders section functional
[x] Archived Orders section functional
[x] Attractive design

SECURITY
[x] Views protected according to business rules
[x] Attractive permission error page

USER EXPERIENCE
[x] Clear navigation
[x] Alert after create order
[x] Alert after modify order
[x] Alert after archive
[x] Alert after restore
```
