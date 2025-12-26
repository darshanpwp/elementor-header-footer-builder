# Elementor Header & Footer Builder

A professional, OOP-based WordPress plugin to build custom Headers and Footers using the Free version of Elementor.

## 🚀 Features
- **Top-Level Admin Menu**: Easy access via "EHF Builder" menu.
- **Elementor Canvas Editor**: Specifically optimized for Header/Footer design.
- **Advanced Display Conditions**: Repeater-style rules (Entire Site, Homepage, Specific Page IDs, etc.).
- **User Role Targeting**: Show different headers to logged-in vs logged-out users.
- **Theme Compatibility**: Supports Elementor Theme Locations and automatic CSS hiding for popular themes (Astra, Hello, etc.).
- **WPCS Compliant**: Code strictly follows WordPress Coding Standards.

## 📂 File Structure
```text
elementor-header-footer-builder/
├── elementor-header-footer-builder.php  # Main Plugin File (Loader/Singleton)
├── inc/
│   ├── class-admin.php                  # Meta Boxes & Admin UI Logic
│   ├── class-cpt.php                    # CPT Registration & Editor View
│   ├── class-conditions.php             # Display Rules & Priority Ranking
│   └── class-frontend.php               # Template Injection & Theme Compatibility
└── README.md                            # Basic Plugin Info
```

## 🛠️ Usage
1. Navigate to **EHF Builder** in your WordPress sidebar.
2. Click **Add New** and choose your template type (Header/Footer).
3. Set your **Display Conditions** (e.g., "Specific Page" + ID).
4. Click **Edit with Elementor** to design.
5. Publish! The plugin handles the rest.

## ⚙️ Requirements
- PHP 7.4+
- WordPress 5.8+
- Elementor (Free) 3.0+
