# Assignment 3 - Kanaan Heritage Boutique
## Student: Tala Qassarwa | ID: 1230412
## Course: COMP 334 - Web Application and Technologies

### Project Structure
```
assThree/
├── style.css                    (External CSS file - single stylesheet)
├── header.inc.php               (Header with navigation)
├── footer.inc.php               (Footer with address and contact)
├── dbconfig.inc.php             (Database configuration)
├── Product.class.php            (Product class with display methods)
├── index.php                    (Assignment index page)
├── products.php                 (Product grid with search/filter)
├── view.php                     (Product detail page)
├── add.php                      (Add product - Employee only)
├── edit.php                     (Edit product - Employee only)
├── add_to_basket.php           (Add to basket - Customer only)
├── basket.php                   (Shopping basket)
├── checkout.php                 (Checkout with payment)
├── register.php                 (User registration)
├── login.php                    (User login)
├── logout.php                   (User logout)
├── contact.php                  (Contact page)
├── students_1230412.sql        (Database schema and sample data)
└── images/
    ├── logo.png
    ├── 1_1.jpeg ... 10_3.jpeg  (Product images)
```

### CSS Tasks Implemented

#### Task 1 - Overall Page Layout (CSS Grid)
- `.page-wrapper` uses `display: grid` with `grid-template-columns: 280px 1fr`
- Left column: sidebar (search panel on products.php)
- Right column: main content area
- Pages without sidebar use `.no-sidebar` class to span main across both columns

#### Task 2 - Header Styling
- Olive green gradient background (`#4A6741` to `#2C5F2D`)
- Logo and store name side by side using Flexbox (`.header-brand`)
- Navigation links horizontal using Flexbox
- Hover effects on nav links
- User info styled distinctly with italic and different color

#### Task 3 - Footer Styling
- Two-column layout using Flexbox (address left, contact right)
- Complementary olive green background
- Footer stays at bottom using `margin-top: auto`
- Address styled with normal font style

#### Task 4 - Search/Filter Panel (Flexbox)
- `aside#search-panel` uses Flexbox for vertical form layout
- Light cream background (`#F5F0E8`) with subtle border
- Consistent input styling with focus effects
- Filter button with distinct green gradient and hover effect

#### Task 5 - Product Card Grid (CSS Grid + Flexbox)
- `#product-grid` uses `grid-template-columns: repeat(5, 1fr)`
- Exactly 10 products per page (5 columns × 2 rows)
- Pagination bar in row 3 spanning all columns
- Each card uses Flexbox (column direction) for internal layout
- Cards have border, border-radius, box-shadow, and hover elevation
- Category badges with color-coded backgrounds (8 categories)
- Photo thumbnails with active photo highlighting
- Price in accent color (red `#C62828`)
- Action buttons: View (neutral) and Add to Basket (green)

#### Task 6 - Pagination Bar Styling
- Flexbox with Previous (left), page indicator (center), Next (right)
- Buttons with padding, border-radius, and hover effects
- Disabled buttons greyed out with reduced opacity

#### Task 7 - Registration Form Styling
- Centered form with max-width 600px
- Fieldset and legend styled with border and bold text
- Two-column rows using Flexbox (label right-aligned, input takes remaining width)
- Error fields highlighted with red border (`.error` class)
- Error messages in red below fields
- Submit button with prominent green gradient and hover effect

#### Task 8 - Product Detail Page Styling
- Centered card with border, rounded corners, box-shadow
- Three product photos in horizontal Flexbox row
- Active photo highlighted with colored border
- Disabled fields with greyed-out background
- Consistent button styling with rest of site

#### Task 9 - Basket and Checkout Page Styling
- Basket table with clear borders, alternating row colors, distinct header
- Numeric columns right-aligned
- Basket total in larger bold font
- Continue Shopping and Proceed to Checkout as styled buttons
- Checkout uses centered-card layout with consistent form styling
- Place Order button with prominent green background

#### Additional - Turath Class
- `.turath` class with Flexbox, blue background, and rounded corners (border-radius: 12px)

### Constraints Followed
- Single external CSS file only (style.css)
- No embedded `<style>` tags or inline styles
- No CSS frameworks (Bootstrap, Tailwind, etc.)
- No JavaScript
- Clean CSS file with no unused rules
- All badge classes defined for every category in database
