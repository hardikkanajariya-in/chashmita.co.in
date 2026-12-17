export interface NavItemDirect {
  label: string;
  href: string;
  description?: string;
}

export interface NavItemGroup {
  label: string;
  children: readonly NavItemDirect[];
}

export type NavItem = NavItemDirect | NavItemGroup;

export function isNavGroup(item: NavItem): item is NavItemGroup {
  return "children" in item && Array.isArray(item.children);
}

export const headerNav: readonly NavItem[] = [
  { label: "Home", href: "/" },
  {
    label: "Company",
    children: [
      { label: "About Us", href: "/about/" },
      { label: "Certifications & Awards", href: "/certifications/" },
    ],
  },
  { label: "Our Services", href: "/services/" },
  { label: "Brands We Deal", href: "/principals/" },
  { label: "Contact Us", href: "/contact/" },
];

export const mainNav = headerNav.flatMap((item) => isNavGroup(item) ? item.children : [item]);
