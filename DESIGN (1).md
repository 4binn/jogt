---
name: Executive Precision
colors:
  surface: '#f8f9ff'
  surface-dim: '#cbdbf5'
  surface-bright: '#f8f9ff'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#eff4ff'
  surface-container: '#e5eeff'
  surface-container-high: '#dce9ff'
  surface-container-highest: '#d3e4fe'
  on-surface: '#0b1c30'
  on-surface-variant: '#434655'
  inverse-surface: '#213145'
  inverse-on-surface: '#eaf1ff'
  outline: '#737686'
  outline-variant: '#c3c6d7'
  surface-tint: '#0053db'
  primary: '#004ac6'
  on-primary: '#ffffff'
  primary-container: '#2563eb'
  on-primary-container: '#eeefff'
  inverse-primary: '#b4c5ff'
  secondary: '#712ae2'
  on-secondary: '#ffffff'
  secondary-container: '#8a4cfc'
  on-secondary-container: '#fffbff'
  tertiary: '#525657'
  on-tertiary: '#ffffff'
  tertiary-container: '#6b6e70'
  on-tertiary-container: '#eff1f3'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#dbe1ff'
  primary-fixed-dim: '#b4c5ff'
  on-primary-fixed: '#00174b'
  on-primary-fixed-variant: '#003ea8'
  secondary-fixed: '#eaddff'
  secondary-fixed-dim: '#d2bbff'
  on-secondary-fixed: '#25005a'
  on-secondary-fixed-variant: '#5a00c6'
  tertiary-fixed: '#e0e3e5'
  tertiary-fixed-dim: '#c4c7c9'
  on-tertiary-fixed: '#191c1e'
  on-tertiary-fixed-variant: '#444749'
  background: '#f8f9ff'
  on-background: '#0b1c30'
  surface-variant: '#d3e4fe'
typography:
  display-lg:
    fontFamily: Hanken Grotesk
    fontSize: 48px
    fontWeight: '700'
    lineHeight: 56px
    letterSpacing: -0.02em
  headline-lg:
    fontFamily: Hanken Grotesk
    fontSize: 32px
    fontWeight: '600'
    lineHeight: 40px
    letterSpacing: -0.01em
  headline-lg-mobile:
    fontFamily: Hanken Grotesk
    fontSize: 24px
    fontWeight: '600'
    lineHeight: 32px
  headline-md:
    fontFamily: Hanken Grotesk
    fontSize: 20px
    fontWeight: '600'
    lineHeight: 28px
  body-lg:
    fontFamily: Hanken Grotesk
    fontSize: 16px
    fontWeight: '400'
    lineHeight: 24px
  body-md:
    fontFamily: Hanken Grotesk
    fontSize: 14px
    fontWeight: '400'
    lineHeight: 20px
  label-md:
    fontFamily: Hanken Grotesk
    fontSize: 12px
    fontWeight: '600'
    lineHeight: 16px
    letterSpacing: 0.05em
  caption:
    fontFamily: Hanken Grotesk
    fontSize: 12px
    fontWeight: '400'
    lineHeight: 16px
rounded:
  sm: 0.25rem
  DEFAULT: 0.5rem
  md: 0.75rem
  lg: 1rem
  xl: 1.5rem
  full: 9999px
spacing:
  base: 8px
  container-padding: 24px
  gutter: 24px
  card-gap: 16px
  section-margin: 40px
---

## Brand & Style

The design system is engineered for high-stakes operational environments where data clarity and rapid decision-making are paramount. It adopts a **Corporate Modern** aesthetic, blending the reliability of enterprise software with the fluid usability of contemporary SaaS applications.

The visual narrative centers on "Information Confidence." This is achieved through expansive whitespace, a disciplined color hierarchy, and a structured layout that eliminates cognitive load. The emotional response is one of calm control—users should feel that the interface is an unobtrusive partner in their workflow, prioritizing legibility over decorative flair.

## Colors

The palette is anchored in professional "Command Blues" and "Strategic Purples." These are used sparingly to draw attention to primary actions and key performance metrics. 

The neutral scale is heavily weighted toward the lighter end (Slate 50 to 200) to create a sense of openness and "air" within the dashboard. Status colors are mapped to semantic meanings: Red for immediate action (Critical), Orange for urgent attention (High), Blue for standard operations (Medium), and Grey for low-priority items. High contrast ratios (meeting WCAG AA standards) are maintained for all text elements against their respective backgrounds.

## Typography

**Hanken Grotesk** is chosen for its exceptional legibility and modern, geometric character. It provides a sharp, technical feel that suits a data-heavy dashboard.

Hierarchy is established through weight and scale rather than decorative shifts. Headlines use semi-bold weights with slight negative tracking to appear authoritative. Body text prioritizes line height to ensure long lists of data remain readable. Labels use a slightly heavier weight and uppercase styling to provide clear "signposting" across the interface.

## Layout & Spacing

The layout follows a **Fluid Grid** model with fixed horizontal safe areas. On desktop, the main content area utilizes a 12-column grid with 24px gutters. 

Spacing is governed by an 8px linear scale. Large containers (cards) utilize `24px` of internal padding to ensure content does not feel cramped. Layout density should be "Comfortable" rather than "Compact" to support the cleanliness objective. On mobile, the sidebar collapses into a hamburger menu, and the 12-column grid reflows into a single-column vertical stack with 16px horizontal margins.

## Elevation & Depth

This design system uses **Tonal Layering** combined with **Ambient Shadows** to create a subtle sense of hierarchy. 

The background layer is the lowest (`Slate 50`), while cards and interactive surfaces sit one level higher (`White`). Elevation is signaled by soft, diffused shadows with a large blur radius and very low opacity (e.g., `0 4px 20px rgba(0,0,0,0.05)`). We avoid heavy borders; instead, we use 1px strokes in a slightly darker neutral (`Slate 100`) only when necessary to define boundaries between similar-colored elements.

## Shapes

The shape language is consistently **Rounded**. A base radius of `0.5rem` (8px) is applied to all standard components like input fields, buttons, and small widgets. 

Larger containers, such as dashboard cards, utilize a `rounded-lg` (16px) or `rounded-xl` (24px) radius to soften the overall appearance of the dashboard. This avoids the "aggressive" feel of sharp corners while maintaining professional structure.

## Components

### Buttons
Primary buttons use the solid Primary Blue with white text. Secondary buttons utilize a subtle Primary Blue tint for the background with Primary Blue text. All buttons have a height of 40px (Medium) or 48px (Large) to ensure a generous hit area.

### Cards
Cards are the primary container for data. They must feature a white background, the `rounded-lg` corner radius, and the defined ambient shadow. Header sections within cards should be separated by a light 1px horizontal rule.

### Input Fields
Inputs use a `Slate 50` background with a `Slate 200` border. On focus, the border transitions to Primary Blue with a subtle 2px glow.

### Chips & Badges
Badges for status (e.g., "In Queue") use a low-saturation background of the status color with high-saturation text to ensure readability without being distracting. They use a "Pill" shape (full rounding).

### Sidebar
The sidebar uses a dark neutral or deep navy background to provide strong visual contrast against the light content area. Navigation items use a semi-transparent highlight for the "Active" state, paired with a vertical indicator bar on the left.