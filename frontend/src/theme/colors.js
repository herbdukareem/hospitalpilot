/**
 * Color Management System
 * Centralized color palette for the entire application
 * Easy to modify and maintain
 */

export const colors = {
  // Primary Brand Color
  primary: {
    main: '#255F42',      // Main brand color
    light: '#3A7D5F',     // Lighter shade
    lighter: '#5A9D7F',   // Even lighter
    dark: '#1A4430',      // Darker shade
    darker: '#0F2820',    // Even darker
  },

  // Neutral Colors (Professional)
  neutral: {
    white: '#FFFFFF',
    offWhite: '#F8F9FA',
    lightGray: '#F0F2F5',
    gray: '#E8EAED',
    mediumGray: '#D0D5DD',
    darkGray: '#6B7280',
    charcoal: '#374151',
    black: '#1F2937',
  },

  // Semantic Colors
  semantic: {
    success: '#10B981',
    warning: '#F59E0B',
    error: '#EF4444',
    info: '#3B82F6',
  },

  // Text Colors
  text: {
    primary: '#1F2937',      // Main text
    secondary: '#6B7280',    // Secondary text
    tertiary: '#9CA3AF',     // Tertiary text
    disabled: '#D1D5DB',     // Disabled text
    inverse: '#FFFFFF',      // Text on dark backgrounds
  },

  // Background Colors
  background: {
    primary: '#FFFFFF',
    secondary: '#F8F9FA',
    tertiary: '#F0F2F5',
    overlay: 'rgba(0, 0, 0, 0.5)',
  },

  // Border Colors
  border: {
    light: '#E5E7EB',
    medium: '#D1D5DB',
    dark: '#9CA3AF',
  },

  // Shadows (for depth)
  shadow: {
    light: 'rgba(0, 0, 0, 0.05)',
    medium: 'rgba(0, 0, 0, 0.1)',
    dark: 'rgba(0, 0, 0, 0.15)',
  },
}

/**
 * Get color value by path
 * Usage: getColor('primary.main') => '#255F42'
 */
export const getColor = (path) => {
  return path.split('.').reduce((obj, key) => obj?.[key], colors)
}

/**
 * Create CSS variables for easy use in stylesheets
 * Usage: :root { --color-primary-main: #255F42; }
 */
export const generateCSSVariables = () => {
  const variables = {}
  
  const flatten = (obj, prefix = '') => {
    Object.entries(obj).forEach(([key, value]) => {
      const varName = prefix ? `${prefix}-${key}` : key
      if (typeof value === 'object' && value !== null) {
        flatten(value, varName)
      } else {
        variables[`--color-${varName}`] = value
      }
    })
  }
  
  flatten(colors)
  return variables
}

export default colors

