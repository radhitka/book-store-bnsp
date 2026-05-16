---
name: Literary Nexus
colors:
  surface: '#f7fafc'
  surface-dim: '#d7dadc'
  surface-bright: '#f7fafc'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#f1f4f6'
  surface-container: '#ebeef0'
  surface-container-high: '#e5e9eb'
  surface-container-highest: '#e0e3e5'
  on-surface: '#181c1e'
  on-surface-variant: '#43474e'
  inverse-surface: '#2d3133'
  inverse-on-surface: '#eef1f3'
  outline: '#74777f'
  outline-variant: '#c4c6cf'
  surface-tint: '#455f88'
  primary: '#002045'
  on-primary: '#ffffff'
  primary-container: '#1a365d'
  on-primary-container: '#86a0cd'
  inverse-primary: '#adc7f7'
  secondary: '#715c00'
  on-secondary: '#ffffff'
  secondary-container: '#feda5a'
  on-secondary-container: '#745f00'
  tertiary: '#122234'
  on-tertiary: '#ffffff'
  tertiary-container: '#28374a'
  on-tertiary-container: '#91a0b7'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#d6e3ff'
  primary-fixed-dim: '#adc7f7'
  on-primary-fixed: '#001b3c'
  on-primary-fixed-variant: '#2d476f'
  secondary-fixed: '#ffe17c'
  secondary-fixed-dim: '#e6c446'
  on-secondary-fixed: '#231b00'
  on-secondary-fixed-variant: '#564500'
  tertiary-fixed: '#d4e4fc'
  tertiary-fixed-dim: '#b8c8e0'
  on-tertiary-fixed: '#0d1c2e'
  on-tertiary-fixed-variant: '#39485c'
  background: '#f7fafc'
  on-background: '#181c1e'
  surface-variant: '#e0e3e5'
typography:
  display-lg:
    fontFamily: Inter
    fontSize: 48px
    fontWeight: '700'
    lineHeight: 56px
    letterSpacing: -0.02em
  headline-lg:
    fontFamily: Inter
    fontSize: 32px
    fontWeight: '700'
    lineHeight: 40px
    letterSpacing: -0.01em
  headline-lg-mobile:
    fontFamily: Inter
    fontSize: 24px
    fontWeight: '700'
    lineHeight: 32px
  headline-md:
    fontFamily: Inter
    fontSize: 24px
    fontWeight: '600'
    lineHeight: 32px
  body-lg:
    fontFamily: Inter
    fontSize: 18px
    fontWeight: '400'
    lineHeight: 28px
  body-md:
    fontFamily: Inter
    fontSize: 16px
    fontWeight: '400'
    lineHeight: 24px
  label-md:
    fontFamily: Inter
    fontSize: 14px
    fontWeight: '600'
    lineHeight: 20px
    letterSpacing: 0.01em
  label-sm:
    fontFamily: Inter
    fontSize: 12px
    fontWeight: '500'
    lineHeight: 16px
rounded:
  sm: 0.125rem
  DEFAULT: 0.25rem
  md: 0.375rem
  lg: 0.5rem
  xl: 0.75rem
  full: 9999px
spacing:
  base: 8px
  container-max: 1280px
  gutter: 24px
  margin-mobile: 16px
  margin-desktop: 40px
  stack-sm: 8px
  stack-md: 16px
  stack-lg: 32px
---

## Brand & Style
The design system is built upon the concept of "Scholarly Modernity." It bridges the gap between the traditional weight of a physical library and the efficiency of a high-end digital SaaS platform. The target audience includes students, researchers, and bibliophiles who value focus, clarity, and reliability.

The visual style is **Minimalist and Corporate**, prioritizing content hierarchy and legibility. It utilizes a structured grid, generous whitespace, and a high-contrast palette to ensure the user feels grounded in an authoritative yet accessible environment. The aesthetic avoids unnecessary flourishes, opting instead for precise alignments and a disciplined use of color to guide the user's journey through vast catalogs of information.

## Colors
This design system uses a palette rooted in "Trust and Enlightenment." 

*   **Primary (Deep Blue):** Used for navigation, primary headers, and foundational brand elements. It evokes authority and academic rigor.
*   **Secondary (Warm Amber):** Reserved strictly for high-priority Call to Actions (CTAs) and highlights. Its warmth contrasts against the cool blue to drive conversions without appearing aggressive.
*   **Neutral (Slate & Sky):** A range of cool grays are used for text and borders, while a soft off-white background (#F7FAFC) reduces eye strain during long browsing sessions.
*   **Status Colors:** Success (#2F855A), Error (#C53030), and Info (#2B6CB0) are used for feedback loops and system status updates.

## Typography
We employ **Inter** across all levels to maintain a systematic, utilitarian feel that ensures maximum readability. 

Headlines utilize a tighter letter-spacing and heavier weights to command attention, while body text is optimized with a generous line-height (1.5x) to accommodate long descriptions of books and academic abstracts. Small labels and metadata (like ISBN numbers or categories) use a slightly increased letter-spacing to remain legible even at reduced sizes.

## Layout & Spacing
The layout follows a **Fixed Grid** philosophy for desktop screens, centering the content within a 1280px max-width container to evoke the feel of a printed page. 

*   **Grid:** A 12-column system is used for desktop, collapsing to 1 column on mobile devices.
*   **Rhythm:** Spacing follows an 8px linear scale. Internal component padding (e.g., inside cards) should stick to 16px or 24px increments to maintain a structured, logical flow.
*   **Vertical Spacing:** Section headings are separated by a `stack-lg` unit, while related elements within a group use `stack-sm`.

## Elevation & Depth
To maintain an academic and clean aesthetic, this design system avoids heavy, dark shadows. Depth is communicated through:

1.  **Tonal Layers:** The background uses a soft neutral (#F7FAFC), while primary content containers (cards, modals) use pure white (#FFFFFF).
2.  **Low-Contrast Outlines:** Instead of shadows, most containers use a 1px border (#E2E8F0) to define boundaries.
3.  **Elevation (State-based):** Only on interactive elements (like book cards) is a soft, ambient shadow used upon hover. Use a `0 4px 6px -1px rgba(26, 54, 93, 0.1)` shadow to add depth while tinting the shadow with the primary blue color for a more cohesive look.

## Shapes
The shape language is **Soft** yet professional. A 0.25rem (4px) base radius is applied to standard UI elements like buttons and input fields to make the interface feel modern and approachable without losing its "serious" academic edge. Larger components like cards or hero sections may use the `rounded-lg` (8px) token to further soften the layout.

## Components

### Buttons
*   **Primary:** Solid Deep Blue (#1A365D) with white text. High-weight (600) typography.
*   **Secondary (CTA):** Solid Warm Amber (#ECC94B) with Deep Blue text. Used for "Buy Now" or "Subscribe."
*   **Ghost/Outline:** Deep Blue border and text with transparent background. Used for secondary actions like "Add to Wishlist."
*   **Danger:** Solid Red (#C53030) for "Delete Account" or "Cancel Order."

### Cards
Cards are the primary container for books. They feature a 1px #E2E8F0 border, white background, and 16px internal padding. On hover, they should transition to a subtle blue-tinted shadow.

### Input Fields
Inputs should be clean and structured:
*   **Default:** White background, 1px #CBD5E0 border.
*   **Focus:** 2px solid Deep Blue border with a 3px soft blue outer glow. 
*   **Labels:** Use `label-md` directly above the field for clear association.

### Status Badges
Badges use a "soft-tint" approach for better readability:
*   **Pending:** Amber text on a light amber background (#FEFCBF).
*   **Delivered:** Dark green text on a light green background (#C6F6D5).
*   **Out of Stock:** Dark red text on a light red background (#FED7D7).

### Lists
Lists (like search results) should use a subtle horizontal divider (#E2E8F0) between items, with 16px of vertical padding to ensure the "bookish" feel of a well-spaced index.