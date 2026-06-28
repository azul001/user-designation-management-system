# User & Designation Management System


---

## Key Features

### 1. User Management (CRUD)
- **Unified SPA-style View**: Create, edit, list, and filter users on a single dashboard view without full-page reloads.
- **Asynchronous AJAX Operations**: All creation, updates, and deletion operations occur instantly via Axios.
- **Dynamic Form Validation**: Dynamic error messages are returned in real-time under each input field upon validation failure (status 422).
- **Security & Safety Safeguards**:
  - Non-super admins are blocked from modifying, updating, or deleting the **Super Admin** profile.
  - Users are prohibited from deleting their own active signed-in session.

### 2. Designation Management (CRUD)
- **Title Uniqueness**: Ensures designation titles are unique.
- **Status Control**: Designations can be set as `Active` or `Inactive`. Inactive designations are automatically excluded from the options during user registration or updates.

### 3. Interactive Real-time Filtering
- Users can filter the user directory by **Designation** and/or **Status** (Active/Inactive) in real-time. 

### 4. Statistics Dashboard
- A dashboard screen displaying clean, visually distinct metric cards:
  - **Total Designations**: Total count of designations.
  - **Total Users**: Total count all registered users.
  - **Active Users**:  Total count of active users 
  - **Inactive Users**:  Total count of inactive users

### 5. Authentication & Security
- Fully integrated auth system providing:
  - Register, Login, and secure Logout.
  - Profile Management,


---
