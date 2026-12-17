import { PageHero } from "@/components/ui/PageHero";
import { FinancialsView } from "@/components/financials/FinancialsView";
import { createPageMetadata } from "@/lib/metadata";
import { financialsData } from "@/data/financials";
import { contact } from "@/lib/site";

export const metadata = createPageMetadata({
  title: "Financials",
  description:
    "Documented turnover figures, CRISIL financial rating, and statutory incorporation standing of Chashmita Engineers Pvt. Ltd.",
  path: "/financials/",
});

export default function FinancialsPage() {
  return (
    <>
      <PageHero
        kicker="Financial Details"
        title="Financials & rating"
        description="Audited turnover records, CRISIL rating certificate, and statutory details from the company archives."
      />
      <FinancialsView
        initialData={financialsData}
        companyName={contact.company}
        addressLines={contact.lines}
      />
    </>
  );
}

