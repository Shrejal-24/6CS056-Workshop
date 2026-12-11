# Workshop 3 Report — Laravel REST API

**Student project:** Training Institute Management System
**Repository:** https://github.com/Shrejal-24/6CS056-Workshop
**Branch:** `Workshop3`
**Framework:** Laravel 13 · PHP 8.3
**Database:** MySQL (`Workshop1DB` locally)

---

## 1. Workshop Title

**Workshop 3 — Building a REST API with Laravel**

---

## 2. Introduction

Workshop 1 built the Student and Course CRUD features using route closures. Workshop 2 refactored the application into a clean MVC structure with controllers, Form Requests, API-ready models, Blade layouts, and route-model binding.

Workshop 3 extends the same Laravel project by exposing the existing `Student` and `Course` resources through a JSON REST API, **without changing the existing web application**. The web controllers and the API controllers are kept completely separate, and both resources continue to use the same MySQL tables.

---

## 3. Objective of the Workshop

The objective of Workshop 3 is to:

1. Install Laravel's API component.
2. Create separate API Form Requests for validation.
3. Create API Resource classes to standardise JSON output.
4. Create dedicated API controllers under `app/Http/Controllers/Api/`.
5. Register RESTful API routes in `routes/api.php`.
6. Return correct JSON payloads and HTTP status codes.
7. Test every endpoint, including validation and error responses.
8. Keep the Workshop 1 and Workshop 2 web functionality fully working.

---

## 4. Explanation of the REST API Implementation

The API follows REST conventions. Each resource (Student and Course) exposes five endpoints:

| Action | Method | Endpoint | Controller method |
|---|---|---|---|
| List | GET | `/api/students` | `index` |
| Create | POST | `/api/students` | `store` |
| Show | GET | `/api/students/{student}` | `show` |
| Update | PUT/PATCH | `/api/students/{student}` | `update` |
| Delete | DELETE | `/api/students/{student}` | `destroy` |

The same pattern applies to `/api/courses`.

Key implementation points:

- **Validation** is handled by Form Request classes (not inside controllers).
- **Responses** are formatted by API Resource classes.
- **Route model binding** automatically returns `404` for missing records.
- **Status codes:** `200` for successful reads/updates, `201` for creation, `204` for deletion, `404` for missing records, `422` for validation errors.
- API route names are prefixed with `api.` (for example `api.students.index`) so they do **not** overwrite the web route names such as `students.index`.

---

## 5. API Installation

The API component was installed with:

```bash
php artisan install:api
```

This command:

- Published `routes/api.php`.
- Registered API routing in `bootstrap/app.php` (`api: __DIR__.'/../routes/api.php'`).
- Published and ran the `create_personal_access_tokens_table` migration.
- Confirmed Laravel Sanctum was already present in `composer.json`.

The `Laravel\Sanctum\HasApiTokens` trait was added to `app/Models/User.php` as recommended by the installer.

---

## 6. Student Form Requests

### `app/Http/Requests/Student/StoreStudentRequest.php`

Validation rules:

| Field | Rules |
|---|---|
| name | `required`, `string`, `max:255` |
| email | `required`, `email`, `max:255`, unique in `students` |
| phone | `required`, `string`, `max:20` |
| address | `nullable`, `string`, `max:500` |
| date_of_birth | `nullable`, `date` |

`authorize()` returns `true`.

### `app/Http/Requests/Student/UpdateStudentRequest.php`

Uses the same rules, but the email rule ignores the current student:

```php
Rule::unique('students', 'email')->ignore($student->id)
```

This allows a student to keep their existing email while still rejecting another student's email.

---

## 7. Student API Resource

### `app/Http/Resources/StudentResource.php`

Transforms a Student model into:

```json
{
  "id": 1,
  "name": "Test Student",
  "email": "teststudent@example.com",
  "phone": "9800000000",
  "address": "Biratnagar",
  "date_of_birth": "2005-01-15",
  "age": 20
}
```

- Date of birth is formatted as `Y-m-d`.
- Age uses the Workshop 2 accessor.
- A null date of birth produces `null` (no error).

---

## 8. Student API Controller

### `app/Http/Controllers/Api/StudentController.php`

Separate from the web `app/Http/Controllers/StudentController.php`.

| Method | Behaviour | Status |
|---|---|---|
| `index` | `StudentResource::collection(Student::all())` | 200 |
| `store` | Validate, create, return `StudentResource` | 201 |
| `show` | Route-model-bound `StudentResource` | 200 |
| `update` | Validate, update, return fresh resource | 200 |
| `destroy` | Delete, return empty body | 204 |

---

## 9. Student API Routes

`routes/api.php`:

```php
Route::apiResource('students', StudentController::class)->names('api.students');
```

| Method | URI | Route name |
|---|---|---|
| GET | `/api/students` | `api.students.index` |
| POST | `/api/students` | `api.students.store` |
| GET | `/api/students/{student}` | `api.students.show` |
| PUT/PATCH | `/api/students/{student}` | `api.students.update` |
| DELETE | `/api/students/{student}` | `api.students.destroy` |

---

## 10. Student API Testing

All tests were executed with `Accept: application/json`.

| Test | Request | Actual result |
|---|---|---|
| List students | `GET /api/students` | **200** + JSON `data` |
| Create student | `POST /api/students` | **201** + created student |
| Show student | `GET /api/students/{id}` | **200** + student JSON |
| Missing student | `GET /api/students/999999` | **404** |
| Update same email | `PUT /api/students/{id}` | **200** + updated JSON |
| Duplicate email | `PUT` with another student's email | **422** |
| Missing name | `POST` without name | **422** (`name`) |
| Invalid email | `POST` invalid email | **422** (`email`) |
| Missing phone | `POST` without phone | **422** (`phone`) |
| Invalid date | `POST` invalid date | **422** (`date_of_birth`) |
| Delete student | `DELETE /api/students/{id}` | **204**, empty body |
| Show deleted | `GET /api/students/{id}` | **404** |

> **Screenshot placeholders (insert actual Postman screenshots):**
> - `screenshots/students-get-all.png` — GET all students (200)
> - `screenshots/students-post-create.png` — POST create student (201)
> - `screenshots/students-get-one.png` — GET one student (200)
> - `screenshots/students-put-update.png` — PUT update student (200)
> - `screenshots/students-delete.png` — DELETE student (204)
> - `screenshots/students-validation.png` — validation error (422)

---

## 11. Course Form Requests

### `app/Http/Requests/Course/StoreCourseRequest.php`
### `app/Http/Requests/Course/UpdateCourseRequest.php`

Validation rules (matching the real `courses` table):

| Field | Rules |
|---|---|
| name | `required`, `string`, `max:255` |
| description | `nullable`, `string` |
| duration | `required`, `integer`, `min:1` |
| fee | `required`, `numeric`, `min:0` |
| difficulty | `required`, `Rule::in(['Easy','Medium','Hard'])` |
| is_active | `boolean` |

Course names are **not** required to be unique.

---

## 12. Course API Resource

### `app/Http/Resources/CourseResource.php`

Returns:

```json
{
  "id": 1,
  "name": "Laravel Basics",
  "description": "Introduction",
  "duration": 10,
  "fee": 250.75,
  "difficulty": "Medium",
  "is_active": true
}
```

- `fee` is returned as a number.
- `is_active` is returned as a boolean.
- `duration` is returned as an integer.

---

## 13. Course API Controller

### `app/Http/Controllers/Api/CourseController.php`

Same structure as the Student API controller:

| Method | Behaviour | Status |
|---|---|---|
| `index` | `CourseResource::collection(Course::all())` | 200 |
| `store` | Validate, create, return resource | 201 |
| `show` | Route-model-bound resource | 200 |
| `update` | Validate, update, return fresh resource | 200 |
| `destroy` | Delete, empty body | 204 |

The `is_active` value is normalised with `$request->boolean('is_active')` so that JSON `true`/`false` and `1`/`0` are stored correctly.

---

## 14. Course API Routes

`routes/api.php`:

```php
Route::apiResource('courses', CourseController::class)->names('api.courses');
```

| Method | URI | Route name |
|---|---|---|
| GET | `/api/courses` | `api.courses.index` |
| POST | `/api/courses` | `api.courses.store` |
| GET | `/api/courses/{course}` | `api.courses.show` |
| PUT/PATCH | `/api/courses/{course}` | `api.courses.update` |
| DELETE | `/api/courses/{course}` | `api.courses.destroy` |

---

## 15. Course API Testing

| Test | Request | Actual result |
|---|---|---|
| List courses | `GET /api/courses` | **200** + JSON `data` |
| Create active course | `POST /api/courses` | **201** + `is_active: true` |
| Show course | `GET /api/courses/{id}` | **200** |
| Missing course | `GET /api/courses/999999` | **404** |
| Update to Hard/Inactive | `PUT /api/courses/{id}` | **200** + `is_active: false` |
| Missing name | `POST` | **422** (`name`) |
| Invalid duration | `POST` duration `0` | **422** (`duration`) |
| Invalid fee | `POST` fee `-1` | **422** (`fee`) |
| Invalid difficulty | `POST` `Expert` | **422** (`difficulty`) |
| Invalid boolean | `POST` `is_active: "yes"` | **422** (`is_active`) |
| Difficulty Easy | `POST` | **201** |
| Difficulty Medium | `POST` | **201** |
| Difficulty Hard | `POST` | **201** |
| Delete course | `DELETE /api/courses/{id}` | **204**, empty body |
| Show deleted | `GET /api/courses/{id}` | **404** |

> **Screenshot placeholders (insert actual Postman screenshots):**
> - `screenshots/courses-get-all.png` — GET all courses (200)
> - `screenshots/courses-post-create.png` — POST create course (201)
> - `screenshots/courses-get-one.png` — GET one course (200)
> - `screenshots/courses-put-update.png` — PUT update course (200)
> - `screenshots/courses-delete.png` — DELETE course (204)
> - `screenshots/courses-validation.png` — validation error (422)

---

## 16. HTTP Status Codes

| Code | Meaning | Used for |
|---|---|---|
| 200 | OK | index, show, update |
| 201 | Created | store |
| 204 | No Content | destroy |
| 404 | Not Found | missing record (route model binding) |
| 422 | Unprocessable Content | validation failure |

---

## 17. Validation Testing

Validation is fully handled by Form Requests, and API errors return JSON when the client sends `Accept: application/json`.

Student validation confirmed:

- Missing name → `422`
- Invalid email → `422`
- Duplicate email (create and update) → `422`
- Missing phone → `422`
- Invalid date of birth → `422`
- Current email retained during update → `200`

Course validation confirmed:

- Missing name → `422`
- Invalid duration → `422`
- Negative fee → `422`
- Invalid difficulty → `422`
- Invalid boolean → `422`

No invalid record was saved during these tests.

> **Screenshot placeholder:** `screenshots/validation-errors.png` — representative 422 JSON validation response.

---

## 18. GitHub Repository URL

**Repository:** https://github.com/Shrejal-24/6CS056-Workshop
**Branch:** `Workshop3`

> **Screenshot placeholder:** `screenshots/route-list.png` — output of `php artisan route:list --path=api` showing all 10 API routes.

---

## 19. Conclusion

Workshop 3 successfully exposed the existing Student and Course resources as a REST API. Dedicated API controllers, Form Requests, and API Resources keep the API code separate from the Workshop 1/2 web application. All five endpoints for both resources return the correct JSON and HTTP status codes, validation is enforced, and missing records return `404`.

The web application remains fully functional (the complete automated suite reports **41 passed, 131 assertions**), confirming that adding the API did not break existing functionality.

---

### Appendix — Verified API route list

```text
GET|HEAD  api/courses ............... api.courses.index  › Api\CourseController@index
POST      api/courses ............... api.courses.store  › Api\CourseController@store
GET|HEAD  api/courses/{course} ...... api.courses.show   › Api\CourseController@show
PUT|PATCH api/courses/{course} ...... api.courses.update › Api\CourseController@update
DELETE    api/courses/{course} ...... api.courses.destroy› Api\CourseController@destroy
GET|HEAD  api/students .............. api.students.index › Api\StudentController@index
POST      api/students .............. api.students.store › Api\StudentController@store
GET|HEAD  api/students/{student} .... api.students.show  › Api\StudentController@show
PUT|PATCH api/students/{student} .... api.students.update› Api\StudentController@update
DELETE    api/students/{student} .... api.students.destroy› Api\StudentController@destroy
```
