---
name: Celestial Arcana
colors:
  surface: '#111225'
  surface-dim: '#111225'
  surface-bright: '#37374d'
  surface-container-lowest: '#0b0c1f'
  surface-container-low: '#191a2d'
  surface-container: '#1d1e32'
  surface-container-high: '#27283d'
  surface-container-highest: '#323348'
  on-surface: '#e1e0fb'
  on-surface-variant: '#d0c5af'
  inverse-surface: '#e1e0fb'
  inverse-on-surface: '#2e2f43'
  outline: '#99907c'
  outline-variant: '#4d4635'
  surface-tint: '#e9c349'
  primary: '#f2ca50'
  on-primary: '#3c2f00'
  primary-container: '#d4af37'
  on-primary-container: '#554300'
  inverse-primary: '#735c00'
  secondary: '#cbc1eb'
  on-secondary: '#332c4d'
  secondary-container: '#494265'
  on-secondary-container: '#b9afd8'
  tertiary: '#e0c3ff'
  on-tertiary: '#401e67'
  tertiary-container: '#c8a3f4'
  on-tertiary-container: '#56357d'
  error: '#ffb4ab'
  on-error: '#690005'
  error-container: '#93000a'
  on-error-container: '#ffdad6'
  primary-fixed: '#ffe088'
  primary-fixed-dim: '#e9c349'
  on-primary-fixed: '#241a00'
  on-primary-fixed-variant: '#574500'
  secondary-fixed: '#e7deff'
  secondary-fixed-dim: '#cbc1eb'
  on-secondary-fixed: '#1d1636'
  on-secondary-fixed-variant: '#494265'
  tertiary-fixed: '#eedbff'
  tertiary-fixed-dim: '#dab9ff'
  on-tertiary-fixed: '#2a0251'
  on-tertiary-fixed-variant: '#57367f'
  background: '#111225'
  on-background: '#e1e0fb'
  surface-variant: '#323348'
typography:
  headline-xl:
    fontFamily: Noto Serif KR
    fontSize: 48px
    fontWeight: '700'
    lineHeight: '1.2'
    letterSpacing: -0.02em
  headline-lg:
    fontFamily: Noto Serif KR
    fontSize: 32px
    fontWeight: '600'
    lineHeight: '1.3'
  headline-lg-mobile:
    fontFamily: Noto Serif KR
    fontSize: 28px
    fontWeight: '600'
    lineHeight: '1.3'
  headline-md:
    fontFamily: Noto Serif KR
    fontSize: 24px
    fontWeight: '500'
    lineHeight: '1.4'
  body-lg:
    fontFamily: Be Vietnam Pro
    fontSize: 18px
    fontWeight: '400'
    lineHeight: '1.6'
  body-md:
    fontFamily: Be Vietnam Pro
    fontSize: 16px
    fontWeight: '400'
    lineHeight: '1.6'
  label-sm:
    fontFamily: Be Vietnam Pro
    fontSize: 12px
    fontWeight: '600'
    lineHeight: '1'
    letterSpacing: 0.1em
rounded:
  sm: 0.25rem
  DEFAULT: 0.5rem
  md: 0.75rem
  lg: 1rem
  xl: 1.5rem
  full: 9999px
spacing:
  unit: 8px
  container-max: 1200px
  gutter: 24px
  margin-mobile: 20px
  stack-sm: 12px
  stack-md: 24px
  stack-lg: 48px
---

## Brand & Style
The design system is built upon a **Mystical Minimalist** aesthetic, blending the cosmic depth of the night sky with the refined elegance of modern glassmorphism. It targets users seeking a moment of introspection and spiritual guidance, evoking feelings of wonder, serenity, and divine insight.

The UI leans heavily into **Glassmorphism** and **Tactile** layers to create a sense of depth as if the interface is floating amidst a nebula. High-quality typography and shimmering accents ensure the experience feels premium and intentional, rather than purely decorative. Every interaction should feel like a soft ripple in a calm, starlit pool.

## Colors
The palette is rooted in the "Midnight Canvas," a deep base of **#0A0B1E** that provides the infinite depth required for the celestial theme. 

- **Primary (Solar Gold):** Used for calls to action, active states, and focal points. It should be applied primarily as a gradient to simulate the luster of gold leaf.
- **Secondary (Cosmic Purple):** Used for structural depth and card backgrounds to soften the transition from the black abyss.
- **Neutral:** A range of low-opacity whites and deep navies to maintain hierarchy without breaking the dark-mode immersion.
- **Functional States:** Error states use a muted "Blood Moon" red (#E25858), and success states use a "Jade Nebula" green (#5DE2A2), both desaturated to maintain the elegant atmosphere.

## Typography
The typography strategy employs a "High-Contrast Pairing" to distinguish between the mystical and the functional.

- **Headlines:** Use **Noto Serif KR** for all headings. The serif terminals provide a literary, authoritative, and timeless feel essential for tarot readings. Gold color shifts or subtle outer glows are encouraged for H1 and H2 levels.
- **Body & UI:** Use **Be Vietnam Pro** (or **Pretendard** for optimized CJK rendering). This sans-serif is clean and contemporary, ensuring that long reading passages remain legible against dark, complex backgrounds.
- **Labels:** Small labels and metadata should use increased letter spacing and uppercase styling to evoke a sense of "sigil" or "inscription" design.

## Layout & Spacing
This design system utilizes a **Fluid Grid** with generous vertical rhythm to create a "breathable" and contemplative environment. 

- **Desktop:** 12-column grid with 24px gutters. Content should be centered with a maximum width of 1200px to prevent eye strain during readings.
- **Mobile:** Single column with 20px side margins.
- **Spacing Philosophy:** Use the "Rule of 8" for all padding and margins. Larger gaps (stack-lg) are preferred between distinct sections of a reading to allow the user to pause and reflect.

## Elevation & Depth
Depth is not communicated through traditional drop shadows, but through **Tonal Luminance** and **Backdrop Blurs**.

- **Level 0 (Background):** Deep navy with a fixed "Stardust" particle overlay (low-opacity white dots with varying sizes).
- **Level 1 (Surface):** Semi-transparent glass (rgba 255, 255, 255, 0.03) with a `backdrop-filter: blur(12px)`.
- **Level 2 (Floating):** Cards and Modals use a slightly more opaque glass (rgba 255, 255, 255, 0.08) with a 1px solid border colored in a desaturated gold (#D4AF37 at 30% opacity).
- **Interaction:** On hover, elements should emit a soft "Inner Glow" rather than a shadow, suggesting they are being illuminated by an internal light source.

## Shapes
The shape language is **Rounded**, avoiding sharp corners to maintain a soft, welcoming, and organic energy. 

- **Cards:** Use `rounded-lg` (1rem) to frame tarot imagery elegantly.
- **Interactive Elements:** Buttons and input fields use `rounded-xl` (1.5rem) or full pill shapes to encourage touch and interaction.
- **Borders:** All borders on containers should be thin (1px) to maintain the delicate "glass" feel.

## Components
Consistent component application ensures the "ritual" of the app remains cohesive:

- **Tarot Cards:** The centerpiece. They must feature a subtle gold border and a "flip" animation. When "active," they should have a golden outer glow (box-shadow: 0 0 20px rgba(212, 175, 55, 0.4)).
- **Primary Buttons:** High-contrast gold gradient backgrounds with dark navy text. Use `text-transform: uppercase` and bold weights.
- **Input Fields:** Bottom-border only or very light glass fills. The focus state should animate the gold border from the center outward.
- **Chips/Tags:** Small glass containers with gold text, used for "Card Keywords" or "Element Types" (Fire, Water, etc.).
- **Progress Indicators:** A thin, shimmering gold line or a "Moon Phase" loader that transitions from New Moon to Full Moon during AI processing.
- **Modals:** Centered overlays with high backdrop-blur (20px+) to completely isolate the user's focus on the reading result.