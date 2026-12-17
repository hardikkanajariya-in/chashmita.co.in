import Image from "next/image";

export function LogoGallery({ logos }: { logos: { name: string; src: string }[] }) {
  return (
    <ul className="grid grid-cols-3 gap-px border border-rule bg-rule sm:grid-cols-5 lg:grid-cols-8">
      {logos.map((logo) => (
        <li key={logo.src} className="relative aspect-[3/2] bg-white">
          <Image src={logo.src} alt={logo.name} fill sizes="150px" className="object-contain p-3 sm:p-4" />
        </li>
      ))}
    </ul>
  );
}
