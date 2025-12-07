# Technavi Admin Panel Testing Guide

## Quick Start

### Admin Login Credentials
- **Email:** admin@technavi.com
- **Password:** admin123

### Admin Panel Access URL
- **Dashboard:** http://localhost:8000/admin
- **Login Page:** http://localhost:8000/login

---

## Database Seeding Status

✅ **Seeding Completed Successfully**

The database has been populated with:
- **1 Admin User** (admin@technavi.com)
- **5 Sample Tutorials** across different categories and difficulty levels
- **15 Sample Library Parts** covering various PC component categories

---

## Admin Routes Reference

### Dashboard
| Route | URL | Method | Description |
|-------|-----|--------|-------------|
| Dashboard | `/admin` | GET | Main admin dashboard with statistics |

### User Management
| Route | URL | Method | Description |
|-------|-----|--------|-------------|
| List Users | `/admin/users` | GET | View all users |
| Create User | `/admin/users/create` | GET | Show user creation form |
| Store User | `/admin/users` | POST | Save new user |
| View User | `/admin/users/{id}` | GET | View user details |
| Edit User | `/admin/users/{id}/edit` | GET | Show user edit form |
| Update User | `/admin/users/{id}` | PUT/PATCH | Update user data |
| Delete User | `/admin/users/{id}` | DELETE | Delete user |
| Toggle Status | `/admin/users/{id}/toggle-status` | POST | Activate/deactivate user |

### Tutorial Management
| Route | URL | Method | Description |
|-------|-----|--------|-------------|
| List Tutorials | `/admin/tutorials` | GET | View all tutorials |
| Create Tutorial | `/admin/tutorials/create` | GET | Show tutorial creation form |
| Store Tutorial | `/admin/tutorials` | POST | Save new tutorial |
| View Tutorial | `/admin/tutorials/{id}` | GET | View tutorial details |
| Edit Tutorial | `/admin/tutorials/{id}/edit` | GET | Show tutorial edit form |
| Update Tutorial | `/admin/tutorials/{id}` | PUT/PATCH | Update tutorial data |
| Delete Tutorial | `/admin/tutorials/{id}` | DELETE | Delete tutorial (soft delete) |
| Toggle Publish | `/admin/tutorials/{id}/toggle-publish` | POST | Publish/unpublish tutorial |

### Library Parts Management
| Route | URL | Method | Description |
|-------|-----|--------|-------------|
| List Parts | `/admin/library-parts` | GET | View all library parts |
| Create Part | `/admin/library-parts/create` | GET | Show part creation form |
| Store Part | `/admin/library-parts` | POST | Save new part |
| View Part | `/admin/library-parts/{id}` | GET | View part details |
| Edit Part | `/admin/library-parts/{id}/edit` | GET | Show part edit form |
| Update Part | `/admin/library-parts/{id}` | PUT/PATCH | Update part data |
| Delete Part | `/admin/library-parts/{id}` | DELETE | Delete part (soft delete) |
| Toggle Featured | `/admin/library-parts/{id}/toggle-featured` | POST | Mark/unmark as featured |
| Toggle Availability | `/admin/library-parts/{id}/toggle-availability` | POST | Mark available/unavailable |

---

## Testing Instructions

### 1. Initial Setup Verification

#### 1.1 Access the Application
```bash
# Start the development server if not already running
php artisan serve
```

#### 1.2 Verify Storage Symlink
- Navigate to: http://localhost:8000
- The storage symlink should be active (for image uploads)
- Expected: No errors when accessing the site

#### 1.3 Verify Database Connection
- Check that all migrations have run successfully
- Expected: Users, tutorials, and library_parts tables exist

---

### 2. Admin Authentication Testing

#### 2.1 Login Process
1. Navigate to: http://localhost:8000/login
2. Enter credentials:
   - Email: `admin@technavi.com`
   - Password: `admin123`
3. Click "Login"

**Expected Behavior:**
- ✅ Successful authentication
- ✅ Redirect to admin dashboard (`/admin`)
- ✅ No error messages

#### 2.2 Dashboard Access
1. After login, verify you're on: http://localhost:8000/admin
2. Check dashboard displays:
   - Total users count
   - Total tutorials count
   - Total library parts count
   - Quick action buttons

**Expected Behavior:**
- ✅ Statistics show correct counts (1 user, 5 tutorials, 15 parts)
- ✅ Navigation menu is visible
- ✅ Admin name appears in header

---

### 3. User Management Testing

#### 3.1 List Users
1. Navigate to: `/admin/users`
2. Verify the users table displays

**Expected Behavior:**
- ✅ Admin user (admin@technavi.com) is listed
- ✅ Table shows: Name, Email, Role, Status, Actions
- ✅ "Create New User" button is visible

#### 3.2 View User Details
1. Click "View" on the admin user
2. Navigate to: `/admin/users/1`

**Expected Behavior:**
- ✅ User details are displayed correctly
- ✅ Shows: Name, Email, Role, Phone, Bio, Status
- ✅ "Edit" and "Back" buttons are visible

#### 3.3 Create New User
1. Click "Create New User" from the users list
2. Navigate to: `/admin/users/create`
3. Fill in the form:
   - Name: Test User
   - Email: test@example.com
   - Password: password123
   - Role: User
   - Phone: +1234567890
4. Click "Create User"

**Expected Behavior:**
- ✅ Form validation works
- ✅ User is created successfully
- ✅ Redirect to users list with success message
- ✅ New user appears in the list

#### 3.4 Edit User
1. Click "Edit" on any user
2. Navigate to: `/admin/users/{id}/edit`
3. Modify user information
4. Click "Update User"

**Expected Behavior:**
- ✅ Form is pre-filled with current data
- ✅ Changes are saved successfully
- ✅ Redirect to users list with success message

#### 3.5 Toggle User Status
1. Click "Toggle Status" on a user
2. AJAX request to: `/admin/users/{id}/toggle-status`

**Expected Behavior:**
- ✅ Status changes from Active to Inactive (or vice versa)
- ✅ Button text updates
- ✅ No page reload (AJAX)

#### 3.6 Delete User
1. Click "Delete" on a user
2. Confirm deletion

**Expected Behavior:**
- ✅ Confirmation dialog appears
- ✅ User is removed from the list
- ✅ Success message is displayed
- ⚠️ Cannot delete yourself (admin user)

---

### 4. Tutorial Management Testing

#### 4.1 List Tutorials
1. Navigate to: `/admin/tutorials`
2. Verify tutorials are displayed

**Expected Behavior:**
- ✅ 5 sample tutorials are listed
- ✅ Table shows: Title, Category, Difficulty, Status, Views, Actions
- ✅ Different categories: PC Building, Cooling, Graphics, Components, Aesthetics
- ✅ Different difficulty levels: Beginner, Intermediate, Advanced

#### 4.2 View Tutorial
1. Click "View" on any tutorial
2. Navigate to: `/admin/tutorials/{id}`

**Expected Behavior:**
- ✅ Full tutorial details are displayed
- ✅ Shows: Title, Slug, Description, Content (formatted)
- ✅ Shows: Category, Difficulty, Duration, Video ID
- ✅ Shows: Published status, Views, Author
- ✅ Content is rendered with proper formatting

#### 4.3 Create New Tutorial
1. Click "Create New Tutorial"
2. Navigate to: `/admin/tutorials/create`
3. Fill in the form:
   - Title: "Test Tutorial"
   - Description: "Test description"
   - Content: "# Test Content\nThis is a test."
   - Category: "Testing"
   - Difficulty: "Beginner"
   - Duration: 30 minutes
   - Video ID: test123
4. Click "Create Tutorial"

**Expected Behavior:**
- ✅ Form validation works
- ✅ Slug is auto-generated from title
- ✅ Tutorial is created successfully
- ✅ Redirect to tutorials list with success message

#### 4.4 Edit Tutorial
1. Click "Edit" on any tutorial
2. Navigate to: `/admin/tutorials/{id}/edit`
3. Modify tutorial information
4. Click "Update Tutorial"

**Expected Behavior:**
- ✅ Form is pre-filled with current data
- ✅ WYSIWYG editor or textarea for content
- ✅ Changes are saved successfully
- ✅ Redirect to tutorials list with success message

#### 4.5 Toggle Publish Status
1. Click "Toggle Publish" on a tutorial
2. AJAX request to: `/admin/tutorials/{id}/toggle-publish`

**Expected Behavior:**
- ✅ Status changes between Published/Draft
- ✅ Published timestamp is set/cleared
- ✅ Button text updates
- ✅ No page reload (AJAX)

#### 4.6 Delete Tutorial
1. Click "Delete" on a tutorial
2. Confirm deletion

**Expected Behavior:**
- ✅ Confirmation dialog appears
- ✅ Tutorial is soft-deleted
- ✅ Removed from list
- ✅ Success message is displayed

---

### 5. Library Parts Management Testing

#### 5.1 List Library Parts
1. Navigate to: `/admin/library-parts`
2. Verify parts are displayed

**Expected Behavior:**
- ✅ 15 sample parts are listed
- ✅ Table shows: Name, Category, Manufacturer, Price, Stock, Featured, Available, Actions
- ✅ Various categories: CPU, Graphics Card, Motherboard, Memory, Storage, Power Supply, Cooling, Case
- ✅ Different manufacturers: Intel, AMD, NVIDIA, ASUS, MSI, Corsair, etc.

#### 5.2 View Library Part
1. Click "View" on any library part
2. Navigate to: `/admin/library-parts/{id}`

**Expected Behavior:**
- ✅ Full part details are displayed
- ✅ Shows: Name, Slug, Category, Manufacturer, Model Number
- ✅ Shows: Description, Specifications (JSON formatted)
- ✅ Shows: Price, Currency, Stock Quantity
- ✅ Shows: Featured status, Availability status

#### 5.3 Create New Library Part
1. Click "Create New Library Part"
2. Navigate to: `/admin/library-parts/create`
3. Fill in the form:
   - Name: "Test Component"
   - Category: "Testing"
   - Description: "Test description"
   - Specifications: `{"Test": "Value"}`
   - Manufacturer: "Test Corp"
   - Model Number: "TEST-001"
   - Price: 99.99
   - Stock: 10
4. Click "Create Library Part"

**Expected Behavior:**
- ✅ Form validation works
- ✅ Slug is auto-generated from name
- ✅ Specifications field accepts JSON
- ✅ Part is created successfully
- ✅ Redirect to parts list with success message

#### 5.4 Edit Library Part
1. Click "Edit" on any part
2. Navigate to: `/admin/library-parts/{id}/edit`
3. Modify part information
4. Click "Update Library Part"

**Expected Behavior:**
- ✅ Form is pre-filled with current data
- ✅ Specifications field shows JSON data
- ✅ Changes are saved successfully
- ✅ Redirect to parts list with success message

#### 5.5 Toggle Featured Status
1. Click "Toggle Featured" on a part
2. AJAX request to: `/admin/library-parts/{id}/toggle-featured`

**Expected Behavior:**
- ✅ Featured status changes
- ✅ Button text updates
- ✅ No page reload (AJAX)

#### 5.6 Toggle Availability Status
1. Click "Toggle Availability" on a part
2. AJAX request to: `/admin/library-parts/{id}/toggle-availability`

**Expected Behavior:**
- ✅ Availability status changes
- ✅ Button text updates
- ✅ No page reload (AJAX)

#### 5.7 Delete Library Part
1. Click "Delete" on a part
2. Confirm deletion

**Expected Behavior:**
- ✅ Confirmation dialog appears
- ✅ Part is soft-deleted
- ✅ Removed from list
- ✅ Success message is displayed

---

### 6. File Upload Testing

#### 6.1 Tutorial Thumbnail Upload
1. Create or edit a tutorial
2. Upload an image file for the thumbnail
3. Save the tutorial

**Expected Behavior:**
- ✅ File upload field is present
- ✅ Image is uploaded to storage/app/public/thumbnails
- ✅ Thumbnail path is saved in database
- ✅ Image is accessible via /storage/thumbnails/{filename}

#### 6.2 Library Part Image Upload
1. Create or edit a library part
2. Upload an image file for the part
3. Save the part

**Expected Behavior:**
- ✅ File upload field is present
- ✅ Image is uploaded to storage/app/public/library-parts
- ✅ Image path is saved in database
- ✅ Image is accessible via /storage/library-parts/{filename}

---

### 7. Access Control Testing

#### 7.1 Admin Middleware
1. Log out from admin account
2. Try to access: `/admin`

**Expected Behavior:**
- ✅ Redirect to login page
- ✅ Error message: "Unauthorized access"

#### 7.2 Non-Admin User Access
1. Create a regular user (role: 'user')
2. Login as that user
3. Try to access: `/admin`

**Expected Behavior:**
- ✅ Access denied
- ✅ Redirect or 403 error
- ✅ Message: "Admin access required"

---

## Sample Data Overview

### Tutorials (5 total)

1. **Complete PC Building Guide for Beginners**
   - Category: PC Building
   - Difficulty: Beginner
   - Duration: 120 minutes
   - Status: Published
   - Views: 1523

2. **Advanced CPU Cooling Solutions**
   - Category: Cooling
   - Difficulty: Advanced
   - Duration: 45 minutes
   - Status: Published
   - Views: 892

3. **Choosing the Right Graphics Card**
   - Category: Graphics
   - Difficulty: Intermediate
   - Duration: 30 minutes
   - Status: Published
   - Views: 2341

4. **Motherboard Selection and Features**
   - Category: Components
   - Difficulty: Intermediate
   - Duration: 40 minutes
   - Status: Draft (Unpublished)
   - Views: 0

5. **RGB Lighting and Cable Management**
   - Category: Aesthetics
   - Difficulty: Beginner
   - Duration: 25 minutes
   - Status: Published
   - Views: 567

### Library Parts (15 total)

**CPUs:**
- Intel Core i9-14900K ($589.99)
- AMD Ryzen 9 7950X ($549.99)

**Graphics Cards:**
- NVIDIA GeForce RTX 4080 ($1199.99)
- AMD Radeon RX 7900 XTX ($999.99)

**Motherboards:**
- ASUS ROG Strix Z790-E Gaming ($449.99)
- MSI MAG B650 Tomahawk ($229.99)

**Memory:**
- Corsair Vengeance DDR5 32GB ($149.99)
- G.Skill Trident Z5 RGB 64GB ($289.99)

**Storage:**
- Samsung 990 PRO 2TB NVMe SSD ($179.99)
- WD Black SN850X 1TB NVMe SSD ($99.99)

**Power Supplies:**
- Corsair RM850x 850W 80+ Gold ($139.99)
- Seasonic FOCUS GX-1000 1000W ($189.99)

**Cooling:**
- Noctua NH-D15 chromax.black ($109.95)
- NZXT Kraken X63 280mm AIO ($149.99)

**Case:**
- Lian Li O11 Dynamic EVO ($169.99)

---

## Known Limitations & Future Improvements

### Current Limitations

1. **File Upload Validation**
   - No size limit enforcement
   - Limited file type validation
   - No image dimension checks

2. **Search & Filtering**
   - No search functionality in admin lists
   - No category filtering in tutorials/parts lists
   - No date range filtering

3. **Pagination**
   - No pagination implemented (all records shown)
   - May impact performance with large datasets

4. **Bulk Actions**
   - No bulk delete functionality
   - No bulk status updates
   - No export functionality

5. **Rich Text Editor**
   - Basic textarea for content (no WYSIWYG)
   - Manual markdown formatting required

6. **Image Management**
   - No image preview before upload
   - No image cropping/resizing
   - No delete old image on update

### Future Improvements

1. **Enhanced Security**
   - Implement CSRF token refresh
   - Add rate limiting for API calls
   - Add activity logging

2. **Better UX**
   - Add loading spinners for AJAX actions
   - Implement toast notifications
   - Add confirmation modals with details

3. **Advanced Features**
   - Dashboard analytics charts
   - Tutorial version history
   - Comment moderation system
   - SEO optimization fields

4. **Performance**
   - Implement caching for lists
   - Add database indexing
   - Optimize queries with eager loading

5. **Content Management**
   - Add media library
   - Implement drag-and-drop image upload
   - Add WYSIWYG editor (TinyMCE/CKEditor)

---

## Troubleshooting

### Common Issues

#### Issue: 404 on admin routes
**Solution:** 
- Clear route cache: `php artisan route:clear`
- Verify middleware is loaded: `php artisan route:list`

#### Issue: Images not uploading
**Solution:**
- Check storage symlink: `php artisan storage:link`
- Verify folder permissions (775 for storage/)
- Check `.env` file for correct `FILESYSTEM_DISK` setting

#### Issue: Cannot access admin panel after login
**Solution:**
- Verify user role is 'admin' in database
- Check IsAdmin middleware is applied
- Clear session: `php artisan session:clear`

#### Issue: Soft deleted items still showing
**Solution:**
- Verify model uses `SoftDeletes` trait
- Check query is not using `withTrashed()`

---

## Testing Checklist

Use this checklist to verify all functionality:

### Authentication
- [ ] Login with admin credentials
- [ ] Login redirects to admin dashboard
- [ ] Non-admin users cannot access admin panel
- [ ] Logout functionality works

### Dashboard
- [ ] Statistics display correctly
- [ ] Quick links work
- [ ] Navigation menu is functional

### User Management
- [ ] View all users
- [ ] Create new user
- [ ] Edit user details
- [ ] View user details
- [ ] Toggle user status
- [ ] Delete user
- [ ] Form validation works

### Tutorial Management
- [ ] View all tutorials
- [ ] Create new tutorial
- [ ] Edit tutorial
- [ ] View tutorial details
- [ ] Toggle publish status
- [ ] Delete tutorial (soft delete)
- [ ] Upload thumbnail
- [ ] Form validation works
- [ ] Slug auto-generation works

### Library Parts Management
- [ ] View all parts
- [ ] Create new part
- [ ] Edit part
- [ ] View part details
- [ ] Toggle featured status
- [ ] Toggle availability status
- [ ] Delete part (soft delete)
- [ ] Upload part image
- [ ] JSON specifications validation
- [ ] Form validation works
- [ ] Slug auto-generation works

### File Uploads
- [ ] Storage symlink is active
- [ ] Tutorial thumbnails upload
- [ ] Library part images upload
- [ ] Uploaded files are accessible

---

## Support & Contact

For issues or questions about the admin panel:
- Check Laravel logs: `storage/logs/laravel.log`
- Review migration files in `database/migrations/`
- Verify model relationships in `app/Models/`
- Check controller logic in `app/Http/Controllers/Admin/`

---

**Last Updated:** 2025-12-07  
**Version:** 1.0  
**Testing Status:** ✅ Ready for Testing