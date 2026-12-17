import Image from "next/image";
import details from "@/data/service-details.json";
import { areasOfOperation } from "@/data/services";
import { Container } from "@/components/ui/Container";
import { ServiceOverview } from "@/components/sections/ServiceOverview";
import { createPageMetadata } from "@/lib/metadata";

export const metadata = createPageMetadata({ title: "Our Services", description: details.intro[0], path: "/services/" });

export default function ServicesPage() {
  return (
    <>
      <section className="services-masthead">
        <Container className="section-pad grid items-center gap-8 lg:grid-cols-[3fr_2fr]">
          <div>
            <p className="mb-4 text-sm font-medium">Our Services</p>
            <h1>{details.heading}</h1>
            <p className="lead mt-5">{details.intro[0]}</p>
          </div>
          <div className="relative aspect-[16/10] overflow-hidden">
            <Image src="/images/solutions/pa-speaker.jpg" alt="Public address speaker installed inside an industrial plant" fill preload className="object-cover" sizes="(min-width: 1024px) 40vw, 100vw" />
          </div>
        </Container>
      </section>
      <Container className="section-pad">
        <div className="services-intro">
          {details.intro.slice(1).map((text) => <p key={text}>{text}</p>)}
        </div>
        <section className="services-band mt-10 p-5 sm:p-8">
          <h2 className="text-title">Complete Engineering &amp; System Integration Services</h2>
          <ServiceOverview />
        </section>
        <section className="mt-10">
          <h2 className="text-title">Areas of operation</h2>
          <ul className="mt-4 grid list-disc gap-x-10 gap-y-2 pl-5 sm:grid-cols-2">
            {areasOfOperation.map((area) => <li key={area}>{area}</li>)}
          </ul>
        </section>
      </Container>
      <Container className="services-directory">
        <nav aria-label="Systems on this page" className="systems-index">
          <h2>Systems on this page</h2>
          <ul>
            {details.systems.map((system) => (
              <li key={system.id}><a href={`#${system.id}`}>{system.title}<span aria-hidden="true">↘</span></a></li>
            ))}
          </ul>
        </nav>
        <div className="min-w-0">
          {details.systems.map((system) => (
            <section id={system.id} key={system.id} className="system-detail">
              <h2>{system.title}</h2>
              {system.paragraphs.map((text) => <p key={text}>{text}</p>)}
              <h3>Capabilities</h3>
              <ul>{system.capabilities.map((text) => <li key={text}>{text}</li>)}</ul>
              <div className="system-applications">
                <h3>Applications</h3>
                <p>{system.applications}</p>
              </div>
            </section>
          ))}
        </div>
      </Container>
      <section className="services-commitment">
        <Container className="section-pad grid gap-6 lg:grid-cols-[1fr_2fr]">
          <h2 className="text-section">Our Commitment</h2>
          <div className="max-w-3xl space-y-4">{details.commitment.map((text) => <p key={text}>{text}</p>)}</div>
        </Container>
      </section>
    </>
  );
}
