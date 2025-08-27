# Metronic Dashboard Template Guide

## Overview
Template dashboard Metronic telah diimplementasikan untuk sistem AUCTOBID dengan desain modern dan responsif. Template ini menggunakan Metronic 8 framework yang menyediakan komponen UI yang kaya dan profesional.

## 🔗 Official Metronic Links

### **Metronic 8 Official Website**
- **Main Site**: https://keenthemes.com/metronic
- **Demo**: https://preview.keenthemes.com/metronic8/demo1/
- **Documentation**: https://preview.keenthemes.com/metronic8/demo1/documentation/getting-started.html

### **Download & Purchase**
- **Purchase**: https://themeforest.net/item/metronic-responsive-admin-dashboard-template/4021469
- **GitHub**: https://github.com/KeenthemesHub/metronic (untuk yang sudah membeli)

### **Resources**
- **Components**: https://preview.keenthemes.com/metronic8/demo1/documentation/base/utilities.html
- **Icons**: https://preview.keenthemes.com/metronic8/demo1/documentation/icons/keenicons.html
- **Layouts**: https://preview.keenthemes.com/metronic8/demo1/documentation/getting-started/build.html

### **Free Alternatives (Jika tidak ingin membeli)**
- **AdminLTE**: https://adminlte.io/ (Free)
- **CoreUI**: https://coreui.io/ (Free version available)
- **Tabler**: https://tabler.io/ (Free)
- **SB Admin**: https://startbootstrap.com/theme/sb-admin-2 (Free)

## File Structure

### 1. Layout Template
- **File**: `resources/views/layouts/metronic-dashboard.blade.php`
- **Deskripsi**: Template dasar yang menyediakan struktur layout Metronic
- **Features**:
  - Header dengan user menu
  - Sidebar navigation
  - Main content area
  - Footer
  - Responsive design
  - Dark sidebar theme

### 2. Dashboard Implementations

#### Admin Dashboard
- **File**: `resources/views/admin/dashboard-metronic.blade.php`
- **Features**:
  - Stats cards dengan gradient backgrounds
  - Privilege management card
  - System setup card
  - Recent activity timeline
  - Progress indicators

#### Petugas Dashboard
- **File**: `resources/views/petugas/dashboard-metronic.blade.php`
- **Features**:
  - Auction management stats
  - Quick action cards
  - Report generation status
  - Activity timeline
  - Progress tracking

#### User Dashboard
- **File**: `resources/views/user/dashboard-metronic.blade.php`
- **Features**:
  - Bidding statistics
  - Featured auctions grid
  - Recent bids timeline
  - Auction countdown timers
  - Interactive cards

## How to Use

### 1. Extending the Layout
```blade
@extends('layouts.metronic-dashboard')
```

### 2. Required Sections
```blade
@section('title', 'Page Title')
@section('user-initial', 'U')
@section('user-name', 'Username')
@section('user-role', 'User Role')
@section('page-title', 'Dashboard Title')
```

### 3. Optional Sections
```blade
@section('breadcrumb')
    <!-- Breadcrumb items -->
@endsection

@section('sidebar-menu')
    <!-- Navigation menu items -->
@endsection

@section('page-actions')
    <!-- Action buttons -->
@endsection

@section('content')
    <!-- Main content -->
@endsection

@section('styles')
    <!-- Additional CSS -->
@endsection

@section('scripts')
    <!-- Additional JavaScript -->
@endsection
```

## Sidebar Menu Structure

### Menu Item Format
```blade
<div class="menu-item">
    <a class="menu-link active" href="{{ route('route.name') }}">
        <span class="menu-icon">
            <i class="ki-duotone ki-icon-name fs-2">
                <span class="path1"></span>
                <span class="path2"></span>
            </i>
        </span>
        <span class="menu-title">Menu Title</span>
    </a>
</div>
```

### Available Icons (Font Awesome - Sudah Diimplementasikan)
- `fas fa-tachometer-alt`: Dashboard
- `fas fa-gavel`: Auction/Shopping
- `fas fa-plus`: Add/Create
- `fas fa-chart-bar`: Reports/Analytics
- `fas fa-shield-alt`: Security/Privilege
- `fas fa-cogs`: Settings
- `fas fa-tools`: Tools/Setup
- `fas fa-dollar-sign`: Money/Bids
- `fas fa-users`: User Management
- `fas fa-home`: Home/Property
- `fas fa-car`: Vehicle
- `fas fa-motorcycle`: Motorcycle
- `fas fa-building`: Building/Ruko

### Keenicons (Original Metronic - Jika menggunakan full version)
- `ki-duotone ki-element-11`: Dashboard
- `ki-duotone ki-handcart`: Auction/Shopping
- `ki-duotone ki-plus`: Add/Create
- `ki-duotone ki-chart-simple`: Reports/Analytics
- `ki-duotone ki-shield-tick`: Security/Privilege

## Stats Cards

### Card Structure
```blade
<div class="col-md-6 col-lg-6 col-xl-6 col-xxl-3 mb-md-5 mb-xl-10">
    <div class="card card-flush bgi-no-repeat bgi-size-contain bgi-position-x-end h-md-50 mb-5 mb-xl-10" 
         style="background-color: #COLOR;background-image:url('pattern.png')">
        <div class="card-header pt-5">
            <div class="card-title d-flex flex-column">
                <span class="fs-2hx fw-bold text-white me-2 lh-1 ls-n2">VALUE</span>
                <span class="text-white opacity-75 pt-1 fw-semibold fs-6">LABEL</span>
            </div>
        </div>
        <div class="card-body d-flex align-items-end pt-0">
            <div class="d-flex align-items-center flex-column mt-3 w-100">
                <div class="d-flex justify-content-between fw-bold fs-6 text-white opacity-75 w-100 mt-auto mb-2">
                    <span>SUBTITLE</span>
                    <span>PERCENTAGE</span>
                </div>
                <div class="h-8px mx-3 w-100 bg-white bg-opacity-50 rounded">
                    <div class="bg-white rounded h-8px" role="progressbar" style="width: 76%;" 
                         aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>
        </div>
    </div>
</div>
```

### Color Schemes
- **Primary Blue**: `#009EF7`
- **Success Green**: `#17C653`
- **Warning Yellow**: `#FFC700`
- **Danger Red**: `#F1416C`
- **Purple**: `#7239EA`

## Action Cards

### Card with Progress Bars
```blade
<div class="card card-flush h-xl-100">
    <div class="card-header rounded bgi-no-repeat bgi-size-cover bgi-position-y-top bgi-position-x-center align-items-start h-250px" 
         style="background-image:url('background.png')" data-bs-theme="light">
        <h3 class="card-title align-items-start flex-column text-white pt-15">
            <span class="fw-bold fs-2x mb-3">Card Title</span>
            <div class="fs-4 text-white">
                <span class="opacity-75">Card Description</span>
            </div>
        </h3>
    </div>
    <div class="card-body d-flex justify-content-between flex-column px-0 pb-0">
        <div class="mb-7 px-9">
            <!-- Progress items -->
        </div>
        <div class="m-0">
            <a href="#" class="btn btn-primary w-100 py-3">Action Button</a>
        </div>
    </div>
</div>
```

## Timeline Component

### Timeline Structure
```blade
<div class="timeline-label">
    <div class="timeline-item">
        <div class="timeline-label fw-bold text-gray-800 fs-6">TIME</div>
        <div class="timeline-badge">
            <i class="fa fa-genderless text-success fs-1"></i>
        </div>
        <div class="timeline-content d-flex">
            <span class="fw-bold text-gray-800 ps-3">EVENT DESCRIPTION</span>
        </div>
    </div>
</div>
```

## Migration from Old Template

### 1. Update Route Controllers
Ubah return view dari dashboard lama ke dashboard Metronic:
```php
// Dari:
return view('admin.dashboard');

// Ke:
return view('admin.dashboard-metronic');
```

### 2. Update Navigation Links
Pastikan semua route dalam sidebar menu sudah benar dan sesuai dengan routing Laravel.

### 3. Test Responsiveness
Template Metronic sudah responsive, test di berbagai ukuran layar untuk memastikan tampilan optimal.

## Customization

### 1. Colors
Ubah warna di file CSS atau inline styles sesuai brand AUCTOBID.

### 2. Icons
Gunakan icon set Metronic (ki-duotone) atau tambahkan Font Awesome jika diperlukan.

### 3. Additional Components
Metronic menyediakan banyak komponen tambahan yang bisa digunakan sesuai kebutuhan.

## ✅ Current Implementation Status

### **What's Working:**
- ✅ **Bootstrap 5** - Menggunakan CDN Bootstrap 5.3.0
- ✅ **Font Awesome Icons** - Menggunakan Font Awesome 6.4.0 (lebih mudah dari Keenicons)
- ✅ **Custom CSS** - Metronic-style CSS sudah diimplementasikan inline
- ✅ **Responsive Design** - Sudah responsive untuk mobile dan desktop
- ✅ **Dark Sidebar** - Theme gelap untuk sidebar
- ✅ **Interactive Components** - Dropdown, toggle, dll sudah berfungsi
- ✅ **jQuery & Bootstrap JS** - Untuk interaktivity

### **Differences from Original Metronic:**
- 🔄 **Icons**: Menggunakan Font Awesome instead of Keenicons (lebih mudah)
- 🔄 **CSS**: Custom CSS inline instead of Metronic bundle (lebih ringan)
- 🔄 **JS**: Custom JavaScript instead of Metronic bundle (lebih simple)

### **Benefits of Current Implementation:**
- 💰 **Free** - Tidak perlu membeli lisensi Metronic
- 🚀 **Faster Loading** - Hanya load yang diperlukan
- 🛠️ **Easy Customization** - CSS dan JS bisa dimodifikasi langsung
- 📱 **Fully Responsive** - Bekerja di semua device
- 🎨 **Professional Look** - Tampilan mirip Metronic asli

## Notes
- Template menggunakan Bootstrap 5 dan Font Awesome (free)
- Responsive design sudah built-in
- Dark sidebar theme untuk tampilan profesional
- Custom CSS yang meniru style Metronic
- JavaScript functionality untuk interactivity
