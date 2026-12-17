export const financialsData = {
  year: "2006-2007",
  turnoverWords: "Ten, Ninety one, Forty two & Nine hundred eighteen",
  turnoverNumeric: "₹ 10,91,42,918",
  turnoverInCrores: "~₹ 10.91 Crore",
  ratingAgency: "CRISIL",
  ratingTitle: "CRISIL Financial Rating",
  ratingCode: "SE 2B",
  ratingAssessment: "High performance capability and Moderate financial strength",
  ratingAwardDate: "June 20, 2007",
  ratingValidTill: "June 19, 2008",
  ratingScheme: "NSIC – CRISIL Performance and Credit Rating for Small Scale Industries",
  certificatePdfUrl: "/documents/crisil-rating-certificate.pdf",
  certificateFileName: "crisil-rating-certificate.pdf",
  incorporationDetails: {
    regDate: "September 1990",
    regAct: "Companies Act, 1956",
    state: "Gujarat, India",
    city: "Vadodara (Baroda)",
  },
} as const;

export type FinancialsData = {
  year: string;
  turnoverWords: string;
  turnoverNumeric: string;
  turnoverInCrores: string;
  ratingAgency: string;
  ratingTitle: string;
  ratingCode: string;
  ratingAssessment: string;
  ratingAwardDate: string;
  ratingValidTill: string;
  ratingScheme: string;
  certificatePdfUrl: string;
  certificateFileName: string;
  incorporationDetails: {
    regDate: string;
    regAct: string;
    state: string;
    city: string;
  };
};

