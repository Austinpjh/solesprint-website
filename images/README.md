# SoleSprint Image Directory

This directory contains all images for the SoleSprint website.

## Folder Structure

```
images/
├── products/       # Product shoe images
├── banners/        # Homepage and category banners
├── brands/         # Brand logos
├── icons/          # UI icons and graphics
└── content/        # General content images
```

## Image Guidelines

### Product Images
- **Location**: `images/products/`
- **Format**: JPG or PNG
- **Dimensions**: 800x800px (minimum)
- **Aspect Ratio**: 1:1 (square)
- **Background**: White (#FFFFFF) preferred
- **File Naming**: `brand-model-color.jpg`
  - Example: `asics-novablast-5-black.jpg`
- **File Size**: Max 500KB (optimize for web)

### Banner Images
- **Location**: `images/banners/`
- **Format**: JPG
- **Dimensions**: 
  - Homepage hero: 1920x800px
  - Category banners: 1920x400px
- **File Size**: Max 800KB

### Brand Logos
- **Location**: `images/brands/`
- **Format**: PNG (transparent) or SVG
- **Dimensions**: 200x100px (maintain aspect ratio)

### Icons
- **Location**: `images/icons/`
- **Format**: SVG or PNG
- **Dimensions**: Variable, typically 24x24px or 48x48px

## Placeholder Images

For development, you can use placeholder services:
- https://via.placeholder.com/800x800
- https://placehold.co/800x800

Example in database:
```sql
UPDATE products SET image_url = 'https://via.placeholder.com/800x800/f0f0f0/333?text=ASICS+Novablast' WHERE id = 1;
```

## Image Optimization

Before uploading images, optimize them using:
- **Online**: TinyPNG (https://tinypng.com/)
- **Desktop**: ImageOptim (Mac), FileOptimizer (Windows)
- **Command Line**: 
  ```bash
  # Install ImageMagick
  convert input.jpg -quality 85 -resize 800x800 output.jpg
  ```

## Real Product Images

To use actual product images:

1. Download high-quality product images from brand websites
2. Crop to square aspect ratio (1:1)
3. Resize to 800x800px
4. Optimize for web (target 200-500KB)
5. Save in `images/products/`
6. Update database `image_url` field

Example:
```sql
UPDATE products 
SET image_url = '/images/products/asics-novablast-5-black.jpg' 
WHERE id = 1;
```

## Responsive Images

For better performance, create multiple sizes:
- `product-name-800.jpg` (desktop)
- `product-name-400.jpg` (tablet)
- `product-name-200.jpg` (mobile)

Use in HTML:
```html
<img 
  src="/images/products/shoe-800.jpg"
  srcset="/images/products/shoe-400.jpg 400w,
          /images/products/shoe-800.jpg 800w"
  alt="Product name"
>
```

