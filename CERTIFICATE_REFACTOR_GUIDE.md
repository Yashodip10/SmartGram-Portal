# Certificate Refactoring Guide

## Professional Government Certificate Design Applied

### Structure Applied to All Certificates:

1. **CSS Styling**
   - 3px solid black border on certificate container
   - Professional typography (Segoe UI, Arial)
   - Clean section headers with dark backgrounds
   - Proper spacing and padding (30px+)

2. **Header Section**
   - Left: Government logo emoji (🏛️)
   - Center: Government name, Department, Certificate type
   - Right: Official seal emoji (📜)
   - Border below header

3. **Meta Information**
   - Token No and date display
   - Light gray background

4. **Body Sections**
   - Structured information sections with headings
   - Two-column field layout (50% width each)
   - Field labels (bold, uppercase) + field values
   - Bottom border for clean table-like appearance

5. **Footer Section**
   - Signature area with 3 blocks (Officer, Seal, Date)
   - Disclaimer text in italics
   - Professional footer styling

### Files Refactored:

- ✅ birth_certificate_form.php - COMPLETED
- 🔄 death_certificate_form.php - IN PROGRESS
- 🔄 marriage_certificate_form.php - IN PROGRESS
- 🔄 NoObjection-Certificate_form.php - IN PROGRESS
- 🔄 residential_certificate_form.php - IN PROGRESS
- 🔄 seniar-citizen-certificate_form.php - IN PROGRESS

### Key Features:

- Removed form-like UI (tables with gray boxes)
- Professional government document layout
- Consistent branding across all certificate types
- Print-friendly design
- Page-break handling for mPDF
- Zero impact on backend PHP logic or database operations
