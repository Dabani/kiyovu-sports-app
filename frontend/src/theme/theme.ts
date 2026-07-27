import { createTheme, type MantineColorsTuple } from '@mantine/core';

// Kiyovu Sports brand green (#006400), expanded into Mantine's required
// 10-shade tuple (index 6 is the "true" brand color used for primary
// actions/emphasis, per Mantine convention).
const kiyovuGreen: MantineColorsTuple = [
  '#e6f2e6',
  '#c0dfc0',
  '#97cb97',
  '#6db66d',
  '#4aa54a',
  '#2f9a2f',
  '#1f8f1f',
  '#0a7a0a',
  '#006400', // brand color
  '#004d00',
];

export const theme = createTheme({
  primaryColor: 'kiyovuGreen',
  colors: {
    kiyovuGreen,
  },
  white: '#ffffff',
  fontFamily: 'Lato, sans-serif',
  headings: {
    fontFamily: 'Lato, sans-serif',
    fontWeight: '700',
  },
  defaultRadius: 'md',
  components: {
    Button: {
      defaultProps: {
        radius: 'md',
      },
    },
  },
});
