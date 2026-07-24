For database visualization, these are the best tools:

### 1. Most Recommended: `dbdiagram.io`

[dbdiagram.io](https://dbdiagram.io?utm_source=chatgpt.com)

You paste SQL or DBML and it automatically creates:

* ERD (Entity Relationship Diagram)
* Foreign key relationships
* Cardinality (1:N, M:N)
* Export to PNG/PDF
* Export to SQL

Example:

```sql
CREATE TABLE users (
    id BIGINT PRIMARY KEY,
    email VARCHAR(255)
);

CREATE TABLE roles (
    id BIGINT PRIMARY KEY,
    name VARCHAR(100)
);

CREATE TABLE user_roles (
    user_id BIGINT,
    role_id BIGINT,
    PRIMARY KEY (user_id, role_id),
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (role_id) REFERENCES roles(id)
);
```

Paste → diagram generated instantly.

---

### 2. Professional Alternative

[DrawSQL](https://drawsql.app?utm_source=chatgpt.com)

Great for:

* Team collaboration
* Documentation
* SaaS architecture diagrams

---

### 3. Open Source

[SchemaSpy](https://schemaspy.org?utm_source=chatgpt.com)

Generates complete database documentation.

---

### 4. Mermaid (GitHub Friendly)

[Mermaid Live Editor](https://mermaid.live?utm_source=chatgpt.com)

You can write:

```mermaid
erDiagram

USERS ||--o{ USER_ROLES : has
ROLES ||--o{ USER_ROLES : assigned

ROLES ||--o{ ROLE_PERMISSIONS : contains
PERMISSIONS ||--o{ ROLE_PERMISSIONS : belongs
```

And get a diagram.

---

# Enterprise RBAC Schema

If I were building a serious SaaS RBAC system today, I'd start with this structure.

## Users

```sql
CREATE TABLE users (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255),
    email VARCHAR(255) UNIQUE,
    password_hash VARCHAR(255),
    status VARCHAR(50),
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

---

## Roles

```sql
CREATE TABLE roles (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) UNIQUE,
    description TEXT,
    is_system_role BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

---

## Permissions

```sql
CREATE TABLE permissions (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(150) UNIQUE,
    resource VARCHAR(100),
    action VARCHAR(100),
    description TEXT,
    created_at TIMESTAMP
);
```

Examples:

```text
users.view
users.create
users.update
users.delete

projects.view
projects.create

reports.export
```

---

## User Roles

```sql
CREATE TABLE user_roles (
    user_id BIGINT,
    role_id BIGINT,

    PRIMARY KEY(user_id, role_id),

    FOREIGN KEY(user_id)
        REFERENCES users(id)
        ON DELETE CASCADE,

    FOREIGN KEY(role_id)
        REFERENCES roles(id)
        ON DELETE CASCADE
);
```

---

## Role Permissions

```sql
CREATE TABLE role_permissions (
    role_id BIGINT,
    permission_id BIGINT,

    PRIMARY KEY(role_id, permission_id),

    FOREIGN KEY(role_id)
        REFERENCES roles(id)
        ON DELETE CASCADE,

    FOREIGN KEY(permission_id)
        REFERENCES permissions(id)
        ON DELETE CASCADE
);
```

---

## Organizations

```sql
CREATE TABLE organizations (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255),
    slug VARCHAR(255) UNIQUE,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

---

## Organization Users

```sql
CREATE TABLE organization_users (
    organization_id BIGINT,
    user_id BIGINT,

    PRIMARY KEY(organization_id, user_id),

    FOREIGN KEY(organization_id)
        REFERENCES organizations(id)
        ON DELETE CASCADE,

    FOREIGN KEY(user_id)
        REFERENCES users(id)
        ON DELETE CASCADE
);
```

---

## Teams

```sql
CREATE TABLE teams (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    organization_id BIGINT,
    name VARCHAR(255),

    FOREIGN KEY(organization_id)
        REFERENCES organizations(id)
        ON DELETE CASCADE
);
```

---

## Team Members

```sql
CREATE TABLE team_members (
    team_id BIGINT,
    user_id BIGINT,

    PRIMARY KEY(team_id, user_id),

    FOREIGN KEY(team_id)
        REFERENCES teams(id)
        ON DELETE CASCADE,

    FOREIGN KEY(user_id)
        REFERENCES users(id)
        ON DELETE CASCADE
);
```

---

## User Permission Overrides

```sql
CREATE TABLE user_permissions (
    user_id BIGINT,
    permission_id BIGINT,
    allow BOOLEAN DEFAULT TRUE,

    PRIMARY KEY(user_id, permission_id),

    FOREIGN KEY(user_id)
        REFERENCES users(id)
        ON DELETE CASCADE,

    FOREIGN KEY(permission_id)
        REFERENCES permissions(id)
        ON DELETE CASCADE
);
```

---

## Role Hierarchy

```sql
CREATE TABLE role_hierarchy (
    parent_role_id BIGINT,
    child_role_id BIGINT,

    PRIMARY KEY(parent_role_id, child_role_id),

    FOREIGN KEY(parent_role_id)
        REFERENCES roles(id)
        ON DELETE CASCADE,

    FOREIGN KEY(child_role_id)
        REFERENCES roles(id)
        ON DELETE CASCADE
);
```

---

## Features

```sql
CREATE TABLE features (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) UNIQUE,
    description TEXT
);
```

---

## Role Features

```sql
CREATE TABLE role_features (
    role_id BIGINT,
    feature_id BIGINT,

    PRIMARY KEY(role_id, feature_id),

    FOREIGN KEY(role_id)
        REFERENCES roles(id)
        ON DELETE CASCADE,

    FOREIGN KEY(feature_id)
        REFERENCES features(id)
        ON DELETE CASCADE
);
```

---

## Audit Logs

```sql
CREATE TABLE audit_logs (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT,
    action VARCHAR(255),
    resource_type VARCHAR(100),
    resource_id BIGINT,
    ip_address VARCHAR(50),
    created_at TIMESTAMP,

    FOREIGN KEY(user_id)
        REFERENCES users(id)
);
```

---

# Relationship Overview

```text
Users
 ├── UserRoles
 │     └── Roles
 │            ├── RolePermissions
 │            │       └── Permissions
 │            │
 │            ├── RoleHierarchy
 │            │
 │            └── RoleFeatures
 │                    └── Features
 │
 ├── UserPermissions
 │       └── Permissions
 │
 ├── OrganizationUsers
 │       └── Organizations
 │
 └── TeamMembers
         └── Teams
                 └── Organizations
```

If you paste the SQL above into **dbdiagram.io**, you'll get a proper enterprise-grade RBAC ER diagram with all relationships automatically drawn. For a real SaaS product, I'd probably start with only:

```text
users
roles
permissions
user_roles
role_permissions
audit_logs
```

and then add organizations, teams, feature flags, and permission overrides only when the business actually needs them. That keeps complexity manageable while preserving a clean upgrade path.
