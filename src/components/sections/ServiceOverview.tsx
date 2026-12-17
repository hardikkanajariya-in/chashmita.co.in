import home from "@/data/home-content.json";

const icons: Record<string, string> = {
  "Design & Engineering": "M3 20 19 4l2 2L5 22H3v-2Zm12-12 2 2 M3 4h8L3 12V4Z",
  "Project Planning": "M3 5h18v15H3z M3 9h18 M7 3v4 M17 3v4 M6 13h5 M12 16h6",
  "Procurement & Supply": "m3 7 9-4 9 4-9 4-9-4Zm0 0v10l9 4 9-4V7 M12 11v10 M7 5l10 4",
  "Installation & Erection": "M3 21h10 M6 21V4h4v17 M3 7l5-5 13 5H3Zm15 0v6a2 2 0 1 1-2 2 M6 11l4 4-4 4",
  "Testing & Commissioning": "M8 5H5v16h14V5h-3 M9 3h6v4H9z M8 14l3 3 5-6",
  "AMC & Maintenance": "M14 4a6 6 0 0 0-7 8L2.8 17a2.6 2.6 0 0 0 4 3.2l4.4-5a6 6 0 0 0 8-7l-4 4-4-4 3-4Z",
};

export function ServiceOverview() {
  return (
    <ul className="service-overview">
      {home.services.map(({ title, detail }) => (
        <li key={title}>
          <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinejoin="round" strokeLinecap="round">
            <path d={icons[title]} />
          </svg>
          <div>
            <h3>{title}</h3>
            <p>{detail}</p>
          </div>
        </li>
      ))}
    </ul>
  );
}
