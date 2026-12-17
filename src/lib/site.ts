export const site = {
  name: "Chashmita Engineers Pvt. Ltd.",
  shortName: "Chashmita Engineers",
  url: "https://chashmita.co.in",
  established: 1990,
  tagline: "Engineering Excellence. Reliable Solutions. Trusted Execution.",
  description:
    "Turnkey design, engineering, supply, installation, testing, commissioning and maintenance for electrical, lighting, communication and CCTV systems across industrial sectors.",
} as const;

export function asset(path: string) {
  return `/images/site/${path}`;
}

export const contact = {
  company: "CHASHMITA ENGINEERS PVT. LTD.",
  lines: ["403/B, Arcade, R. C. Dutt Road,", "Alkapuri, Vadodara – 390 005,", "Gujarat, India"],
  city: "Vadodara (Baroda)",
  officePhones: [
    { display: "0265 2355309", href: "tel:+912652355309" },
    { display: "0265 2320386", href: "tel:+912652320386" },
  ],
  fax: "0265-2337025",
  emails: ["chashmitabaroda@gmail.com"],
} as const;
