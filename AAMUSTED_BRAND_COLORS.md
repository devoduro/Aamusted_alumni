# AAMUSTED Alumni Brand Colors Guide

## Official Brand Colors

### Primary Color - Burgundy/Magenta
**Hex:** `#9E1C60`

**Usage:** Main branding, primary actions, navigation highlights, alumni-focused elements

**Color Scale:**
- 50: `#fdf2f8` - Lightest tint
- 100: `#fce7f3`
- 200: `#fbcfe8`
- 300: `#f9a8d4`
- 400: `#f472b6`
- 500: `#9E1C60` ⭐ **Main Primary**
- 600: `#8B1854`
- 700: `#781448`
- 800: `#65103C`
- 900: `#520C30` - Darkest shade

---

### Secondary Color - Golden Yellow
**Hex:** `#F5AD18`

**Usage:** Accent elements, secondary buttons, highlights, administrative features

**Color Scale:**
- 50: `#fffef7` - Lightest tint
- 100: `#fffbeb`
- 200: `#fef3c7`
- 300: `#fde68a`
- 400: `#fcd34d`
- 500: `#F5AD18` ⭐ **Main Secondary**
- 600: `#d97706`
- 700: `#b45309`
- 800: `#92400e`
- 900: `#78350f` - Darkest shade

---

### Accent Color - Forest Green
**Hex:** `#228B22`

**Usage:** Success states, verified badges, positive indicators, active mentorships

**Color Scale:**
- 50: `#f0fdf4` - Lightest tint
- 100: `#dcfce7`
- 200: `#bbf7d0`
- 300: `#86efac`
- 400: `#4ade80`
- 500: `#228B22` ⭐ **Main Accent**
- 600: `#16a34a`
- 700: `#15803d`
- 800: `#166534`
- 900: `#14532d` - Darkest shade

---

## Gradient Classes

### Background Gradients
```css
.gradient-bg {
    background: linear-gradient(135deg, #9E1C60 0%, #520C30 100%);
}

.gradient-bg-alt {
    background: linear-gradient(135deg, #F5AD18 0%, #9E1C60 100%);
}

.alumni-gradient {
    background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 50%, #228B22 100%);
}
```

### Text Gradients
```css
.gradient-text {
    background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 50%, #9E1C60 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}
```

### Border Gradients
```css
.gradient-border {
    border-image: linear-gradient(135deg, #9E1C60 0%, #520C30 100%) 1;
}
```

---

## Tailwind Usage Examples

### Backgrounds
```html
<!-- Primary backgrounds -->
<div class="bg-primary-500">Main primary</div>
<div class="bg-primary-50">Light primary background</div>

<!-- Secondary backgrounds -->
<div class="bg-secondary-500">Main secondary</div>
<div class="bg-secondary-100">Light secondary background</div>

<!-- Accent backgrounds -->
<div class="bg-accent-500">Main accent</div>
<div class="bg-accent-100">Light accent background</div>
```

### Text Colors
```html
<h1 class="text-primary-600">Primary heading</h1>
<p class="text-secondary-600">Secondary text</p>
<span class="text-accent-600">Accent text</span>
```

### Borders
```html
<div class="border-2 border-primary-500">Primary border</div>
<div class="border border-secondary-200">Light secondary border</div>
```

### Hover States
```html
<button class="bg-primary-600 hover:bg-primary-700">Primary Button</button>
<button class="bg-secondary-600 hover:bg-secondary-700">Secondary Button</button>
<button class="bg-accent-600 hover:bg-accent-700">Accent Button</button>
```

### Focus States
```html
<input class="focus:border-primary-500 focus:ring-primary-500">
<select class="focus:border-secondary-500 focus:ring-secondary-500">
```

---

## Page-Specific Color Usage

### Dashboard
- **Statistics Cards:** Primary, Secondary, and Accent gradients
- **Quick Actions:** Primary and Secondary colors
- **Charts:** Primary for expenses, Accent for income

### Alumni Directory
- **Hero Section:** Primary to Secondary gradient
- **Search Filters:** Primary focus states
- **Alumni Cards:** Primary gradients for photos
- **Skills Tags:** Primary theme

### Job Board
- **Statistics:** Primary, Secondary, and Accent
- **Job Cards:** Primary gradients
- **Featured Badges:** Secondary colors
- **Remote Badges:** Accent colors

### Mentorship
- **Mentee Section:** Primary theme
- **Mentor Section:** Secondary theme
- **Active Status:** Accent colors

### Finance
- **Income:** Accent colors
- **Expenses:** Primary colors
- **Events:** Secondary colors

### Announcements
- **Categories:** Color-coded with brand colors
- **Status Badges:** Primary, Secondary, Accent
- **Action Buttons:** Brand gradient themes

---

## Brand Consistency Checklist

✅ All layout files updated with AAMUSTED colors
✅ Tailwind config includes all color scales
✅ Custom CSS gradients use brand colors
✅ Dashboard uses consistent color themes
✅ Alumni directory branded correctly
✅ Job board matches brand identity
✅ Mentorship page color-coded
✅ Finance page uses semantic colors
✅ Announcements properly themed
✅ Member management consistent

---

## Files Updated

### Configuration Files
- `/tailwind.config.js` - Tailwind color configuration
- `/resources/css/app.css` - Custom gradient styles

### Layout Files
- `/resources/views/components/app-layout.blade.php` - Main admin layout
- `/resources/views/components/public-layout.blade.php` - Public pages layout
- `/resources/views/components/student-app-layout.blade.php` - Student portal layout

### Page Views
- All dashboard, alumni, jobs, mentorship, finance, and announcement views

---

## Design Principles

1. **Primary (#9E1C60)** - Use for main branding and primary user actions
2. **Secondary (#F5AD18)** - Use for secondary actions and administrative features
3. **Accent (#228B22)** - Use for success states and positive indicators

4. **Consistency** - Maintain color usage across similar elements
5. **Accessibility** - Ensure proper contrast ratios for readability
6. **Hierarchy** - Use color to establish visual importance

---

## Quick Reference

| Color | Hex | RGB | Usage |
|-------|-----|-----|-------|
| Primary | #9E1C60 | rgb(158, 28, 96) | Main branding, primary actions |
| Secondary | #F5AD18 | rgb(245, 173, 24) | Secondary actions, highlights |
| Accent | #228B22 | rgb(34, 139, 34) | Success, verification, positive |

---

**Last Updated:** November 11, 2025
**System:** AAMUSTED Alumni Management System
**Version:** 2.0
