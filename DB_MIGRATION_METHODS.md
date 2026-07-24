If you want to become comfortable with Laravel migrations, don't just memorize `$table->string()` and `$table->foreignId()`. Understand what they generate in the actual SQL database.

Think of a database table like an Excel sheet:

| id | name | email                                   |
| -- | ---- | --------------------------------------- |
| 1  | John | [john@gmail.com](mailto:john@gmail.com) |
| 2  | Jane | [jane@gmail.com](mailto:jane@gmail.com) |

A migration is simply Laravel's way of saying:

> "Create this table structure in the database."

Example:

```php
Schema::create('users', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('email');
    $table->timestamps();
});
```

Laravel converts this into SQL behind the scenes.

---

# 1. PRIMARY KEY (Most Important)

A primary key uniquely identifies every row.

Example:

```php
$table->id();
```

Creates:

```sql
id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY
```

Table:

| id | name |
| -- | ---- |
| 1  | John |
| 2  | Jane |
| 3  | Bob  |

Notice:

* Every value is unique
* Cannot be NULL
* Automatically increments

Without a primary key, identifying records becomes difficult.

Example:

```php
User::find(5);
```

Laravel looks for:

```sql
SELECT * FROM users WHERE id = 5
```

because `id` is the primary key.

---

# 2. INTEGER TYPES

## integer()

```php
$table->integer('age');
```

Stores:

```text
10
25
100
```

Example:

| age |
| --- |
| 20  |
| 35  |

---

## bigInteger()

```php
$table->bigInteger('views');
```

For huge numbers.

Good for:

* Youtube views
* Downloads
* Statistics

---

## tinyInteger()

```php
$table->tinyInteger('status');
```

Often used for status codes:

```php
0 = Pending
1 = Approved
2 = Rejected
```

---

## smallInteger()

```php
$table->smallInteger('score');
```

Smaller range than integer.

Useful for:

* scores
* rankings
* levels

---

# 3. DECIMAL vs FLOAT

Many beginners mess this up.

---

## decimal()

```php
$table->decimal('price', 8, 2);
```

Meaning:

```text
Total digits = 8
Digits after decimal = 2
```

Examples:

```text
99999.99
100.50
15.25
```

Use for:

* Money
* Tax
* Financial calculations

Never use float for money.

---

## float()

```php
$table->float('rating');
```

Examples:

```text
4.7
3.2
9.8
```

Use for:

* Scientific calculations
* Measurements

Float can lose precision.

Example:

```php
0.1 + 0.2
```

May become:

```text
0.30000000004
```

---

# 4. STRING TYPES

## string()

```php
$table->string('name');
```

Creates:

```sql
VARCHAR(255)
```

Stores:

```text
John
Apple
Laravel
```

Most commonly used column type.

---

## char()

Fixed length.

```php
$table->char('country_code', 2);
```

Examples:

```text
US
IN
UK
```

Always 2 characters.

---

# 5. TEXT TYPES

When strings become very large.

---

## text()

```php
$table->text('description');
```

Good for:

* Blog content
* Product descriptions

---

## mediumText()

Bigger.

```php
$table->mediumText('article');
```

---

## longText()

Huge text.

```php
$table->longText('content');
```

Used for:

* Entire books
* Large HTML content

---

# 6. DATE & TIME

---

## date()

```php
$table->date('birth_date');
```

Stores:

```text
2026-01-15
```

---

## time()

```php
$table->time('start_time');
```

Stores:

```text
15:30:00
```

---

## dateTime()

```php
$table->dateTime('published_at');
```

Stores:

```text
2026-01-15 14:25:00
```

---

## timestamp()

```php
$table->timestamp('verified_at');
```

Usually used for events.

Example:

```text
User verified email at this exact moment
```

---

## timestamps()

Very common.

```php
$table->timestamps();
```

Creates:

```php
created_at
updated_at
```

Example:

| created_at | updated_at |
| ---------- | ---------- |
| 2026-01-01 | 2026-01-05 |

Laravel automatically updates these.

---

## softDeletes()

```php
$table->softDeletes();
```

Creates:

```php
deleted_at
```

Instead of actually deleting:

```php
User::destroy(5);
```

Laravel sets:

```text
deleted_at = 2026-06-09 10:00:00
```

Record still exists.

This is called soft deletion.

---

# 7. BOOLEAN

```php
$table->boolean('is_active');
```

Stores:

```text
0 = false
1 = true
```

Example:

| is_active |
| --------- |
| 1         |
| 0         |

---

# 8. ENUM

```php
$table->enum('status', [
    'pending',
    'approved',
    'rejected'
]);
```

Only these values allowed.

Valid:

```text
pending
approved
```

Invalid:

```text
hello
```

Database rejects it.

---

# 9. BINARY

```php
$table->binary('file');
```

Stores raw binary data.

Examples:

* Images
* PDFs
* Encrypted data

Usually files are stored on disk/cloud instead.

---

# 10. UUID

Normal IDs:

```text
1
2
3
4
```

UUID:

```text
550e8400-e29b-41d4-a716-446655440000
```

Migration:

```php
$table->uuid('id')->primary();
```

Advantages:

* Hard to guess
* Better for public APIs

---

# 11. ULID

Modern alternative to UUID.

```php
$table->ulid('id')->primary();
```

Looks like:

```text
01H7FZGJ7Z8C7M5H1N4K3P6Q9R
```

Advantages:

* Sortable
* Smaller
* Faster indexes

---

# 12. REMEMBER TOKEN

```php
$table->rememberToken();
```

Creates:

```php
remember_token
```

Used by Laravel authentication.

"Remember Me" checkbox uses this.

---

# FOREIGN KEYS (THE IMPORTANT RELATIONSHIP STUFF)

Imagine:

## users table

| id | name |
| -- | ---- |
| 1  | John |
| 2  | Jane |

## posts table

| id | title   | user_id |
| -- | ------- | ------- |
| 1  | Hello   | 1       |
| 2  | Laravel | 1       |
| 3  | PHP     | 2       |

Here:

```text
user_id
```

points to:

```text
users.id
```

This is a foreign key.

---

# foreignId()

Laravel way:

```php
$table->foreignId('user_id');
```

Creates:

```sql
BIGINT UNSIGNED
```

---

# Add Constraint

```php
$table->foreignId('user_id')
      ->constrained();
```

Laravel assumes:

```text
users table
id column
```

Equivalent SQL:

```sql
FOREIGN KEY (user_id)
REFERENCES users(id)
```

---

# Why Foreign Keys Matter

Suppose:

```php
posts.user_id = 9999
```

but user 9999 doesn't exist.

Without foreign keys:

✅ Database accepts bad data

With foreign keys:

❌ Database rejects it

This protects data integrity.

---

# CASCADE DELETE

Example:

```php
$table->foreignId('user_id')
      ->constrained()
      ->cascadeOnDelete();
```

Suppose:

User:

```text
id = 1
```

Posts:

```text
user_id = 1
```

Delete user:

```php
User::find(1)->delete();
```

Then all related posts automatically delete.

---

# RESTRICT DELETE

```php
$table->foreignId('user_id')
      ->constrained()
      ->restrictOnDelete();
```

Now:

If posts exist,

```php
DELETE user
```

fails.

Database says:

```text
Cannot delete parent record.
```

---

# SET NULL ON DELETE

```php
$table->foreignId('user_id')
      ->nullable()
      ->constrained()
      ->nullOnDelete();
```

Before:

| id | user_id |
| -- | ------- |
| 1  | 5       |

Delete user 5:

After:

| id | user_id |
| -- | ------- |
| 1  | NULL    |

---

# foreignIdFor()

Instead of:

```php
$table->foreignId('user_id')
      ->constrained();
```

You can write:

```php
$table->foreignIdFor(User::class)
      ->constrained();
```

Laravel derives:

```php
user_id
```

automatically.

---

# INDEXES

Databases are like books.

Without an index:

```sql
SELECT * FROM users
WHERE email = 'john@gmail.com'
```

Database reads every row.

With an index:

```php
$table->index('email');
```

Database uses a lookup structure.

Much faster.

---

## unique()

```php
$table->string('email')->unique();
```

Now:

```text
john@gmail.com
john@gmail.com
```

Second insert fails.

Useful for:

* emails
* usernames
* slugs

---

# COMPOSITE INDEX

```php
$table->index([
    'first_name',
    'last_name'
]);
```

Useful when searching both columns together.

---

# COLUMN MODIFIERS

## nullable()

```php
$table->string('middle_name')->nullable();
```

Allows:

```text
NULL
```

---

## default()

```php
$table->boolean('active')
      ->default(true);
```

New rows automatically get:

```text
1
```

---

## comment()

```php
$table->integer('status')
      ->comment('0=pending,1=approved');
```

Adds documentation inside DB.

---

## after()

```php
$table->string('phone')
      ->after('email');
```

Adds column after email.

Mostly MySQL-specific.

---

# MODIFYING TABLES

Add column:

```php
Schema::table('users', function (Blueprint $table) {
    $table->string('phone');
});
```

---

Rename:

```php
$table->renameColumn(
    'phone',
    'mobile'
);
```

---

Drop:

```php
$table->dropColumn('phone');
```

---

Drop Foreign Key:

```php
$table->dropForeign(['user_id']);
```

---

Drop Index:

```php
$table->dropIndex(['email']);
```

---

# A REAL-WORLD EXAMPLE

Users have many posts.

```php
Schema::create('posts', function (Blueprint $table) {
    $table->id();

    $table->foreignId('user_id')
          ->constrained()
          ->cascadeOnDelete();

    $table->string('title');
    $table->text('body');

    $table->boolean('published')
          ->default(false);

    $table->timestamps();
});
```

This creates:

* Primary Key → `id`
* Foreign Key → `user_id`
* String → `title`
* Large Text → `body`
* Boolean → `published`
* Created/Updated timestamps

and enforces:

```text
One User → Many Posts
```

---

## Things still left that beginners often miss

### 1. Unsigned columns

```php
$table->unsignedInteger('stock');
```

No negative values allowed.

```text
10 ✅
0 ✅
-5 ❌
```

---

### 2. JSON columns

Very common nowadays.

```php
$table->json('settings');
```

Data:

```json
{
  "theme": "dark",
  "notifications": true
}
```

---

### 3. Morphs (Polymorphic Relationships)

Used when one table can belong to multiple models.

Example:

Comments can belong to:

* Post
* Video
* Product

```php
$table->morphs('commentable');
```

Creates:

```php
commentable_id
commentable_type
```

Laravel uses these two columns to determine the related model.

---

### 4. Pivot Tables (Many-to-Many)

Users and Roles:

A user can have many roles.

A role can belong to many users.

Pivot table:

```php
Schema::create('role_user', function (Blueprint $table) {
    $table->foreignId('user_id')->constrained();
    $table->foreignId('role_id')->constrained();
});
```

Data:

| user_id | role_id |
| ------- | ------- |
| 1       | 1       |
| 1       | 2       |
| 2       | 1       |

This is the foundation of many-to-many relationships.

If you understand **Primary Keys, Foreign Keys, Indexes, One-to-One, One-to-Many, Many-to-Many, and Polymorphic Relationships**, you've covered about 90% of the database concepts you'll use daily in Laravel.
