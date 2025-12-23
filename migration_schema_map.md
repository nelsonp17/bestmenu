
# Mapa del Esquema de Migraciones

Este documento detalla el esquema de la base de datos basado en los archivos de migración de Laravel encontrados en `database/migrations/Tenant`.

## Tabla: `users`

| Columna | Tipo | Modificadores |
|---|---|---|
| `id` | `bigIncrements` | `primary` |
| `name` | `string` | |
| `email` | `string` | `nullable` |
| `phone` | `string` | `nullable` |
| `username` | `string` | |
| `email_verified_at` | `timestamp` | `nullable` |
| `password` | `string` | |
| `country_code` | `string` | `nullable` |
| `status` | `enum` | `default('ACTIVE')` |
| `nif` | `string` | `nullable` |
| `remember_token` | `rememberToken` | |
| `created_at` | `timestamp` | |
| `updated_at` | `timestamp` | |
| `deleted_at` | `softDeletes` | |

---

## Tabla: `password_resets`

| Columna | Tipo | Modificadores |
|---|---|---|
| `email` | `string` | `primary` |
| `token` | `string` | |
| `created_at` | `timestamp` | `nullable` |

---

## Tabla: `sessions`

| Columna | Tipo | Modificadores |
|---|---|---|
| `id` | `string` | `primary` |
| `user_id` | `foreignId` | `nullable`, `index` |
| `ip_address` | `string` | `nullable` |
| `user_agent` | `text` | `nullable` |
| `payload` | `longText` | |
| `last_activity` | `integer` | `index` |

---

## Tabla: `cache`

| Columna | Tipo | Modificadores |
|---|---|---|
| `key` | `string` | `primary` |
| `value` | `mediumText` | |
| `expiration` | `integer` | |

---

## Tabla: `cache_locks`

| Columna | Tipo | Modificadores |
|---|---|---|
| `key` | `string` | `primary` |
| `owner` | `string` | |
| `expiration` | `integer` | |

---

## Tabla: `jobs`

| Columna | Tipo | Modificadores |
|---|---|---|
| `id` | `bigIncrements` | `primary` |
| `queue` | `string` | `index` |
| `payload` | `longText` | |
| `attempts` | `unsignedTinyInteger` | |
| `reserved_at` | `unsignedInteger` | `nullable` |
| `available_at` | `unsignedInteger` | |
| `created_at` | `unsignedInteger` | |

---

## Tabla: `job_batches`

| Columna | Tipo | Modificadores |
|---|---|---|
| `id` | `string` | `primary` |
| `name` | `string` | |
| `total_jobs` | `integer` | |
| `pending_jobs` | `integer` | |
| `failed_jobs` | `integer` | |
| `failed_job_ids` | `longText` | |
| `options` | `mediumText` | `nullable` |
| `cancelled_at` | `integer` | `nullable` |
| `created_at` | `integer` | |
| `finished_at` | `integer` | `nullable` |

---

## Tabla: `failed_jobs`

| Columna | Tipo | Modificadores |
|---|---|---|
| `id` | `bigIncrements` | `primary` |
| `uuid` | `string` | `unique` |
| `connection` | `text` | |
| `queue` | `text` | |
| `payload` | `longText` | |
| `exception` | `longText` | |
| `failed_at` | `timestamp` | `useCurrent` |

---

## Tabla: `personal_access_tokens`

| Columna | Tipo | Modificadores |
|---|---|---|
| `id` | `bigIncrements` | `primary` |
| `tokenable_type` | `string` | |
| `tokenable_id` | `unsignedBigInteger` | |
| `name` | `string` | |
| `token` | `string` | `unique` |
| `abilities` | `text` | `nullable` |
| `last_used_at` | `timestamp` | `nullable` |
| `expires_at` | `timestamp` | `nullable` |
| `created_at` | `timestamp` | |
| `updated_at` | `timestamp` | |

---

## Tabla: `menus`

| Columna | Tipo | Modificadores |
|---|---|---|
| `id` | `bigIncrements` | `primary` |
| `name` | `string` | |
| `language` | `string` | `nullable` |
| `url` | `string` | |
| `icon` | `string` | |
| `status` | `unsignedTinyInteger` | |
| `parent` | `unsignedInteger` | `default(0)` |
| `type` | `unsignedInteger` | `default(MenuType::BACKEND)` |
| `priority` | `unsignedInteger` | |
| `created_at` | `timestamp` | |
| `updated_at` | `timestamp` | |

---

## Tabla: `permissions`

| Columna | Tipo | Modificadores |
|---|---|---|
| `id` | `bigIncrements` | `primary` |
| `title` | `string` | `nullable`, `default(null)` |
| `name` | `string` | |
| `guard_name` | `string` | |
| `url` | `string` | `nullable`, `default(null)` |
| `parent` | `unsignedBigInteger` | `nullable`, `default(0)` |
| `created_at` | `timestamp` | |
| `updated_at` | `timestamp` | |

---

## Tabla: `roles`

| Columna | Tipo | Modificadores |
|---|---|---|
| `id` | `bigIncrements` | `primary` |
| `name` | `string` | |
| `guard_name` | `string` | |
| `created_at` | `timestamp` | |
| `updated_at` | `timestamp` | |

---

## Tabla: `model_has_permissions`

| Columna | Tipo | Modificadores |
|---|---|---|
| `permission_id` | `unsignedBigInteger` | `foreign('permissions')` |
| `model_type` | `string` | |
| `model_id` | `unsignedBigInteger` | |

---

## Tabla: `model_has_roles`

| Columna | Tipo | Modificadores |
|---|---|---|
| `role_id` | `unsignedBigInteger` | `foreign('roles')` |
| `model_type` | `string` | |
| `model_id` | `unsignedBigInteger` | |

---

## Tabla: `role_has_permissions`

| Columna | Tipo | Modificadores |
|---|---|---|
| `permission_id` | `unsignedBigInteger` | `foreign('permissions')` |
| `role_id` | `unsignedBigInteger` | `foreign('roles')` |

---

## Tabla: `settings`

| Columna | Tipo | Modificadores |
|---|---|---|
| `id` | `bigIncrements` | `primary` |
| `group` | `string` | `nullable` |
| `key` | `string` | |
| `payload` | `json` | |
| `created_at` | `timestamp` | |
| `updated_at` | `timestamp` | |

---

## Tabla: `default_access`

| Columna | Tipo | Modificadores |
|---|---|---|
| `id` | `bigIncrements` | `primary` |
| `name` | `string` | |
| `user_id` | `foreignId` | |
| `default_id` | `unsignedBigInteger` | |
| `created_at` | `timestamp` | |
| `updated_at` | `timestamp` | |

---

## Tabla: `branches`

| Columna | Tipo | Modificadores |
|---|---|---|
| `id` | `bigIncrements` | `primary` |
| `name` | `string` | |
| `email` | `string` | `nullable` |
| `phone` | `string` | `nullable` |
| `latitude` | `string` | `nullable` |
| `longitude` | `string` | `nullable` |
| `zip_code` | `string` | `nullable` |
| `address` | `text` | `nullable` |
| `cod_state` | `foreignId` | `nullable` |
| `cod_country` | `foreignId` | `nullable` |
| `city_id` | `foreignId` | `nullable` |
| `status` | `unsignedTinyInteger` | `default(Status::ACTIVE)` |
| `description` | `text` | `nullable` |
| `option` | `string` | `nullable` |
| `created_at` | `timestamp` | |
| `updated_at` | `timestamp` | |

---

## Tabla: `addresses`

| Columna | Tipo | Modificadores |
|---|---|---|
| `id` | `bigIncrements` | `primary` |
| `user_id` | `foreignId` | `constrained('users')` |
| `label` | `string` | `nullable` |
| `address` | `string` | |
| `apartment` | `string` | `nullable` |
| `latitude` | `string` | `nullable` |
| `longitude` | `string` | `nullable` |
| `population` | `string` | |
| `postal_code` | `string` | |
| `province` | `string` | |
| `created_at` | `timestamp` | |
| `updated_at` | `timestamp` | |

---

## Tabla: `offers`

| Columna | Tipo | Modificadores |
|---|---|---|
| `id` | `bigIncrements` | `primary` |
| `name` | `string` | |
| `amount` | `float` | |
| `status` | `tinyInteger` | `default(Status::ACTIVE)` |
| `start_date` | `date` | |
| `end_date` | `date` | |
| `start_time` | `string` | |
| `end_time` | `string` | |
| `discount` | `float` | |
| `menu_food_id` | `bigInteger` | `nullable` |
| `item_id` | `bigInteger` | `nullable` |
| `applies_to` | `string` | `nullable` |
| `deleted_at` | `softDeletes` | |
| `created_at` | `timestamp` | |
| `updated_at` | `timestamp` | |

---

## Tabla: `items`

| Columna | Tipo | Modificadores |
|---|---|---|
| `id` | `bigIncrements` | `primary` |
| `tax_id` | `foreignId` | `nullable` |
| `name` | `string` | |
| `slug` | `string` | |
| `caution` | `longText` | `nullable` |
| `description` | `longText` | `nullable` |
| `price` | `float` | `default(0)` |
| `status` | `tinyInteger` | `default(Status::ACTIVE)` |
| `order` | `bigInteger` | `default(1)` |
| `is_featured` | `tinyInteger` | `default(Ask::YES)` |
| `food_prep` | `integer` | `default(1)` |
| `prepared_by` | `integer` | `nullable` |
| `is_main_image` | `boolean` | `default(false)` |
| `deleted_at` | `softDeletes` | |
| `created_at` | `timestamp` | |
| `updated_at` | `timestamp` | |

---

## Tabla: `menu_foods`

| Columna | Tipo | Modificadores |
|---|---|---|
| `id` | `bigIncrements` | `primary` |
| `tax_id` | `foreignId` | `nullable` |
| `name` | `string` | |
| `slug` | `string` | |
| `caution` | `longText` | `nullable` |
| `description` | `longText` | `nullable` |
| `price` | `float` | `default(0)` |
| `status` | `tinyInteger` | `default(Status::ACTIVE)` |
| `order` | `bigInteger` | `default(1)` |
| `food_prep` | `integer` | `default(1)` |
| `prepared_by` | `integer` | `nullable` |
| `is_main_image` | `boolean` | `default(false)` |
| `is_featured` | `boolean` | `default(false)` |
| `deleted_at` | `softDeletes` | |
| `created_at` | `timestamp` | |
| `updated_at` | `timestamp` | |

---

## Tabla: `item_attributes`

| Columna | Tipo | Modificadores |
|---|---|---|
| `id` | `bigIncrements` | `primary` |
| `name` | `string` | |
| `status` | `tinyInteger` | `default(Status::ACTIVE)` |
| `branch_id` | `unsignedBigInteger` | `constrained('branches')` |
| `created_at` | `timestamp` | |
| `updated_at` | `timestamp` | |

---

## Tabla: `menu_food_attributes`

| Columna | Tipo | Modificadores |
|---|---|---|
| `id` | `bigIncrements` | `primary` |
| `name` | `string` | |
| `status` | `tinyInteger` | `default(Status::ACTIVE)` |
| `created_at` | `timestamp` | |
| `updated_at` | `timestamp` | |

---

## Tabla: `item_variations`

| Columna | Tipo | Modificadores |
|---|---|---|
| `id` | `bigIncrements` | `primary` |
| `item_id` | `foreignId` | `constrained('items')` |
| `item_attribute_id` | `foreignId` | `constrained('item_attributes')` |
| `name` | `string` | |
| `price` | `float` | `nullable`, `default(0)` |
| `caution` | `longText` | `nullable` |
| `status` | `tinyInteger` | `default(Status::ACTIVE)` |
| `deleted_at` | `softDeletes` | |
| `created_at` | `timestamp` | |
| `updated_at` | `timestamp` | |

---

## Tabla: `item_extras`

| Columna | Tipo | Modificadores |
|---|---|---|
| `id` | `bigIncrements` | `primary` |
| `item_id` | `foreignId` | `constrained('items')` |
| `name` | `string` | |
| `price` | `float` | |
| `status` | `tinyInteger` | `default(Status::ACTIVE)` |
| `deleted_at` | `softDeletes` | |
| `created_at` | `timestamp` | |
| `updated_at` | `timestamp` | |

---

## Tabla: `menu_food_desserts`

| Columna | Tipo | Modificadores |
|---|---|---|
| `id` | `bigIncrements` | `primary` |
| `menu_food_id` | `foreignId` | `constrained('menu_foods')` |
| `name` | `string` | |
| `price` | `float` | `nullable` |
| `status` | `tinyInteger` | `default(Status::ACTIVE)` |
| `food_prep` | `integer` | `default(1)` |
| `prepared_by` | `integer` | `nullable` |
| `deleted_at` | `softDeletes` | |
| `created_at` | `timestamp` | |
| `updated_at` | `timestamp` | |

---

## Tabla: `menu_food_drinks`

| Columna | Tipo | Modificadores |
|---|---|---|
| `id` | `bigIncrements` | `primary` |
| `menu_food_id` | `foreignId` | `constrained('menu_foods')` |
| `name` | `string` | |
| `price` | `float` | `nullable` |
| `status` | `tinyInteger` | `default(Status::ACTIVE)` |
| `food_prep` | `integer` | `default(1)` |
| `prepared_by` | `integer` | `nullable` |
| `deleted_at` | `softDeletes` | |
| `created_at` | `timestamp` | |
| `updated_at` | `timestamp` | |

---

## Tabla: `menu_food_mains`

| Columna | Tipo | Modificadores |
|---|---|---|
| `id` | `bigIncrements` | `primary` |
| `menu_food_id` | `foreignId` | `constrained('menu_foods')` |
| `name` | `string` | |
| `price` | `float` | `nullable` |
| `status` | `tinyInteger` | `default(Status::ACTIVE)` |
| `food_prep` | `integer` | `default(1)` |
| `prepared_by` | `integer` | `nullable` |
| `deleted_at` | `softDeletes` | |
| `created_at` | `timestamp` | |
| `updated_at` | `timestamp` | |

---

## Tabla: `menu_food_starters`

| Columna | Tipo | Modificadores |
|---|---|---|
| `id` | `bigIncrements` | `primary` |
| `menu_food_id` | `foreignId` | `constrained('menu_foods')` |
| `name` | `string` | |
| `price` | `float` | `nullable` |
| `status` | `tinyInteger` | `default(Status::ACTIVE)` |
| `food_prep` | `integer` | `default(1)` |
| `prepared_by` | `integer` | `nullable` |
| `deleted_at` | `softDeletes` | |
| `created_at` | `timestamp` | |
| `updated_at` | `timestamp` | |

---

## Tabla: `orders`

| Columna | Tipo | Modificadores |
|---|---|---|
| `id` | `bigIncrements` | `primary` |
| `order_serial_no` | `string` | `nullable` |
| `token` | `string` | `nullable` |
| `user_id` | `foreignId` | `constrained('users')` |
| `branch_id` | `foreignId` | `constrained('branches')` |
| `subtotal` | `float` | |
| `discount` | `float` | `nullable`, `default(0)` |
| `delivery_charge` | `float` | `nullable`, `default(0)` |
| `total_tax` | `float` | `nullable` |
| `total` | `float` | |
| `order_type` | `tinyInteger` | `default(OrderType::DELIVERY)` |
| `order_datetime` | `timestamp` | |
| `delivery_time` | `string` | `nullable` |
| `preparation_time` | `integer` | `default(0)` |
| `is_advance_order` | `tinyInteger` | `default(Ask::YES)` |
| `payment_method` | `bigInteger` | `default(PaymentGateway::CASH_ON_DELIVERY)` |
| `payment_status` | `tinyInteger` | `default(PaymentStatus::UNPAID)` |
| `status` | `tinyInteger` | |
| `dining_table_id` | `unsignedBigInteger` | `nullable` |
| `delivery_boy_id` | `bigInteger` | `nullable` |
| `reason` | `text` | `nullable` |
| `source` | `string` | `nullable` |
| `origin` | `tinyInteger` | `nullable` |
| `waiter_id` | `foreignId` | `nullable`, `constrained('users')` |
| `food_preparation_time` | `bigInteger` | `default(30)` |
| `deleted_at` | `softDeletes` | |
| `created_at` | `timestamp` | |
| `updated_at` | `timestamp` | |

---

## Tabla: `item_addons`

| Columna | Tipo | Modificadores |
|---|---|---|
| `id` | `bigIncrements` | `primary` |
| `item_id` | `foreignId` | `constrained('items')` |
| `addon_item_id` | `foreignId` | `constrained('items')` |
| `addon_item_variation` | `json` | `nullable` |
| `deleted_at` | `softDeletes` | |
| `created_at` | `timestamp` | |
| `updated_at` | `timestamp` | |

---

## Tabla: `zones`

| Columna | Tipo | Modificadores |
|---|---|---|
| `id` | `bigIncrements` | `primary` |
| `name` | `string` | |
| `description` | `text` | `nullable` |
| `status` | `unsignedTinyInteger` | `default(Status::ACTIVE)` |
| `branch_id` | `unsignedBigInteger` | `constrained('branches')` |
| `deleted_at` | `softDeletes` | |
| `created_at` | `timestamp` | |
| `updated_at` | `timestamp` | |

---

## Tabla: `zones_stools`

| Columna | Tipo | Modificadores |
|---|---|---|
| `id` | `bigIncrements` | `primary` |
| `name` | `string` | |
| `description` | `text` | `nullable` |
| `status` | `unsignedTinyInteger` | `default(Status::ACTIVE)` |
| `branch_id` | `unsignedBigInteger` | `constrained('branches')` |
| `deleted_at` | `softDeletes` | |
| `created_at` | `timestamp` | |
| `updated_at` | `timestamp` | |

---

## Tabla: `dining_tables`

| Columna | Tipo | Modificadores |
|---|---|---|
| `id` | `bigIncrements` | `primary` |
| `zone_id` | `foreignId` | `nullable`, `constrained('zones')`, `onDelete('set null')` |
| `status` | `unsignedTinyInteger` | `default(Status::ACTIVE)` |
| `description` | `text` | `nullable` |
| `table_number` | `integer` | |
| `maximum_capacity` | `integer` | |
| `minimum_capacity` | `integer` | |
| `join` | `integer` | |
| `deleted_at` | `softDeletes` | |
| `created_at` | `timestamp` | |
| `updated_at` | `timestamp` | |

---

## Tabla: `stools`

| Columna | Tipo | Modificadores |
|---|---|---|
| `id` | `bigIncrements` | `primary` |
| `zone_stool_id` | `foreignId` | `nullable`, `constrained('zones_stools')`, `onDelete('set null')` |
| `status` | `unsignedTinyInteger` | `nullable` |
| `description` | `text` | `nullable` |
| `table_number` | `integer` | |
| `maximum_capacity` | `integer` | `nullable` |
| `minimum_capacity` | `integer` | `nullable` |
| `join` | `integer` | `nullable` |
| `deleted_at` | `softDeletes` | |
| `created_at` | `timestamp` | |
| `updated_at` | `timestamp` | |

---

## Tabla: `customers`

| Columna | Tipo | Modificadores |
|---|---|---|
| `id` | `bigIncrements` | `primary` |
| `user_customer_id` | `bigInteger` | |
| `deleted_at` | `softDeletes` | |
| `created_at` | `timestamp` | |
| `updated_at` | `timestamp` | |

---

## Tabla: `reserves`

| Columna | Tipo | Modificadores |
|---|---|---|
| `id` | `bigIncrements` | `primary` |
| `date` | `date` | |
| `time` | `string` | |
| `user_id` | `foreignId` | `constrained('customers')` |
| `phone` | `string` | `nullable` |
| `client_observation` | `string` | `nullable` |
| `answer` | `string` | `nullable` |
| `number_diners` | `tinyInteger` | |
| `dining_table_id` | `text` | `nullable`, `default("[1]")` |
| `order_id` | `foreignId` | `nullable`, `constrained('orders')` |
| `state` | `tinyInteger` | |
| `pay` | `integer` | |
| `item` | `text` | `nullable` |
| `created_at` | `timestamp` | |
| `updated_at` | `timestamp` | |

---

## Tabla: `waiters_tables`

| Columna | Tipo | Modificadores |
|---|---|---|
| `id` | `bigIncrements` | `primary` |
| `dining_table_id` | `foreignId` | `nullable`, `constrained('dining_tables')` |
| `stool_id` | `foreignId` | `nullable`, `constrained('stools')` |
| `employee_id` | `foreignId` | `constrained('users')` |
| `created_at` | `timestamp` | |
| `updated_at` | `timestamp` | |

---

## Tabla: `closing_days`

| Columna | Tipo | Modificadores |
|---|---|---|
| `id` | `bigIncrements` | `primary` |
| `date` | `date` | |
| `color` | `string` | |
| `branch_id` | `unsignedBigInteger` | `nullable`, `default(0)` |
| `created_at` | `timestamp` | |
| `updated_at` | `timestamp` | |

---

## Tabla: `letter_sections`

| Columna | Tipo | Modificadores |
|---|---|---|
| `id` | `bigIncrements` | `primary` |
| `order` | `integer` | |
| `name` | `string` | |
| `description` | `text` | `nullable` |
| `branch_id` | `unsignedBigInteger` | `constrained('branches')` |
| `status` | `enum` | `('ACTIVE', 'INACTIVE')` |
| `deleted_at` | `softDeletes` | |
| `created_at` | `timestamp` | |
| `updated_at` | `timestamp` | |

---

## Tabla: `letter_section_items`

| Columna | Tipo | Modificadores |
|---|---|---|
| `id` | `bigIncrements` | `primary` |
| `item_id` | `unsignedBigInteger` | `foreign('public.items')` |
| `letter_section_id` | `unsignedBigInteger` | `foreign('public.letter_sections')` |
| `created_at` | `timestamp` | |
| `updated_at` | `timestamp` | |

---

## Tabla: `menu_food_salads`

| Columna | Tipo | Modificadores |
|---|---|---|
| `id` | `bigIncrements` | `primary` |
| `menu_food_id` | `foreignId` | `constrained('menu_foods')` |
| `name` | `string` | |
| `price` | `decimal` | `nullable` |
| `status` | `tinyInteger` | `default(Status::ACTIVE)` |
| `food_prep` | `integer` | |
| `prepared_by` | `integer` | `nullable` |
| `deleted_at` | `softDeletes` | |
| `created_at` | `timestamp` | |
| `updated_at` | `timestamp` | |

---

## Tabla: `company_type_restaurants`

| Columna | Tipo | Modificadores |
|---|---|---|
| `id` | `bigIncrements` | `primary` |
| `type_restaurant_id` | `unsignedBigInteger` | |
| `created_at` | `timestamp` | |
| `updated_at` | `timestamp` | |

---

## Tabla: `opening_hours`

| Columna | Tipo | Modificadores |
|---|---|---|
| `id` | `bigIncrements` | `primary` |
| `is_active` | `boolean` | `default(true)` |
| `day_of_week` | `string` | |
| `hours` | `json` | `nullable` |
| `branch_id` | `unsignedBigInteger` | `constrained('branches')` |
| `created_at` | `timestamp` | |
| `updated_at` | `timestamp` | |

---

## Tabla: `reservation_hours`

| Columna | Tipo | Modificadores |
|---|---|---|
| `id` | `bigIncrements` | `primary` |
| `is_active` | `boolean` | `default(true)` |
| `day_of_week` | `string` | |
| `reservation_times` | `json` | `nullable` |
| `expiration_time` | `integer` | `nullable`, `default(30)` |
| `opening_hour_id` | `unsignedBigInteger` | `constrained('opening_hours')` |
| `created_at` | `timestamp` | |
| `updated_at` | `timestamp` | |

---

## Tabla: `site_admins`

| Columna | Tipo | Modificadores |
|---|---|---|
| `id` | `bigIncrements` | `primary` |
| `config` | `json` | `nullable` |
| `branch_id` | `unsignedBigInteger` | `constrained('branches')` |
| `created_at` | `timestamp` | |
| `updated_at` | `timestamp` | |

---

## Tabla: `product_branches`

| Columna | Tipo | Modificadores |
|---|---|---|
| `menu` | `unsignedBigInteger` | `nullable`, `constrained('menu_foods')` |
| `item` | `unsignedBigInteger` | `nullable`, `constrained('items')` |
| `branch_id` | `unsignedBigInteger` | `constrained('branches')` |
| `created_at` | `timestamp` | |
| `updated_at` | `timestamp` | |

---

## Tabla: `notification`

| Columna | Tipo | Modificadores |
|---|---|---|
| `id` | `bigIncrements` | `primary` |
| `sent_date` | `dateTime` | |
| `message` | `text` | `nullable` |
| `deleted_at` | `softDeletes` | |
| `created_at` | `timestamp` | |
| `updated_at` | `timestamp` | |

---

## Tabla: `notification_user`

| Columna | Tipo | Modificadores |
|---|---|---|
| `id` | `bigIncrements` | `primary` |
| `notification_id` | `unsignedBigInteger` | `foreign('notification')` |
| `user_id` | `unsignedBigInteger` | `foreign('users')` |
| `read_date` | `timestamp` | `nullable` |
| `deleted_at` | `softDeletes` | |
| `created_at` | `timestamp` | |
| `updated_at` | `timestamp` | |

---

## Tabla: `branch_tenant_user`

| Columna | Tipo | Modificadores |
|---|---|---|
| `id` | `bigIncrements` | `primary` |
| `tenant_user_id` | `foreignId` | |
| `branch_id` | `foreignId` | |
| `created_at` | `timestamp` | |
| `updated_at` | `timestamp` | |

