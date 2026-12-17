export type PrincipalRecord = {
  name: string;
  scope: string;
  note?: string;
};

export const principalsBySystem = [
  {
    system: "Security and surveillance",
    scope: "CCTV surveillance, access control, perimeter protection, fire alarms and intrusion detection.",
    companies: ["Bosch Limited (Bosch Security Systems)", "Matrix Limited", "Prama Hikvision Pvt. Ltd.", "Pelco India Private Limited"],
  },
  {
    system: "Plant communication · Public address",
    scope: "Loudspeakers, central control exchanges, controller units, master control stations, call stations and field handset stations.",
    companies: ["Bosch Limited (Bosch Security Systems)", "A Square Technosolution", "Phi Audiocom Systems Pvt. Ltd.", "DNH India Limited", "Prama Hikvision Pvt. Ltd."],
  },
  {
    system: "Plant communication · EPABX",
    scope: "Microprocessor-based exchanges, server-based IP EPABX systems and telephones.",
    companies: ["Matrix Limited", "Coral Telecom Limited", "BPL Telecom Limited", "Alcatel Lucent India Limited"],
  },
  {
    system: "Plant communication · Wireless radio",
    scope: "Walkie-talkie systems.",
    companies: ["Motorola", "Kenwood", "Coral Telecom"],
  },
  {
    system: "Audio conferencing",
    companies: ["Bosch Limited (Bosch Security Systems)", "Ahuja Private Limited"],
  },
  {
    system: "Video conferencing",
    companies: ["PeopleLink", "Poly Studio", "Logitech India"],
  },
  {
    system: "Lighting systems",
    companies: ["Philips India Ltd.", "GE Lighting"],
  },
];

/** From o_p.htm and about.htm — presented as documented company relationships. */
export const principals: PrincipalRecord[] = [
  {
    name: "M/s Motor Industries Co. Ltd. (Bosch Security Systems; formerly Philips India Limited)",
    scope:
      "Electronics security systems — CCTV, access control, communication, perimeter protection, intrusion detection",
  },
  {
    name: "M/s. Philips India Ltd., GE Lighting & Bajaj Electrical Ltd.",
    scope: "Lighting systems",
  },
  {
    name: "DNH, Norway",
    scope: "Speakers",
  },
  {
    name: "FITRE, Italy",
    scope: "Communication systems",
  },
  {
    name: "Philips",
    scope: "Design software and technical support for lighting, communication and CCTV systems",
    note: "Referenced in company profile for design support and service training.",
  },
  {
    name: "Bosch",
    scope: "Technical assistance and design support; design software",
    note: "Referenced in company profile alongside project execution.",
  },
  {
    name: "Sartorius",
    scope: "Technical assistance and design support",
    note: "Referenced in company profile.",
  },
  {
    name: "R. Stahl",
    scope: "Technical assistance, design support and design software",
    note: "Referenced in company profile.",
  },
];

export const sidebarPrincipalNames = [
  "M/s Motor Industries Co. Ltd.",
  "M/s. Philips India Ltd. GE Lighting & Bajaj Electrical Ltd.",
  "DNH, Norway",
  "FITRE, Italy",
] as const;
