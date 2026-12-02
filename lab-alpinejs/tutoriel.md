# Tutorial: Laravel and Alpine.js with an API

**Student:** Mohammed Yassir Mesbahi
**Supervisor:** ES-SARRAJ Fouad
**Date:** [To be completed]

This tutorial has two parts.

- **Part 1** explains how Laravel works.
- **Part 2** explains how to call a Laravel API from Alpine.js.

Every code example below comes from the real project in this folder: `afficherCategorie`.

---

## Before you start

You need a browser, a text editor, and the basic HTML knowledge.

Start the project with these commands:

```powershell
cd afficherCategorie
composer install
php artisan serve
```

Then open **http://127.0.0.1:8000/categories** in your browser.

---

# Part 1 — How Laravel works

## 1. What is Laravel?

Laravel is a **framework** written in PHP.

A framework gives you ready-made tools. You do not write everything from zero.

Laravel gives you four main tools:

| Tool | Job |
|---|---|
| Route | Reads the URL of the request |
| Controller | Decides what to do |
| Model | Talks to the database |
| View | Builds the HTML page |

---

## 2. The journey of a request

Every page load follows the same road.

```
Browser
   |  1. URL:  /categories
   v
Route          (routes/web.php)
   |  2. Which controller?
   v
Controller     (app/Http/Controllers/CategorieController.php)
   |  3. Get the data
   v
Model          (app/Models/Categorie.php)
   |  4. Read the table
   v
Database       (database/database.sqlite)
   |
   v
Controller     5. Send the data to the view
   |
   v
Blade view     (resources/views/categories.blade.php)
   |
   v
Browser        6. Show the HTML page
```

Read this road once. You will use it all the time.

---

## 3. Routes

A route connects a URL to a controller.

The file is `routes/web.php`.

```php
Route::get('/categories', [CategorieController::class, 'index'])
    ->name('categories');
```

Let's read it piece by piece:

- `Route::get` means: answer an **GET** request.
- `'/categories'` is the URL.
- `[CategorieController::class, 'index']` means: call the `index` method of `CategorieController`.
- `->name('categories')` gives a name to this route.

The name is useful. You can build a link with `route('categories')` instead of writing the URL by hand.

Other HTTP methods exist:

```php
Route::post('/categories', ...);    // send data
Route::put('/categories/{id}', ...);    // change data
Route::delete('/categories/{id}', ...); // delete data
```

`{id}` is a **parameter**. It changes for each row.

---

## 4. Controllers

A controller holds the logic of the page.

The file is `app/Http/Controllers/CategorieController.php`.

```php
public function index()
{
    $categories = Categorie::all();

    return view('categories', compact('categories'));
}
```

Read it line by line:

1. `Categorie::all()` asks the model for every row.
2. `$categories` keeps the result.
3. `view('categories', ...)` loads the Blade file named `categories`.
4. `compact('categories')` sends the variable to the view.

So the controller does two jobs: get the data, then choose the view.

---

## 5. Models and Eloquent

A model represents one table.

The file is `app/Models/Categorie.php`.

```php
class Categorie extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'description'];
}
```

- The class name `Categorie` matches the table `categories`.
- `$fillable` lists the columns you are allowed to fill automatically.

Eloquent is the tool that talks to the database. It is called an **ORM**.

Some useful Eloquent commands:

```php
Categorie::all();                    // every row
Categorie::find(1);                  // one row by id
Categorie::where('nom', 'Patisserie')->first();
Categorie::create(['nom' => 'The']); // insert a row
```

You write PHP. Eloquent writes the SQL for you.

---

## 6. Migrations and the database

A migration creates the table.

The file is `database/migrations/2026_10_19_102418_create_categories_table.php`.

```php
Schema::create('categories', function (Blueprint $table) {
    $table->id();
    $table->string('nom');
    $table->text('description')->nullable();
    $table->timestamps();
});
```

- `$table->id()` creates the column `id`.
- `$table->string('nom')` creates a short text column.
- `$table->text('description')->nullable()` allows an empty value.
- `$table->timestamps()` adds `created_at` and `updated_at`.

Run the migrations with:

```powershell
php artisan migrate
```

This project uses SQLite. The database is one file: `database/database.sqlite`.
If the file is missing, Laravel cannot run.

---

## 7. Blade views

A Blade view builds the HTML.

The file is `resources/views/categories.blade.php`.

Blade has special tags:

| Tag | Meaning |
|---|---|
| `{{ $nom }}` | Print a value |
| `@if (...)` | Condition |
| `@foreach` | Loop |
| `@csrf` | Security token for forms |
| `@json($data)` | Print data as JSON inside a `<script>` |

`{{ }}` escapes the text. It protects the page against bad input.

**Important:** `@json()` is safe inside a `<script>` tag. It is **not** safe inside a double-quoted HTML attribute, because the JSON quotes close the attribute early. Inside an HTML attribute, use `{{ json_encode($data) }}` instead. The browser changes `&quot;` back to `"` before Alpine reads it.

---

## 8. The .env file

The file `.env` holds your configuration.

It is created from the example file:

```powershell
Copy-Item .env.example .env
php artisan key:generate --force
```

Two values matter a lot:

```
APP_KEY=base64:...
DB_CONNECTION=sqlite
SESSION_DRIVER=database
```

- `APP_KEY` encrypts the session. Without it, every page returns an error 500.
- `SESSION_DRIVER=database` needs the SQLite file to exist.

Never commit `.env` to Git. It contains secrets.

---

## 9. When things break

These three errors are very common for beginners.

### Error 1 — `vendor/autoload.php` is missing

```
Failed opening required '.../vendor/autoload.php'
```

**Cause:** the dependencies are not installed.
**Fix:**

```powershell
composer install
```

### Error 2 — `No application encryption key has been specified`

**Cause:** the `.env` file does not exist, or `APP_KEY` is empty.
**Fix:**

```powershell
Copy-Item .env.example .env
php artisan key:generate --force
```

### Error 3 — `Database file at path ... does not exist`

**Cause:** the SQLite file is missing.
**Fix:**

```powershell
New-Item -ItemType File -Path database\database.sqlite -Force
php artisan migrate
```

**Rule:** always read the first line of the error. It usually names the real cause.

---

## 10. Artisan commands

Artisan is the Laravel command line tool.

| Command | Job |
|---|---|
| `php artisan serve` | Start the local server |
| `php artisan migrate` | Create the tables |
| `php artisan test` | Run the tests |
| `php artisan make:test Name` | Create a test file |
| `php artisan make:factory Name` | Create a factory |
| `php artisan route:list` | Show all routes |
| `vendor/bin/pint` | Format the PHP code |

---

# Part 2 — Using an API with Alpine.js

## 1. What is an API?

An API is a URL that returns **data**, not a page.

A normal page returns HTML. An API returns JSON.

In this project you now have both:

| URL | Returns |
|---|---|
| `/categories` | HTML page |
| `/api/categories` | JSON data |

The browser can read both. Alpine.js reads the JSON.

---

## 2. What is JSON?

JSON is a text format for data. It uses braces and quotes.

This is the real answer of `/api/categories`:

```json
[
  {
    "id": 1,
    "nom": "Cuisine marocaine",
    "description": "Plats traditionnels du Maroc"
  },
  {
    "id": 2,
    "nom": "Patisserie",
    "description": "Gateaux et douceurs maison"
  }
]
```

- `[` `]` means a **list**.
- `{` `}` means one **object**.
- `"key": value` is one **field**.

Alpine receives this list and turns it into HTML rows.

---

## 3. Two ways to give data to a page

There are two ways. Both are correct. They serve different needs.

### Way A — Blade seeds the data (what this project used before)

The controller passes the data. Blade writes it into the page. Alpine reads it.

```blade
<main x-data="{ categories: {{ json_encode($categories) }} }">
```

- Good: one request only. Fast. Simple.
- The page is built on the server. The data is fixed when the page loads.

### Way B — Alpine calls an API (this part of the tutorial)

The page loads first. Then Alpine asks Laravel for the data.

```js
const response = await fetch('/api/categories');
this.categories = await response.json();
```

- Good: the page can reload the data without a full refresh. Good for bigger apps.
- More work: you must handle loading and errors.

**Rule of thumb:** start with Way A. Move to Way B when the page must refresh data by itself.

---

## 4. Step 1 — The API route

Open `routes/web.php` and add one line:

```php
Route::get('/api/categories', [CategorieController::class, 'apiIndex'])
    ->name('categories.api');
```

- `GET /api/categories` is the URL.
- `apiIndex` is the controller method to call.
- `categories.api` is the route name.

> This project has no `routes/api.php` file. We use `web.php` to keep the example small. Laravel has a command to create an API route file, but it changes the project setup.

---

## 5. Step 2 — The controller method

Open `app/Http/Controllers/CategorieController.php`.

Add the import at the top:

```php
use Illuminate\Http\JsonResponse;
```

Add the method:

```php
public function apiIndex(): JsonResponse
{
    return response()->json(Categorie::all());
}
```

- `Categorie::all()` gets every row.
- `response()->json(...)` builds the JSON answer.
- `: JsonResponse` tells PHP the type of the answer.

**Test it now.** Start the server and open:

```
http://127.0.0.1:8000/api/categories
```

You must see raw JSON in the browser. If you see an error page, check section 9 of Part 1.

---

## 6. Step 3 — The Alpine page

Now the front end. This project already contains the file `resources/views/categoriesApi.blade.php`.
Read it first. Then try to rebuild it from the code below.

```html
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Categories API</title>
    <style>[x-cloak] { display: none !important; }</style>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3/dist/cdn.min.js" defer></script>
</head>
<body>
    <main x-data="{
        categories: [],
        loading: true,
        error: null,
        async loadCategories() {
            try {
                const response = await fetch('/api/categories');

                if (!response.ok) {
                    throw new Error('HTTP ' + response.status);
                }

                this.categories = await response.json();
            } catch (e) {
                this.error = e.message;
            } finally {
                this.loading = false;
            }
        }
    }" x-init="loadCategories()">

        <h1>Categories</h1>

        <p x-show="loading" x-cloak>Loading...</p>
        <p x-show="error" x-text="error" role="alert"></p>

        <p x-show="!loading && !error && categories.length === 0">
            No category yet.
        </p>

        <ul x-show="categories.length > 0" x-cloak>
            <template x-for="categorie in categories" :key="categorie.id">
                <li>
                    <strong x-text="categorie.nom"></strong>
                    <span x-text="categorie.description || 'No description'"></span>
                </li>
            </template>
        </ul>
    </main>
</body>
</html>
```

The route is already registered in `routes/web.php`:

```php
Route::get('/categories-json', function () {
    return view('categoriesApi');
})->name('categories.json');
```

Then open **http://127.0.0.1:8000/categories-json**.

---

## 7. Read the Alpine code

### The state

```js
categories: [],   // the data
loading: true,    // is the request running?
error: null       // did something fail?
```

Alpine keeps these three values. When a value changes, the page updates by itself.

### The request

```js
async loadCategories() {
    try {
        const response = await fetch('/api/categories');
        ...
    }
}
```

- `fetch()` sends an HTTP request. It returns a promise.
- `await` waits for the answer.
- `async` allows the use of `await`.

### The check

```js
if (!response.ok) {
    throw new Error('HTTP ' + response.status);
}
```

`fetch()` does **not** throw an error when the server answers 404 or 500.
It only throws when the network fails.
So you must check `response.ok` yourself.

### The reading

```js
this.categories = await response.json();
```

`response.json()` turns the JSON text into a JavaScript array.
`this.categories =` stores it. Alpine redraws the list.

### The three states

| State | What the user sees |
|---|---|
| Loading | `Loading...` |
| Error | The message, for example `HTTP 404` |
| Success | The list of categories |

Always show these three states. A page that shows nothing is a broken page.

---

## 8. How to test

**Test 1 — the API**

```powershell
curl.exe http://127.0.0.1:8000/api/categories
```

> In PowerShell, `curl` is only an alias for `Invoke-WebRequest`. Use `curl.exe` to get the real curl.

Or simply open the URL in the browser. You must see JSON.

**Test 2 — the error state**

Change the URL in the Alpine code to `/api/does-not-exist`.
Reload the page. You must see `HTTP 404`.

**Test 3 — the empty state**

Delete all the categories. Reload the page.
You must see `No category yet.`

**Test 4 — the tests of the project**

```powershell
php artisan test
```

The project contains real tests for this API:

- `tests/Feature/CategoriesApiTest.php` checks the JSON answer.
- `tests/Feature/CategoriesPageTest.php` checks the HTML page.

---

# Part 3 — Consolidation

## Comparison

| | Blade seed | Alpine fetch |
|---|---|---|
| Who sends the data? | The server | The browser |
| Number of requests | 1 | 2 |
| Loading state | Not needed | Needed |
| Refresh without reload | No | Yes |
| Difficulty | Easy | Medium |

## Exercises

**Exercise 1 — read the road**
Open `routes/web.php`. For the URL `/categories/create`, find the controller method and the Blade file. Write the three names on paper.

**Exercise 2 — one field**
In the Alpine page of Step 3, show only the `nom`. Remove the description. Reload and check the result.

**Exercise 3 — a search box**
Add a search input to the Alpine page.

```html
<input type="search" x-model="query">
```

Then filter the list with `x-for` and an `x-if` condition.
This exercise uses your own data. Do not copy a solution without understanding it.

## Glossary

| Term | Meaning |
|---|---|
| Framework | A ready-made base for an application |
| Route | The link between a URL and a controller |
| Controller | The class that decides what to do |
| Model | The class that represents a table |
| Eloquent | The Laravel tool that talks to the database |
| Migration | A file that creates or changes a table |
| Blade | The Laravel template engine |
| ORM | A tool that maps tables to classes |
| API | A URL that returns data instead of a page |
| JSON | A text format for data |
| `fetch()` | The browser function that sends an HTTP request |
| `await` | Wait for the answer of a promise |
| CSRF | A security token for HTML forms |

## Where to go next

- The official Laravel documentation: https://laravel.com/docs
- The official Alpine documentation: https://alpinejs.dev/start-here
- The README of this lab: `../README.md`

---

## Administrative information

- **Student:** Mohammed Yassir Mesbahi
- **Supervisor:** ES-SARRAJ Fouad
- **Group:** [À compléter]
- **Date:** [À compléter]
