import brands from "@/data/brands.json";
import { principalsBySystem } from "@/data/principals";
import { PageHero } from "@/components/ui/PageHero";
import { Container } from "@/components/ui/Container";
import { LogoGallery } from "@/components/ui/LogoGallery";
import { createPageMetadata } from "@/lib/metadata";

const scope = "CCTV, EPABX, access control, audio and video conferencing systems, and related accessories.";
export const metadata = createPageMetadata({ title: "Brands We Deal", description: scope, path: "/principals/" });

export default function BrandsPage() {
  return (
    <>
      <PageHero title="Brands We Deal" description={scope} />
      <Container className="section-pad"><LogoGallery logos={brands} /></Container>
      <Container as="section" className="pb-16">
        <h2 className="mb-6 text-section">Our principals by system</h2>
        <div className="grid gap-5 md:grid-cols-2">
          {principalsBySystem.map(({ system, scope, companies }) => (
            <article key={system} className="border-t border-rule py-5">
              <h3 className="text-title">{system}</h3>
              {scope && <p className="mt-2 text-muted">{scope}</p>}
              <ul className="mt-3 list-disc space-y-1 pl-5">
                {companies.map((name) => <li key={name}>{name}</li>)}
              </ul>
            </article>
          ))}
        </div>
      </Container>
    </>
  );
}
