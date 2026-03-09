---
name: Vinajob Project Architecture
description: Comprehensive guide to the custom Laravel architecture, modular structure, and coding patterns used in the Vinajob project.
---

# Vinajob Project Architecture & Development Guide

This skill provides a deep dive into the unique architecture of the Vinajob project — a highly customized Laravel application with a modular multi-tenant structure for Web, Admin, Employer, Candidate, Template, and Email frontends.

---

## 🏗️ Core Architecture Overview

Unlike standard Laravel, Vinajob uses a modular layout where logic, views, and translations are organized into:

-   **`app/Http/`**: Interface-specific modules (Admin, Web, Employer, Candidate, Template, Email)
-   **`app/Com/`**: Shared "packages" (Auth, Helper, Job)
-   **`app/Base/`**: Core architectural foundations (Controller, Model, Repository, Constant, Middleware)
-   **`app/Utils/`**: Global utility classes (Common, ImageUtil, FileUtil, FormUtil, ViewUtil, ResponseUtil)
-   **`app/Providers/`**: Service providers registering namespaces and aliases

---

## 📁 Directory Structure

```
app/
├── Base/
│   ├── Controller.php       # Root base controller
│   ├── Model.php            # Root base model (PDO + Eloquent)
│   ├── Repository.php       # Extends Model, adds query builders
│   ├── Constant.php         # Global constants registry
│   ├── Caching.php          # Cache utilities
│   ├── Composer.php         # Global view composer
│   ├── Middleware/          # Core middlewares
│   └── Rule/                # Custom validation rules
├── Com/
│   ├── Auth/                # Auth package
│   ├── Helper/              # Helper package (Elementor, Forms, Repositories)
│   └── Job/                 # Job package (Entities, Repositories, Utils)
├── Http/
│   ├── Admin/               # Admin interface
│   ├── Candidate/           # Candidate interface
│   ├── Employer/            # Employer interface
│   ├── Web/                 # Public web interface
│   ├── Template/            # Template/preview interface
│   └── Email/               # Email templates
├── Providers/
│   ├── AppServiceProvider.php      # Registers view/lang namespaces
│   ├── AliasServiceProvider.php    # Registers Facade aliases
│   └── AuthServiceProvider.php
├── Utils/
│   ├── Common.php           # Most critical utility class
│   ├── ImageUtil.php        # Image upload/resize/display
│   ├── FileUtil.php         # File URL generation
│   ├── FormUtil.php         # jQuery ID + old() helpers
│   ├── ViewUtil.php         # View render helpers
│   └── ResponseUtil.php     # Response helpers
└── helpers.php              # Global PHP helpers
```

Each `Http/{Module}/` follows this structure:

```
Controller/
Route/
View/
Lang/
```

---

## 🖼️ View & Language Namespaces

Registered dynamically in `AppServiceProvider` via `config/https.php` and `config/packages.php`.

### config/https.php → `app/Http/`

| Namespace     | Folder                |
| ------------- | --------------------- |
| `admin::`     | `app/Http/Admin/`     |
| `candidate::` | `app/Http/Candidate/` |
| `employer::`  | `app/Http/Employer/`  |
| `web::`       | `app/Http/Web/`       |
| `email::`     | `app/Http/Email/`     |
| `template::`  | `app/Http/Template/`  |

### config/packages.php → `app/Com/`

| Namespace  | Folder            |
| ---------- | ----------------- |
| `helper::` | `app/Com/Helper/` |
| `job::`    | `app/Com/Job/`    |
| `auth::`   | `app/Com/Auth/`   |

### Special namespace

| Namespace | Folder                                     |
| --------- | ------------------------------------------ |
| `rsc::`   | `resources/views/` (and `resources/lang/`) |

> [!IMPORTANT]
> Always use the namespace prefix when referencing views or translations:
>
> -   `view('web::home.index')` → `app/Http/Web/View/home/index.blade.php`
> -   `trans('web::home.title')` → `app/Http/Web/Lang/{locale}/home.php`
> -   `trans('job::shared.form.delete.success')` → `app/Com/Job/Lang/{locale}/shared.php`

---

## 🛣️ Routing Mechanism

`routes/web.php` groups all routes under a domain (from `env('DOMAIN')`):

1. Loops `config/packages.php` → includes `app/Com/{Package}/Route/Base.php` for each
2. Then includes all Http module routes explicitly:
    - `app/Http/Admin/Route/Base.php`
    - `app/Http/Candidate/Route/Base.php`
    - `app/Http/Employer/Route/Base.php`
    - `app/Http/Web/Route/Base.php`
    - `app/Http/Template/Route/Base.php`
3. Then includes `routes/global.php` and `routes/slug.php`

Also registers global route patterns: `{id}` → `[0-9]+`, `{guid}` → UUID format.

---

## 🏛️ Base Architecture Classes

### `App\Base\Controller`

Root class all controllers ultimately extend. Key capabilities:

| Method                                 | Purpose                                                                                                   |
| -------------------------------------- | --------------------------------------------------------------------------------------------------------- |
| `setViewShare(array $array)`           | Shares data to all views via `View::share()`                                                              |
| `authorized($module, $ext)`            | Builds CRUD permission flags (`$rIdx`, `$rAdd`, `$rEdit`, `$rStatus`, `$rDelete`) from `ModuleRepository` |
| `forbidden($rAccess)`                  | Aborts 403 if permission flag is false                                                                    |
| `filterArgs($args, $isMultiDimension)` | Filters empty values from request, returns `(object)`                                                     |
| `removeById(Request, $id)`             | Generic delete by ID with reason/message validation                                                       |
| `removeByGuid(Request, $guid)`         | Generic delete by GUID with reason validation                                                             |
| `statusById(Request, $id)`             | Generic status change by ID                                                                               |
| `statusByGuid(Request, $guid)`         | Generic status change by GUID                                                                             |
| `changeStatusLogic($request)`          | Core status-change validation + `updateStatus()` call                                                     |
| `loadLocale($lang)`                    | Sets `Session::put('languageName', ...)` for dynamic locale                                               |
| `loadLayout($layout)`                  | Sets `Session::put('layout', ...)` → used by view layer                                                   |
| `buildURLIntended()`                   | Stores previous URL in session for post-login redirect                                                    |
| `getHomepageByAuth()`                  | Returns correct redirect URL based on user role bitfield                                                  |
| `refreshToken()`                       | Regenerates session and returns new CSRF token                                                            |
| `handleException($e)`                  | Logs exception via `logger()->error()`                                                                    |

**Shared static properties** (shared via `View::share()` in `authorized()`):
`auth`, `rIndex`, `rAdd`, `rEdit`, `rStatus`, `rDelete`, `isDeveloper`, `isAdmin`, `isEmployer`, `isCandidate`, `rModule`, `rExt`

**HTTP status constants** exposed on all controllers:
`SUCCESS`, `OK`, `CREATED`, `NO_CONTENT`, `MULTIPLE_CHOICES`, `BAD_REQUEST`, `UNAUTHORIZED`, `CONFLICT`, `NOT_FOUND_ERR`, `INTERNAL_SERVER_ERROR`

---

### `App\Base\Model`

Extends Laravel's `Eloquent\Model`. Adds raw PDO support for stored procedures.

| Method/Property                                | Purpose                                                                             |
| ---------------------------------------------- | ----------------------------------------------------------------------------------- |
| `static getInstance()`                         | Singleton factory (used throughout the codebase)                                    |
| `connect($db)`                                 | Opens PDO connection to a named DB                                                  |
| `prepare($sql)`                                | Prepares a PDO statement                                                            |
| `execute(&$statusCode, $isCloseCursor)`        | Executes and optionally closes statement                                            |
| `fetchOne(&$statusCode)`                       | Returns single row as `(object)`                                                    |
| `fetchAll(&$statusCode)`                       | Returns all rows (handles multiple result sets from stored procs)                   |
| `bindParam($param, &$var, $type, $len)`        | PDO bindParam wrapper                                                               |
| `bindValue($param, $value, $type)`             | PDO bindValue wrapper                                                               |
| `handleException($ex, &$statusCode, $results)` | Logs error + maps MySQL codes to HTTP codes (1062→409 CONFLICT, 1452→400, else 500) |
| `static transform($items, $func)`              | Applies a format function to each item array                                        |
| `static format($item)`                         | Default formatter returns `(object)$item`                                           |
| `auth()`                                       | Loads auth info from `Auth::user()` into static properties                          |
| `parseLoc($args, &$format)`                    | Builds composite address string from location array                                 |
| `static addressFormat(&$item, $locale)`        | Enriches item with city/state/country objects from codes or IDs                     |
| `isNonEmptyString($value)`                     | Guard: non-empty string check                                                       |
| `isNonEmptyArray($value)`                      | Guard: non-empty array check                                                        |

**Static auth properties** (populated by `auth()`):
`$authId`, `$authName`, `$isDeveloper`, `$isAdmin`, `$isEmployer`, `$isCandidate`, `$accountId`, `$avatar`, `$dob`, `$phone`, `$email`, `$facebook`, `$address`, `$languageCode`, `$logo`, `$authGuid`, `$englishLevel`

> [!IMPORTANT]
> All Repository/Model classes use **`static getInstance()`** for a singleton instance. Never use `new RepositoryClass()`. Always call `RepositoryName::getInstance()`.

---

### `App\Base\Repository`

Extends `Model`. Adds Eloquent query builder helpers and tag management.

| Method                                          | Purpose                                                         |
| ----------------------------------------------- | --------------------------------------------------------------- |
| `buildDateRange(&$query, $field, $start, $end)` | Adds `where`/`whereBetween` to a builder query                  |
| `buildOrderBy(&$query, $field, $type)`          | Adds `orderBy`/`orderByDesc`                                    |
| `buildsOrderBy(&$query, $fields, $type)`        | Multiple field orderBy                                          |
| `getArrayObject($array)`                        | Maps array items to `(object)`                                  |
| `getOffset($page, $limit)`                      | Calculates pagination offset                                    |
| `normalizeText($text)`                          | Converts Vietnamese text to ASCII (removes diacritics)          |
| `buildKeywordFreeText($text)`                   | Normalizes + formats for MySQL full-text `IN BOOLEAN MODE`      |
| `getBitwise($value, $length)`                   | Converts integer to bit array                                   |
| `setBitwise($bits)`                             | Converts bit array to integer                                   |
| `addUpdateTags($args)`                          | Creates/syncs tags via `Tag::firstOrCreate` + Eloquent `sync()` |

---

### `App\Base\Constant`

Central registry. All values accessible via `Constant::` alias.

**HTTP Codes**: `SUCCESS(0)`, `OK(200)`, `CREATED(201)`, `NO_CONTENT(204)`, `BAD_REQUEST(400)`, `UNAUTHORIZED(401)`, `FORBIDDEN(403)`, `PAGE_NOT_FOUND(404)`, `METHOD_NOT_ALLOWED(405)`, `CONFLICT(409)`, `INTERNAL_SERVER_ERROR(500)`

**Record Status**: `STATUS_DRAFT(-2)`, `STATUS_ALL(-1)`, `STATUS_PENDING(0)`, `STATUS_ACTIVE(1)`, `STATUS_INACTIVE(2)`, `STATUS_CANCELED(3)`, `STATUS_DELETED(4)`

**User Roles**: `USER_ROLE_ADMIN(1)`, `USER_ROLE_EMPLOYER(2)`, `USER_ROLE_CANDIDATE(3)`, `USER_ROLE_COMPANY(4)`

**Verified Bitfields** (used with `$user->state`):
`VERIFIED_FIELD_ADMIN(1)`, `VERIFIED_FIELD_EMPLOYER(2)`, `VERIFIED_FIELD_CANDIDATE(4)`, `VERIFIED_FIELD_EMAIL(8)`, `VERIFIED_FIELD_PHONE(16)`, `VERIFIED_FIELD_IDENTITY(32)`, `VERIFIED_FIELD_EMPLOYER_COMPANY(64)`, `COURSE_OWNER(128)`

**Other**: `LOCKED/UNLOCKED`, `LOCALE_VI/LOCALE_EN`, `ORDER_BY/ORDER_BY_DESC`, English level constants, gender, identity types, marital status, article types, FAQ bitfields.

---

## 🔧 Alias Facades (AliasServiceProvider)

| Alias               | Class                                        |
| ------------------- | -------------------------------------------- |
| `Component`         | `App\Com\Helper\Elementor\Component`         |
| `Elementor`         | `App\Com\Helper\Elementor\Base`              |
| `ComponentSource`   | `App\Com\Helper\Elementor\ComponentSource`   |
| `ComponentShared`   | `App\Com\Helper\Elementor\ComponentShared`   |
| `ComponentInput`    | `App\Com\Helper\Elementor\ComponentInput`    |
| `ComponentLocation` | `App\Com\Helper\Elementor\ComponentLocation` |
| `ComponentOption`   | `App\Com\Helper\Elementor\ComponentOption`   |
| `ComponentView`     | `App\Com\Helper\Elementor\ComponentView`     |
| `ComponentConsumer` | `App\Com\Helper\Elementor\ComponentConsumer` |
| `ComponentStatus`   | `App\Com\Helper\Elementor\ComponentStatus`   |
| `Card`              | `App\Com\Helper\Elementor\Card`              |
| `Popup`             | `App\Com\Helper\Elementor\Popup`             |
| `Form`              | `App\Com\Helper\Elementor\Form`              |
| `Layout`            | `App\Com\Helper\Elementor\Layout`            |
| `Shared`            | `App\Com\Helper\Elementor\Shared`            |
| `FormUtil`          | `App\Utils\FormUtil`                         |
| `ImageUtil`         | `App\Utils\ImageUtil`                        |
| `FileUtil`          | `App\Utils\FileUtil`                         |
| `ViewUtil`          | `App\Utils\ViewUtil`                         |
| `Common`            | `App\Utils\Common`                           |
| `Constant`          | `App\Base\Constant`                          |
| `ProductUtil`       | `App\Com\Job\Utils\ProductUtil`              |
| `JobUtil`           | `App\Com\Job\Utils\JobUtil`                  |

---

## ⚡ Elementor System (`App\Com\Helper\Elementor\Base`)

The `Elementor` alias is a **page-builder-style component rendering engine**. It provides:

### Magic Static Dispatch

```php
// Renders helper::elementor.{method} view if it exists
Elementor::myComponent(['key' => 'value']);
```

### Core Parse Methods

| Method                                               | Returns | Purpose                                                    |
| ---------------------------------------------------- | ------- | ---------------------------------------------------------- |
| `parseAnimation($format)`                            | object  | Parses AOS/WOW animation settings                          |
| `animationAttrs($format)`                            | string  | Generates `data-aos-*` / `data-wow-*` HTML attributes      |
| `animationClass($format)`                            | string  | Generates WOW CSS class string                             |
| `parseSpacing($format, $type, $unitKey)`             | object  | Parses margin/padding with unit into CSS string            |
| `parseBorderRadius($format, $unitKey)`               | object  | Parses `border-radius` values                              |
| `parsePosition($format)`                             | object  | Parses `position`, `z-index`, `order`, `align-self`        |
| `parseBackground($format, $checkEnabled, $imageUrl)` | object  | Parses background color/image/opacity/position/repeat/size |
| `parseBorder($format, $prefix, $defaultColor)`       | object  | Parses border style/color/width for top/right/bottom/left  |
| `parseShadow($format, $defaultColor)`                | object  | Parses `box-shadow` values                                 |
| `parseSize($format, $type)`                          | object  | Parses width/height with unit                              |
| `parseMinHeight($format)`                            | object  | Parses min-height with unit                                |
| `parseCustomClass($format)`                          | object  | Extracts `use_custom_class_only` + `custom_class`          |
| `buildStyle($cssParts)`                              | string  | Joins filtered CSS parts into a `style=""` string          |
| `parseHeadings($builderItems)`                       | array   | Extracts heading elements with anchor from builder data    |
| `numberHeadings($headings)`                          | array   | Adds numbering (1., 1.1, etc) to heading list              |
| `builderCheckIsset($data)`                           | object  | Filters null/-1/empty values from format object            |

> [!TIP]
> All parse methods return objects with `cssParts` (array) or `cssPart` (string) properties. Use `buildStyle()` to combine them into an inline style string. Example:
>
> ```php
> $margin = Elementor::parseSpacing($format, 'margin');
> $style = Elementor::buildStyle($margin->cssParts);
> ```

---

## 🛠️ Utilities

### `App\Utils\Common` (alias: `Common`)

The most critical utility class. All methods are static.

**Date & Time**
| Method | Purpose |
|--------|---------|
| `dateSystem($date, $locale)` | UI date string → `Y-m-d` |
| `date($date, $locale)` | DB date → locale-formatted display date |
| `dateDb($date)` | Any date → DB format `Y-m-d` (handles Vietnamese AM/PM) |
| `dateHM($date, $locale)` | Date → date+time formatted |
| `dateIso8601($date)` | Date → ISO 8601 string |
| `diffInDays($d1, $d2)` | Days between two dates |
| `normalizeDateInput($input)` | Smart parse of date input (ISO, d/m/Y, Vietnamese) |

**Auth Checks**
| Method | Purpose |
|--------|---------|
| `isDeveloper($auth)` | `role == -1` |
| `isAdmin($auth)` | `role == 1` |
| `isEmployer($auth)` | `role == 2 or 4` |
| `isCandidate($auth)` | `role == 3` |
| `hasRoute($route)` | Checks if route name is in `$auth->routes` (admins always true) |
| `isRouteActive($route)` | `request()->is(...)` check for active nav link |

**Number/Currency Formatting**
| Method | Purpose |
|--------|---------|
| `currency($number, $currency, $locale)` | Formats with currency suffix (e.g., `1.500đ`) |
| `numberFormat($number, $locale, $decimal)` | Locale-aware number format (VI: `.` thousands, `,` decimal) |
| `number($str, $locale)` | Reverses numberFormat → raw numeric value |
| `strNumber($str)` | Formats with 2 decimal places |

**Security/IDs**
| Method | Purpose |
|--------|---------|
| `uuid()` | Generates UUID v4 string |
| `guid()` | Alias for `uuid()` |
| `base64Encrypt($str)` | Base64 encode |
| `base64Decrypt($str)` | Base64 decode |

**Array/Data Helpers**
| Method | Purpose |
|--------|---------|
| `buildTree($elements, $parentId, $isCode)` | Builds hierarchical tree from flat array with `parent_id` |
| `arrayColumnField($arr, $field)` | Re-keys array using a field value |
| `obj2Array($obj)` | Converts object → array via JSON |
| `arr2Int($arr)` | Sums array of integers |
| `camelCase($str)` | String to camelCase |
| `addZero($str, $length)` | Zero-pads a string |

**Slug Helpers**
| Method | Purpose |
|--------|---------|
| `uniqueSlug($args)` | Generates a unique slug, appending ID if collision |
| `makeSlug($text)` | Creates a URL-safe slug |
| `parseTags($str)` | Splits comma-separated tag string |
| `countSlug($slug)` | Counts hyphen-separated slug segments |

**HTML**
| Method | Purpose |
|--------|---------|
| `html($html, $isDebug)` | Strips HTML tags, normalizes whitespace, converts `<br>` |
| `headingNL($locale)` | Injects `<br/>` before `(` in heading strings |

---

### `App\Utils\ImageUtil` (alias: `ImageUtil`)

Handles all image file operations. All methods are static.

| Method                                                    | Purpose                                                                                         |
| --------------------------------------------------------- | ----------------------------------------------------------------------------------------------- |
| `upload($file, $path, $fileName)`                         | Uploads image, saves as WebP via Intervention Image, returns `{info, json, base64, url}` object |
| `display($json, $w, $h, $defaultUrl, &$isResize)`         | Decodes stored JSON metadata, returns CDN URL (resize on-demand to `{name}x{w}x{h}.webp`)       |
| `resize($src, $target, $w, $h)`                           | Resizes image (Imagick driver), converts to WebP                                                |
| `uploadFromUrl($url, $applicationId)`                     | Downloads remote image, uploads and converts to WebP                                            |
| `remove($json)`                                           | Deletes the original file                                                                       |
| `removeMulti($json)`                                      | Deletes original + all thumbnail variants via `glob("*")`                                       |
| `respSource($sourceWebp, $url, $version, $sourceUrl)`     | Returns WebP URL if WebP exists                                                                 |
| `respThumb($tarWebp, $imageURL, $version, $target, $ext)` | Returns thumbnail URL if it exists                                                              |

**Image JSON format** (stored in DB):

```json
{
    "path": "images/2024/01/",
    "name": "filename",
    "ext": ".jpg",
    "width": 800,
    "height": 600,
    "size": 12345,
    "version": 1234567890
}
```

> [!TIP]
> Always use `ImageUtil::display($json, $width, $height)` to render images in Blade. Never construct URLs manually from the JSON.

---

### `App\Utils\FormUtil` (alias: `FormUtil`)

| Method                 | Purpose                                                    |
| ---------------------- | ---------------------------------------------------------- |
| `jQueryId($name)`      | Converts `field[name]` → `field_name` for jQuery selectors |
| `oldValue($name)`      | Gets `old()` value using normalized field name             |
| `numberFormat($value)` | Locale-aware number format for input display               |

---

### `App\Utils\FileUtil` (alias: `FileUtil`)

| Method              | Purpose                                                                |
| ------------------- | ---------------------------------------------------------------------- |
| `getFileUrl($json)` | Transforms stored JSON file metadata → public URL with version (`?v=`) |

---

## 🛡️ Middleware (`app/Base/Middleware/`)

| Middleware                    | Purpose                                                     |
| ----------------------------- | ----------------------------------------------------------- |
| `XSS.php`                     | Sanitizes all request inputs against XSS attacks            |
| `SetLanguage.php`             | Reads `Session('languageName')` and sets `App::setLocale()` |
| `Authenticate.php`            | Redirects unauthenticated users to login                    |
| `RedirectIfAuthenticated.php` | Redirects authenticated users away from guest pages         |
| `RedirectIfCandidate.php`     | Blocks candidates from employer/admin areas                 |
| `CheckUserIsVerified.php`     | Ensures user has completed verification steps               |
| `ValidateSignature.php`       | Validates signed URL routes                                 |
| `InlineCss.php`               | Inlines CSS for email templates                             |

---

## 🌐 Http Modules

### `App\Http\Web\Controller\BaseController`

Extends `App\Base\Controller`. Shares common data to all web views:

-   `currencies` → `SalaryCurrencyRepository::getCurrenciesByActive()` keyed by `id => currency_icon`
-   `cities` → `StateRepository::getStates()` keyed by `id => name`
-   `states` → Full state objects array
-   `salaryPeriods` → `SalaryPeriodRepository::getSalaryPeriods()` keyed by `id => name`

**Namespace constant**: `protected static $ns = 'web::'`

All public web controllers extend this `BaseController`.

---

## 📋 Repository Pattern

All data access goes through Repository classes. Never put raw queries in controllers.

```php
// Correct: via singleton
$repo = WebHomeRepository::getInstance();
$result = $repo->getLatestJobs();

// Never: new keyword
$repo = new WebHomeRepository(); // ❌
```

Repositories in `app/Http/{Module}/Repository/` extend `App\Base\Repository`.
Shared repositories in `app/Com/{Package}/Repository/` are used across modules.

**Common shared repositories** (from `App\Com\Job\Repository\Common\`):

-   `SalaryCurrencyRepository`
-   `StateRepository`
-   `CityRepository`
-   `CountryRepository`
-   `SalaryPeriodRepository`
-   `LogDeletionRepository`
-   `JobCategoryRepository`

---

## 🎨 Frontend & Design System

The project uses a custom SCSS design system in `st/` (static directory).

### Static Directory Structure (`st/`)

-   **`scss/`**: Core design system
    -   `style.scss`: Main entry point (`@use`-ing all modules)
    -   `common/`: Atomic CSS components and theme variables
        -   `_colors.scss`: Color palette + utility classes (`.text-primary`, `.bg-deep-orange-500`)
        -   `_variables.scss`: Dimensions (radius, padding, spacing)
        -   `_buttons.scss`: Button styles (primary, secondary, tertiary)
-   **`css/`**: Compiled CSS output
-   **`js/`**: Global JS utilities
-   **`img/`**: Project images + icons

### Design Tokens

-   **Primary**: `$deep-orange-500` = `#FB471F`
-   **Secondary**: Indigo and Green palettes
-   **Border Radius**: Defined in `$border-radius-values` (4px to 50px)
-   **Spacing**: `$spacing-1` to `$spacing-3`

---

## � SOLID & DRY — Nguyên tắc kỹ thuật cốt lõi

> [!IMPORTANT] > **Quy tắc số 1: Bất kỳ logic nào dùng hơn 1 lần PHẢI được tách thành method/class/component tái sử dụng. Tuyệt đối không copy-paste code.**

### S — Single Responsibility Principle

Mỗi class/method chỉ làm một việc duy nhất:

| Layer          | Trách nhiệm                                | Không được làm                                         |
| -------------- | ------------------------------------------ | ------------------------------------------------------ |
| **Controller** | Nhận request, gọi Repository, trả response | Viết query SQL/Eloquent, xử lý business logic phức tạp |
| **Repository** | Truy vấn DB, format data trả về            | Gọi HTTP request, xử lý upload file                    |
| **Utils**      | Xử lý logic nghiệp vụ tái sử dụng          | Truy vấn DB trực tiếp                                  |
| **Blade View** | Hiển thị data đã được chuẩn bị             | Gọi Repository, tính toán business logic               |

```php
// ✅ ĐÚNG — Controller mỏng, delegate cho repository
public function index(Request $request)
{
    $args = $this->filterArgs($request->all());
    $data = self::$cls->getList($args, $total);
    return view('web::job.index', compact('data', 'total'));
}

// ❌ SAI — Nhét query vào controller
public function index(Request $request)
{
    $data = DB::table('jobs')->where('status', 1)->get(); // ❌
    return view('web::job.index', compact('data'));
}
```

---

### O — Open/Closed Principle

Base classes mở để **mở rộng**, đóng để **sửa đổi**:

```php
// ✅ ĐÚNG — Extend BaseController, thêm behavior mới
class JobController extends BaseController
{
    protected function get($id, &$result) // override hook
    {
        self::$information = self::$cls->getById($id);
        $this->forbidden(isset(self::$information->id));
    }
}

// ❌ SAI — Sửa trực tiếp Base\Controller để thêm logic riêng
```

**Các hook method thiết kế để override**: `get($id, &$result)`, `getGUID($guid, &$result)`, `format($item)` trong Model.

---

### L — Liskov Substitution Principle

Mọi Repository/Controller cụ thể phải hoạt động đúng khi được dùng qua interface base:

```php
// ✅ ĐÚNG — override format() để customize output của fetchAll/fetchOne
protected static function format($item)
{
    $item = (object)$item;
    $item->image_url = ImageUtil::display($item->image ?? '');
    return $item;
}
```

Không thay đổi signature hay ý nghĩa của method được kế thừa.

---

### I — Interface Segregation Principle

Tách repository theo nhóm chức năng nhỏ — không tạo một repository "God class":

```
// ✅ ĐÚNG — Repository nhỏ, tập trung
JobCategoryRepository      → chỉ quản lý danh mục
JobRepository              → chỉ quản lý tin tuyển dụng
JobApplicationRepository   → chỉ quản lý đơn ứng tuyển

// ❌ SAI
JobMegaRepository          → đủ thứ lộn xộn
```

---

### D — Dependency Inversion Principle

Controller/Repository nhận dependency qua `getInstance()` — không khởi tạo trực tiếp bên trong:

```php
// ✅ ĐÚNG — Dependency từ singleton, dễ test và thay thế
self::$cls = JobRepository::getInstance();
$currencies = SalaryCurrencyRepository::getInstance()->getCurrenciesByActive();

// ❌ SAI — Khởi tạo trực tiếp tạo coupling cứng
$repo = new JobRepository(); // ❌
```

---

### 🔁 DRY — Don't Repeat Yourself

> [!CAUTION] > **Bất kỳ đoạn code nào xuất hiện hơn 1 lần = BUG về kiến trúc. Phải refactor ngay.**

#### PHP — Khi nào đưa vào đâu:

| Trường hợp                         | Đặt vào                                           |
| ---------------------------------- | ------------------------------------------------- |
| Logic dùng chung nhiều HTTP module | `app/Utils/Common.php`                            |
| Logic chỉ dùng trong 1 HTTP module | `app/Http/{Module}/Controller/BaseController.php` |
| Truy vấn DB dùng lại nhiều nơi     | `app/Com/{Package}/Repository/Common/`            |
| Xử lý ảnh/file                     | `app/Utils/ImageUtil.php` hoặc `FileUtil.php`     |
| Constant dùng toàn hệ thống        | `app/Base/Constant.php`                           |
| Validation rules tái sử dụng       | `app/Base/Rule/` hoặc `app/Http/Requests/`        |

**Ví dụ DRY trong Repository:**

```php
// ❌ SAI — lặp lại filter date ở nhiều repository
$query->where('created_at', '>=', $startDate);
$query->where('created_at', '<=', $endDate);

// ✅ ĐÚNG — dùng helper đã có trong Base\Repository
$this->buildDateRange($query, 'created_at', $startDate, $endDate);
```

**Ví dụ DRY trong Controller:**

```php
// ❌ SAI — copy filterArgs + validate vào mỗi action
$params = array_filter($request->all(), 'strlen');
$args = (object)$params;

// ✅ ĐÚNG — dùng helper từ Base\Controller
$args = $this->filterArgs($request->all());
```

#### Blade — Khi nào tách component:

```
// Quy tắc: nếu cùng một đoạn HTML xuất hiện ≥ 2 lần → tách thành:
// 1. Blade @include  → app/Http/{Module}/View/shared/
// 2. Elementor component → app/Com/Helper/View/elementor/
// 3. Blade component (x-component) nếu cần pass data phức tạp
```

```blade
{{-- ❌ SAI — lặp card job ở 2 view khác nhau --}}
<div class="job-card">...</div> {{-- ở home.blade.php --}}
<div class="job-card">...</div> {{-- ở search.blade.php --}}

{{-- ✅ ĐÚNG — tách ra shared partial --}}
@include('web::shared.job-card', ['job' => $job])
```

#### SCSS — Không viết style trùng lặp:

```scss
// ❌ SAI — định nghĩa màu hardcode nhiều chỗ
.btn-apply {
    background: #fb471f;
}
.tag-hot {
    color: #fb471f;
}

// ✅ ĐÚNG — dùng biến từ _colors.scss
.btn-apply {
    background: $deep-orange-500;
}
.tag-hot {
    color: $deep-orange-500;
}
```

---

### ♻️ Checklist trước khi viết code mới

1. ✅ Logic này đã có trong `Common`, `ImageUtil`, `FormUtil`, `FileUtil` chưa?
2. ✅ Query này đã có trong `Repository/Common/` ở `app/Com/` chưa?
3. ✅ Blade snippet này đã được dùng chỗ nào khác chưa → cần tách `@include` không?
4. ✅ Validation rules này có thể dùng lại → đặt vào `app/Http/Requests/` hoặc `app/Base/Rule/`?
5. ✅ Constant này có thuộc về `app/Base/Constant.php` không?
6. ✅ Method trong controller này có thể dùng chung → đưa lên `BaseController` không?

---

## 📝 Development Guidelines

1. **File Naming Convention** — All Blade files, Vue components, and other view partials MUST use `camelCase.blade.php` (e.g., `relatedBlogs.blade.php`, `detailBlog.blade.php`). Do NOT use `kebab-case` or `snake_case`.
2. **Never use `resources/views` for feature code** — all Blade views go in `app/Http/{Module}/View/` or `app/Com/{Package}/View/`
3. **Always namespace views and translations** — `view('web::...')`, `trans('job::...')`
4. **Use repositories** — never write Eloquent queries in controllers
5. **Always use `getInstance()`** — repositories and models use the singleton pattern
6. **Asset versioning** — `?v={{ $version }}` on all CSS/JS links (`$version` comes from `BaseController`)
7. **Use Elementor parsers** — when building template components, use `Elementor::parseSpacing()`, `parseBackground()`, etc. for CSS generation
8. **Use `Common::` and `ImageUtil::`** — always use aliases (they're registered via `AliasServiceProvider`)
9. **Image storage format** — images are stored as JSON in the DB; render via `ImageUtil::display($json, $width, $height)`
10. **Delete/status operations** — use the base methods `removeById`, `removeByGuid`, `statusById`, `statusByGuid` from `App\Base\Controller`
11. **SCSS design system** — use existing variables from `st/scss/common/` when adding new UI elements
12. **DRY enforcement** — bất kỳ logic nào xuất hiện hơn 1 lần phải được tách vào Utils/BaseController/Repository/Partial phù hợp

---

## 📐 Laravel Coding Standards

> [!IMPORTANT]
> Toàn bộ source phải tuân theo PSR-12 + Laravel conventions. Mọi class, method, property **bắt buộc** có PHPDoc block đúng chuẩn.

---

### 📄 PHPDoc Block — Chuẩn bắt buộc

Mỗi **class** cần có file-level doc block:

```php
<?php
// phpcs:ignore
namespace App\Http\Web\Controller;

/**
 * JobController
 *
 * @category Controller
 * @package  App\Http\Web\Controller
 * @author   Your Name <email@domain.com>
 * @license  https://www.gnu.org/licenses/gpl-3.0.html GNU General Public License
 * @link     https://vinajob.vn
 */
class JobController extends BaseController
```

Mỗi **method public/protected** cần có doc block với đủ `@param`, `@return`, `@throws`:

```php
/**
 * Display a listing of jobs.
 *
 * @param Request $request : HTTP request
 * @param int     $page    : Page number
 *
 * @return \Illuminate\View\View|\Illuminate\Http\JsonResponse
 */
public function index(Request $request, int $page = 1)
```

**Quy tắc PHPDoc trong dự án này:**

-   `: The ...` mô tả ngắn sau mỗi `@param` — theo đúng style hiện có
-   `@return void` khi method không trả về giá trị
-   `@throws Throwable` khi method có thể ném exception
-   Private methods — PHPDoc khuyến khích nhưng không bắt buộc với methods rất ngắn

---

### 🏷️ Naming Conventions

#### Classes & Files

| Loại         | Convention                         | Ví dụ                                        |
| ------------ | ---------------------------------- | -------------------------------------------- |
| Controller   | `PascalCase` + suffix `Controller` | `JobController.php`                          |
| Repository   | `PascalCase` + suffix `Repository` | `JobRepository.php`                          |
| Model/Entity | `PascalCase` singular              | `Job.php`, `User.php`                        |
| Middleware   | `PascalCase` + mô tả               | `SetLanguage.php`, `CheckUserIsVerified.php` |
| Request      | `PascalCase` + suffix `Request`    | `StoreJobRequest.php`                        |
| Trait        | `PascalCase`                       | `HasTimestamps.php`                          |
| Interface    | `PascalCase` + suffix `Interface`  | `RepositoryInterface.php`                    |
| Util/Helper  | `PascalCase` + suffix `Util`       | `ImageUtil.php`, `FormUtil.php`              |

#### Methods & Variables

| Loại             | Convention          | Ví dụ                                |
| ---------------- | ------------------- | ------------------------------------ |
| Method           | `camelCase`         | `getJobDetail()`, `buildDateRange()` |
| Variable         | `camelCase`         | `$jobCategory`, `$totalCount`        |
| Static property  | `camelCase`         | `self::$cls`, `self::$isAdmin`       |
| Constant         | `UPPER_SNAKE_CASE`  | `STATUS_ACTIVE`, `USER_ROLE_ADMIN`   |
| Boolean variable | prefix `is/has/can` | `$isActive`, `$hasPermission`        |

#### Database

| Loại           | Convention                | Ví dụ                                         |
| -------------- | ------------------------- | --------------------------------------------- |
| Table          | `snake_case` plural       | `jobs`, `job_categories`, `salary_currencies` |
| Column         | `snake_case`              | `owner_id`, `created_at`, `job_expiry_date`   |
| Foreign key    | `{table_singular}_id`     | `job_id`, `user_id`, `company_id`             |
| Pivot table    | alphabetical `snake_case` | `job_tags`, `jobs_tags`                       |
| Migration file | timestamp + description   | `2024_01_01_000000_create_jobs_table.php`     |

#### Routes

```php
// Convention: {module}.{action}
Route::get('/jobs', [JobController::class, 'index'])->name('job.index');
Route::get('/jobs/{id}/{slug}', [JobController::class, 'getJobDetail'])->name('job.detail');
Route::post('/jobs/{id}/status', [JobController::class, 'statusById'])->name('job.status');
Route::delete('/jobs/{id}', [JobController::class, 'removeById'])->name('job.delete');

// Admin routes prefix: admin.{module}.{action}
Route::get('/admin/jobs', [...])->name('admin.job.index');
```

---

### 🗂️ Controller Template — Chuẩn cho module mới

```php
<?php
// phpcs:ignore
namespace App\Http\Web\Controller;

use Illuminate\Http\Request;
use App\Http\Web\Repository\{ModuleRepository};

/**
 * {Module}Controller
 *
 * @category Controller
 * @package  App\Http\Web\Controller
 * @author   Dev <dev@vinajob.vn>
 * @license  https://www.gnu.org/licenses/gpl-3.0.html GNU General Public License
 * @link     https://vinajob.vn
 */
class {Module}Controller extends BaseController
{
    /**
     * Controller construct
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
        $this->authorized('{module}');      // Sets permission flags
        self::$cls = {Module}Repository::getInstance();
    }

    /**
     * Get entity by ID — hook cho removeById/statusById
     *
     * @param int   $id     : Entity ID
     * @param array $result : Hook variable
     *
     * @return void
     */
    protected function get($id, &$result)
    {
        self::$information = self::$cls->getById($id);
        $this->forbidden(isset(self::$information->id));
    }

    /**
     * Display a listing of the resource.
     *
     * @param Request $request : HTTP request
     *
     * @return \Illuminate\View\View|\Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        $this->forbidden(self::$rIdx);
        $args = $this->filterArgs($request->all());
        $data['result'] = self::$cls->getList($args);
        return view(self::$ns . '{module}.index', $data);
    }

    /**
     * Display the specified resource detail.
     *
     * @param int $id : Entity ID
     *
     * @return \Illuminate\View\View
     */
    public function detail(int $id)
    {
        $data['{module}'] = self::$cls->getById($id);
        if (empty($data['{module}'])) {
            abort(404);
        }
        return view(self::$ns . '{module}.detail', $data);
    }
}
```

---

### 🗂️ Repository Template — Chuẩn cho module mới

```php
<?php
// phpcs:ignore
namespace App\Http\Web\Repository;

use App\Base\Repository;
use App\Com\Job\Entity\{Entity};
use App\Base\Constant;
use stdClass;
use Throwable;

/**
 * {Module}Repository
 *
 * @category Repository
 * @package  App\Http\Web\Repository
 * @author   Dev <dev@vinajob.vn>
 * @license  https://www.gnu.org/licenses/gpl-3.0.html GNU General Public License
 * @link     https://vinajob.vn
 */
class {Module}Repository extends Repository
{
    /**
     * Format single item response
     *
     * @param mixed $item : Raw DB item
     *
     * @return object
     */
    protected static function format($item): object
    {
        $item = (object)$item;
        // Format fields, e.g. image display
        // $item->image_url = ImageUtil::display($item->image ?? '');
        return $item;
    }

    /**
     * Get entity by ID
     *
     * @param int $id : Entity ID
     *
     * @return object|null
     */
    public function getById(int $id): ?object
    {
        try {
            $item = {Entity}::find($id);
            return $item ? static::format($item->toArray()) : null;
        } catch (Throwable $e) {
            $this->handleException($e);
        }
        return null;
    }

    /**
     * Get paginated list
     *
     * @param object $args : Filter arguments (page, limit, sort, keyword...)
     *
     * @return object {total, page, offset, limit, items}
     */
    public function getList($args): object
    {
        $response = new stdClass();
        try {
            $args       = (object)($args ?? []);
            $page       = $args->page ?? 1;
            $limit      = $args->limit ?? config('constant.limit.default');
            $orderField = $args->sort ?? self::$sortField;
            $orderType  = $args->desc ?? Constant::ORDER_BY_DESC;
            $offset     = $this->getOffset($page, $limit);

            $query = {Entity}::whereNull('deleted_at')
                ->where('status', Constant::STATUS_ACTIVE);

            $total = $query->count('id');
            $this->buildOrderBy($query, $orderField, $orderType);

            $items = $query->offset($offset)->take($limit)->get()->toArray();
            $items = $this->transform($items);

            $response->total  = $total;
            $response->page   = $page;
            $response->offset = $offset;
            $response->limit  = $limit;
            $response->items  = $items;
        } catch (Throwable $e) {
            $this->handleException($e);
        }
        return $response;
    }

    /**
     * Soft delete entity
     *
     * @param object $args       : Args including id and message
     * @param int    $statusCode : Status code (pass by reference)
     *
     * @return object|null
     */
    public function markAsDelete($args, &$statusCode): ?object
    {
        try {
            $item = {Entity}::find($args->id ?? 0);
            if (!$item) {
                $statusCode = self::NOT_FOUND_ERR;
                return null;
            }
            $item->delete();
            $statusCode = self::SUCCESS;
            return $item;
        } catch (Throwable $e) {
            $this->handleException($e, $statusCode);
        }
        return null;
    }

    /**
     * Update entity status
     *
     * @param object $item       : Current entity
     * @param int    $status     : New status value
     * @param int    $statusCode : Status code (pass by reference)
     *
     * @return object
     */
    public function updateStatus($item, int $status, &$statusCode): object
    {
        $response = new stdClass();
        try {
            {Entity}::where('id', $item->id)->update(['status' => $status]);
            $statusCode = self::SUCCESS;
        } catch (Throwable $e) {
            $this->handleException($e, $statusCode);
            $response->error = $e->getMessage();
        }
        return $response;
    }
}
```

---

### 📋 FormRequest — Validation tách khỏi Controller

Khi form có validation phức tạp hoặc dùng ở nhiều action, tạo `FormRequest`:

```php
<?php
// phpcs:ignore
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * StoreJobRequest
 *
 * @category Request
 * @package  App\Http\Requests
 */
class StoreJobRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title'   => 'required|string|max:255',
            'content' => 'required|string|min:10',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => trans('job::validation.title.required'),
        ];
    }
}
```

---

### 🎨 Blade View — Standards

```blade
{{-- ✅ Luôn dùng namespace prefix --}}
@extends('web::layouts.app')

{{-- ✅ Section names phải nhất quán với layout --}}
@section('title', trans('web::seo.job.title'))

@section('content')
    {{-- ✅ Dùng e() hoặc {{ }} để escape output --}}
    <h1>{{ $job->title }}</h1>

    {{-- ✅ Dùng {!! !!} CHỈ KHI đã sanitize hoặc render HTML tin cậy --}}
    {!! $job->description !!}

    {{-- ✅ Tách partial khi HTML dùng lại --}}
    @include('web::shared.job-card', ['job' => $job])

    {{-- ✅ Dùng @forelse thay vì @if + @foreach --}}
    @forelse($jobs as $job)
        @include('web::shared.job-card', compact('job'))
    @empty
        <p>{{ trans('web::job.empty') }}</p>
    @endforelse

    {{-- ✅ Image luôn qua ImageUtil --}}
    <img src="{{ ImageUtil::display($job->card_image, 400, 280) }}" alt="{{ $job->title }}">
@endsection
```

**Quy tắc Blade:**

-   Không viết PHP logic phức tạp trong Blade — chỉ display + điều kiện đơn giản
-   Không gọi `DB::`, `Model::`, `Repository::` trong Blade
-   Biến từ controller phải được đặt tên rõ ràng (`$job`, `$jobs`, `$categories`...)
-   Partial files trong `View/shared/` cho elements dùng lại nhiều nơi

---

### ⚠️ Error Handling Pattern — `try/catch + $statusCode`

Toàn bộ dự án dùng pattern `$statusCode` pass-by-reference thay vì throw exception lên tầng trên. **Bắt buộc áp dụng nhất quán** trong mọi Repository method có DB write.

#### Pattern chuẩn trong Repository

```php
/**
 * Create or update entity.
 *
 * @param object $args       : Input data
 * @param int    $statusCode : Result code (by reference)
 *
 * @return object|null
 */
public function save($args, &$statusCode): ?object
{
    $response = new stdClass();
    try {
        // ... business logic
        $item = {Entity}::updateOrCreate(['id' => $args->id ?? 0], [
            'title'  => $args->title,
            'status' => Constant::STATUS_PENDING,
        ]);
        $statusCode = self::SUCCESS;     // Constant: 0
        $response->id = $item->id;
    } catch (Throwable $e) {
        // handleException tự map MySQL error code → HTTP status:
        // 1062 (duplicate) → 409 CONFLICT
        // 1452 (FK fail)   → 400 BAD_REQUEST
        // else             → 500 INTERNAL_SERVER_ERROR
        $this->handleException($e, $statusCode);
        $response->error = $e->getMessage();
    }
    return $response;
}
```

#### Pattern chuẩn trong Controller

```php
public function store(Request $request)
{
    $args = $this->filterArgs($request->all());
    $statusCode = self::INTERNAL_SERVER_ERROR;

    $result = self::$cls->save($args, $statusCode);

    if ($statusCode !== self::SUCCESS) {
        // Trả về lỗi cho AJAX hoặc redirect với flash
        if ($request->ajax()) {
            return response()->json($result, $statusCode === self::CONFLICT ? 409 : 500);
        }
        return back()->withErrors(['message' => trans('helper::message.error')]);
    }

    if ($request->ajax()) {
        $result->token = $this->refreshToken();
        return response()->json($result, self::OK);
    }
    return redirect()->route('admin.job.index')
        ->with('success', trans('helper::message.saved'));
}
```

#### Mapping `$statusCode` values

| Constant                      | Value | Ý nghĩa                          |
| ----------------------------- | ----- | -------------------------------- |
| `self::SUCCESS`               | `0`   | Thành công (không phải HTTP 200) |
| `self::OK`                    | `200` | HTTP response OK                 |
| `self::CREATED`               | `201` | Tạo mới thành công               |
| `self::NO_CONTENT`            | `204` | Thành công, không có data trả về |
| `self::BAD_REQUEST`           | `400` | Input sai / FK constraint fail   |
| `self::UNAUTHORIZED`          | `401` | Chưa đăng nhập                   |
| `self::FORBIDDEN`             | `403` | Không có quyền                   |
| `self::NOT_FOUND_ERR`         | `404` | Không tìm thấy entity            |
| `self::CONFLICT`              | `409` | Duplicate entry (MySQL 1062)     |
| `self::INTERNAL_SERVER_ERROR` | `500` | Lỗi server không xác định        |
| `self::METHOD_NOT_ALLOWED`    | `405` | Request không phải AJAX khi cần  |

> [!IMPORTANT] > `SUCCESS = 0` là giá trị đặc biệt của dự án — **khác với HTTP 200**. Luôn so sánh `$statusCode !== self::SUCCESS` để check lỗi trong Repository layer, và dùng `self::OK (200)` cho HTTP response.

#### Soft Delete Pattern

```php
public function markAsDelete($args, &$statusCode): ?object
{
    try {
        $item = {Entity}::find($args->id ?? 0);
        if (!$item) {
            $statusCode = self::NOT_FOUND_ERR;
            return null;
        }
        $item->delete(); // softDelete — set deleted_at
        $statusCode = self::SUCCESS;
        return $item;
    } catch (Throwable $e) {
        $this->handleException($e, $statusCode);
    }
    return null;
}
```

#### Status Update Pattern

```php
public function updateStatus($item, int $status, &$statusCode): object
{
    $response = new stdClass();
    try {
        {Entity}::where('id', $item->id)->update(['status' => $status]);
        $statusCode = self::SUCCESS;
    } catch (Throwable $e) {
        $this->handleException($e, $statusCode);
    }
    return $response;
}
```

---

### 🔤 Type Hints — Bắt buộc từ PHP 8+

```php
// ✅ ĐÚNG — PHP 8 typed properties + return types
protected static JobRepository $cls;

public function getById(int $id): ?object { ... }
public function getList(object $args): object { ... }
public function markAsDelete(object $args, int &$statusCode): ?object { ... }
protected static function format($item): object { ... }

// ❌ SAI — không có type hint
public function getById($id) { ... }
protected static $cls;
```

**Property type hints trên Controller:**

```php
// Typed static dependencies (như trong JobController thực tế)
protected static JobTypeRepository $jobType;
protected static JobCategoryRepository $cate;
protected static CompanyRepository $company;
```

---

## 📦 `app/Com/Helper` — Package Toàn Diện

Package `helper::` là thư viện tái sử dụng trung tâm gồm: global PHP functions, hệ thống upload dropzone, reusable form components, layout partials, và component widgets.

```
app/Com/Helper/
├── Common/               ← Global PHP helper functions (autoloaded)
│   ├── User.php          ← Auth, user, settings helpers
│   ├── Number.php        ← numberFormatShort()
│   └── Setting.php       ← URL, version, JSON helpers
├── Controller/
│   ├── BaseController.php
│   └── HomeController.php  ← Upload/delete/gallery endpoints
├── Elementor/            ← CSS parsing engine (xem mục Elementor)
├── Entity/
├── Lang/vi/              ← Translation files (form, input, image, message...)
├── Repository/
│   └── LocationRepository.php
├── Route/
│   └── Base.php          ← Dropzone + Location routes
└── View/
    ├── form/             ← 37 reusable Blade form components
    ├── component/        ← 17 atomic input sub-components
    ├── layout/           ← Shared UI partials (paging, alert, modal...)
    ├── popup/            ← Popup modals (delete, approve, reject)
    ├── card/             ← Card components
    ├── dropzone/         ← Upload iframe views
    ├── elementor/        ← Page builder component views
    ├── seo/              ← SEO card views
    └── shared/
```

---

### 1️⃣ Global PHP Helpers (`helper::Common/`)

Các file này được autoload — gọi trực tiếp trong Blade và PHP không cần import.

#### `Common/User.php` — Auth & Settings functions

| Function                      | Trả về         | Mô tả                                             |
| ----------------------------- | -------------- | ------------------------------------------------- |
| `getLoggedInUserId()`         | `int`          | ID user đang login (0 nếu guest)                  |
| `getLoggedInUser()`           | `object\|null` | User object từ `Auth::user()`                     |
| `getUser()`                   | `object`       | User đầy đủ thông qua `UserRepository`            |
| `settings()`                  | `array`        | Tất cả site settings keyed by `key`               |
| `getSettingValue($key)`       | `mixed`        | Giá trị setting theo key                          |
| `getSetting($settings, $key)` | `mixed`        | Lấy giá trị từ mảng settings đã load              |
| `getCurrentLanguageCode()`    | `string`       | `'vn'`, `'en'`... từ config                       |
| `getCurrentLanguageName()`    | `string\|null` | Tên ngôn ngữ hiện tại                             |
| `getUserLanguages()`          | `array`        | Danh sách ngôn ngữ có trên hệ thống               |
| `getEnvSetting()`             | `array`        | Social OAuth keys (Facebook, Google, LinkedIn...) |
| `getNotification($role)`      | `Collection`   | Thông báo theo role                               |
| `getAppName()`                | `string`       | `config('app.name')`                              |
| `getCurrentVersion()`         | `string`       | `'v1.0.0'` từ composer.json                       |

#### `Common/Number.php`

| Function                            | Trả về   | Ví dụ                               |
| ----------------------------------- | -------- | ----------------------------------- |
| `numberFormatShort($n, $precision)` | `string` | `1500 → '1.5K'`, `1200000 → '1.2M'` |

#### `Common/Setting.php` — URL & Config helpers

| Function                                 | Trả về   | Mô tả                                                                          |
| ---------------------------------------- | -------- | ------------------------------------------------------------------------------ |
| `getAppUrl()`                            | `string` | `config('domain.web.url')`                                                     |
| `getAppTimezone()`                       | `string` | Timezone từ config                                                             |
| `getFrontVersion()`                      | `string` | Asset version từ DB setting `front_version` (fallback `config('app.version')`) |
| `parseJsonSafe($json, $assoc, $default)` | `mixed`  | Parse JSON an toàn — trả về `$default` nếu lỗi                                 |
| `getRegexNumber()`                       | `string` | `'[0-9]+'` — dùng cho route pattern                                            |
| `getRegexGuid()`                         | `string` | UUID regex pattern                                                             |

> [!TIP] > `parseJsonSafe()` là hàm **must-use** khi đọc JSON từ DB. Không dùng `json_decode()` trực tiếp vì sẽ không xử lý được null/empty/non-string safely.

---

### 2️⃣ Dropzone Upload System

#### Routes (`Route/Base.php`) — prefix `/dropzone`, middleware `auth`

| Method   | URL                   | Route name           | Action                    |
| -------- | --------------------- | -------------------- | ------------------------- |
| `GET`    | `/dropzone`           | `dropzone`           | Render iframe upload view |
| `GET`    | `/dropzone/signature` | `dropzone.signature` | Signature upload view     |
| `GET`    | `/dropzone/gallery`   | `dropzone.gallery`   | Gallery multi-image view  |
| `GET`    | `/dropzone/files`     | `dropzone.file`      | File attachment view      |
| `POST`   | `/dropzone`           | `dropzone`           | **Upload file**           |
| `DELETE` | `/dropzone`           | `dropzone`           | **Xóa file**              |

#### `Controller/HomeController` — Upload Logic

**`upload()` — POST /dropzone** (AJAX only)

```
1. Nhận $file từ request
2. Gọi ImageUtil::upload($file, $path) → lưu ảnh + tạo WebP
3. Trả về JSON:
   {
     file: "<json_metadata>",       ← lưu vào hidden input
     encrypt: "<base64_of_json>",   ← dùng khi delete
     url: "<public_cdn_url>",       ← preview src
     guid: "<uuid>",
     attachment: { path, name, ext, width, height, ... }
   }
```

**`deleteFile()` — DELETE /dropzone** (AJAX only)

```
1. Nhận info = base64 của JSON metadata
2. Gọi Common::base64Decrypt(info) để lấy JSON
3. Gọi ImageUtil::removeMulti(json) → xóa file + thumbnails
4. Trả về 200 OK hoặc 204 No Content
```

#### Cơ chế Form Upload qua iframe

Form component `image.blade.php` dùng **iframe** để tách biệt upload UI:

```blade
{{-- Trong blade form của bạn --}}
{!! Form::image([
    'fieldName'  => 'avatar',
    'fieldId'    => 'avatar',
    'label'      => 'Ảnh đại diện',
    'value'      => $user->avatar ?? '',   ← JSON metadata từ DB
    'fixW'       => 200,
    'fixH'       => 200,
    'isRequired' => true,
    'requiredMsg' => 'Vui lòng chọn ảnh',
]) !!}
```

**Luồng hoạt động:**

```
1. Blade render <iframe src="route('dropzone', ['field'=>'avatar', 'data'=>base64(json)])"
2. Iframe load view helper::dropzone.home
3. User chọn file → JS POST /dropzone → nhận URL
4. Iframe gửi postMessage() lên parent window với JSON metadata
5. Parent JS đặt JSON vào hidden input <input name="avatar" value="...">
6. Submit form → Controller nhận JSON → lưu vào DB
7. Display: ImageUtil::display($record->avatar, 200, 200)
```

> [!IMPORTANT] > **Hidden input luôn chứa JSON string** — không phải URL. Khi hiển thị ảnh phải dùng `ImageUtil::display($json, $w, $h)`. Khi xóa phải `base64_encode($json)` gửi lên DELETE endpoint.

#### Dropzone Views (`View/dropzone/`)

| View                | Mô tả                             |
| ------------------- | --------------------------------- |
| `home.blade.php`    | Single image upload (drag & drop) |
| `gallery.blade.php` | Multi-image gallery upload        |
| `file.blade.php`    | File attachment (PDF, DOC...)     |
| `layout.blade.php`  | Base layout cho dropzone iframe   |

---

### 3️⃣ Form Components (`View/form/`)

Tất cả form components được gọi qua alias `Form::` (đăng ký trong `AliasServiceProvider`):

```blade
{!! Form::{componentName}([...params]) !!}
```

#### Pattern chung của mỗi component

Mỗi component nhận mảng params, tự động:

-   Dùng `FormUtil::jQueryId($fieldName)` để tạo `id` hợp lệ
-   Dùng `FormUtil::oldValue($fieldName)` để lấy `old()` sau validation fail
-   Render `data-fv-*` attributes cho **FormValidator** (client-side validation)

#### Form Components đầy đủ

| Component          | Cú pháp                         | Mô tả                                             |
| ------------------ | ------------------------------- | ------------------------------------------------- |
| `text`             | `Form::text([...])`             | Text input với regex, length, callback validation |
| `email`            | `Form::email([...])`            | Email input với format validation                 |
| `password`         | `Form::password([...])`         | Password + confirm password                       |
| `name`             | `Form::name([...])`             | Name input (first/last)                           |
| `username`         | `Form::username([...])`         | Username với check-available URL                  |
| `number`           | `Form::number([...])`           | Numeric input với min/max locale                  |
| `currency`         | `Form::currency([...])`         | Currency input với format                         |
| `qty`              | `Form::qty([...])`              | Quantity input                                    |
| `date`             | `Form::date([...])`             | Date picker (locale-aware)                        |
| `datetime`         | `Form::datetime([...])`         | Datetime picker                                   |
| `phone`            | `Form::phone([...])`            | Phone number input                                |
| `mobile`           | `Form::mobile([...])`           | Mobile number input                               |
| `intlTel`          | `Form::intlTel([...])`          | International phone với country flag              |
| `image`            | `Form::image([...])`            | Single image upload (iframe dropzone)             |
| `gallery`          | `Form::gallery([...])`          | Gallery multi-image upload                        |
| `file`             | `Form::file([...])`             | File attachment upload                            |
| `dropzone`         | `Form::dropzone([...])`         | Raw dropzone component                            |
| `video`            | `Form::video([...])`            | Video URL input                                   |
| `selectData`       | `Form::selectData([...])`       | Select dropdown từ array + Select2                |
| `description`      | `Form::description([...])`      | Rich text / textarea                              |
| `summary`          | `Form::summary([...])`          | Summary textarea                                  |
| `code`             | `Form::code([...])`             | Code editor input                                 |
| `color`            | `Form::color([...])`            | Color picker                                      |
| `checkbox`         | `Form::checkbox([...])`         | Checkbox / radio group                            |
| `switch`           | `Form::switch([...])`           | Toggle switch                                     |
| `tags`             | `Form::tags([...])`             | Tag input (comma-separated)                       |
| `gender`           | `Form::gender([...])`           | Gender select                                     |
| `address`          | `Form::address([...])`          | Address text input                                |
| `location`         | `Form::location([...])`         | Map/address picker tích hợp                       |
| `rangeInput`       | `Form::rangeInput([...])`       | Range (min-max) input                             |
| `inputSearch`      | `Form::inputSearch([...])`      | Live search input                                 |
| `inputGreaterThan` | `Form::inputGreaterThan([...])` | Input A > Input B validation                      |
| `iseq`             | `Form::iseq([...])`             | Is equal (equal two fields)                       |
| `itemData`         | `Form::itemData([...])`         | Render `<option>` list                            |
| `children`         | `Form::children([...])`         | Nested select (child options)                     |
| `seo`              | `Form::seo([...])`              | SEO card (Google/FB/Twitter preview)              |
| `website`          | `Form::website([...])`          | URL website input                                 |

#### Params phổ biến nhất

```blade
{!! Form::text([
    'fieldName'   => 'name',          // required — tên input
    'label'       => 'Họ tên',        // label text
    'value'       => $user->name,     // giá trị hiện tại
    'isRequired'  => true,            // bật required validation
    'requiredMsg' => 'Nhập họ tên',   // error message
    'placeholder' => 'Nhập họ tên...',
    'betweenMin'  => 2,               // min length
    'betweenMax'  => 255,             // max length
    'betweenMsg'  => 'Từ 2-255 ký tự',
    'inputCls'    => 'my-class',      // thêm CSS class vào <input>
    'isReadonly'  => false,
    'guide'       => 'Hướng dẫn...',  // helper text bên dưới
    'extra'       => 'data-custom="value"', // extra HTML attributes
]) !!}

{{-- Image upload --}}
{!! Form::image([
    'fieldName'  => 'avatar',
    'value'      => $user->avatar,    // JSON string từ DB
    'fixW'       => 300,              // max width để resize
    'fixH'       => 300,              // max height
    'isRequired' => true,
    'requiredMsg'=> 'Chọn ảnh',
    'isBanner'   => false,            // true = banner style
]) !!}

{{-- Select với data từ array --}}
{!! Form::selectData([
    'fieldName'  => 'category_id',
    'label'      => 'Danh mục',
    'value'      => $item->category_id,
    'data'       => $categories,      // array ['id' => 'name']
    'isRequired' => true,
    'useSelect2' => true,             // bật Select2 searchable
    'placeholder'=> 'Chọn danh mục',
]) !!}
```

---

### 4️⃣ Form Validation — `data-fv-*` System

Hệ thống validation phía client dùng **FormValidator** library thông qua `data-fv-*` HTML attributes — **không dùng HTML5 `required`**.

| Attribute                            | Mô tả                              |
| ------------------------------------ | ---------------------------------- |
| `data-fv-notempty="true"`            | Bắt buộc nhập                      |
| `data-fv-notempty-message="..."`     | Error message khi rỗng             |
| `data-fv-stringlength="true"`        | Validate độ dài string             |
| `data-fv-stringlength-min="5"`       | Min length                         |
| `data-fv-stringlength-max="255"`     | Max length                         |
| `data-fv-stringlength-message="..."` | Error message                      |
| `data-fv-regexp="true"`              | Validate theo regex                |
| `data-fv-regexp-regexp="[A-Z]+"`     | Regex pattern                      |
| `data-fv-regexp-message="..."`       | Error message                      |
| `data-fv-greaterthan="true"`         | Giá trị > giá trị field khác       |
| `data-fv-callback="true"`            | Custom JS callback validate        |
| `data-fv-callback-callback="fnName"` | Tên JS function                    |
| `data-fv-callback-url="..."`         | AJAX validation URL                |
| `data-fv-excluded="false"`           | Không bỏ qua hidden/disabled field |

> [!IMPORTANT]
> Khi cần validate field hidden (e.g., image upload), phải thêm `data-fv-excluded="false"` — FormValidator mặc định bỏ qua hidden inputs.

---

### 5️⃣ Atomic Component Views (`View/component/`)

Sub-components dùng bên trong form components — gọi qua alias `ComponentShared::`, `ComponentInput::`, `ComponentOption::`:

| Component                    | Mô tả                                |
| ---------------------------- | ------------------------------------ |
| `selector.blade.php`         | Chọn từ danh sách có search          |
| `selectFromDB.blade.php`     | Select từ repository/DB              |
| `selectFromLocale.blade.php` | Select từ locale translation         |
| `states.blade.php`           | Dropdown tỉnh/thành                  |
| `cities.blade.php`           | Dropdown quận/huyện                  |
| `countries.blade.php`        | Dropdown quốc gia                    |
| `size.blade.php`             | Size input với unit                  |
| `unit.blade.php`             | Unit selector (px/em/rem/%)          |
| `fontFamily.blade.php`       | Font family picker                   |
| `fontWeight.blade.php`       | Font weight selector                 |
| `textAlignment.blade.php`    | Text align buttons                   |
| `borderRadius.blade.php`     | Border radius input                  |
| `htmlTag.blade.php`          | HTML tag selector (h1-h6, div, p...) |
| `breadcrumb.blade.php`       | Breadcrumb navigation                |
| `letterSpacing.blade.php`    | Letter spacing input                 |
| `lineHeight.blade.php`       | Line height input                    |
| `wordSpacing.blade.php`      | Word spacing input                   |

---

### 6️⃣ Layout Partials (`View/layout/`)

Gọi qua namespace `helper::layout.{name}`:

| Partial                     | Alias                            | Mô tả                           |
| --------------------------- | -------------------------------- | ------------------------------- |
| `alert.blade.php`           | `helper::layout.alert`           | Flash success/error messages    |
| `paging.blade.php`          | `helper::layout.paging`          | Pagination component            |
| `loading.blade.php`         | `helper::layout.loading`         | Loading spinner (page)          |
| `loadingForm.blade.php`     | `helper::layout.loadingForm`     | Loading overlay cho form submit |
| `modal.blade.php`           | `helper::layout.modal`           | Base modal wrapper              |
| `menu.blade.php`            | `helper::layout.menu`            | Navigation menu                 |
| `noData.blade.php`          | `helper::layout.noData`          | Empty state (admin)             |
| `noDataWeb.blade.php`       | `helper::layout.noDataWeb`       | Empty state (web frontend)      |
| `tableDelete.blade.php`     | `helper::layout.tableDelete`     | Delete action button            |
| `tableEdit.blade.php`       | `helper::layout.tableEdit`       | Edit action button              |
| `tableStatus.blade.php`     | `helper::layout.tableStatus`     | Status badge + toggle           |
| `tableVerified.blade.php`   | `helper::layout.tableVerified`   | Verified badge                  |
| `tableIcon.blade.php`       | `helper::layout.tableIcon`       | Generic icon button             |
| `listingJS.blade.php`       | `helper::layout.listingJS`       | JS cho listing page             |
| `listingMuiltiJS.blade.php` | `helper::layout.listingMuiltiJS` | JS cho multi listing            |

**Dùng phổ biến nhất:**

```blade
{{-- Sau mỗi form submit --}}
@include('helper::layout.alert')

{{-- Cuối trang listing --}}
@include('helper::layout.paging', [
    'offset' => $resp->offset ?? 0,
    'total'  => $resp->total ?? 0,
    'limit'  => $resp->limit ?? 0,
    'opts'   => config('constant.grid.opts'),
])

{{-- Khi danh sách rỗng --}}
@include('helper::layout.noData')
```

---

### 7️⃣ Popup Modals (`View/popup/`)

| Popup               | Route/Trigger           | Mô tả                          |
| ------------------- | ----------------------- | ------------------------------ |
| `delete.blade.php`  | `helper::popup.delete`  | Confirm xóa với lý do bắt buộc |
| `approve.blade.php` | `helper::popup.approve` | Confirm phê duyệt              |
| `reject.blade.php`  | `helper::popup.reject`  | Confirm từ chối                |

**Popup delete** nhận params:

```blade
@include('helper::popup.delete', [
    'route' => route('admin.job.delete', $job->id),
])
```

---

### 8️⃣ Lang Files (`Lang/vi/`)

Translation keys dùng trong form components:

| File            | Namespace key         | Ví dụ                                         |
| --------------- | --------------------- | --------------------------------------------- |
| `form.php`      | `helper::form.*`      | `trans('helper::form.save')`                  |
| `input.php`     | `helper::input.*`     | `trans('helper::input.default.errorMsg')`     |
| `image.php`     | `helper::image.*`     | `trans('helper::image.avatar.path.noImage')`  |
| `message.php`   | `helper::message.*`   | `trans('helper::message.select.placeholder')` |
| `status.php`    | `helper::status.*`    | `trans('helper::status.active')`              |
| `index.php`     | `helper::index.*`     | Chung                                         |
| `elementor.php` | `helper::elementor.*` | Page builder labels                           |
| `seo.php`       | `helper::seo.*`       | SEO form labels                               |
| `mail.php`      | `helper::mail.*`      | Email templates                               |
