export function BrandMark({ size = 26, color = '#E2C799' }) {
  return (
    <svg
      width={size}
      height={size}
      viewBox="0 0 48 48"
      fill="none"
      aria-hidden="true"
    >
      <path
        d="M15.5 11.5C11 11.5 8 15.8 8 21.2C8 26.2 10.6 30.8 12.7 36C13.7 38.6 15 40.5 16.6 40.5C18.3 40.5 19.2 38 20.3 34.4C21.3 31.3 22.5 29.8 24 29.8C25.5 29.8 26.7 31.3 27.7 34.4C28.8 38 29.7 40.5 31.4 40.5C33 40.5 34.3 38.6 35.3 36C37.4 30.8 40 26.2 40 21.2C40 15.8 37 11.5 32.5 11.5C29.4 11.5 27.2 13 24 13C20.8 13 18.6 11.5 15.5 11.5Z"
        stroke={color}
        strokeWidth="2.2"
        strokeLinecap="round"
        strokeLinejoin="round"
      />
      <path
        d="M16.5 18.8C19 20.4 21.5 21.1 24 21.1C26.5 21.1 29 20.4 31.5 18.8"
        stroke="#76B6C7"
        strokeWidth="1.8"
        strokeLinecap="round"
      />
    </svg>
  );
}
