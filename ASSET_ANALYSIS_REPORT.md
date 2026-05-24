# Digi-Gram Asset & Code Analysis Report

**Generated**: April 8, 2026

---

## EXECUTIVE SUMMARY

### Key Findings:

- **Total Custom PHP Files**: 41 files (all necessary)
- **CSS Files**: 1 unused (style.css)
- **JS Files**: 1 unused (app2.js), 1 active (app.js)
- **Unused Assets**: ~48 files (138+ MB)
- **Duplicate Files**: 1 file (g5 - Copy - Copy.jpg)
- **Commented-out Code**: 6 major sections (500+ lines)

### Estimated Cleanup Savings: **100+ MB**

---

## 1. ASSETS BY STATUS

### ✅ ACTIVELY USED ASSETS

#### Certificate Assets (8 files - ALL REQUIRED)

Located: `/certificate/assets/`

- ashok.jpeg - Government logo
- birth_logo.jpg - Certification logo
- logo.jpeg - Official seal
- qr.jpeg - QR code for documents
- sign.jpg - Digital signature
- stamp.jpg - Official stamp
- husband_photo.png - Template for marriage certs
- wife_photo.png - Template for marriage certs

**Usage**: Certificate PDF generation

#### User Authentication Assets (5 files - ALL REQUIRED)

Located: `/user/assets/`

- regi-bg1.jpg - Registration background
- regi-bg2.jpg - Registration background variant
- regi-bg3.jpg - Registration background variant
- regi-bg4.jpeg - Registration background variant
- regi-bg5.jpeg - Registration background variant

**Usage**: User registration & OTP verification pages

#### Admin Assets (2 files - ALL REQUIRED)

Located: `/admin/assets/`

- regi-bg1.jpg - Admin login background
- profileimg.jpeg - Admin profile image

**Usage**: Admin login & dashboard

---

### ❌ COMPLETELY UNUSED ASSETS (45+ files)

#### CRITICAL: Massive Video Files (138+ MB)

Located: `/assets/`
| File | Size | Status |
|------|------|--------|
| video02.mp4 | **63.81 MB** | ❌ NEVER USED |
| video02.a.mp4 | **45.46 MB** | ❌ NEVER USED |
| video01.mp4 | **28.89 MB** | ❌ NEVER USED |

**Impact**: These 3 files alone consume 138+ MB of disk space with ZERO functionality

#### Gallery Images (22 files - ~3.5 MB)

| Series    | Files               | Size    | Status    |
| --------- | ------------------- | ------- | --------- |
| Gallery 1 | g1-g14.jpg, g17.jpg | ~3.5 MB | ❌ UNUSED |
| Gallery 2 | gl1-gl9.jpg         | ~2.3 MB | ❌ UNUSED |

#### Slide/Carousel Images (8 files - ~1.2 MB)

- slide0.1.jpg (2.94 MB) - Super large, never used
- slide1.jpg through slide7.jpg
- slode0.2.jpg (typo in name?)

#### Team Photos (3 files)

- harshalphoto2.jpeg
- VIJAYPHOTO2.jpg
- yashodipphoto2.jpeg

#### Stock Photos (2 files)

- rocksfont-editor-ypkm_xzsn38-unsplash.jpg
- shruti-singh-ilp4a4XCFUU-unsplash.jpg

#### Map Images (3 files)

- map.png, map2.png, map3.png

#### Miscellaneous (5 files)

- gram-office.jpg (1.33 KB placeholder)
- user.jpg (redundant copy)
- profileimg.jpeg (redundant copy)

---

## 2. DUPLICATE FILES

| File                 | Duplicate Of | Size      | Action |
| -------------------- | ------------ | --------- | ------ |
| g5 - Copy - Copy.jpg | g5.jpg       | 247.92 KB | DELETE |

---

## 3. CSS FILE ANALYSIS

| File       | Location  | Status    | Size    | Notes                                           |
| ---------- | --------- | --------- | ------- | ----------------------------------------------- |
| style.css  | Root      | ❌ UNUSED | Unknown | Completely commented out in index.php (line 12) |
| Inline CSS | index.php | ✅ USED   | ~60 KB  | Embedded throughout file                        |
| Inline CSS | nav.php   | ✅ USED   | ~5 KB   | Navigation styles                               |

**Note**: All actual styling uses inline CSS in HTML. External style.css is redundant.

---

## 4. JAVASCRIPT FILE ANALYSIS

| File    | Location | Status    | Loaded In             | Function                                           |
| ------- | -------- | --------- | --------------------- | -------------------------------------------------- |
| app.js  | Root     | ✅ ACTIVE | index.php (line 2348) | Image gallery carousel & dropdown menu             |
| app2.js | Root     | ❌ UNUSED | Never                 | Contains only toggleDropdown() - already in app.js |

---

## 5. PHP FILES INVENTORY (41 files - ALL NECESSARY)

### By Module:

- **Root**: 2 files (index.php, nav.php)
- **Admin**: 6 files (admin module management)
- **Certificate**: 6 files (cert generation/templates)
- **Citizen Corner**: 3 files (complaints, feedback)
- **Database**: 1 file (db.php - db connection)
- **Notice**: 5 files (notice management)
- **Services**: 9 files (certificate forms & services page)
- **User**: 8 files (authentication, registration, profiles)
- **Reports**: 1 file (reporting module)

**All PHP files are actively used in the application.**

---

## 6. COMMENTED-OUT CODE SECTIONS

### In index.php:

| Line(s)   | Description                         | Size           | Type |
| --------- | ----------------------------------- | -------------- | ---- |
| 12        | CSS link commented out              | 1 line         | HTML |
| 1007-1040 | Video gallery CSS block             | ~33 lines      | CSS  |
| 633-642   | History heading CSS                 | ~9 lines       | CSS  |
| 1265-1416 | Original footer CSS (now replaced)  | **150+ lines** | CSS  |
| 1562-1589 | Services section CSS (now replaced) | ~27 lines      | CSS  |
| Line 2000 | HTML template comment               | ~3 lines       | HTML |

**Total Commented Code**: 250+ lines (should be removed)

### In nav.php:

- Line 57 & 75: CSS debug comments (2 lines)

### In other files:

- certificate/senior-citizen.php line 405: Template code comment
- notice/view_notice.php line 20: CSS experiment comment

---

## 7. CLEANUPABLE ASSETS CHECKLIST

### SAFE TO DELETE IMMEDIATELY:

- [ ] `/assets/video02.mp4` - **63.81 MB saved**
- [ ] `/assets/video02.a.mp4` - **45.46 MB saved**
- [ ] `/assets/video01.mp4` - **28.89 MB saved**
- [ ] `/assets/g*` image series (13 files)
- [ ] `/assets/gl*` image series (9 files)
- [ ] `/assets/slide*.jpg` (8 files)
- [ ] `/assets/rocksfont*.jpg`
- [ ] `/assets/shruti-singh*.jpg`
- [ ] `/assets/harshalphoto2.jpeg`
- [ ] `/assets/VIJAYPHOTO2.jpg`
- [ ] `/assets/yashodipphoto2.jpeg`
- [ ] `/assets/map*.png` (3 files)
- [ ] `/assets/gram-office.jpg`
- [ ] `/assets/user.jpg` (redundant)
- [ ] `/assets/profileimg.jpeg` (exists in admin/assets)
- [ ] `/assets/g5 - Copy - Copy.jpg` (duplicate)
- [ ] `style.css` (completely unused)
- [ ] `app2.js` (never called)

**Total Cleanup Potential: 138+ MB**

---

## 8. CODE CLEANUP RECOMMENDATIONS

### Remove These Comment Blocks:

1. Lines 1007-1040 in index.php (video gallery CSS)
2. Lines 633-642 in index.php (history heading CSS)
3. Lines 1265-1416 in index.php (old footer CSS) ← LARGEST
4. Lines 1562-1589 in index.php (old services CSS)
5. All debug comments in nav.php

**Time to Save**: 300+ lines of clutter

---

## 9. ASSETS CURRENTLY IMPORTED

### External Resources (Always Loaded):

```html
<!-- CDN Libraries -->
<link
  rel="stylesheet"
  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
/>
<link href="https://fonts.googleapis.com/css2?family=Montserrat...Poppins" />

<!-- Local JavaScript -->
<script src="app.js"></script>
```

### Local Assets Imported:

- **Certificate**: All certificate asset files
- **Admin**: regi-bg1.jpg, profileimg.jpeg
- **User**: regi-bg1-5.jpg/jpeg files
- **Images**: None in index.php (uses Font Awesome icons only)
- **Videos**: None loaded in any page

---

## 10. FILE SIZE ANALYSIS

| Category          | Files  | Total Size    | Status    |
| ----------------- | ------ | ------------- | --------- |
| **Used Videos**   | 0      | 0 MB          | ✅        |
| **Unused Videos** | 3      | **138.16 MB** | ❌ DELETE |
| **Used Images**   | 15     | ~500 KB       | ✅ KEEP   |
| **Unused Images** | 30+    | ~5 MB         | ❌ DELETE |
| **Used CSS**      | Inline | ~65 KB        | ✅ KEEP   |
| **Unused CSS**    | 1      | Unknown       | ❌ DELETE |
| **Used JS**       | 1      | ~2-3 KB       | ✅ KEEP   |
| **Unused JS**     | 1      | ~1 KB         | ❌ DELETE |
| **PHP Files**     | 41     | All necessary | ✅ KEEP   |

---

## 11. ACTION ITEMS

### Immediate (High Priority):

1. ✂️ Delete 3 video files (138+ MB)
2. ✂️ Delete 48 unused image files (~5 MB)
3. ✂️ Delete duplicate: g5 - Copy - Copy.jpg
4. ✂️ Delete unused CSS: style.css
5. ✂️ Delete unused JS: app2.js

### Short-term (Medium Priority):

1. 🧹 Remove 250+ lines of commented-out code
2. 📊 Consider minifying inline CSS
3. 🔍 Verify all asset paths work correctly after cleanup

### Long-term (Low Priority):

1. 📁 Move inline CSS to separate external file
2. 📊 Optimize remaining images (consider WebP format)
3. 🎯 Document final asset structure

---

## 12. CONCLUSION

**Current State**: Bloated with 138+ MB of unused media and dead code
**After Cleanup**: Streamlined project with only necessary assets
**Disk Savings**: 100+ MB (significant reduction)
**Code Quality**: Much cleaner without 250+ lines of comments

**Recommendation**: Proceed with aggressive cleanup of all identified unused files and commented code sections.

---

_End of Report_
