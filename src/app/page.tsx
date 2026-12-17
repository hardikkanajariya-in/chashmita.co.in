import Image from "next/image";
import Link from "next/link";
import home from "@/data/home-content.json";
import customers from "@/data/customers.json";
import brands from "@/data/brands.json";
import { corporateIdentity } from "@/data/certifications";
import { companyIntro } from "@/data/company";
import { Container } from "@/components/ui/Container";
import { LogoGallery } from "@/components/ui/LogoGallery";
import { ServiceOverview } from "@/components/sections/ServiceOverview";
import { SectionHeading } from "@/components/ui/SectionHeading";
import { createPageMetadata } from "@/lib/metadata";
import { site } from "@/lib/site";

const solutions = [
  { title: "Public Address & Emergency Communication", photos: ["pa-station", "pa-speaker"] },
  { title: "EPABX & Industrial Telecommunication", photos: ["epabx"] },
  { title: "CCTV & Video Surveillance", photos: ["cctv"] },
  { title: "Access Control & Security", photos: ["access-control"] },
  { title: "Video Conferencing & Boardroom Solutions", photos: ["boardroom"] },
  { title: "Industrial Electrical & Lighting Systems", photos: ["industrial-lighting"] },
];

export const metadata = createPageMetadata({ title: site.shortName, description: home.introduction[0], path: "/" });

export default function HomePage() {
  return (
    <>
      <section className="home-hero" aria-labelledby="home-headline">
        <div className="home-hero-photograph">
          <Image src="/images/solutions/industrial-lighting.jpg" alt="" fill preload sizes="(min-width: 900px) 60vw, 100vw" />
        </div>
        <Container className="home-hero-content">
          <h1 id="home-headline" className="home-hero-headline">{site.tagline}</h1>
          <div className="home-hero-introduction">
            {home.introduction.map((text) => <p key={text}>{text}</p>)}
          </div>
        </Container>
      </section>
      <Container as="section" className="company-profile section-pad">
        <div>
          <SectionHeading kicker="Company profile" title={companyIntro.headline} description={companyIntro.summary} />
          <Link href="/about/" className="mt-5 inline-flex items-center gap-3 border-b border-current pb-1 font-medium">
            About Us <span aria-hidden="true">→</span>
          </Link>
        </div>
        <dl aria-label="Company milestones" className="company-milestones">
          <div>
            <dt>Group established</dt>
            <dd>{companyIntro.groupFounding}</dd>
          </div>
          <div>
            <dt>Company incorporated</dt>
            <dd>{companyIntro.established}</dd>
          </div>
        </dl>
      </Container>
      <section className="services-band">
        <Container className="section-pad">
          <div className="services-band-heading">
            <h2>Complete Engineering &amp; System Integration Services</h2>
            <Link className="services-link" href="/services/">Explore our services <span aria-hidden="true">→</span></Link>
          </div>
          <ServiceOverview />
        </Container>
      </section>
      <Container as="section" className="section-pad">
        <SectionHeading title="Our Project Execution Methodology" />
        <ol className="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
          {home.method.map((item, index) => (
            <li key={item.title} className="border-t border-rule pt-4">
              <h3 className="text-title"><span className="mr-2 font-outlier text-sm text-muted">{index + 1}.</span>{item.title}</h3>
              <p className="mt-2">{item.detail}</p>
            </li>
          ))}
        </ol>
      </Container>
      <section className="bg-paper-2">
        <Container className="section-pad">
          <SectionHeading title="Our Solutions" />
          <div className="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            {solutions.map(({ title, photos }) => (
              <article key={title} className="border border-rule bg-paper">
                <div className="flex aspect-[16/9] bg-white">
                  {photos.map((photo) => (
                    <div key={photo} className="relative flex-1">
                      <Image src={`/images/solutions/${photo}.jpg`} alt="" fill sizes="(min-width: 1024px) 32vw, (min-width: 640px) 50vw, 100vw" className="object-contain" />
                    </div>
                  ))}
                </div>
                <h3 className="p-5 text-title">{title}</h3>
              </article>
            ))}
          </div>
        </Container>
      </section>
      <Container as="section" className="section-pad space-y-8">
        <SectionHeading title="Our Customers" />
        <LogoGallery logos={customers} />
      </Container>
      <section className="border-y border-rule bg-paper-2">
        <Container className="section-pad grid items-center gap-8 sm:grid-cols-2">
          <div className="space-y-5">
            <SectionHeading title="ISO Certification" description={corporateIdentity.isoDetails.scope} />
            <a className="underline" href={corporateIdentity.isoDetails.pdfUrl}>View ISO 9001:2000 certificate (PDF) →</a>
          </div>
          <a href={corporateIdentity.isoDetails.pdfUrl} className="relative block h-80">
            <Image src="/images/certifications/iso-preview.jpg" alt="Open the ISO 9001:2000 certificate" fill sizes="400px" className="object-contain" />
          </a>
        </Container>
      </section>
      <Container as="section" className="section-pad space-y-8">
        <SectionHeading title="Brands We Deal" />
        <LogoGallery logos={brands} />
        <Link className="inline-block underline" href="/principals/">View brands and systems →</Link>
      </Container>
    </>
  );
}
