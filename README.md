# Eset Up - Bootstrap 5.3.7 Project

A modern, responsive website built with Laravel, Bootstrap 5.3.7, and Vite.

## 🚀 Features

- **Bootstrap 5.3.7**: Latest version with modern components
- **Responsive Design**: Mobile-first approach
- **Modern UI**: Clean, professional design with animations
- **Organized Structure**: Modular CSS and JavaScript components
- **Vite Build Tool**: Fast development and optimized production builds

## 📁 Project Structure

```
boot/
├── resources/
│   ├── css/
│   │   ├── app.css                 # Main CSS file with imports
│   │   └── components/
│   │       ├── navigation.css      # Navigation styles
│   │       ├── buttons.css         # Custom button styles
│   │       ├── sections.css        # Section layouts
│   │       └── components.css      # Component-specific styles
│   ├── js/
│   │   ├── app.js                  # Main JavaScript file
│   │   └── components/
│   │       ├── navigation.js       # Navigation functionality
│   │       └── animations.js       # Scroll animations
│   └── views/
│       └── welcome.blade.php       # Main homepage
├── vite.config.js                  # Vite configuration
├── package.json                    # Dependencies
└── README.md                       # This file
```

## 🛠️ Setup Instructions

1. **Install Dependencies**:
   ```bash
   npm install
   ```

2. **Start Development Server**:
   ```bash
   npm run dev
   ```

3. **Build for Production**:
   ```bash
   npm run build
   ```

## 🎨 Design System

### Colors
- **Primary Pink**: `#FF6B9D`
- **Primary Purple**: `#8B5CF6`
- **Dark Gray**: `#1F2937`
- **Light Gray**: `#6B7280`
- **White**: `#FFFFFF`

### Typography
- **Font Family**: Inter (Google Fonts)
- **Weights**: 300, 400, 500, 600, 700

### Components
- **Navigation**: Fixed top navbar with smooth scrolling
- **Hero Section**: Large headlines with call-to-action
- **Client Logos**: Interactive placeholder logos
- **Feature List**: Purple checkmark icons
- **Illustrations**: Gradient placeholders for 3D graphics

## 📱 Responsive Breakpoints

- **Mobile**: < 768px
- **Tablet**: 768px - 1024px
- **Desktop**: > 1024px

## 🔧 Customization

### Adding New Components
1. Create CSS file in `resources/css/components/`
2. Create JS file in `resources/js/components/`
3. Import in main files (`app.css` and `app.js`)

### Modifying Styles
- Update CSS variables in `app.css` for global changes
- Edit component-specific files for targeted changes

## 🚀 Performance

- **Bootstrap**: Loaded via npm for optimal bundling
- **Font Awesome**: CDN for icon library
- **Animate.css**: CDN for scroll animations
- **Vite**: Fast HMR and optimized builds

## 📄 License

This project is open source and available under the [MIT License](LICENSE).
